@extends('layouts.dashboard')

@section('title', $title . ' - ' . config('app.name'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/candidates.css') }}">
@endpush

@section('content')
    <div class="page-header">
        <h1>{{ $title }}</h1>
    </div>

    <div class="candidates-toolbar">
        <div class="search-box">
            <input type="search" id="candidate-search" placeholder="Tìm theo tên, tỉnh, đơn vị, chức vụ..."
                autocomplete="off">
            <span class="search-icon" aria-hidden="true">⌕</span>
        </div>
        <div class="filters">
            <select id="filter-province" class="filter-select">
                <option value="">-- Tất cả tỉnh --</option>
            </select>
            <select id="filter-per-page" class="filter-select filter-per-page">
                <option value="10">10 / trang</option>
                <option value="20" selected>20 / trang</option>
                <option value="50">50 / trang</option>
            </select>
            <button type="button" class="btn-reset" id="btn-reset-filters">Xóa bộ lọc</button>
        </div>
    </div>

    <div class="candidates-container">
        <div id="candidates-loading" class="loading-overlay" aria-live="polite">
            <span class="spinner"></span>
            <span>Đang tải...</span>
        </div>
        <div id="candidates-empty" class="empty hidden">
            <span class="empty-text">Chưa có dữ liệu.</span>
            <button type="button" id="empty-action" class="empty-action hidden">Xóa bộ lọc</button>
        </div>

        <div class="candidates-grid" id="candidates-grid"></div>

        <nav id="candidates-pagination" class="pagination hidden" aria-label="Phân trang"></nav>
    </div>

    <div id="toast-container" class="toast-container" aria-live="polite" aria-atomic="true"></div>

    {{-- Detail modal: card layout - tên bên trái, thông tin bên phải --}}
    <div id="detail-modal" class="detail-modal" role="dialog" aria-modal="true" aria-labelledby="detail-modal-title">
        <div class="detail-modal-backdrop" id="detail-modal-backdrop"></div>
        <div class="detail-modal-card">
            <button type="button" class="detail-modal-close" id="detail-modal-close" aria-label="Đóng">×</button>
            <div class="detail-card-inner">
                <div class="detail-card-left">
                    <div class="detail-avatar-wrap">
                        <img id="detail-avatar" src="" alt="" class="detail-avatar" style="display:none">
                        <div id="detail-avatar-placeholder" class="detail-avatar-placeholder"></div>
                    </div>
                    <h2 id="detail-modal-title" class="detail-name"></h2>
                    <p id="detail-subtitle" class="detail-subtitle"></p>
                </div>
                <div class="detail-card-right">
                    <div id="detail-info" class="detail-info"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/candidates.js') }}" defer></script>
@endsection