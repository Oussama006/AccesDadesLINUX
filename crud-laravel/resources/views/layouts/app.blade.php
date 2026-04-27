<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SportCar Hub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { background-color: #030712; color: #f9fafb; }
        .nav-bar { background-color: #111827; border-bottom: 2px solid #eab308; padding: 1rem 1.5rem; }
        .nav-inner { max-width: 80rem; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; }
        .nav-brand { color: #facc15; font-weight: 900; font-size: 1.5rem; letter-spacing: 0.1em; text-transform: uppercase; text-decoration: none; }
        .nav-links { display: flex; align-items: center; gap: 1.5rem; font-size: 0.875rem; }
        .nav-links a { color: #d1d5db; text-decoration: none; transition: color 0.2s; }
        .nav-links a:hover { color: #facc15; }
        .btn-logout { background: none; border: none; color: #f87171; cursor: pointer; font-size: 0.875rem; }
        .btn-logout:hover { color: #fca5a5; }
        .btn-register { background-color: #eab308; color: #000 !important; padding: 0.25rem 0.75rem; border-radius: 0.25rem; font-weight: 700; text-decoration: none; }
        .btn-register:hover { background-color: #facc15; }
        .main-content { max-width: 80rem; margin: 0 auto; padding: 2rem 1.5rem; }
        .alert-success { background-color: #14532d; border: 1px solid #16a34a; color: #bbf7d0; padding: 0.75rem 1rem; border-radius: 0.375rem; margin-bottom: 1.5rem; }
        .alert-error { background-color: #7f1d1d; border: 1px solid #dc2626; color: #fecaca; padding: 0.75rem 1rem; border-radius: 0.375rem; margin-bottom: 1.5rem; }
    </style>
</head>
<body>
    <nav class="nav-bar">
        <div class="nav-inner">
            <a href="{{ route('cars.index') }}" class="nav-brand">🏎 SportCar Hub</a>
            <div class="nav-links">
                <a href="{{ route('cars.index') }}">Cotxes</a>
                @auth
                    @if(auth()->id() === 1)
                        <a href="{{ route('brands.index') }}">Marques</a>
                        <a href="{{ route('tags.index') }}">Tags</a>
                    @endif
                    <a href="{{ route('profile.edit') }}">Perfil</a>
                    <form method="POST" action="{{ route('logout') }}" style="margin:0">
                        @csrf
                        <button class="btn-logout">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register') }}" class="btn-register">Registre</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="main-content">
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
