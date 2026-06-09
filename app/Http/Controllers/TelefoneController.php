<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Telefone;
use App\Models\Aluno;

class TelefoneController extends Controller
{
    public function index()
    {
         $telefones = Telefone::with('aluno')->get();

        return view('telefone.lista', [
            'telefones' => $telefones,
            'filtro' => ''
        ]);
}

 public function create(){
            $alunos = Aluno::all();
//conseguir usar a variavel alunos para listar os alunos para pessoa selecionar
    return view('telefone.cria', [
        'alunos' => $alunos
    ]);

    }

   public function store(Request $request) {
        try {
            $telefone = new Telefone();
            $telefone->descricao = $request->input('descricao');
            $telefone->numero = $request->input('numero');
            $telefone->aluno_id = $request->input('aluno_id'); //chave estrangeira do aluno que esse telefone pertence
            $telefone->save();

            session()->flash('msg', 'Armazenado com sucesso!');
            return redirect()->route('telefone.index');

        } catch (\Exception $e) {
            session()->flash('erro', 'Erro ao armazenar: ' . $e->getMessage());
            return redirect()->route('telefone.create');
        }
        
    } 
    public function view($id) {
        try {
            $telefone = Telefone::find($id);
             $alunos = Aluno::all(); //preciso enviar tb os alunos na view

        return view('telefone.visualizar', [
            'telefone' => $telefone,
            'alunos' => $alunos
        ]);
           
        } catch (\Exception $e) {
            session()->flash('erro', 'Erro ao carregar: ' . $e->getMessage());
            return redirect()->route('telefone.index');
        }
    }
    
    public function update(Request $request, $id) {
        try {
            $telefone = Telefone::find($id);
            $telefone->descricao = $request->input('descricao');
            $telefone->numero = $request->input('numero');
            $telefone->aluno_id = $request->input('aluno_id');
            $telefone->save();

            session()->flash('msg', 'Atualizado com sucesso!');
            return redirect()->route('telefone.index');

        } catch (\Exception $e) {
            session()->flash('erro', 'Erro ao atualizar: ' . $e->getMessage());
            return redirect()->route('telefone.edit', ['id' => $id]);
        }   
    }

    
    public function destroy($id) {
        try {
            $telefone = Telefone::find($id);
            $telefone->delete();

            session()->flash('msg', 'Registro excluído com sucesso!');
            return redirect()->route('telefone.index');

        } catch (\Exception $e) {
            session()->flash('erro', 'Erro ao excluir: ' . $e->getMessage());
            return redirect()->route('telefone.index');
        }
    }

    public function search(Request $request)
    {
        $filtro = trim((string) $request->input('filtro', ''));

        $telefones = Telefone::where('descricao', 'like', "%{$filtro}%")                  
                       ->orderBy('id')
                       ->get();

        return view('telefone.lista', ['telefones' => $telefones, 'filtro' => $filtro]);
    }
}