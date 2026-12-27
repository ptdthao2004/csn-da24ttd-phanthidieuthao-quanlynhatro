<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();

        return view('profile.edit', [
            'user' => $user,
            'landlords' => $user->role === 'admin'
                ? User::where('role', 'landlord')->orderBy('id')->get()
                : collect(),
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    public function toggleLandlordStatus(Request $request, User $user): RedirectResponse
    {
        if ($user->role !== 'landlord') {
            abort(403, 'Chỉ được phép thay đổi trạng thái tài khoản Chủ trọ.');
        }

        $request->validate([
            'status' => ['required', 'in:active,locked'],
        ]);

        $user->status = $request->input('status');
        $user->save();

        $message = $user->status === 'locked'
            ? 'Đã khóa tài khoản Chủ trọ.'
            : 'Đã mở khóa tài khoản Chủ trọ.';

        return Redirect::route('profile.edit')->with('status', $message);
    }

    public function resetLandlordPassword(User $user): RedirectResponse
    {
        if ($user->role !== 'landlord') {
            abort(403, 'Chỉ được phép đặt lại mật khẩu tài khoản Chủ trọ.');
        }

        $temporaryPassword = Str::password(16);

        $user->password = $temporaryPassword;
        $user->must_change_password = true;
        $user->save();

        return Redirect::route('profile.edit')->with('temporary_password', [
            'name' => $user->name,
            'password' => $temporaryPassword,
        ]);
    }
}
