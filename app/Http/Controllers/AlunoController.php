<?php

namespace App\Http\Controllers;

use App\Http\Requests\AlunoFormRequest;
use App\Models\Aluno;
use App\Http\Resources\AlunoResource;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AlunoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Aluno::query();

        $nome = $request->query('nome', '');
        if ($nome) {
            $query->where('nome', 'like', '%' . $nome . '%');
        }

        $cpf = $request->query('cpf', '');
        if ($cpf) {
            $query->where('cpf', $cpf);
        }

        $alunos = $query->paginate(10)->withQueryString();

        if ($request->expectsJson()) {
            return AlunoResource::collection($alunos);
        }

        return view('alunos.index', compact('alunos', 'nome', 'cpf'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('alunos.create', ['aluno' => new Aluno()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AlunoFormRequest $request)
    {
        $validated = $request->validated();

        try {
            $aluno = Aluno::create($validated);
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() === '23505') {
                if ($request->expectsJson()) {
                    return response()->json(['message' => 'CPF já cadastrado no sistema.'], 409);
                }

                return redirect()->route('alunos.index')
                    ->with('error', 'CPF já cadastrado no sistema.');
            }
            throw $e;
        }

        if ($request->expectsJson()) {
            return (new AlunoResource($aluno))->response()->setStatusCode(201);
        }

        return redirect()->route('alunos.index')
            ->with('success', 'Aluno cadastrado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Aluno $aluno)
    {
        if ($request->expectsJson()) {
            return new AlunoResource($aluno);
        }

        return view('alunos.show', compact('aluno'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Aluno $aluno)
    {
        return view('alunos.edit', compact('aluno'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AlunoFormRequest $request, Aluno $aluno)
    {
        $validated = $request->validated();

        $cpf = $validated['cpf'];

        $aluno->update([
            'nome' => $validated['nome'],
            'cpf' => $cpf,
            'telefone' => $validated['telefone'],
            'objetivo' => $validated['objetivo'],
            'restricoes_medicas' => $validated['restricoes_medicas'],
        ]);

        if ($request->expectsJson()) {
            return new AlunoResource($aluno);
        }

        return redirect()->route('alunos.index')
            ->with('success', 'Aluno atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Aluno $aluno)
    {
        if ($aluno->agendamentos()->exists()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Não é possível excluir este aluno pois há agendamentos relacionados.'], 409);
            }

            return redirect()->route('alunos.index')
                ->with('error', 'Não é possível excluir este aluno pois há agendamentos relacionados.');
        }

        $aluno->delete();

        if ($request->expectsJson()) {
            return response()->noContent();
        }

        return redirect()->route('alunos.index')
            ->with('success', 'Aluno excluído com sucesso!');
    }
}
