<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#9A0036">

    <title>@yield('title', config('app.name'))</title>

    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link rel="preload" href="{{ asset('css/dashboard.css') }}" as="style">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link href="https://fonts.bunny.net/css?family=dm-sans:500,600,700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
<noscript><link href="https://fonts.bunny.net/css?family=dm-sans:500,600,700&display=swap" rel="stylesheet"></noscript>
    @stack('styles')
</head>
<body>
    <header class="header">
        <a href="{{ route('dashboard') }}">{{ config('app.name') }}</a>
        <nav class="nav">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') && !request()->routeIs('dashboard.*') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('dashboard.hdnd-tinh') }}" class="{{ request()->routeIs('dashboard.hdnd-tinh') ? 'active' : '' }}">HĐND Tỉnh</a>
            <a href="{{ route('dashboard.quoc-hoi') }}" class="{{ request()->routeIs('dashboard.quoc-hoi') ? 'active' : '' }}">Quốc Hội</a>
            <a href="{{ route('dashboard.xa') }}" class="{{ request()->routeIs('dashboard.xa') ? 'active' : '' }}">HĐND Xã</a>
        </nav>
        <div class="user-menu">
            @auth
                @if(Auth::user()->avatar)
                    <img src="{{ Auth::user()->avatar }}" alt="" class="user-avatar" width="36" height="36" loading="lazy">
                @else
                    <div class="user-avatar-placeholder">{{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}</div>
                @endif
                <div class="user-info">
                    <div>{{ Auth::user()->name }}</div>
                    <div class="user-email">{{ Auth::user()->email }}</div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout">Đăng xuất</button>
                </form>
            @endauth
        </div>
    </header>
    <main class="main">@yield('content')</main>
</body>
</html>
