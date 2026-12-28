<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chỉnh sửa phòng trọ | Nhà Trọ TVU</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400; }
        .form-control {
            width: 100%; border: 1px solid #E1D5C9; border-radius: 10px;
            padding: 12px 14px; background: #fff; color: #302B28;
            outline: none; transition: .2s;
        }
        .form-control:focus {
            border-color: #873E2D; box-shadow: 0 0 0 3px rgba(166,83,60,.12);
        }
        .field-label { display:block; margin-bottom:8px; font-size:13px; font-weight:600; color:#30394d; }
        .image-card { transition: .2s; }
        .image-card:has(.remove-image-checkbox:checked) {
            border-color:#ef4444; background:#fff7f7; opacity:.7;
        }
        @media(max-width:767px) {
            .sidebar { display:none; }
            .main-content { margin-left:0 !important; }
            .top-header { left:0 !important; }
        }
    </style>
</head>

<body class="min-h-screen bg-[#F7F3EC] text-[#302B28]">

    <!-- Thanh điều hướng -->
    <aside class="sidebar fixed inset-y-0 left-0 z-50 flex w-64 flex-col justify-between border-r border-[#E1D5C9] bg-[#F1EAE1]">
        <div>
            <div class="flex h-16 items-center gap-3 bg-[#f2f4fc] px-6">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#A6533C] text-white shadow-sm">
                    <span class="material-symbols-outlined">apartment</span>
                </div>
                <div>
                    <p class="text-sm font-bold tracking-tight text-[#873E2D]">Nhà Trọ Sinh Viên</p>
                    <p class="text-[10px] font-medium uppercase tracking-wider text-[#81776F]">Hệ thống quản lý</p>
                </div>
            </div>

            <div class="px-6 pb-2 pt-6 text-[10px] font-bold uppercase tracking-widest text-[#81776F]">
                Quản trị cơ sở
            </div>

            <nav class="space-y-1 px-3">
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-[#655B54] transition hover:bg-[#F7F3EC] hover:text-[#873E2D]">
                    <span class="material-symbols-outlined text-xl">dashboard</span>
                    Tổng quan
                </a>

                <a href="{{ route('nha-tro.index') }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-[#655B54] transition hover:bg-[#F7F3EC] hover:text-[#873E2D]">
                    <span class="material-symbols-outlined text-xl">holiday_village</span>
                    Quản lý nhà trọ
                </a>

                <a href="{{ route('phong-tro.index') }}"
                   class="flex items-center gap-3 rounded-xl bg-[#A6533C] px-4 py-3 text-sm font-semibold text-white shadow-sm">
                    <span class="material-symbols-outlined text-xl">meeting_room</span>
                    Quản lý phòng trọ
                </a>

                <a href="{{ route('sinh-vien.index') }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-[#655B54] transition hover:bg-[#F7F3EC] hover:text-[#873E2D]">
                    <span class="material-symbols-outlined text-xl">school</span>
                    Quản lý sinh viên
                </a>

                <a href="{{ route('yeu-cau-lien-he.index') }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-[#655B54] transition hover:bg-[#F7F3EC] hover:text-[#873E2D]">
                    <span class="material-symbols-outlined text-xl">contact_mail</span>
                    Yêu cầu liên hệ
                </a>
            </nav>
        </div>

    </aside>

    <!-- Nội dung chính -->
    <div class="main-content ml-64 min-h-screen">

        <header class="top-header fixed left-64 right-0 top-0 z-40 flex h-16 items-center justify-between border-b border-[#E1D5C9] bg-white/95 px-5 backdrop-blur-xl sm:px-8">
            <div class="flex items-center gap-2 text-sm text-[#81776F]">
                <span class="material-symbols-outlined text-lg">home</span>
                <span class="hidden sm:inline">Quản lý phòng trọ</span>
                <span class="material-symbols-outlined text-base">chevron_right</span>
                <span class="font-semibold text-[#302B28]">Chỉnh sửa phòng</span>
            </div>

            <div class="flex items-center gap-3">
                <div class="hidden text-right sm:block">
                    <p class="text-sm font-semibold text-[#302B28]">{{ auth()->user()->name }}</p>
                    <p class="text-[11px] text-[#81776F]">
                        {{ auth()->user()->role === 'admin' ? 'Quản trị viên' : 'Chủ trọ' }}
                    </p>
                </div>
                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-[#A6533C] text-white">
                    <span class="material-symbols-outlined text-xl">person</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" aria-label="Đăng xuất"
                            class="flex h-9 w-9 items-center justify-center rounded-lg text-[#81776F] transition hover:bg-red-50 hover:text-red-600">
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
                            Cập nhật thông tin
                        </div>
                        <h1 class="text-2xl font-bold tracking-tight text-[#302B28] sm:text-3xl">
                            Chỉnh sửa phòng trọ
                        </h1>
                        <p class="mt-2 text-sm text-[#81776F]">
                            Cập nhật thông tin, trạng thái và hình ảnh của phòng trọ.
                        </p>
                    </div>

                    <a href="{{ route('phong-tro.index') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#E8DCCF] bg-white px-4 py-2.5 text-sm font-semibold text-[#655B54] shadow-sm transition hover:border-[#C9A99A] hover:text-[#873E2D]">
                        <span class="material-symbols-outlined text-lg">arrow_back</span>
                        Danh sách phòng
                    </a>
                </div>

                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
                        <div class="mb-2 flex items-center gap-2 font-semibold">
                            <span class="material-symbols-outlined">error</span>
                            Vui lòng kiểm tra lại thông tin
                        </div>
                        <ul class="list-inside list-disc space-y-1 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('phong-tro.update', $phongTro->id) }}"
                      method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    @if ($roomDetailsLocked)
                        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                            <div class="flex items-center gap-2 font-semibold">
                                <span class="material-symbols-outlined">lock</span>
                                Một số thông tin phòng đang được khóa
                            </div>
                            <p class="mt-2">
                                Phòng đang có người thuê hoặc đã xác nhận thuê nhưng chưa thanh toán tiền cọc.
                                Vì vậy, diện tích, giá thuê và tiện ích không thể chỉnh sửa trong thời gian này.
                                Các thông tin này sẽ được mở lại khi phòng không còn thuộc trường hợp trên.
                            </p>
                        </div>
                    @endif

                    <!-- Thông tin cơ bản -->
                    <section class="overflow-hidden rounded-2xl border border-[#E1D5C9] bg-white shadow-sm">
                        <div class="flex items-center gap-3 border-b border-[#E1D5C9] px-5 py-5 sm:px-7">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#F7F3EC] text-[#A6533C]">
                                <span class="material-symbols-outlined">info</span>
                            </div>
                            <div>
                                <h2 class="font-bold text-[#302B28]">Thông tin phòng trọ</h2>
                                <p class="mt-1 text-xs text-[#81776F]">Thông tin cơ bản của phòng đang quản lý</p>
                            </div>
                        </div>

                        <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-7">
                            <div class="sm:col-span-2">
                                <label for="house_id" class="field-label">Nhà trọ <span class="text-red-500">*</span></label>
                                <select id="house_id" name="house_id" required class="form-control">
                                    <option value="">-- Chọn nhà trọ --</option>
                                    @foreach ($nhaTros as $nhaTro)
                                        <option value="{{ $nhaTro->id }}"
                                            @selected(old('house_id', $phongTro->house_id) == $nhaTro->id)>
                                            {{ $nhaTro->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="room_name" class="field-label">Tên phòng <span class="text-red-500">*</span></label>
                                <input id="room_name" type="text" name="room_name"
                                       value="{{ old('room_name', $phongTro->room_name) }}"
                                       placeholder="Ví dụ: Phòng P101" required class="form-control">
                            </div>

                            <div>
                                <label for="area" class="field-label">Diện tích (m²)</label>
                                <div class="relative">
                                    <input id="area" type="number" onwheel="this.blur()" name="area"
                                           value="{{ old('area', $phongTro->area) }}"
                                           min="0" step="0.01" placeholder="Ví dụ: 18" @if ($roomDetailsLocked) readonly aria-readonly="true" @endif class="form-control pr-12 {{ $roomDetailsLocked ? 'bg-[#F1EAE1] cursor-not-allowed' : '' }}">
                                    <span class="pointer-events-none absolute right-4 top-3 text-sm text-[#81776F]">m²</span>
                                </div>
                            </div>

                            <div>
                                <label for="price" class="field-label">Giá thuê (VNĐ/tháng) <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <input id="price" type="text" name="price" inputmode="numeric" autocomplete="off"
                                           value="{{ number_format((int) preg_replace('/\D/', '', (string) old('price', $phongTro->price)), 0, ',', '.') }}"
                                           required placeholder="Ví dụ: 1.500.000" @if ($roomDetailsLocked) readonly aria-readonly="true" @endif class="form-control pr-14 {{ $roomDetailsLocked ? 'bg-[#F1EAE1] cursor-not-allowed' : '' }}">
                                    <span class="pointer-events-none absolute right-4 top-3 text-xs text-[#81776F]">VNĐ</span>
                                </div>
                            </div>

                            <div>
                                <label for="amenities" class="field-label">Tiện ích</label>
                                <input id="amenities" type="text" name="amenities"
                                       value="{{ old('amenities', $phongTro->amenities) }}"
                                       placeholder="Wifi, máy lạnh, chỗ để xe..." @if ($roomDetailsLocked) readonly aria-readonly="true" @endif class="form-control {{ $roomDetailsLocked ? 'bg-[#F1EAE1] cursor-not-allowed' : '' }}">
                                <p class="mt-2 text-xs text-[#81776F]">Các tiện ích được trang bị trong phòng.</p>
                            </div>

                            <div>
                                <label for="status" class="field-label">Trạng thái phòng <span class="text-red-500">*</span></label>
                                @if ($phongTro->status === 'da_thue')
                                    <input type="hidden" name="status" value="{{ $phongTro->status }}">
                                    <div class="form-control flex items-center">
                                        Đã thuê (do hệ thống quản lý)
                                    </div>
                                @else
                                    <select id="status" name="status" required class="form-control">
                                        <option value="con_phong" @selected(old('status', $phongTro->status) == 'con_phong')>Còn phòng</option>
                                        <option value="ngung_kinh_doanh" @selected(old('status', $phongTro->status) == 'ngung_kinh_doanh')>Ngừng kinh doanh</option>
                                    </select>
                                @endif
                            </div>

                            <div class="sm:col-span-2">
                                <label for="description" class="field-label">Mô tả phòng trọ</label>
                                <textarea id="description" name="description" rows="4"
                                          placeholder="Mô tả thêm về phòng trọ, vị trí, nội thất..."
                                          class="form-control">{{ old('description', $phongTro->description) }}</textarea>
                            </div>
                        </div>
                    </section>

                    <!-- Hình ảnh hiện tại -->
                    <section class="overflow-hidden rounded-2xl border border-[#E1D5C9] bg-white shadow-sm">
                        <div class="flex flex-col justify-between gap-3 border-b border-[#E1D5C9] px-5 py-5 sm:flex-row sm:items-center sm:px-7">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#F7F3EC] text-indigo-600">
                                    <span class="material-symbols-outlined">photo_library</span>
                                </div>
                                <div>
                                    <h2 class="font-bold text-[#302B28]">Thư viện hình ảnh</h2>
                                    <p class="mt-1 text-xs text-[#81776F]">Chọn ảnh đại diện hoặc đánh dấu ảnh cần xóa</p>
                                </div>
                            </div>
                            <span class="w-fit rounded-full bg-[#F7F3EC] px-3 py-1.5 text-xs font-semibold text-[#873E2D]">
                                {{ $phongTro->hinhAnhs->count() }}/5 ảnh hiện tại
                            </span>
                        </div>

                        <div class="p-5 sm:p-7">
                            @if ($phongTro->hinhAnhs->isNotEmpty())
                                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
                                    @foreach ($phongTro->hinhAnhs as $image)
                                        <div class="image-card overflow-hidden rounded-xl border border-[#E8DCCF] bg-white p-2">
                                            <div class="relative overflow-hidden rounded-lg bg-[#F1EAE1]">
                                                <img src="{{ asset('storage/' . $image->image_path) }}"
                                                     alt="Ảnh phòng trọ"
                                                     class="h-32 w-full object-cover">
                                                @if ($image->is_primary)
                                                    <span class="absolute left-2 top-2 rounded-md bg-[#A6533C] px-2 py-1 text-[10px] font-bold text-white shadow">
                                                        ẢNH CHÍNH
                                                    </span>
                                                @endif
                                            </div>

                                            <label class="mt-3 flex cursor-pointer items-center gap-2 text-xs font-medium text-[#655B54]">
                                                <input type="radio" name="primary_image_id" value="{{ $image->id }}"
                                                       @checked(old('primary_image_id', $image->is_primary ? $image->id : null) == $image->id)
                                                       class="h-4 w-4 border-[#DED0C2] text-[#A6533C] focus:ring-[#F7F3EC]0">
                                                Ảnh đại diện
                                            </label>

                                            <label class="mt-2 flex cursor-pointer items-center gap-2 text-xs font-medium text-red-600">
                                                <input type="checkbox" name="remove_images[]" value="{{ $image->id }}"
                                                       @checked(in_array($image->id, old('remove_images', [])))
                                                       class="remove-image-checkbox h-4 w-4 rounded border-[#DED0C2] text-red-600 focus:ring-red-500">
                                                Đánh dấu xóa
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="rounded-xl border-2 border-dashed border-[#E8DCCF] bg-[#F7F3EC] px-4 py-10 text-center">
                                    <span class="material-symbols-outlined text-4xl text-[#DED0C2]">image</span>
                                    <p class="mt-2 text-sm font-medium text-[#655B54]">Phòng trọ chưa có hình ảnh</p>
                                    <p class="mt-1 text-xs text-[#81776F]">Bạn có thể tải ảnh mới ở khu vực bên dưới.</p>
                                </div>
                            @endif
                        </div>
                    </section>

                    <!-- Tải ảnh mới -->
                    <section class="overflow-hidden rounded-2xl border border-[#E1D5C9] bg-white shadow-sm">
                        <div class="flex items-center gap-3 border-b border-[#E1D5C9] px-5 py-5 sm:px-7">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                <span class="material-symbols-outlined">add_photo_alternate</span>
                            </div>
                            <div>
                                <h2 class="font-bold text-[#302B28]">Bổ sung hình ảnh</h2>
                                <p class="mt-1 text-xs text-[#81776F]">Tải thêm ảnh để giới thiệu phòng trọ</p>
                            </div>
                        </div>

                        <div class="p-5 sm:p-7">
                            <label for="images" class="mb-3 block text-sm font-semibold text-[#655B54]">
                                Chọn hình ảnh từ thiết bị
                            </label>

<div class="mt-3">
    <label for="images"
           class="inline-flex cursor-pointer items-center gap-2 rounded-xl bg-[#873E2D] px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#703A2C]">
        <span class="material-symbols-outlined text-lg">add_photo_alternate</span>
        Chọn hình ảnh
    </label>
<input id="images" type="file" name="images[]"
                                   accept=".jpg,.jpeg,.png,.webp" multiple
                                   class="sr-only">
    <p id="images-selected" class="mt-2 text-xs leading-6 text-[#81776F]">
        Chưa có hình ảnh nào được chọn.
    </p>
</div>


                            <div class="mt-3 flex flex-wrap gap-x-5 gap-y-2 text-xs text-[#81776F]">
                                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-base text-emerald-600">check_circle</span>Tối đa 5 ảnh sau cập nhật</span>
                                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-base text-emerald-600">check_circle</span>Mỗi ảnh không quá 5 MB</span>
                                <span class="flex items-center">JPG, JPEG, PNG, WEBP</span>
                            </div>

                            <p id="image-message" class="mt-3 text-sm font-medium text-red-600"></p>
                            <div id="image-preview" class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5"></div>
                        </div>
                    </section>

                    <!-- Nút thao tác -->
                    <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">
                        <a href="{{ route('phong-tro.index') }}"
                           class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#E8DCCF] bg-white px-6 py-3 text-sm font-semibold text-[#655B54] transition hover:bg-[#F7F3EC]">
                            Hủy và quay lại
                        </a>
                        <button type="submit"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#A6533C] px-7 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#873E2D] focus:outline-none focus:ring-4 focus:ring-[#E8DCCF]">
                            <span class="material-symbols-outlined text-lg">save</span>
                            Lưu thay đổi
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
document.addEventListener('DOMContentLoaded', function () {
    const imageInput = document.getElementById('images');
    const preview = document.getElementById('image-preview');
    const message = document.getElementById('image-message');
    const display = document.getElementById('images-selected');
    const existingImageCount = {{ $phongTro->hinhAnhs->count() }};

    if (!imageInput || !preview || !message || !display) return;

    let selectedFiles = [];
    const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

    function getAvailableSlots() {
        const removedCount = document.querySelectorAll('.remove-image-checkbox:checked').length;
        return Math.max(0, 5 - existingImageCount + removedCount);
    }

    function syncInput() {
        const transfer = new DataTransfer();
        selectedFiles.forEach(file => transfer.items.add(file));
        imageInput.files = transfer.files;
    }

    function renderPreview() {
        preview.innerHTML = '';

        display.textContent = selectedFiles.length
            ? 'Đã chọn ' + selectedFiles.length + ' ảnh mới.'
            : 'Chưa có hình ảnh mới nào được chọn.';

        selectedFiles.forEach((file, index) => {
            const item = document.createElement('div');
            item.className = 'overflow-hidden rounded-xl border border-[#E8DCCF] bg-white p-2';

            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.alt = 'Ảnh xem trước ' + (index + 1);
            img.className = 'h-32 w-full rounded-lg object-cover';

            const removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.textContent = 'Xóa ảnh';
            removeButton.className = 'mt-2 w-full rounded-lg px-2 py-2 text-xs font-semibold text-red-600 hover:bg-red-50';

            removeButton.addEventListener('click', function () {
                URL.revokeObjectURL(img.src);
                selectedFiles.splice(index, 1);
                syncInput();
                message.textContent = '';
                renderPreview();
            });

            item.appendChild(img);
            item.appendChild(removeButton);
            preview.appendChild(item);
        });
    }

    imageInput.addEventListener('change', function () {
        const incomingFiles = Array.from(imageInput.files || []);
        if (!incomingFiles.length) return;

        message.textContent = '';

        for (const file of incomingFiles) {
            if (!allowedTypes.includes(file.type) || file.size > 5 * 1024 * 1024) {
                message.textContent = 'Ảnh phải đúng định dạng JPG, JPEG, PNG, WEBP và không quá 5 MB.';
                syncInput();
                return;
            }
        }

        const availableSlots = getAvailableSlots();

        if (selectedFiles.length + incomingFiles.length > availableSlots) {
            message.textContent = 'Chỉ được thêm tối đa ' + Math.max(0, availableSlots - selectedFiles.length) + ' ảnh nữa. Hãy đánh dấu xóa ảnh cũ hoặc chọn ít ảnh hơn.';
            syncInput();
            return;
        }

        selectedFiles = [...selectedFiles, ...incomingFiles];
        syncInput();
        renderPreview();
    });

    document.querySelectorAll('.remove-image-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function () {
            const card = this.closest('.image-card');
            const primary = card ? card.querySelector('input[type="radio"]') : null;

            if (this.checked && primary && primary.checked) {
                primary.checked = false;
            }

            message.textContent = '';
            renderPreview();
        });
    });

    renderPreview();
});
</script>




<script>
document.addEventListener('DOMContentLoaded', function () {
    const priceInput = document.getElementById('price');
    if (!priceInput) return;

    priceInput.addEventListener('input', function () {
        const digits = this.value.replace(/\D/g, '');
        this.value = digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    });

    const form = priceInput.closest('form');
    if (form) {
        form.addEventListener('submit', function () {
            priceInput.value = priceInput.value.replace(/\D/g, '');
        });
    }
});
</script>

</body>
</html>
