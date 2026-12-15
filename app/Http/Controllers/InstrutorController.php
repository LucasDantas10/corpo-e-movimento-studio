<?php

namespace App\Http\Controllers;

use App\Http\Requests\InstrutorFormRequest;
use App\Models\Instrutor;
use App\Http\Resources\InstrutorResource;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InstrutorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Instrutor::query();

        $nome = $request->query('nome', '');
        if ($nome) {
            $query->where('nome', 'like', '%' . $nome . '%');
        }

        $status = $request->query('status', '');
        if ($status) {
            $query->where('ativo', $status === 'ativo');
        }

        $instrutores = $query->paginate(10)->withQueryString();

        if ($request->expectsJson()) {
            return InstrutorResource::collection($instrutores);
        }

        return view('instrutores.index', compact('instrutores', 'nome', 'status'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('instrutores.create', ['instrutor' => new Instrutor()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(InstrutorFormRequest $request)
    {
        $validated = $request->validated();

        $instrutor = Instrutor::create($validated);

        if ($request->expectsJson()) {
            return (new InstrutorResource($instrutor))->response()->setStatusCode(201);
        }

        return redirect()->route('instrutores.index')
            ->with('success', 'Instrutor cadastrado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Instrutor $instrutor)
    {
        if ($request->expectsJson()) {
            return new InstrutorResource($instrutor);
        }

        return view('instrutores.show', compact('instrutor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Instrutor $instrutor)
    {
        return view('instrutores.edit', compact('instrutor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(InstrutorFormRequest $request, Instrutor $instrutor)
    {
        $validated = $request->validated();

        $instrutor->update($validated);

        if ($request->expectsJson()) {
            return new InstrutorResource($instrutor);
        }

        return redirect()->route('instrutores.index')
            ->with('success', 'Instrutor atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Instrutor $instrutor)
    {
        if ($instrutor->agendamentos()->exists()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Não é possível excluir este instrutor pois há agendamentos relacionados.'], 409);
            }

            return redirect()->route('instrutores.index')
                ->with('error', 'Não é possível excluir este instrutor pois há agendamentos relacionados.');
        }

        $instrutor->delete();

        if ($request->expectsJson()) {
            return response()->noContent();
        }

        return redirect()->route('instrutores.index')
            ->with('success', 'Instrutor excluído com sucesso!');
    }
}
