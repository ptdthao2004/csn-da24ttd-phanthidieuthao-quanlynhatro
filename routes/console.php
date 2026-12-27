
<?php

// Nạp lớp Inspiring của Laravel, dùng để lấy câu nói truyền cảm hứng.
use Illuminate\Foundation\Inspiring;

// Nạp thành phần Artisan để khai báo các lệnh tùy chỉnh trong Laravel.
use Illuminate\Support\Facades\Artisan;

// Khai báo một lệnh Artisan có tên là 'inspire'.
// Khi chạy lệnh này, Laravel sẽ thực hiện nội dung bên trong function.
Artisan::command('inspire', function () {

    // Lấy một câu nói truyền cảm hứng từ Inspiring::quote()
    // và hiển thị câu nói đó trên Terminal.
    $this->comment(Inspiring::quote());

// Mô tả mục đích của lệnh inspire là hiển thị một câu nói truyền cảm hứng.
})->purpose('Display an inspiring quote');
