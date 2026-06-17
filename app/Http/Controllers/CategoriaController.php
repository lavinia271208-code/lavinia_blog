<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;

class CategoriaController extends Controller
{
    //lista todas as categorias 
    public function index() {
        $categorias = Categoria::all();//procura todos os registros da tabela categorias
        return view('categorias.index', compact('categorias'));//abre a página index enviando a lista de categorias guardada na variável
    }
    //grava nova categoria com validação direta
    public function store(Request $request) {
        //valida se o campo nome foi preenchido, se tem no max 30 caracteres e se é único
        $request->validate(['nome' => 'required|max:30|unique:categorias,nome'
        ]);

        Categoria::create($request->all());//cria e salva no BD
        return redirect()->route('categorias.index');
    }

    //atualiza o registro
    public function update(Request $request, $id) {
        //valida se o campo nome foi preenchido e se tem no max 30 caracteres
        $request->validate(['nome' => 'required|max:30'
        ]);
        //procura a categoria pelo id no BD
        $categoria = Categoria::find($id);
        // Altera o valor de nome pelo que foi digitado no formulário
        $categoria->nome = $request->nome;
        $categoria->save();

        return redirect()->route('categorias.index');
    }

    //exclui o registro
    public function destroy($id) {
        Categoria::destroy($id);//deleta o registro usando o id recebido
        return redirect()->route('categorias.index');
    }
}
