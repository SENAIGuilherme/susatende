<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Especialidade;
use Illuminate\Http\Request;

class EspecialidadeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $especialidades = Especialidade::orderBy('nome')->paginate(10);
        return view('admin.especialidades.index', compact('especialidades'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.especialidades.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255|unique:especialidades,nome',
            'descricao' => 'nullable|string',
            'ativo' => 'boolean'
        ], [
            'nome.required' => 'O nome da especialidade é obrigatório.',
            'nome.unique' => 'Já existe uma especialidade com este nome.',
            'nome.max' => 'O nome deve ter no máximo 255 caracteres.'
        ]);

        Especialidade::create([
            'nome' => $request->nome,
            'descricao' => $request->descricao,
            'ativo' => $request->has('ativo')
        ]);

        return redirect()->route('admin.especialidades.index')
            ->with('success', 'Especialidade criada com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Especialidade $especialidade)
    {
        return view('admin.especialidades.show', compact('especialidade'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Especialidade $especialidade)
    {
        return view('admin.especialidades.edit', compact('especialidade'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Especialidade $especialidade)
    {
        $request->validate([
            'nome' => 'required|string|max:255|unique:especialidades,nome,' . $especialidade->id,
            'descricao' => 'nullable|string',
            'ativo' => 'boolean'
        ], [
            'nome.required' => 'O nome da especialidade é obrigatório.',
            'nome.unique' => 'Já existe uma especialidade com este nome.',
            'nome.max' => 'O nome deve ter no máximo 255 caracteres.'
        ]);

        $especialidade->update([
            'nome' => $request->nome,
            'descricao' => $request->descricao,
            'ativo' => $request->has('ativo')
        ]);

        return redirect()->route('admin.especialidades.index')
            ->with('success', 'Especialidade atualizada com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Especialidade $especialidade)
    {
        $especialidade->delete();
        
        return redirect()->route('admin.especialidades.index')
            ->with('success', 'Especialidade excluída com sucesso!');
    }
}
