<?php

namespace App\Providers;

use App\Models\YeuCauLienHe;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layouts.admin', function ($view) {
            $user = auth()->user();

            if (! $user || ! in_array($user->role, ['admin', 'landlord'], true)) {
                $view->with([
                    'yeuCauChoXuLy' => 0,
                    'thongBaoLienHes' => collect(),
                ]);

                return;
            }

            $yeuCauQuery = YeuCauLienHe::query();

            if ($user->role === 'landlord') {
                $yeuCauQuery->whereHas('phongTro.nhaTro', function ($query) use ($user) {
                    $query->where('user_id', $user->id);
                });
            }

            $yeuCauChoXuLy = (clone $yeuCauQuery)
                ->where('status', 'cho_xu_ly')
                ->count();

            $thongBaoLienHes = $user->role === 'landlord'
                ? (clone $yeuCauQuery)
                    ->with(['phongTro.nhaTro', 'sinhVien'])
                    ->latest()
                    ->take(5)
                    ->get()
                : collect();

            $view->with(compact(
                'yeuCauChoXuLy',
                'thongBaoLienHes'
            ));
        });
    }
}
