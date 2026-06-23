<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Atividade — Artistas & Álbuns')</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, -apple-system, sans-serif; max-width: 800px; margin: 2rem auto; padding: 0 1rem; color: #1a1a1a; background: #fafafa; }
        nav { display: flex; gap: 1rem; padding: 1rem; background: #1a1a2e; border-radius: 8px; margin-bottom: 2rem; }
        nav a { color: #fff; text-decoration: none; font-weight: 500; }
        nav a:hover { color: #f4d35e; }
        h1 { color: #1a1a2e; }
        form { background: #fff; padding: 1.5rem; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
        label { display: block; margin-top: 1rem; font-weight: 500; }
        input, select, textarea { width: 100%; padding: .6rem; margin-top: .3rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem; }
        button { margin-top: 1.2rem; padding: .7rem 1.5rem; background: #1a1a2e; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-size: 1rem; }
        button:hover { background: #2a2a4e; }
        .success { background: #d4edda; color: #155724; padding: .8rem; border-radius: 4px; margin-bottom: 1rem; }
        .error { color: #721c24; background: #f8d7da; padding: .8rem; border-radius: 4px; margin-bottom: 1rem; }
        ul { background: #fff; padding: 1rem 1rem 1rem 2.5rem; border-radius: 8px; }
        li { margin: .5rem 0; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('home') }}">🏠 Home</a>
        <a href="{{ route('artistas.index') }}">🎤 Artistas</a>
        <a href="{{ route('albums.index') }}">💿 Álbuns</a>
    </nav>

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="error">
            <ul style="margin:0; padding-left:1.2rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</body>
</html>
