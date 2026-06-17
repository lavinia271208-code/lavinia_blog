<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Blog do Roger</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #e9ecef; }
        .navbar { background-color: #343a40; padding: 15px; color: white; display: flex; justify-content: space-between; }
        .navbar a { color: white; text-decoration: none; margin-left: 15px; }
        .container { display: flex; padding: 20px; }
        .main-content { width: 70%; background: white; padding: 20px; border-radius: 5px; }
        .sidebar { width: 30%; margin-left: 20px; background: #fff; padding: 20px; border-radius: 5px; }
        .post { border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 20px; }
        .badge { background: #6c757d; color: white; padding: 3px 8px; border-radius: 3px; font-size: 12px; }
        .alert-error { color: red; background: #f8d7da; padding: 10px; margin-bottom: 10px; border-radius: 3px; }
        .alert-success { color: green; background: #d4edda; padding: 10px; margin-bottom: 10px; border-radius: 3px; }
    </style>
</head>
<body>

    <div class="navbar">
        <strong>Blog do Roger</strong>
        <div>
            <a href="{{ route('blog.index') }}">Blog</a>
            <a href="{{ route('categorias.index') }}">Categorias</a>
        </div>
    </div>

    <div style="padding: 10px 20px;">
        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $error) <p>{{ $error }}</p> @endforeach
            </div>
        @endif
        @if(session('success'))
            <div class="alert-success"><p>{{ session('success') }}</p></div>
        @endif
    </div>

    <div class="container">
        @yield('content') {{-- Onde o conteúdo das outras telas será injetado --}}
    </div>

</body>
</html>