@extends('layouts.dashboard')

@section('title', config('app.name') . ' - Dashboard')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/dashboard-home.css') }}">
@endpush

@section('content')
<div class="welcome">
    <h2>Chào mừng, {{ Auth::user()->name }}!</h2>
    <p>Chọn danh sách cần xem hoặc truy cập trực tiếp từ menu.</p>
</div>
<div class="card-grid">
    <a href="{{ route('dashboard.hdnd-tinh') }}" class="card">
        <h3>Danh Sách Ứng Cử Viên HĐND Cấp Tỉnh</h3>
        <div class="count">{{ number_format($counts['hdnd_tinh']) }}</div>
        <p class="desc">Ứng cử viên HĐND cấp tỉnh</p>
    </a>
    <a href="{{ route('dashboard.quoc-hoi') }}" class="card">
        <h3>Danh Sách Người Ứng Cử Quốc Hội</h3>
        <div class="count">{{ number_format($counts['quoc_hoi']) }}</div>
        <p class="desc">Ứng cử viên Quốc hội</p>
    </a>
    <a href="{{ route('dashboard.xa') }}" class="card">
        <h3>Danh Sách Người Ứng Cử HĐND Cấp Xã</h3>
        <div class="count">{{ number_format($counts['xa']) }}</div>
        <p class="desc">Ứng cử viên HĐND cấp xã</p>
    </a>
</div>
@endsection
