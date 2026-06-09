<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\livro;

class LivroController extends Controller
{
       public function index()
    {
        $livros = Livro::all();

        return view('livro.lista', [
            'livros' => $livros,
            'filtro' => ''
        ]);
}

 public function create(){
        return view('livro.cria');
    }

   public function store(Request $request) {
        try {
            $livro = new Livro();
            $livro->nome = $request->input('nome');
            $livro->autor = $request->input('autor');
            $livro->isbn = $request->input('isbn');
            $livro->save();

            session()->flash('msg', 'Armazenado com sucesso!');
            return redirect()->route('livro.index');

        } catch (\Exception $e) {
            session()->flash('erro', 'Erro ao armazenar: ' . $e->getMessage());
            return redirect()->route('livro.create');
        }
        
    } 
    public function view($id) {
        try {
            $livro = Livro::find($id);
            return view('livro.visualizar', ['livro' => $livro]);

        } catch (\Exception $e) {
            session()->flash('erro', 'Erro ao carregar: ' . $e->getMessage());
            return redirect()->route('livro.index');
        }
    }
    
    public function update(Request $request, $id) {
        try {
            $livro = livro::find($id);
            $livro->nome = $request->input('nome');
            $livro->autor = $request->input('autor');
            $livro->isbn = $request->input('isbn');
            $livro->save();

            session()->flash('msg', 'Atualizado com sucesso!');
            return redirect()->route('livro.index');

        } catch (\Exception $e) {
            session()->flash('erro', 'Erro ao atualizar: ' . $e->getMessage());
            return redirect()->route('livro.edit', ['id' => $id]);
        }   
    }

    
    public function destroy($id) {
        try {
            $livro = Livro::find($id);
            $livro->delete();

            session()->flash('msg', 'Registro excluído com sucesso!');
            return redirect()->route('livro.index');

        } catch (\Exception $e) {
            session()->flash('erro', 'Erro ao excluir: ' . $e->getMessage());
            return redirect()->route('livro.index');
        }
    }

    public function search(Request $request)
    {
        $filtro = trim((string) $request->input('filtro', ''));

        $livros = Livro::where('nome', 'like', "%{$filtro}%")                  
                       ->orderBy('id')
                       ->get();

        return view('livro.lista', ['livros' => $livros, 'filtro' => $filtro]);
    }
}