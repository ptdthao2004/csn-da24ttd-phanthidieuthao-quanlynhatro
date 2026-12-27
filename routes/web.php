
<?php

// ============================================================
// PHẦN 1: KHAI BÁO CÁC THÀNH PHẦN ĐƯỢC SỬ DỤNG
// ============================================================

// Nạp các Controller để Route gọi đến khi người dùng truy cập website.
use App\Http\Controllers\DashboardController; // Xử lý trang tổng quan.
use App\Http\Controllers\NhaTroController; // Xử lý chức năng nhà trọ.
use App\Http\Controllers\PhongTroController; // Xử lý chức năng phòng trọ.
use App\Http\Controllers\ProfileController; // Xử lý hồ sơ cá nhân và tài khoản.
use App\Http\Controllers\SinhVienController; // Xử lý chức năng sinh viên.
use App\Http\Controllers\YeuCauLienHeController; // Xử lý yêu cầu liên hệ.

// Nạp Model PhongTro để truy vấn dữ liệu phòng trọ trong cơ sở dữ liệu.
use App\Models\PhongTro;

// Nạp thành phần Route của Laravel để khai báo các đường dẫn website.
use Illuminate\Support\Facades\Route;


// ============================================================
// PHẦN 2: TRANG CHỦ WEBSITE
// ============================================================

// Route::get(): Khai báo đường dẫn sử dụng phương thức GET.
// '/' là đường dẫn trang chủ.
// function() là hàm ẩn danh, chứa các lệnh xử lý trực tiếp tại Route.
Route::get('/', function () {

    // Truy vấn danh sách phòng trọ và tải kèm thông tin nhà trọ, hình ảnh.
    $phongTros = PhongTro::with(['nhaTro', 'hinhAnhs'])

        // Chỉ lấy những phòng đang còn trống.
        ->where('status', 'con_phong')

        // Chỉ lấy phòng thuộc nhà trọ có chủ trọ đang hoạt động.
        ->whereHas('nhaTro.chuTro', function ($query) {
            $query->where('status', 'active');
        })

        // Sắp xếp dữ liệu theo thời gian tạo mới nhất.
        ->latest()

        // Thực hiện truy vấn và lấy kết quả.
        ->get();

    // Trả về giao diện welcome và truyền danh sách phòng trọ sang giao diện.
    return view('welcome', compact('phongTros'));

    // Đặt tên cho Route này là home để thuận tiện gọi lại trong code.
})->name('home');


// ============================================================
// PHẦN 3: TRANG TỔNG QUAN DÀNH CHO NGƯỜI ĐÃ ĐĂNG NHẬP
// ============================================================

// Người dùng truy cập /dashboard bằng phương thức GET.
// DashboardController@ xử lý thông qua phương thức index.
Route::get('/dashboard', [DashboardController::class, 'index'])

    // auth: yêu cầu người dùng đã đăng nhập.
    // verified: yêu cầu tài khoản đã xác thực email.
    // manager: kiểm tra quyền thuộc nhóm được phép quản lý.
    ->middleware(['auth', 'verified', 'manager'])

    // Đặt tên Route là dashboard.
    ->name('dashboard');


// ============================================================
// PHẦN 4: QUẢN LÝ HỒ SƠ CÁ NHÂN
// ============================================================

// Nhóm Route yêu cầu đăng nhập và có quyền manager.
Route::middleware(['auth', 'manager'])->group(function () {

    // GET: Mở trang chỉnh sửa hồ sơ cá nhân.
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    // PATCH: Gửi yêu cầu cập nhật thông tin hồ sơ cá nhân.
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

});


// ============================================================
// PHẦN 5: QUẢN TRỊ VIÊN KHÓA, MỞ KHÓA VÀ ĐẶT LẠI MẬT KHẨU CHỦ TRỌ
// ============================================================

// Chỉ người dùng đã đăng nhập và có quyền admin mới được thực hiện.
Route::middleware(['auth', 'admin'])->group(function () {

    // PATCH: Thay đổi trạng thái tài khoản Chủ trọ.
    Route::patch('/profile/landlords/{user}/status', [ProfileController::class, 'toggleLandlordStatus'])

        // Chỉ chấp nhận user là một số nguyên.
        ->whereNumber('user')

        // Tên Route dùng để gọi chức năng khóa hoặc mở khóa tài khoản.
        ->name('profile.landlords.toggle-status');

    // POST: Gửi yêu cầu đặt lại mật khẩu tài khoản Chủ trọ.
    Route::post('/profile/landlords/{user}/reset-password', [ProfileController::class, 'resetLandlordPassword'])

        // Chỉ chấp nhận user là một số nguyên.
        ->whereNumber('user')

        // Tên Route dùng để gọi chức năng đặt lại mật khẩu.
        ->name('profile.landlords.reset-password');
});


// ============================================================
// PHẦN 6: XEM DANH SÁCH VÀ CHI TIẾT NHÀ TRỌ
// ============================================================

// Quản trị viên và Chủ trọ đã đăng nhập được phép truy cập.
Route::middleware(['auth', 'manager'])->group(function () {

    // GET: Hiển thị danh sách nhà trọ.
    Route::get('/nha-tro', [NhaTroController::class, 'index'])
        ->name('nha-tro.index');

    // GET: Hiển thị thông tin chi tiết một nhà trọ.
    // {nhaTro} là tham số nhận mã nhà trọ trên đường dẫn.
    Route::get('/nha-tro/{nhaTro}', [NhaTroController::class, 'show'])

        // Mã nhà trọ phải là số nguyên.
        ->whereNumber('nhaTro')

        // Tên Route xem chi tiết nhà trọ.
        ->name('nha-tro.show');
});


// ============================================================
// PHẦN 7: CÁC THAO TÁC QUẢN LÝ NHÀ TRỌ - CHỈ CHỦ TRỌ
// ============================================================

// Yêu cầu người dùng đã đăng nhập và có vai trò Chủ trọ.
Route::middleware(['auth', 'landlord'])->group(function () {

    // GET: Mở biểu mẫu tạo nhà trọ mới.
    Route::get('/nha-tro/create', [NhaTroController::class, 'create'])
        ->name('nha-tro.create');

    // POST: Gửi dữ liệu để lưu nhà trọ mới.
    Route::post('/nha-tro', [NhaTroController::class, 'store'])
        ->name('nha-tro.store');

    // GET: Mở biểu mẫu chỉnh sửa thông tin nhà trọ.
    Route::get('/nha-tro/{nhaTro}/edit', [NhaTroController::class, 'edit'])
        ->whereNumber('nhaTro')
        ->name('nha-tro.edit');

    // PUT: Gửi dữ liệu cập nhật toàn bộ thông tin nhà trọ.
    Route::put('/nha-tro/{nhaTro}', [NhaTroController::class, 'update'])
        ->whereNumber('nhaTro')
        ->name('nha-tro.update');

    // PATCH: Gửi yêu cầu cập nhật một phần thông tin nhà trọ.
    Route::patch('/nha-tro/{nhaTro}', [NhaTroController::class, 'update'])
        ->whereNumber('nhaTro')
        ->name('nha-tro.update.patch');

    // DELETE: Gửi yêu cầu xóa nhà trọ.
    Route::delete('/nha-tro/{nhaTro}', [NhaTroController::class, 'destroy'])
        ->whereNumber('nhaTro')
        ->name('nha-tro.destroy');
});


// ============================================================
// PHẦN 8: XEM DANH SÁCH VÀ CHI TIẾT PHÒNG TRỌ CÔNG KHAI
// ============================================================

// GET: Hiển thị danh sách phòng trọ.
// Không yêu cầu đăng nhập.
Route::get('/phong-tro', [PhongTroController::class, 'index'])
    ->name('phong-tro.index');

// GET: Hiển thị chi tiết một phòng trọ.
// Không yêu cầu đăng nhập.
Route::get('/phong-tro/{phongTro}', [PhongTroController::class, 'show'])
    ->whereNumber('phongTro')
    ->name('phong-tro.show');

// POST: Gửi yêu cầu liên hệ hoặc đặt phòng.
// Không yêu cầu đăng nhập theo khai báo Route này.
Route::post('/phong-tro/{phongTro}/yeu-cau', [YeuCauLienHeController::class, 'store'])
    ->whereNumber('phongTro')
    ->name('phong-tro.yeu-cau.store');


// ============================================================
// PHẦN 9: CÁC THAO TÁC QUẢN LÝ PHÒNG TRỌ - CHỈ CHỦ TRỌ
// ============================================================

// Yêu cầu đăng nhập và có vai trò Chủ trọ.
Route::middleware(['auth', 'landlord'])->group(function () {

    // GET: Xem giao diện quản lý một phòng trọ.
    Route::get('/phong-tro/{phongTro}/quan-ly', [PhongTroController::class, 'showManagement'])
        ->whereNumber('phongTro')
        ->name('phong-tro.show-management');

    // GET: Mở biểu mẫu tạo phòng trọ mới.
    Route::get('/phong-tro/tao-moi', [PhongTroController::class, 'create'])
        ->name('phong-tro.create');

    // POST: Gửi dữ liệu để lưu phòng trọ mới.
    Route::post('/phong-tro', [PhongTroController::class, 'store'])
        ->name('phong-tro.store');

    // GET: Mở biểu mẫu chỉnh sửa phòng trọ.
    Route::get('/phong-tro/{phongTro}/sua', [PhongTroController::class, 'edit'])
        ->whereNumber('phongTro')
        ->name('phong-tro.edit');

    // DELETE: Gửi yêu cầu xóa phòng trọ.
    Route::delete('/phong-tro/{phongTro}', [PhongTroController::class, 'destroy'])
        ->whereNumber('phongTro')
        ->name('phong-tro.destroy');
});


// ============================================================
// PHẦN 10: CẬP NHẬT THÔNG TIN PHÒNG TRỌ
// ============================================================

// Chỉ Chủ trọ đã đăng nhập được phép thực hiện.
Route::middleware(['auth', 'landlord'])->group(function () {

    // PUT: Gửi dữ liệu cập nhật thông tin phòng trọ.
    Route::put('/phong-tro/{phongTro}', [PhongTroController::class, 'update'])
        ->whereNumber('phongTro')
        ->name('phong-tro.update');
});


// ============================================================
// PHẦN 11: QUẢN LÝ SINH VIÊN VÀ LỊCH SỬ THUÊ
// ============================================================

// Nhóm Route yêu cầu đăng nhập và vai trò landlord.
// Lưu ý: Phần khai báo thực tế hiện tại chỉ cho phép landlord.
Route::middleware(['auth', 'landlord'])->group(function () {

    // GET: Hiển thị danh sách sinh viên.
    Route::get('/sinh-vien', [SinhVienController::class, 'index'])
        ->name('sinh-vien.index');

    // GET: Hiển thị lịch sử thuê phòng của sinh viên.
    Route::get('/sinh-vien/lich-su-thue', [SinhVienController::class, 'rentalHistory'])
        ->name('sinh-vien.rentals.history');

    // PATCH: Gửi yêu cầu kết thúc lượt thuê và trả phòng.
    Route::patch('/sinh-vien/luot-thue/{rental}/tra-phong', [SinhVienController::class, 'endRental'])
        ->whereNumber('rental')
        ->name('sinh-vien.rentals.end');
});


// ============================================================
// PHẦN 12: XÁC THỰC TÀI KHOẢN
// ============================================================

// Các Route đăng nhập, đăng ký và chức năng xác thực
// được khai báo trong file routes/auth.php.


// ============================================================
// PHẦN 13: QUẢN LÝ YÊU CẦU LIÊN HỆ
// ============================================================

// Chỉ Chủ trọ đã đăng nhập được xem và cập nhật yêu cầu liên hệ.
Route::middleware(['auth', 'landlord'])->group(function () {

    // GET: Hiển thị danh sách yêu cầu liên hệ.
    Route::get('/yeu-cau-lien-he', [YeuCauLienHeController::class, 'index'])
        ->name('yeu-cau-lien-he.index');

    // PUT: Cập nhật thông tin hoặc trạng thái yêu cầu liên hệ.
    Route::put('/yeu-cau-lien-he/{yeuCauLienHe}', [YeuCauLienHeController::class, 'update'])
        ->whereNumber('yeuCauLienHe')
        ->name('yeu-cau-lien-he.update');
});


// ============================================================
// PHẦN 14: XÁC NHẬN THUÊ PHÒNG
// ============================================================

// Chỉ Chủ trọ đã đăng nhập được xác nhận yêu cầu thuê phòng.
Route::middleware(['auth', 'landlord'])->group(function () {

    // POST: Gửi yêu cầu xác nhận thuê phòng.
    Route::post('/yeu-cau-lien-he/{yeuCauLienHe}/xac-nhan-thue', [YeuCauLienHeController::class, 'confirmRental'])
        ->whereNumber('yeuCauLienHe')
        ->name('yeu-cau-lien-he.confirm-rental');
});


// ============================================================
// PHẦN 15: XÁC NHẬN ĐÃ THANH TOÁN TIỀN CỌC
// ============================================================

// Chỉ Chủ trọ đã đăng nhập được xác nhận sinh viên đã thanh toán tiền cọc.
Route::middleware(['auth', 'landlord'])->group(function () {

    // POST: Gửi yêu cầu xác nhận thanh toán tiền cọc.
    Route::post('/yeu-cau-lien-he/{yeuCauLienHe}/xac-nhan-thanh-toan-coc', [YeuCauLienHeController::class, 'markDepositPaid'])
        ->whereNumber('yeuCauLienHe')
        ->name('yeu-cau-lien-he.mark-deposit-paid');
});


// ============================================================
// PHẦN 16: NẠP CÁC ROUTE XÁC THỰC TÀI KHOẢN
// ============================================================

// Nạp file routes/auth.php để sử dụng các Route đăng nhập,
// đăng ký, đăng xuất, quên mật khẩu và xác thực tài khoản.
require __DIR__.'/auth.php';
