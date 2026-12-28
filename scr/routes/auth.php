
<?php

// ============================================================
// PHẦN 1: KHAI BÁO CÁC CONTROLLER XÁC THỰC TÀI KHOẢN
// ============================================================

// Xử lý đăng nhập, duy trì phiên đăng nhập và đăng xuất.
use App\Http\Controllers\Auth\AuthenticatedSessionController;

// Xử lý yêu cầu xác nhận lại mật khẩu hiện tại.
use App\Http\Controllers\Auth\ConfirmablePasswordController;

// Xử lý gửi lại thông báo xác thực email.
use App\Http\Controllers\Auth\EmailVerificationNotificationController;

// Hiển thị thông báo yêu cầu người dùng xác thực email.
use App\Http\Controllers\Auth\EmailVerificationPromptController;

// Xử lý đặt mật khẩu mới khi người dùng quên mật khẩu.
use App\Http\Controllers\Auth\NewPasswordController;

// Xử lý cập nhật mật khẩu tài khoản.
use App\Http\Controllers\Auth\PasswordController;

// Xử lý gửi liên kết đặt lại mật khẩu qua email.
use App\Http\Controllers\Auth\PasswordResetLinkController;

// Xử lý đăng ký tài khoản mới.
use App\Http\Controllers\Auth\RegisteredUserController;

// Xử lý xác nhận email của người dùng.
use App\Http\Controllers\Auth\VerifyEmailController;

// Nạp thành phần Route của Laravel để khai báo các đường dẫn.
use Illuminate\Support\Facades\Route;


// ============================================================
// PHẦN 2: CÁC ROUTE DÀNH CHO NGƯỜI CHƯA ĐĂNG NHẬP
// ============================================================

// guest: Chỉ cho phép người chưa đăng nhập truy cập các Route bên trong.
Route::middleware('guest')->group(function () {

    // GET: Hiển thị biểu mẫu đăng ký tài khoản.
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    // POST: Tiếp nhận thông tin và thực hiện đăng ký tài khoản mới.
    Route::post('register', [RegisteredUserController::class, 'store']);

    // GET: Hiển thị giao diện đăng nhập.
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    // POST: Tiếp nhận thông tin và thực hiện đăng nhập.
    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    // GET: Hiển thị biểu mẫu yêu cầu đặt lại mật khẩu.
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    // POST: Tiếp nhận email và gửi liên kết đặt lại mật khẩu.
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    // GET: Hiển thị biểu mẫu đặt lại mật khẩu.
    // {token} là mã xác nhận được gửi trong liên kết đặt lại mật khẩu.
    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    // POST: Tiếp nhận mật khẩu mới và thực hiện đặt lại mật khẩu.
    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});


// ============================================================
// PHẦN 3: CÁC ROUTE DÀNH CHO NGƯỜI ĐÃ ĐĂNG NHẬP
// ============================================================

// auth: Yêu cầu người dùng phải đăng nhập mới được truy cập.
Route::middleware('auth')->group(function () {

    // GET: Hiển thị thông báo yêu cầu xác thực email.
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    // GET: Xác nhận email thông qua đường dẫn chứa ID và mã hash.
    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)

        // signed: Kiểm tra đường dẫn có chữ ký hợp lệ.
        // throttle:6,1: Giới hạn số lần truy cập để hạn chế gửi yêu cầu quá nhiều.
        // 6,1 nghĩa là tối đa 6 lần trong 1 phút.
        ->middleware(['signed', 'throttle:6,1'])

        ->name('verification.verify');

    // POST: Gửi lại email xác thực tài khoản.
    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])

        // Giới hạn số lần gửi yêu cầu để tránh lạm dụng.
        ->middleware('throttle:6,1')

        ->name('verification.send');

    // GET: Hiển thị biểu mẫu yêu cầu xác nhận lại mật khẩu hiện tại.
    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    // POST: Kiểm tra mật khẩu người dùng nhập để xác nhận danh tính.
    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    // PUT: Cập nhật mật khẩu tài khoản đã đăng nhập.
    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    // POST: Thực hiện đăng xuất tài khoản.
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
