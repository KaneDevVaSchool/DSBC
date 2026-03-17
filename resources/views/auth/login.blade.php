<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#9A0036">

    <title>{{ config('app.name') }} - Đăng nhập</title>

    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link rel="preload" href="{{ asset('css/auth.css') }}" as="style">
    <link rel="preload" href="{{ asset('images/logo/log-logo.png') }}" as="image">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link href="https://fonts.bunny.net/css?family=dm-sans:500,600,700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
<noscript><link href="https://fonts.bunny.net/css?family=dm-sans:500,600,700&display=swap" rel="stylesheet"></noscript>
</head>
<body>
    <div class="bg-blur" role="presentation" aria-hidden="true"></div>
    <div class="login-wrap">
        <div class="login-card">
            <div class="logo-section">
                <img src="{{ asset('images/logo/log-logo.png') }}" alt="{{ config('app.name') }}" width="220" height="72" loading="eager" fetchpriority="high">
                <p class="tagline">Đăng nhập bằng tài khoản Google được cấp quyền</p>
            </div>

            @if(session('error'))
                <div class="alert alert-error" role="alert">{{ session('error') }}</div>
            @endif

            <a href="{{ route('auth.google.redirect') }}" class="btn-google" rel="noopener">
                <img src="{{ asset('images/logo/gg-icon.png') }}" alt="" width="24" height="24" loading="eager">
                Đăng nhập với Google
            </a>

            <p class="footer-note">Chỉ tài khoản trong danh sách được phép mới có thể truy cập.</p>
        </div>
    </div>
</body>
</html>
