<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    protected $signature = 'app:create-admin';

    protected $description = 'Tạo tài khoản quản trị website';

    public function handle(): int
    {
        $name = $this->ask('Nhập tên quản trị viên');
        $email = $this->ask('Nhập email quản trị viên');
        $phone = $this->ask('Nhập số điện thoại (có thể bỏ trống)');
        $password = $this->secret('Nhập mật khẩu');
        $passwordConfirmation = $this->secret('Nhập lại mật khẩu');

        if (! $name || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Tên hoặc email không hợp lệ.');
            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->error('Email này đã được sử dụng.');
            return self::FAILURE;
        }

        if ($phone && User::where('phone', $phone)->exists()) {
            $this->error('Số điện thoại này đã được sử dụng.');
            return self::FAILURE;
        }

        if (strlen($password) < 8 || $password !== $passwordConfirmation) {
            $this->error('Mật khẩu phải có ít nhất 8 ký tự và hai lần nhập phải trùng nhau.');
            return self::FAILURE;
        }

        $admin = new User();
        $admin->name = $name;
        $admin->email = $email;
        $admin->phone = $phone ?: null;
        $admin->password = Hash::make($password);
        $admin->role = 'admin';
        $admin->save();

        $this->info('Đã tạo tài khoản quản trị thành công.');

        return self::SUCCESS;
    }
}
