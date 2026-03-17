<?php

namespace App\Http\Controllers;

use App\Models\HdndCandidate;
use App\Models\HdndQhCandidate;
use App\Models\HdndXaCandidate;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Trang dashboard chính với 3 tùy chọn
     */
    public function index(): View
    {
        $counts = [
            'hdnd_tinh' => HdndCandidate::count(),
            'quoc_hoi' => HdndQhCandidate::count(),
            'xa' => HdndXaCandidate::count(),
        ];

        return view('dashboard.index', compact('counts'));
    }

    /**
     * Danh sách ứng cử viên HĐND cấp tỉnh - data load via AJAX
     */
    public function hdndTinh(Request $request): View
    {
        return view('dashboard.candidates', [
            'title' => 'Danh Sách Ứng Cử Viên HĐND Cấp Tỉnh',
            'type' => 'hdnd_tinh',
        ]);
    }

    /**
     * Danh sách người ứng cử Quốc Hội - data load via AJAX
     */
    public function quocHoi(Request $request): View
    {
        return view('dashboard.candidates', [
            'title' => 'Danh Sách Người Ứng Cử Quốc Hội',
            'type' => 'quoc_hoi',
        ]);
    }

    /**
     * Danh sách người ứng cử HĐND cấp xã - data load via AJAX
     */
    public function xa(Request $request): View
    {
        return view('dashboard.candidates', [
            'title' => 'Danh Sách Người Ứng Cử HĐND Cấp Xã',
            'type' => 'xa',
        ]);
    }
}
