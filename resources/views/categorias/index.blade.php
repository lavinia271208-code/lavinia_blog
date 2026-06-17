@extends('layouts.app')

@section('content')
<div class="main-content" style="width: 100%;">
    <h2>CRUD de Categorias</h2>

    <form action="{{ route('categorias.store') }}" method="POST" style="margin-bottom: 20px;">
        @csrf
        <input type="text" name="nome" placeholder="Nome da nova categoria">
        <button type="submit">Salvar Categoria</button>
    </form>

    <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background-color: #eee;">
                <th>ID</th>
                <th>Nome da Categoria</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categorias as $cat)
            <tr>
                <td>{{ $cat->id }}</td>
                <td>{{ $cat->nome }}</td>
                <td>
                    <form action="{{ route('categorias.update', $cat->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('PUT')
                        <input type="text" name="nome" value="{{ $cat->nome }}" required>
                        <button type="submit" style="color: blue;">Atualizar</button>
                    </form>

                    <form action="{{ route('categorias.destroy', $cat->id) }}" method="POST" style="display:inline; margin-left: 10px;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="color: red;" onclick="return confirm('Deseja deletar?')">Excluir</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection