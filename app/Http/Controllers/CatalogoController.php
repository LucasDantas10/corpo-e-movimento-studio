<?php

namespace App\Http\Controllers;

use App\Http\Requests\CatalogoFormRequest;
use App\Models\Catalogo;
use App\Http\Resources\CatalogoResource;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CatalogoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Catalogo::query();

        $nome = $request->query('nome', '');
        if ($nome) {
            $query->where('nome', 'like', '%' . $nome . '%');
        }

        $tipo = $request->query('tipo', '');
        if ($tipo) {
            $query->where('tipo', $tipo);
        }

        $categoria = $request->query('categoria', '');
        if ($categoria) {
            $query->where('categoria', $categoria);
        }

        $ordem = $request->query('ordem', 'nome');
        if ($ordem === 'preco_asc') {
            $query->orderBy('preco', 'asc');
        } elseif ($ordem === 'preco_desc') {
            $query->orderBy('preco', 'desc');
        } else {
            $ordem = 'nome';
            $query->orderBy('nome');
        }

        $ativo = $request->query('ativo', '');
        if ($ativo !== null && $ativo !== '') {
            $query->where('ativo', $ativo === 'true');
        }

        $itens = $query->paginate(10)->withQueryString();

        if ($request->expectsJson()) {
            return CatalogoResource::collection($itens);
        }

        return view('catalogo.index', compact('itens', 'nome', 'tipo', 'ativo', 'categoria', 'ordem'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('catalogo.create', ['item' => new Catalogo()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CatalogoFormRequest $request)
    {
        $validated = $request->validated();

        $item = Catalogo::create($validated);

        if ($request->expectsJson()) {
            return (new CatalogoResource($item))->response()->setStatusCode(201);
        }

        return redirect()->route('catalogo.index')
            ->with('success', 'Item do catálogo cadastrado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Catalogo $item)
    {
        if ($request->expectsJson()) {
            return new CatalogoResource($item);
        }

        return view('catalogo.show', compact('item'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Catalogo $item)
    {
        return view('catalogo.edit', compact('item'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CatalogoFormRequest $request, Catalogo $item)
    {
        $validated = $request->validated();

        $item->update($validated);

        if ($request->expectsJson()) {
            return new CatalogoResource($item);
        }

        return redirect()->route('catalogo.index')
            ->with('success', 'Item do catálogo atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Catalogo $item)
    {
        if ($item->agendamentos()->exists()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Não é possível excluir este item pois há agendamentos relacionados.'], 409);
            }

            return redirect()->route('catalogo.index')
                ->with('error', 'Não é possível excluir este item pois há agendamentos relacionados.');
        }

        $item->delete();

        if ($request->expectsJson()) {
            return response()->noContent();
        }

        return redirect()->route('catalogo.index')
            ->with('success', 'Item do catálogo excluído com sucesso!');
    }
}

