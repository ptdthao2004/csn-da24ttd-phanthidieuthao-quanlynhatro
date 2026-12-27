<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chỉnh sửa nhà trọ | Nhà Trọ TVU</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400;
        }
        .form-control {
            width: 100%;
            border: 1px solid #d8deeb;
            border-radius: 10px;
            padding: 12px 14px;
            background: #fff;
            color: #1f2937;
            outline: none;
            transition: .2s;
        }
        #address.form-control,
        #phone.form-control {
            padding-left: 2.75rem;
        }

        .form-control:focus {
            border-color: #873E2D;
            box-shadow: 0 0 0 3px rgba(135,62,45,.1);
        }
        .field-label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #30394d;
        }
        .image-card { transition: .2s; }
        .image-card:has(.remove-image-checkbox:checked) {
            border-color: #ef4444;
            background: #fff7f7;
            opacity: .7;
        }
        @media(max-width:767px) {
            .sidebar { display: none; }
            .main-content { margin-left: 0 !important; }
            .top-header { left: 0 !important; }
        }
    </style>
</head>

<body class="min-h-screen bg-[#F7F3EC] text-[#302B28]">

    <!-- Thanh điều hướng bên trái -->
    <aside class="sidebar fixed inset-y-0 left-0 z-50 flex w-64 flex-col justify-between border-r border-[#E1D5C9] bg-[#F1EAE1]">
        <div>
            <div class="flex h-16 items-center gap-3 bg-[#E8DCCF] px-6">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#A6533C] text-white shadow-sm">
                    <span class="material-symbols-outlined">apartment</span>
                </div>
                <div>
                    <p class="text-sm font-bold tracking-tight text-[#A6533C]">Nhà Trọ Sinh Viên</p>
                    <p class="text-[10px] font-medium uppercase tracking-wider text-slate-500">Hệ thống quản lý</p>
                </div>
            </div>

            <div class="px-6 pb-2 pt-6 text-[10px] font-bold uppercase tracking-widest text-slate-400">
                Quản trị cơ sở
            </div>

            <nav class="space-y-1 px-3">
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-50 hover:text-[#873E2D]">
                    <span class="material-symbols-outlined text-xl">dashboard</span>
                    Tổng quan
                </a>

                <a href="{{ route('nha-tro.index') }}"
                   class="flex items-center gap-3 rounded-xl bg-[#873E2D] px-4 py-3 text-sm font-semibold text-white shadow-sm">
                    <span class="material-symbols-outlined text-xl">holiday_village</span>
                    Quản lý nhà trọ
                </a>

                <a href="{{ route('phong-tro.index') }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-50 hover:text-[#873E2D]">
                    <span class="material-symbols-outlined text-xl">meeting_room</span>
                    Quản lý phòng trọ
                </a>

                <a href="{{ route('sinh-vien.index') }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-50 hover:text-[#873E2D]">
                    <span class="material-symbols-outlined text-xl">school</span>
                    Quản lý sinh viên
                </a>

                <a href="{{ route('yeu-cau-lien-he.index') }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-50 hover:text-[#873E2D]">
                    <span class="material-symbols-outlined text-xl">contact_mail</span>
                    Yêu cầu liên hệ
                </a>
            </nav>
        </div>

    </aside>

    <!-- Nội dung chính -->
    <div class="main-content ml-64 min-h-screen">

        <!-- Thanh tiêu đề -->
        <header class="top-header fixed left-64 right-0 top-0 z-40 flex h-16 items-center justify-between border-b border-[#E1D5C9] bg-white/90 px-5 backdrop-blur-xl sm:px-8">
            <div class="flex items-center gap-2 text-sm text-slate-500">
                <span class="material-symbols-outlined text-lg">home</span>
                <span class="hidden sm:inline">Quản lý nhà trọ</span>
                <span class="material-symbols-outlined text-base">chevron_right</span>
                <span class="font-semibold text-slate-800">Chỉnh sửa nhà trọ</span>
            </div>

            <div class="flex items-center gap-3">
                <div class="hidden text-right sm:block">
                    <p class="text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</p>
                    <p class="text-[11px] text-slate-500">
                        {{ auth()->user()->role === 'admin' ? 'Quản trị viên' : 'Chủ trọ' }}
                    </p>
                </div>

                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-[#A6533C] text-white">
                    <span class="material-symbols-outlined text-xl">person</span>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" aria-label="Đăng xuất"
                            class="flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 transition hover:bg-red-50 hover:text-red-600">
                        <span class="material-symbols-outlined">logout</span>
                    </button>
                </form>
            </div>
        </header>

        <main class="px-4 pb-10 pt-24 sm:px-8">
            <div class="mx-auto max-w-6xl">

                <!-- Tiêu đề trang -->
                <div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <div class="mb-2 flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-[#A6533C]">
                            <span class="material-symbols-outlined text-base">edit_square</span>
                            Cập nhật thông tin cơ sở
                        </div>

                        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                            Chỉnh sửa nhà trọ
                        </h1>

                        <p class="mt-2 text-sm text-slate-500">
                            Cập nhật thông tin, đơn giá dịch vụ và hình ảnh nhà trọ.
                        </p>
                    </div>

                    <a href="{{ route('nha-tro.index') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 shadow-sm transition hover:border-[#E8DCCF] hover:text-[#873E2D]">
                        <span class="material-symbols-outlined text-lg">arrow_back</span>
                        Danh sách nhà trọ
                    </a>
                </div>

                <!-- Thông báo lỗi -->
                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        <div class="mb-2 flex items-center gap-2 font-semibold">
                            <span class="material-symbols-outlined">error</span>
                            Vui lòng kiểm tra lại thông tin
                        </div>
                        <ul class="list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('nha-tro.update', $nhaTro->id) }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Thông tin cơ bản -->
                    <section class="mb-6 overflow-hidden rounded-2xl border border-[#E1D5C9] bg-white shadow-sm">
                        <div class="flex items-center gap-3 border-b border-[#E1D5C9] px-5 py-5 sm:px-7">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#E8DCCF] text-[#873E2D]">
                                <span class="material-symbols-outlined">holiday_village</span>
                            </div>
                            <div>
                                <h2 class="font-bold text-slate-900">Thông tin cơ bản</h2>
                                <p class="mt-1 text-xs text-slate-500">Thông tin nhận diện và liên hệ của nhà trọ</p>
                            </div>
                        </div>

                        <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-7">
                            <div class="sm:col-span-2">
                                <label for="name" class="field-label">
                                    Tên nhà trọ <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="name" name="name"
                                       value="{{ old('name', $nhaTro->name) }}"
                                       required maxlength="255"
                                       placeholder="Nhập tên nhà trọ"
                                       class="form-control">
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label for="address" class="field-label">
                                    Địa chỉ nhà trọ <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-xl text-slate-400">location_on</span>
                                    <input type="text" id="address" name="address"
                                           value="{{ old('address', $nhaTro->address) }}"
                                           required maxlength="255"
                                           placeholder="Nhập địa chỉ nhà trọ"
                                           class="form-control pl-11">
                                </div>
                                @error('address')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="phone" class="field-label">Số điện thoại liên hệ</label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-xl text-slate-400">call</span>
                                    <input type="tel" id="phone" name="phone"
                                           value="{{ old('phone', $nhaTro->phone) }}"
                                           maxlength="20"
                                           placeholder="Nhập số điện thoại"
                                           class="form-control pl-11">
                                </div>
                                @error('phone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </section>

                    <!-- Đơn giá dịch vụ -->
                    <section class="mb-6 overflow-hidden rounded-2xl border border-[#E1D5C9] bg-white shadow-sm">
                        <div class="flex items-center gap-3 border-b border-[#E1D5C9] px-5 py-5 sm:px-7">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#E8DCCF] text-[#873E2D]">
                                <span class="material-symbols-outlined">payments</span>
                            </div>
                            <div>
                                <h2 class="font-bold text-slate-900">Đơn giá điện, nước và phí dịch vụ</h2>
                                <p class="mt-1 text-xs text-slate-500">Thiết lập mức phí áp dụng cho nhà trọ này</p>
                            </div>
                        </div>

                        <div class="p-5 sm:p-7">
                            <div class="grid gap-5 md:grid-cols-3">
                                <div>
                                    <label for="electricity_price" class="field-label">Giá điện (đồng/kWh)</label>
                                    <input type="number" id="electricity_price" name="electricity_price"
                                           value="{{ old('electricity_price', $nhaTro->electricity_price) }}"
                                           min="0" step="1" placeholder="Nhập giá điện"
                                           class="form-control">
                                    @error('electricity_price')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="water_price" class="field-label">Giá nước (đồng/m³)</label>
                                    <input type="number" id="water_price" name="water_price"
                                           value="{{ old('water_price', $nhaTro->water_price) }}"
                                           min="0" step="1" placeholder="Nhập giá nước"
                                           class="form-control">
                                    @error('water_price')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="service_fee" class="field-label">Phí dịch vụ (đồng/tháng)</label>
                                    <input type="number" id="service_fee" name="service_fee"
                                           value="{{ old('service_fee', $nhaTro->service_fee) }}"
                                           min="0" step="1" placeholder="Nhập phí dịch vụ"
                                           class="form-control">
                                    @error('service_fee')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="mt-5 flex items-start gap-2 rounded-xl bg-[#E8DCCF] px-4 py-3 text-xs leading-5 text-[#873E2D]">
                                <span class="material-symbols-outlined text-base">info</span>
                                <p>Có thể để trống các mức giá nếu nhà trọ chưa quy định. Các giá trị phải là số không âm.</p>
                            </div>
                        </div>
                    </section>

                    <!-- Mô tả -->
                    <section class="mb-6 overflow-hidden rounded-2xl border border-[#E1D5C9] bg-white shadow-sm">
                        <div class="flex items-center gap-3 border-b border-[#E1D5C9] px-5 py-5 sm:px-7">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#E8DCCF] text-[#873E2D]">
                                <span class="material-symbols-outlined">description</span>
                            </div>
                            <div>
                                <h2 class="font-bold text-slate-900">Mô tả nhà trọ</h2>
                                <p class="mt-1 text-xs text-slate-500">Thông tin bổ sung về cơ sở nhà trọ</p>
                            </div>
                        </div>

                        <div class="p-5 sm:p-7">
                            <label for="description" class="field-label">Nội dung mô tả</label>
                            <textarea id="description" name="description" rows="4"
                                      placeholder="Nhập thông tin mô tả nhà trọ..."
                                      class="form-control resize-y">{{ old('description', $nhaTro->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </section>

                    <!-- Ảnh hiện tại -->
                    <section class="mb-6 overflow-hidden rounded-2xl border border-[#E1D5C9] bg-white shadow-sm">
                        <div class="flex items-center gap-3 border-b border-[#E1D5C9] px-5 py-5 sm:px-7">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#E8DCCF] text-[#873E2D]">
                                <span class="material-symbols-outlined">photo_library</span>
                            </div>
                            <div>
                                <h2 class="font-bold text-slate-900">Hình ảnh nhà trọ hiện tại</h2>
                                <p class="mt-1 text-xs text-slate-500">Chọn ảnh đại diện hoặc đánh dấu ảnh cần xóa</p>
                            </div>
                        </div>

                        <div class="p-5 sm:p-7">
                            @if ($nhaTro->hinhAnhs->isNotEmpty())
                                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                                    @foreach ($nhaTro->hinhAnhs as $image)
                                        <div class="image-card overflow-hidden rounded-xl border border-slate-200 bg-white p-2">
                                            <div class="relative overflow-hidden rounded-lg bg-slate-100">
                                                <img src="{{ asset('storage/' . $image->image_path) }}"
                                                     alt="Ảnh nhà trọ"
                                                     class="h-36 w-full object-cover">

                                                @if ($image->is_primary)
                                                    <span class="absolute left-2 top-2 inline-flex items-center gap-1 rounded-lg bg-emerald-600 px-2 py-1 text-[10px] font-semibold text-white shadow">
                                                        <span class="material-symbols-outlined text-xs">star</span>
                                                        Ảnh đại diện
                                                    </span>
                                                @endif
                                            </div>

                                            <label class="mt-3 flex cursor-pointer items-center gap-2 text-xs font-medium text-slate-600">
                                                <input type="radio"
                                                       name="primary_image_id"
                                                       value="{{ $image->id }}"
                                                       @checked($image->is_primary)
                                                       class="h-4 w-4 border-slate-300 text-[#A6533C] focus:ring-[#F7F3EC]0">
                                                Chọn làm ảnh đại diện
                                            </label>

                                            <label class="mt-2 flex cursor-pointer items-center gap-2 text-xs font-medium text-red-600">
                                                <input type="checkbox"
                                                       name="remove_images[]"
                                                       value="{{ $image->id }}"
                                                       class="remove-image-checkbox h-4 w-4 rounded border-slate-300 text-red-600 focus:ring-red-500">
                                                Xóa ảnh này
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 px-4 py-10 text-center">
                                    <span class="material-symbols-outlined text-4xl text-slate-300">image</span>
                                    <p class="mt-2 text-sm font-medium text-slate-600">Nhà trọ chưa có hình ảnh</p>
                                    <p class="mt-1 text-xs text-slate-400">Bạn có thể tải ảnh mới ở phần bên dưới.</p>
                                </div>
                            @endif
                        </div>
                    </section>

                    <!-- Tải ảnh mới -->
                    <section class="mb-6 overflow-hidden rounded-2xl border border-[#E1D5C9] bg-white shadow-sm">
                        <div class="flex items-center gap-3 border-b border-[#E1D5C9] px-5 py-5 sm:px-7">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#E8DCCF] text-[#873E2D]">
                                <span class="material-symbols-outlined">add_photo_alternate</span>
                            </div>
                            <div>
                                <h2 class="font-bold text-slate-900">Bổ sung hình ảnh</h2>
                                <p class="mt-1 text-xs text-slate-500">Tải thêm hình ảnh cho cơ sở nhà trọ</p>
                            </div>
                        </div>

                        <div class="p-5 sm:p-7">
                            <label for="images" class="field-label">Chọn hình ảnh từ thiết bị</label>


<div class="mt-3">
    <label for="images"
           class="inline-flex cursor-pointer items-center gap-2 rounded-xl bg-[#873E2D] px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#703A2C]">
        <span class="material-symbols-outlined text-lg">add_photo_alternate</span>
        Chọn hình ảnh
    </label>
<input id="images" type="file" name="images[]"
                                   accept=".jpg,.jpeg,.png,.webp" multiple
                                   class="sr-only">
    <p id="images-selected" class="mt-2 text-xs leading-6 text-slate-500">
        Chưa có hình ảnh nào được chọn.
    </p>
</div>


                            <div class="mt-3 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-slate-500">
                                <span class="flex items-center gap-1">
                                    <span class="material-symbols-outlined text-base text-emerald-600">check_circle</span>
                                    Tối đa 10 ảnh mỗi lần
                                </span>
                                <span class="flex items-center gap-1">
                                    <span class="material-symbols-outlined text-base text-emerald-600">check_circle</span>
                                    Mỗi ảnh không quá 5 MB
                                </span>
                                <span class="flex items-center">JPG, JPEG, PNG, WEBP</span>
                            </div>

                            <p id="image-message" class="mt-3 text-sm font-medium text-red-600"></p>
                            <div id="image-preview" class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5"></div>
                        </div>
                    </section>

                    <!-- Nút thao tác -->
                    <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">
                        <a href="{{ route('nha-tro.index') }}"
                           class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                            <span class="material-symbols-outlined text-lg">close</span>
                            Hủy và quay lại
                        </a>

                        <button type="submit"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#A6533C] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#873E2D]">
                            <span class="material-symbols-outlined text-lg">save</span>
                            Lưu thay đổi
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        document.getElementById('images').addEventListener('change', function () {
            const preview = document.getElementById('image-preview');
            const message = document.getElementById('image-message');
            const files = Array.from(this.files);

            preview.innerHTML = '';
            message.textContent = '';

            if (files.length > 10) {
                message.textContent = 'Bạn chỉ được chọn tối đa 10 ảnh mỗi lần.';
                this.value = '';
                return;
            }

            const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

            for (const file of files) {
                if (!allowedTypes.includes(file.type) || file.size > 5 * 1024 * 1024) {
                    message.textContent = 'Ảnh phải đúng định dạng JPG, JPEG, PNG, WEBP và không quá 5 MB.';
                    this.value = '';
                    preview.innerHTML = '';
                    return;
                }
            }

            files.forEach(file => {
                const reader = new FileReader();

                reader.onload = function (event) {
                    const item = document.createElement('div');
                    item.className = 'overflow-hidden rounded-xl border border-slate-200 bg-white p-2';

                    const image = document.createElement('img');
                    image.src = event.target.result;
                    image.alt = 'Ảnh xem trước';
                    image.className = 'h-32 w-full rounded-lg object-cover';

                    item.appendChild(image);
                    preview.appendChild(item);
                };

                reader.readAsDataURL(file);
            });
        });
    </script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('images');
    const display = document.getElementById('images-selected');

    if (!input || !display) return;

    input.addEventListener('change', function () {
        const selected = Array.from(input.files || []);

        display.textContent = selected.length
            ? 'Đã chọn ' + selected.length + ' hình ảnh: ' +
              selected.map(file => file.name).join(', ')
            : 'Chưa có hình ảnh nào được chọn.';
    });
});
</script>

</body>
</html>
