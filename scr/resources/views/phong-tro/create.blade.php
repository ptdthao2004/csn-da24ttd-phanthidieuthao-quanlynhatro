<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm phòng trọ | Nhà Trọ TVU</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <style>
        .material-symbols-outlined {
            font-family: 'Material Symbols Outlined';
            font-weight: normal;
            font-style: normal;
            font-size: 24px;
            line-height: 1;
            letter-spacing: normal;
            text-transform: none;
            display: inline-block;
            white-space: nowrap;
            direction: ltr;
            -webkit-font-feature-settings: 'liga';
            -webkit-font-smoothing: antialiased;
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        body { font-family: 'Inter', sans-serif; }
        @media (max-width: 767px) {
            .sidebar { display: none; }
            .main-content { margin-left: 0 !important; }
            .top-header { left: 0 !important; }
        }
    </style>
</head>
<body class="min-h-screen bg-[#F7F3EC] text-[#302B28] antialiased">

    <aside class="sidebar fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-[#E1D5C9] bg-[#F1EAE1]">
        <div>
            <div class="flex h-16 items-center gap-3 bg-[#F1EAE1] px-6">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#A6533C] text-white shadow-sm">
                    <span class="material-symbols-outlined">apartment</span>
                </div>
                <div>
                    <p class="text-sm font-bold tracking-tight text-[#873E2D]">Nhà Trọ TVU</p>
                </div>
            </div>
            <div class="px-6 pb-2 pt-6 text-[10px] font-bold uppercase tracking-widest text-[#81776F]">
                Quản trị cơ sở
            </div>
            <nav class="space-y-1 px-3">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-[#655B54] transition hover:bg-[#F7F3EC] hover:text-[#873E2D]">
                    <span class="material-symbols-outlined text-xl">dashboard</span>Tổng quan
                </a>
                <a href="{{ route('nha-tro.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-[#655B54] transition hover:bg-[#F7F3EC] hover:text-[#873E2D]">
                    <span class="material-symbols-outlined text-xl">holiday_village</span>Quản lý nhà trọ
                </a>
                <a href="{{ route('phong-tro.index') }}" class="flex items-center gap-3 rounded-xl bg-[#A6533C] px-4 py-3 text-sm font-semibold text-white shadow-sm">
                    <span class="material-symbols-outlined text-xl">meeting_room</span>Quản lý phòng trọ
                </a>
                <a href="{{ route('sinh-vien.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-[#655B54] transition hover:bg-[#F7F3EC] hover:text-[#873E2D]">
                    <span class="material-symbols-outlined text-xl">school</span>Quản lý sinh viên
                </a>
                <a href="{{ route('yeu-cau-lien-he.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-[#655B54] transition hover:bg-[#F7F3EC] hover:text-[#873E2D]">
                    <span class="material-symbols-outlined text-xl">contact_mail</span>Yêu cầu liên hệ
                </a>
            </nav>
        </div>
    </aside>

    <div class="main-content ml-64 min-h-screen">
        <header class="top-header fixed left-64 right-0 top-0 z-40 flex h-16 items-center justify-between border-b border-[#E1D5C9] bg-white/95 px-5 backdrop-blur-xl sm:px-8">
            <div class="flex items-center gap-2 text-sm text-[#81776F]">
                <span class="material-symbols-outlined text-lg">home</span>
                <span class="hidden sm:inline">Quản lý phòng trọ</span>
                <span class="material-symbols-outlined text-base">chevron_right</span>
                <span class="font-semibold text-[#302B28]">Thêm phòng trọ</span>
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
                    <button type="submit" aria-label="Đăng xuất" class="flex h-9 w-9 items-center justify-center rounded-lg text-[#81776F] transition hover:bg-red-50 hover:text-red-600">
                        <span class="material-symbols-outlined">logout</span>
                    </button>
                </form>
            </div>
        </header>


    <main class="px-4 pb-10 pt-24 sm:px-8">
        <div class="mx-auto max-w-6xl">


        <section class="mb-6">
            <div class="mb-1 flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-[#873E2D]">
                <span class="material-symbols-outlined text-lg">add_home_work</span>
                THÊM THÔNG TIN
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-[#302B28] sm:text-3xl">Thêm phòng trọ</h1>
            <p class="mt-1 text-sm leading-6 text-[#655B54]">
                Điền các thông tin cần thiết để bổ sung vào hệ thống quản lý.
            </p>
        </section>

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-5 text-red-700" role="alert">
                <p class="mb-2 font-bold">Thông tin chưa hợp lệ</p>
                <ul class="list-inside list-disc space-y-1 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 items-start gap-6">

            <section class="rounded-2xl border border-[#E8DCCF] bg-white p-5 shadow-sm sm:p-8">
                <div class="mb-7 border-b border-[#F1EAE1] pb-5">
                    <h2 class="text-lg font-bold text-[#302B28]">Thông tin phòng trọ</h2>
                    <p class="mt-1 text-sm text-[#F7F3EC]0">Vui lòng điền đầy đủ các thông tin có dấu <span class="font-semibold text-red-500">*</span>.</p>
                </div>

                <form action="{{ route('phong-tro.store') }}" method="POST" enctype="multipart/form-data" class="space-y-7">
                    @csrf
                    <input type="hidden" name="status" value="{{ old('status', 'con_phong') }}">

                    <div>
                        <div class="mb-4 flex items-center gap-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#F7F3EC] font-bold text-[#873E2D]">01</span>
                            <div>
                                <h3 class="font-bold text-[#302B28]">Thông tin cơ bản</h3>
                                <p class="text-xs text-[#F7F3EC]0">Chọn cơ sở và đặt tên phòng</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label for="house_id" class="mb-2 block text-sm font-semibold text-[#4A403A]">
                                    Nhà trọ <span class="text-red-500">*</span>
                                </label>
                                <select id="house_id" name="house_id" required
                                    class="w-full rounded-xl border border-[#DED0C2] bg-white px-4 py-3 text-sm outline-none transition focus:border-[#A6533C] focus:ring-4 focus:ring-[#E8DCCF]">
                                    <option value="">-- Chọn cơ sở nhà trọ --</option>
                                    @foreach ($nhaTros as $nhaTro)
                                        <option value="{{ $nhaTro->id }}" @selected(old('house_id') == $nhaTro->id)>
                                            {{ $nhaTro->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="room_name" class="mb-2 block text-sm font-semibold text-[#4A403A]">
                                    Tên phòng <span class="text-red-500">*</span>
                                </label>
                                <input id="room_name" type="text" name="room_name" value="{{ old('room_name') }}" required
                                    placeholder="Ví dụ: P101, P102..."
                                    class="w-full rounded-xl border border-[#DED0C2] px-4 py-3 text-sm outline-none transition placeholder:text-[#A0958C] focus:border-[#A6533C] focus:ring-4 focus:ring-[#E8DCCF]">
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-[#F1EAE1] pt-6">
                        <div class="mb-4 flex items-center gap-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#F7F3EC] font-bold text-[#873E2D]">02</span>
                            <div>
                                <h3 class="font-bold text-[#302B28]">Diện tích và giá thuê</h3>
                                <p class="text-xs text-[#F7F3EC]0">Thông tin diện tích và chi phí mỗi tháng</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <label for="area" class="mb-2 block text-sm font-semibold text-[#4A403A]">Diện tích (m²)</label>
                                <div class="relative">
                                    <input id="area" type="number" onwheel="this.blur()" name="area" value="{{ old('area') }}" min="0" step="0.01"
                                        placeholder="Ví dụ: 20"
                                        class="w-full rounded-xl border border-[#DED0C2] px-4 py-3 pr-12 text-sm outline-none transition focus:border-[#A6533C] focus:ring-4 focus:ring-[#E8DCCF]">
                                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-medium text-[#A0958C]">m²</span>
                                </div>
                            </div>

                            <div>
                                <label for="price" class="mb-2 block text-sm font-semibold text-[#4A403A]">
                                    Giá thuê/tháng (VNĐ) <span class="text-red-500">*</span>
                                </label>
                                <input id="price" type="text" name="price" inputmode="numeric" autocomplete="off" value="{{ old('price') !== null ? number_format((int) preg_replace('/\D/', '', (string) old('price')), 0, ',', '.') : '' }}" required
                                    placeholder="Ví dụ: 1.500.000"
                                    class="w-full rounded-xl border border-[#DED0C2] px-4 py-3 text-sm outline-none transition focus:border-[#A6533C] focus:ring-4 focus:ring-[#E8DCCF]">
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-[#F1EAE1] pt-6">
                        <div class="mb-4 flex items-center gap-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#F7F3EC] font-bold text-[#873E2D]">03</span>
                            <div>
                                <h3 class="font-bold text-[#302B28]">Hình ảnh phòng trọ</h3>
                                <p class="text-xs text-[#F7F3EC]0">Tải lên hình ảnh thực tế của phòng</p>
                            </div>
                        </div>


<div class="mt-3">
    <label for="images"
           class="inline-flex cursor-pointer items-center gap-2 rounded-xl bg-[#873E2D] px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#703A2C]">
        <span aria-hidden="true" class="text-xl font-bold leading-none">＋</span>
        Chọn hình ảnh
    </label>
<input
                            id="images"
                            type="file"
                            name="images[]"
                            accept=".jpg,.jpeg,.png,.webp"
                            multiple
                            class="sr-only">
    <p id="images-selected" class="mt-2 text-xs leading-6 text-[#F7F3EC]0">
        Chưa có hình ảnh nào được chọn.
    </p>
</div>


                        <p class="mt-2 text-xs text-[#F7F3EC]0">
                            Chọn tối đa 5 ảnh cho mỗi phòng, mỗi ảnh không quá 5 MB.
                            Hỗ trợ JPG, JPEG, PNG và WEBP.
                        </p>
                        <p id="image-message" class="mt-2 text-sm text-red-600"></p>
                        <div id="image-preview" class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4"></div>
                    </div>

                    <div class="border-t border-[#F1EAE1] pt-6">
                        <div class="mb-4 flex items-center gap-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#F7F3EC] font-bold text-[#873E2D]">04</span>
                            <div>
                                <h3 class="font-bold text-[#302B28]">Mô tả chi tiết</h3>
                                <p class="text-xs text-[#F7F3EC]0">Bổ sung thông tin nổi bật của phòng</p>
                            </div>
                        </div>
                        <label for="description" class="mb-2 block text-sm font-semibold text-[#4A403A]">Mô tả</label>
                        <textarea id="description" name="description" rows="4"
                            placeholder="Mô tả thêm về phòng trọ, vị trí, nội thất hoặc các tiện ích..."
                            class="w-full resize-y rounded-xl border border-[#DED0C2] px-4 py-3 text-sm leading-6 outline-none transition placeholder:text-[#A0958C] focus:border-[#A6533C] focus:ring-4 focus:ring-[#E8DCCF]">{{ old('description') }}</textarea>
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-[#F1EAE1] pt-6 sm:flex-row sm:justify-end">
                        <a href="{{ route('phong-tro.index') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-[#DED0C2] px-6 py-3 text-sm font-semibold text-[#655B54] transition hover:bg-[#F7F3EC]">
                            Hủy và quay lại
                        </a>
                        <button type="submit"
                            style="display:inline-flex;align-items:center;justify-content:center;gap:10px;background:#A6533C;color:#fff;padding:13px 28px;border:0;border-radius:12px;font-size:14px;font-weight:700;box-shadow:0 5px 12px rgba(166,83,60,.22);cursor:pointer;transition:background .2s">
                            <span aria-hidden="true" style="display:inline-flex;align-items:center;justify-content:center;width:23px;height:23px;border-radius:50%;background:#fff;color:#A6533C;font-size:19px;line-height:1">+</span>
                            <span>Lưu phòng trọ</span>
                        </button>
                    </div>
                </form>
            </section>


        </div>

        </div>
    </main>
    </div>

    <script>
        document.getElementById('area').addEventListener('wheel', function (event) {
            event.preventDefault();
        }, { passive: false });
    </script>

<script>
        document.getElementById('images').addEventListener('change', function () {
            const preview = document.getElementById('image-preview');
            const message = document.getElementById('image-message');
            const files = Array.from(this.files);

            preview.innerHTML = '';
            message.textContent = '';

            if (files.length > 5) {
                message.textContent = 'Bạn chỉ được chọn tối đa 5 ảnh cho mỗi phòng.';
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

            files.forEach((file, index) => {
                const reader = new FileReader();

                reader.onload = function (event) {
                    const item = document.createElement('div');
                    item.className = 'overflow-hidden rounded-xl border border-[#E8DCCF] bg-[#F7F3EC]';

                    const image = document.createElement('img');
                    image.src = event.target.result;
                    image.alt = 'Ảnh xem trước phòng trọ';
                    image.className = 'h-32 w-full object-cover';

                    const name = document.createElement('p');
                    name.className = 'truncate px-2 py-2 text-xs text-[#655B54]';
                    name.textContent = 'Ảnh ' + (index + 1);

                    item.appendChild(image);
                    item.appendChild(name);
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
            ? 'Đã chọn ' + selected.length + '/5 ảnh.'
            : 'Chưa có hình ảnh nào được chọn.';
    });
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
