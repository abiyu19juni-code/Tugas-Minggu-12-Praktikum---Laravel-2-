<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · To Do List</title>
    <link rel="stylesheet" href="{{ asset('bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('app.css') }}">
    <script src="{{ asset('tasks.js') }}" defer></script>
</head>
<body>
    <header class="site-header">
        <div class="container site-bar d-flex justify-content-between align-items-center gap-3">
            <a class="site-name" href="{{ route('tasks.index') }}">
                <span class="site-mark" aria-hidden="true"></span>
                To Do List
            </a>
            @auth
                <div class="account d-flex align-items-center gap-3">
                    <span class="account-name">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="action action-outline" type="submit">Keluar</button>
                    </form>
                </div>
            @endauth
        </div>
    </header>
    <main class="container page @yield('page_class')">
        @if (session('success'))
            <div class="notice" role="status">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
