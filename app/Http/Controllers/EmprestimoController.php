<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Livro;
use App\Models\Emprestimo;
use App\Models\Aluno;

class EmprestimoController extends Controller
{
     public function index()
    {
        $emprestimos = Emprestimo::with(['aluno', 'livro'])->get();

        return view('emprestimo.lista', [
            'emprestimos' => $emprestimos,
            'filtro' => ''
        ]);
}

 public function create()
{
    $alunos = Aluno::all();
    $livros = Livro::all();

    return view('emprestimo.cria', [
        'alunos' => $alunos,
        'livros' => $livros
    ]);
}
   public function store(Request $request) {
        try {
            $emprestimo = new emprestimo();
            $emprestimo->datahora = $request->input('datahora');
            $emprestimo->datahora_devolucao = $request->input('datahora_devolucao');
            $emprestimo->aluno_id = $request->input('aluno_id'); //chave estrangeira do aluno que esse emprestimo pertence
            $emprestimo->livro_id = $request->input('livro_id');
            $emprestimo->save();

            session()->flash('msg', 'Armazenado com sucesso!');
            return redirect()->route('emprestimo.index');

        } catch (\Exception $e) {
            session()->flash('erro', 'Erro ao armazenar: ' . $e->getMessage());
            return redirect()->route('emprestimo.create');
        }
        
    } 
    public function view($id) {
        try {
             $emprestimo = Emprestimo::find($id);
        $alunos = Aluno::all();
        $livros = Livro::all();

        return view('emprestimo.visualizar', [
            'emprestimo' => $emprestimo,
            'alunos' => $alunos,
            'livros' => $livros
        ]);
           
        } catch (\Exception $e) {
            session()->flash('erro', 'Erro ao carregar: ' . $e->getMessage());
            return redirect()->route('emprestimo.index');
        }
    }
    
    public function update(Request $request, $id) {
        try {
            $emprestimo = emprestimo::find($id);
            $emprestimo->datahora = $request->input('datahora');
            $emprestimo->datahora_devolucao = $request->input('datahora_devolucao');
            $emprestimo->aluno_id = $request->input('aluno_id');
             $emprestimo->livro_id = $request->input('livro_id');
            $emprestimo->save();

            session()->flash('msg', 'Atualizado com sucesso!');
            return redirect()->route('emprestimo.index');

        } catch (\Exception $e) {
            session()->flash('erro', 'Erro ao atualizar: ' . $e->getMessage());
            return redirect()->route('emprestimo.edit', ['id' => $id]);
        }   
    }

    
    public function destroy($id) {
        try {
            $emprestimo = emprestimo::find($id);
            $emprestimo->delete();

            session()->flash('msg', 'Registro excluído com sucesso!');
            return redirect()->route('emprestimo.index');

        } catch (\Exception $e) {
            session()->flash('erro', 'Erro ao excluir: ' . $e->getMessage());
            return redirect()->route('emprestimo.index');
        }
    }

    public function search(Request $request)
    {
        $filtro = trim((string) $request->input('filtro', ''));

        $emprestimos = emprestimo::where('datahora', 'like', "%{$filtro}%")                  
                       ->orderBy('id')
                       ->get();

        return view('emprestimo.lista', ['emprestimos' => $emprestimos, 'filtro' => $filtro]);
    }
}