<?php

namespace App\Http\Controllers;

use App\Models\NhaTro;
use App\Models\PhongTro;
use App\Models\SinhVien;
use App\Models\YeuCauLienHe;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $isAdmin = $user->role === 'admin';

        // Lấy danh sách nhà trọ theo quyền của người đăng nhập.
        $nhaTrosQuery = NhaTro::query()->with('phongTros');

        if (! $isAdmin) {
            $nhaTrosQuery->where('user_id', $user->id);
        }

        $tongNhaTro = (clone $nhaTrosQuery)->count();
        $nhaTros = $nhaTrosQuery->latest()->take(2)->get();

        // Lấy phòng thuộc các nhà trọ được phép quản lý.
        $phongTrosQuery = PhongTro::query()
            ->whereHas('nhaTro', function ($query) use ($isAdmin, $user) {
                if (! $isAdmin) {
                    $query->where('user_id', $user->id);
                }
            });

        $tongPhong = (clone $phongTrosQuery)->count();

        $phongConTrong = (clone $phongTrosQuery)
            ->where('status', 'con_phong')
            ->count();

        $phongDaThue = (clone $phongTrosQuery)
            ->where('status', 'da_thue')
            ->count();

        $phongNgungKinhDoanh = (clone $phongTrosQuery)
            ->where('status', 'ngung_kinh_doanh')
            ->count();

        $phongTros = (clone $phongTrosQuery)
            ->with('nhaTro')
            ->orderByDesc('updated_at')
            ->take(5)
            ->get();

        $yeuCauQuery = YeuCauLienHe::query();

        if (! $isAdmin) {
            $yeuCauQuery->whereHas('phongTro.nhaTro', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            });
        }

        $tongYeuCau = (clone $yeuCauQuery)->count();
        $yeuCauChoXuLy = (clone $yeuCauQuery)
            ->where('status', 'cho_xu_ly')
            ->count();

        $yeuCauLienHes = collect();
        $thongBaoLienHes = collect();

        if (! $isAdmin) {
            $yeuCauLienHes = (clone $yeuCauQuery)
                ->with(['phongTro.nhaTro', 'sinhVien'])
                ->latest()
                ->take(2)
                ->get();

            $thongBaoLienHes = (clone $yeuCauQuery)
                ->with(['phongTro.nhaTro', 'sinhVien'])
                ->latest()
                ->take(5)
                ->get();
        }

        // Chỉ Admin được xem thống kê sinh viên.
        $tongSinhVien = SinhVien::whereHas('rentals', function ($rentalQuery) use ($isAdmin, $user) {
            $rentalQuery
                ->where('status', 'active')
                ->whereHas('phongTro.nhaTro', function ($houseQuery) use ($isAdmin, $user) {
                    if (! $isAdmin) {
                        $houseQuery->where('user_id', $user->id);
                    }
                });
        })->count();

        return view('dashboard-design', compact(
            'isAdmin',
            'nhaTros',
            'phongTros',
            'yeuCauLienHes',
            'thongBaoLienHes',
            'tongNhaTro',
            'tongPhong',
            'phongConTrong',
            'phongDaThue',
            'phongNgungKinhDoanh',
            'tongSinhVien',
            'tongYeuCau',
            'yeuCauChoXuLy'
        ));
    }
}
