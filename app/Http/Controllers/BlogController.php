<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Postagem;
use App\Models\Categoria;
use App\Models\Comentario;

class BlogController extends Controller
{
    //renderiza a pagina inicial do Blog
    public function index(Request $request) {
        //pega o valor enviado pelo usuario no formulário e armazana ele na variável $search
        $search = $request->input('search');
        if ($search) {
            //filtra se houver busca
            $postagens = Postagem::where('titulo', 'LIKE', "%{$search}%")->get();
        } else {
            //seleção de registros
            $postagens = Postagem::all();
        }
        //busca todas as categorias para a barra lateral
        $categorias = Categoria::all();

        //envia os dados para a tela principal
        return view('blog.index', compact('postagens', 'categorias'));
    }
    //salva uma nova postagem
    public function salvarPostagem(Request $request) {
        //validação dos dados recebidos
        $request->validate([
            'titulo' => 'required|max:60',//não pode deixar o titulo em branco nem mais de 60 caracteres
            'texto' => 'required',//não pode deixar em branco
            'categoria_id' => 'required|exists:categorias,id',//garante que o ID enviado pelo formulário realmente existe
            'autor' => 'required|max:60'//não pode ter mais de 60 caracteres
        ]);
        //inserção 
        Postagem::create([
            'titulo' => $request->titulo,
            'texto' => $request->texto,
            'categoria_id' => $request->categoria_id,
            'autor' => $request->autor
        ]);
        return redirect()->route('blog.index')->with('success', 'Postagem criada com sucesso!');
    }

    //salva um comentário
    public function salvarComentario(Request $request) {
        $request->validate([
            'postagem_id' => 'required|exists:postagens,id',//garante que o ID enviado pelo formulário realmente exista
            'texto' => 'required'//não pode deixar em branco
        ]);

        //instanciação e inserção
        $comentario = new Comentario();
        $comentario->postagem_id = $request->postagem_id;
        //se o autor não for preenchido, envia como 'anônimo'
        $comentario->autor = $request->input('autor') ?? 'Anônimo'; 
        $comentario->texto = $request->texto;
        $comentario->save(); //salva

        return redirect()->route('blog.index')->with('success', 'Comentário adicionado!');
    }
}
