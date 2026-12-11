<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Jurusan PPLG') | SMK Negeri 4 Tasikmalaya</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    @hasSection('no_nav')
    @else
        <header class="navbar">
            <div class="brand">
                <img class="logo-smk" src="{{ asset('images/logo-smk.png') }}" alt="Logo SMK Negeri 4 Tasikmalaya">
                <img class="logo-pplg" src="{{ asset('images/logo-pplg.png') }}" alt="Logo PPLG">
            </div>
            <nav>
                <ul class="nav-menu">
                    <li>
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <img src="{{ asset('images/icon-home.png') }}" alt=""> Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('guru.index') }}" class="nav-link {{ request()->routeIs('guru.*') ? 'active' : '' }}">
                            <img src="{{ asset('images/icon-guru.png') }}" alt=""> Data guru
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">
                            <img src="{{ asset('images/icon-about.png') }}" alt=""> About
                        </a>
                    </li>
                    @auth
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="nav-link btn-logout">Logout</button>
                        </form>
                    </li>
                    @endauth
                </ul>
            </nav>
        </header>
    @endif

    <main>
        @yield('content')
    </main>
</body>
</html>
