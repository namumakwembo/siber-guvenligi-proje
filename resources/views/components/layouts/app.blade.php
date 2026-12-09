@props(['title' => null])

@php($appName = config('app.name'))

<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' · '.$appName : $appName }}</title>
    @vite('resources/css/app.css')
    @livewireStyles
</head>
<body>
    <header class="site-header">
        <div class="shell header-inner">
            <a class="brand" href="{{ route('dashboard') }}">{{ $appName }}</a>
            @auth
                <div class="account">
                    <span class="account-identity">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="button secondary small">Çıkış yap</button>
                    </form>
                </div>
            @endauth
        </div>
    </header>

    <main class="shell main-content">
        @if (session('status'))
            <div class="notice success" role="status">{{ session('status') }}</div>
        @endif
        {{ $slot }}
    </main>

    @livewireScripts
</body>
</html>
