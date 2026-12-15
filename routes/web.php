<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AlunoController;
use App\Http\Controllers\InstrutorController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\AgendamentoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/agendamentos/disponibilidade', [AgendamentoController::class, 'checkAvailability'])
        ->name('agendamentos.disponibilidade');

    Route::resource('/alunos', AlunoController::class)->parameters(['alunos' => 'aluno']);

    Route::resource('/instrutores', InstrutorController::class)
        ->parameters(['instrutores' => 'instrutor']);

    Route::resource('/catalogo', CatalogoController::class)
        ->parameters(['catalogo' => 'item']);

    Route::resource('/agendamentos', AgendamentoController::class)->parameters(['agendamentos' => 'agendamento']);

    Route::patch('/agendamentos/{agendamento}/confirmar', [AgendamentoController::class, 'confirmar'])
        ->name('agendamentos.confirmar');

    Route::patch('/agendamentos/{agendamento}/concluir', [AgendamentoController::class, 'concluir'])
        ->name('agendamentos.concluir');

    Route::patch('/agendamentos/{agendamento}/cancelar', [AgendamentoController::class, 'cancelar'])
        ->name('agendamentos.cancelar');
});
