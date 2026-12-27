# WEBSITE NHÀ TRỌ TVU

**Hệ thống tìm kiếm và quản lý nhà trọ sinh viên**

## Mục lục

- [1. Giới thiệu](#1-giới-thiệu)
- [2. Mục tiêu xây dựng](#2-mục-tiêu-xây-dựng)
- [3. Đối tượng sử dụng và chức năng](#3-đối-tượng-sử-dụng-và-chức-năng)
- [4. Công nghệ sử dụng](#4-công-nghệ-sử-dụng)
- [5. Cơ sở dữ liệu](#5-cơ-sở-dữ-liệu)
- [6. Yêu cầu môi trường](#6-yêu-cầu-môi-trường)
- [7. Hướng dẫn cài đặt và chạy dự án](#7-hướng-dẫn-cài-đặt-và-chạy-dự-án)
- [8. Kiểm thử hệ thống](#8-kiểm-thử-hệ-thống)
- [9. Định hướng phát triển](#9-định-hướng-phát-triển)
- [10. Cấu trúc thư mục chính](#10-cấu-trúc-thư-mục-chính)
- [11. Thông tin đề tài](#11-thông-tin-đề-tài)

## 1. Giới thiệu

Website Nhà Trọ TVU là hệ thống được xây dựng nhằm hỗ trợ sinh viên tìm kiếm thông tin nhà trọ và hỗ trợ chủ trọ quản lý hoạt động cho thuê phòng. Hệ thống cung cấp các chức năng tìm kiếm, xem thông tin chi tiết phòng trọ, gửi yêu cầu liên hệ, đặt phòng và quản lý thông tin nhà trọ.

Bên cạnh đó, hệ thống cung cấp khu vực quản trị để theo dõi thông tin chung và hỗ trợ quản lý tài khoản chủ trọ theo phạm vi quyền hạn được phân công.

## 2. Mục tiêu xây dựng

- Xây dựng website hỗ trợ sinh viên tìm kiếm và tiếp cận thông tin phòng trọ.
- Hỗ trợ sinh viên gửi yêu cầu liên hệ và thực hiện đặt phòng trực tiếp trên hệ thống.
- Hỗ trợ chủ trọ quản lý thông tin nhà trọ, phòng trọ, sinh viên và hoạt động thuê phòng.
- Hỗ trợ quản trị viên giám sát thông tin chung và quản lý tài khoản chủ trọ.
- Tổ chức và lưu trữ dữ liệu tập trung, góp phần nâng cao hiệu quả quản lý nhà trọ.

## 3. Đối tượng sử dụng và chức năng

### 3.1. Sinh viên và người tìm phòng

- Xem danh sách nhà trọ và phòng trọ được đăng tải trên hệ thống.
- Tìm kiếm và lọc phòng trọ theo các tiêu chí hỗ trợ.
- Xem thông tin chi tiết nhà trọ và phòng trọ.
- Gửi yêu cầu liên hệ đến chủ trọ.
- Thực hiện đặt phòng trực tiếp trên website.

Các chức năng tìm kiếm, xem thông tin, liên hệ và đặt phòng được cung cấp mà không yêu cầu người dùng đăng nhập.

### 3.2. Chủ trọ

- Quản lý thông tin cá nhân và hồ sơ tài khoản.
- Quản lý thông tin nhà trọ thuộc quyền sở hữu.
- Quản lý thông tin phòng trọ và hình ảnh phòng.
- Theo dõi và quản lý các yêu cầu liên hệ.
- Quản lý thông tin sinh viên thuê phòng.
- Theo dõi nghiệp vụ thuê và trả phòng.
- Theo dõi thông tin và các thông báo mới nhất trên hệ thống.

Hệ thống giới hạn mỗi tài khoản chủ trọ quản lý tối đa hai nhà trọ.

### 3.3. Quản trị viên

- Theo dõi danh sách nhà trọ và phòng trọ trên toàn hệ thống.
- Xem nhanh hai nhà trọ được đăng tải gần đây nhất.
- Theo dõi số lượng yêu cầu liên hệ dưới dạng thống kê tổng hợp.
- Hỗ trợ đặt lại mật khẩu tài khoản chủ trọ.
- Thực hiện khóa và mở khóa tài khoản chủ trọ khi cần thiết.

Quản trị viên thực hiện chức năng giám sát và hỗ trợ tài khoản, không trực tiếp quản lý nội dung nhà trọ, phòng trọ, thông tin sinh viên hoặc xử lý chi tiết yêu cầu liên hệ.

## 4. Công nghệ sử dụng

| Thành phần | Công nghệ |
|---|---|
| Ngôn ngữ lập trình phía máy chủ | PHP |
| Framework | Laravel 13 |
| Hệ quản trị cơ sở dữ liệu | MySQL 9.5.0 |
| Ngôn ngữ phía giao diện | HTML, CSS, JavaScript |
| Công nghệ giao diện | Blade, Tailwind CSS |
| Công cụ quản lý thư viện giao diện | Node.js, npm, Vite |
| Môi trường phát triển | XAMPP |
| Công cụ quản lý cơ sở dữ liệu | phpMyAdmin |
| Trình soạn thảo mã nguồn | Visual Studio Code |

## 5. Cơ sở dữ liệu

Hệ thống sử dụng MySQL 9.5.0 để quản lý và lưu trữ dữ liệu. Cơ sở dữ liệu chính có tên `quan_ly_nha_tro`, bao gồm 16 bảng, trong đó có các bảng phục vụ nghiệp vụ chính:

| Bảng | Chức năng |
|---|---|
| `users` | Lưu trữ thông tin tài khoản người dùng. |
| `houses` | Lưu trữ thông tin nhà trọ. |
| `house_images` | Lưu trữ hình ảnh nhà trọ. |
| `rooms` | Lưu trữ thông tin phòng trọ. |
| `room_images` | Lưu trữ hình ảnh phòng trọ. |
| `students` | Lưu trữ thông tin sinh viên thuê phòng. |
| `contacts` | Lưu trữ yêu cầu liên hệ. |
| `rentals` | Lưu trữ thông tin thuê và trả phòng. |

Các bảng còn lại phục vụ những chức năng hỗ trợ và hoạt động của Laravel.

## 6. Yêu cầu môi trường

Để cài đặt và chạy dự án, môi trường phát triển cần đáp ứng các yêu cầu sau:

- macOS, Windows hoặc hệ điều hành tương thích.
- PHP tương thích với phiên bản Laravel của dự án.
- Composer.
- MySQL.
- Node.js và npm.
- XAMPP hoặc môi trường máy chủ PHP tương đương.
- Visual Studio Code hoặc trình soạn thảo mã nguồn tương đương.

## 7. Hướng dẫn cài đặt và chạy dự án

### Bước 1. Tải mã nguồn

Mở Terminal và thực hiện:

```bash
git clone https://github.com/ptdthao2004/csn-da24ttd-phanthidieuthao-quanlynhatro.git
cd csn-da24ttd-phanthidieuthao-quanlynhatro
```

### Bước 2. Cài đặt các thư viện PHP

```bash
composer install
```

### Bước 3. Cài đặt các thư viện giao diện

```bash
npm install
```

### Bước 4. Tạo tệp cấu hình môi trường

Sao chép tệp `.env.example` thành `.env`, sau đó cập nhật thông tin kết nối cơ sở dữ liệu phù hợp với môi trường cài đặt.

Ví dụ cấu hình MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=quan_ly_nha_tro
DB_USERNAME=root
DB_PASSWORD=
```

### Bước 5. Tạo khóa ứng dụng

```bash
php artisan key:generate
```

### Bước 6. Chuẩn bị cơ sở dữ liệu

Tạo cơ sở dữ liệu `quan_ly_nha_tro` trong MySQL.

Có thể sử dụng một trong hai phương án:

- Nhập tệp sao lưu cơ sở dữ liệu `.sql` của dự án thông qua phpMyAdmin.
- Khởi tạo cấu trúc cơ sở dữ liệu bằng hệ thống migration của Laravel nếu triển khai trên cơ sở dữ liệu mới và không sử dụng dữ liệu sao lưu.

Không thực hiện đồng thời hai phương án trên nếu việc nhập dữ liệu sao lưu đã tạo sẵn các bảng tương ứng.

### Bước 7. Liên kết thư mục lưu trữ

```bash
php artisan storage:link
```

### Bước 8. Biên dịch tài nguyên giao diện

```bash
npm run build
```

### Bước 9. Khởi chạy website

```bash
php artisan serve
```

Truy cập địa chỉ sau trên trình duyệt:

`http://127.0.0.1:8000`

## 8. Kiểm thử hệ thống

Hệ thống được kiểm thử tự động bằng công cụ kiểm thử của Laravel.

Kết quả kiểm thử ghi nhận:

- Tổng số trường hợp kiểm thử thành công: **63**.
- Tổng số lượt xác nhận (Assertions): **223**.
- Số trường hợp kiểm thử thất bại: **0**.

Kết quả cho thấy các trường hợp kiểm thử được thực hiện đều đạt yêu cầu xác nhận đã thiết lập.

Có thể chạy kiểm thử bằng lệnh:

```bash
php artisan test
```

## 9. Định hướng phát triển

Trong các giai đoạn tiếp theo, hệ thống có thể được mở rộng theo những định hướng sau:

- Triển khai website trên môi trường Internet để người dùng có thể truy cập rộng rãi.
- Tích hợp chức năng thanh toán trực tuyến nhằm hỗ trợ quá trình đặt và thuê phòng.
- Mở rộng hệ thống thông báo qua email để nâng cao khả năng trao đổi thông tin.
- Tự động hóa quy trình sao lưu dữ liệu định kỳ nhằm tăng cường an toàn dữ liệu.

## 10. Cấu trúc thư mục chính

```text
quan-ly-nha-tro/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   └── Models/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
│   ├── web.php
│   └── console.php
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
├── package.json
└── README.md
```

## 11. Thông tin đề tài

- **Tên đề tài:** Thiết kế Website quản lý nhà trọ sinh viên.
- **Sinh viên thực hiện:** Phan Thị Diệu Thảo.
- **Lớp:** DA24TTD.
- **Giảng viên hướng dẫn:** Nguyễn Hoàng Duy Thiện.
- **Đơn vị:** Trường Kỹ thuật và Công nghệ – Trường Đại học Trà Vinh.
- **Năm thực hiện:** 2026.

---

**Lưu ý bảo mật:**

- Tệp `.env` chứa thông tin cấu hình và thông tin kết nối cơ sở dữ liệu, không đưa tệp này lên GitHub.
- Không đưa các thư mục `vendor` và `node_modules` lên repository vì có thể cài đặt lại thông qua Composer và npm.
- Không công khai mật khẩu hoặc thông tin đăng nhập cá nhân trong README.
