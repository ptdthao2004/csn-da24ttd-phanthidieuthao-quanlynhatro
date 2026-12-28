# HƯỚNG DẪN CÀI ĐẶT NHÀ TRỌ TVU

## 1. Giới thiệu

Tài liệu hướng dẫn cài đặt và chạy website quản lý nhà trọ sinh viên Nhà Trọ TVU từ mã nguồn trong thư mục `scr/`.

## 2. Yêu cầu môi trường

- PHP >= 8.3.
- Composer.
- MySQL Server.
- Node.js và npm.
- Trình duyệt web.

Dự án sử dụng Laravel Framework 13.x.

## 3. Tải mã nguồn

```bash
git clone https://github.com/ptdthao2004/csn-da24ttd-phanthidieuthao-quanlynhatro.git
cd csn-da24ttd-phanthidieuthao-quanlynhatro/scr
```

## 4. Cài đặt thư viện PHP

```bash
composer install
```

## 5. Cấu hình môi trường

```bash
cp .env.example .env
```

Mở `.env` và cấu hình kết nối MySQL:

```env
APP_NAME="Nha Tro TVU"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=quan_ly_nha_tro
DB_USERNAME=root
DB_PASSWORD=
```

Thay đổi thông tin tài khoản MySQL theo máy cài đặt.

Tạo khóa ứng dụng:

```bash
php artisan key:generate
```

## 6. Tạo cơ sở dữ liệu

Khởi động MySQL Server và tạo database:

```sql
CREATE DATABASE quan_ly_nha_tro
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

## 7. Khởi tạo cấu trúc cơ sở dữ liệu

```bash
php artisan migrate
```

Chỉ chạy trên database mới dành riêng cho bản cài đặt.

## 8. Tạo tài khoản Quản trị viên

```bash
php artisan app:create-admin
```

Nhập tên, email, số điện thoại (có thể bỏ trống) và mật khẩu theo hướng dẫn trên màn hình.

Mật khẩu phải có ít nhất 8 ký tự. Hệ thống tự động gán vai trò Quản trị viên.

## 9. Cài đặt thư viện giao diện

```bash
npm install
npm run build
```

## 10. Cấu hình lưu trữ hình ảnh

```bash
php artisan storage:link
```

## 11. Khởi chạy website

```bash
php artisan serve
```

Truy cập: http://127.0.0.1:8000

## 12. Kiểm thử

```bash
php artisan test
```

Bộ kiểm thử sử dụng SQLite trong bộ nhớ (`:memory:`), độc lập với database MySQL dùng cho website.

## 13. Dữ liệu thử nghiệm

Dự án hiện có migrations và một DatabaseSeeder tạo tài khoản Test User. Seeder chưa tạo dữ liệu nghiệp vụ nhà trọ, phòng, sinh viên và yêu cầu liên hệ.

Cần chuẩn bị dữ liệu thử nghiệm phù hợp để trải nghiệm đầy đủ các chức năng nghiệp vụ. Không sử dụng dữ liệu cá nhân thật khi chia sẻ repository công khai.

## 14. Lưu ý bảo mật

- Không đưa file `.env` lên GitHub.
- Không công khai mật khẩu database hoặc mật khẩu tài khoản.
- Không đưa dữ liệu cá nhân của sinh viên, chủ trọ lên repository.
- Sử dụng database riêng khi cài đặt và thử nghiệm.
- Không chạy migrations trên database đang vận hành nếu chưa kiểm tra và sao lưu.

---

**Đề tài:** Thiết kế Website quản lý nhà trọ sinh viên

**Sinh viên thực hiện:** Phan Thị Diệu Thảo

**Lớp:** DA24TTD

**Giảng viên hướng dẫn:** Nguyễn Hoàng Duy Thiện

**Đơn vị:** Trường Kỹ thuật và Công nghệ – Trường Đại học Trà Vinh

**Năm:** 2026