@extends('layouts.app')

@section('content')
<div class="main-content">
    
    @forelse($postagens as $post)
        <div class="post">
            <h2>{{ $post->titulo }}</h2>
            <small>Postado em {{ $post->created_at->format('d/m/Y') }} por <strong>{{ $post->autor }}</strong></small>
            <p><span class="badge">{{ $post->categoria->nome }}</span></p>
            
            <p>{{ $post->texto }}</p>

            <div style="background: #f1f1f1; padding: 10px; margin-top: 10px;">
                <h5>Comentários:</h5>
                @foreach($post->comentarios as $comentario)
                    <p><strong>{{ $comentario->autor }}:</strong> {{ $comentario->texto }}</p>
                @endforeach

                <form action="{{ route('comentario.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="postagem_id" value="{{ $post->id }}">
                    <input type="text" name="autor" placeholder="Seu nome (opcional)">
                    <input type="text" name="texto" placeholder="Escreva um comentário..." required>
                    <button type="submit">Comentar</button>
                </form>
            </div>
        </div>
    @empty
        <p>Nenhuma postagem encontrada.</p>
    @endforelse

    <hr>
    <h3>Nova Postagem</h3>
    <form action="{{ route('postagem.store') }}" method="POST">
        @csrf
        <input type="text" name="titulo" placeholder="Título" required><br><br>
        <input type="text" name="autor" placeholder="Autor" required><br><br>
        <textarea name="texto" placeholder="Conteúdo da postagem" required></textarea><br><br>
        <select name="categoria_id" required>
            <option value="">Selecione uma categoria</option>
            @foreach($categorias as $cat)
                <option value="{{ $cat->id }}">{{ $cat->nome }}</option>
            @endforeach
        </select><br><br>
        <button type="submit">Publicar Postagem</button>
    </form>
</div>

<div class="sidebar">
    <div style="margin-bottom: 20px; border: 1px solid #ccc; padding: 10px;">
        <h4>Search</h4>
        <form action="{{ route('blog.index') }}" method="GET">
            <input type="text" name="search" placeholder="Enter search term...">
            <button type="submit">Go!</button>
        </form>
    </div>

    <div style="border: 1px solid #ccc; padding: 10px;">
        <h4>Categories</h4>
        <ul>
            @foreach($categorias as $cat)
                <li><a href="#">{{ $cat->nome }}</a></li>
            @endforeach
        </ul>
    </div>
</div>
@endsection