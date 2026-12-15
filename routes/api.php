<?php

use App\Http\Controllers\AgendamentoController;
use App\Http\Controllers\AlunoController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\InstrutorController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

Route::post('/login', function (Request $request) {
    $dados = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);
    $usuario = User::where('email', $dados['email'])->first();
    if (!$usuario || !Hash::check($dados['password'], $usuario->password)) {
        return response()->json(['message' => 'Credenciais inválidas.'], 401);
    }
    return response()->json([
        'token_type' => 'Bearer',
        'token' => $usuario->createToken('corpo-movimento')->plainTextToken,
        'user' => ['id' => $usuario->id, 'name' => $usuario->name, 'email' => $usuario->email],
    ], 200);
})->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->name('api.')->group(function () {
    Route::get('/user', fn (Request $request) => response()->json($request->user()));
    Route::post('/logout', function (Request $request) {
        $request->user()->currentAccessToken()?->delete();
        return response()->json(['message' => 'Logout realizado com sucesso.']);
    });

    Route::apiResource('alunos', AlunoController::class)->parameters(['alunos' => 'aluno']);
    Route::apiResource('instrutores', InstrutorController::class)->parameters(['instrutores' => 'instrutor']);
    Route::apiResource('catalogo', CatalogoController::class)->parameters(['catalogo' => 'item']);
    Route::get('/agendamentos/disponibilidade', [AgendamentoController::class, 'checkAvailability']);
    Route::apiResource('agendamentos', AgendamentoController::class)->parameters(['agendamentos' => 'agendamento']);
    Route::patch('/agendamentos/{agendamento}/confirmar', [AgendamentoController::class, 'confirmar']);
    Route::patch('/agendamentos/{agendamento}/concluir', [AgendamentoController::class, 'concluir']);
    Route::patch('/agendamentos/{agendamento}/cancelar', [AgendamentoController::class, 'cancelar']);
});



