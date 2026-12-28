<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ManagerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! in_array($user->role, ['admin', 'landlord'], true)) {
            abort(403, 'Bạn không có quyền thực hiện chức năng quản lý.');
        }

        if ($user->role === 'landlord' && $user->status !== 'active') {
            auth()->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'login' => 'Tài khoản Chủ trọ của bạn đã bị khóa. Vui lòng liên hệ Quản trị viên.',
            ]);
        }

        if (
            $user->role === 'landlord'
            && $user->must_change_password
            && ! $request->routeIs('profile.edit', 'profile.update')
        ) {
            return redirect()->route('profile.edit')->with(
                'password-change-required',
                'Bạn cần đổi mật khẩu trước khi tiếp tục sử dụng hệ thống.'
            );
        }

        return $next($request);
    }
}
