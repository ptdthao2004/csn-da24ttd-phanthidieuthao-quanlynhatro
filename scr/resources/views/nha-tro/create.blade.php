<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm nhà trọ - Nhà Trọ TVU</title>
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
                <a href="{{ route('nha-tro.index') }}" class="flex items-center gap-3 rounded-xl bg-[#A6533C] px-4 py-3 text-sm font-semibold text-white shadow-sm">
                    <span class="material-symbols-outlined text-xl">holiday_village</span>Quản lý nhà trọ
                </a>
                <a href="{{ route('phong-tro.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-[#655B54] transition hover:bg-[#F7F3EC] hover:text-[#873E2D]">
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
                <span class="hidden sm:inline">Quản lý nhà trọ</span>
                <span class="material-symbols-outlined text-base">chevron_right</span>
                <span class="font-semibold text-[#302B28]">Thêm nhà trọ</span>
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
                <h1 class="text-2xl font-bold tracking-tight text-[#302B28] sm:text-3xl">Thêm nhà trọ</h1>
                <p class="mt-1 text-sm leading-6 text-[#655B54]">
                    Điền các thông tin cần thiết để bổ sung vào hệ thống quản lý.
                </p>
            </section>

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-5 text-red-700">
                <p class="mb-2 font-bold">Vui lòng kiểm tra lại thông tin:</p>
                <ul class="list-inside list-disc space-y-1 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="overflow-hidden rounded-2xl border border-[#E8DCCF] bg-white shadow-sm">
            <div class="border-b border-[#F1EAE1] px-6 py-5 sm:px-8">
                <h3 class="text-xl font-extrabold text-[#302B28]">Thông tin nhà trọ</h3>
                <p class="mt-1 text-sm text-[#F7F3EC]0">
                    Vui lòng điền đầy đủ các thông tin có dấu sao (*).
                </p>
            </div>

            <form action="{{ route('nha-tro.store') }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8">
                @csrf

                <div class="mb-6">
                    <label for="name" class="mb-2 block text-sm font-bold text-[#4A403A]">
                        Tên nhà trọ <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        maxlength="255"
                        placeholder="Ví dụ: Nhà trọ Sinh viên TVU"
                        class="w-full rounded-xl border border-[#DED0C2] bg-white px-4 py-3 text-sm outline-none transition focus:border-[#A6533C] focus:ring-4 focus:ring-[#E8DCCF]">
                    @error('name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="address" class="mb-2 block text-sm font-bold text-[#4A403A]">
                        Địa chỉ nhà trọ <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="address"
                        name="address"
                        value="{{ old('address') }}"
                        required
                        maxlength="255"
                        placeholder="Nhập địa chỉ cụ thể của nhà trọ"
                        class="w-full rounded-xl border border-[#DED0C2] bg-white px-4 py-3 text-sm outline-none transition focus:border-[#A6533C] focus:ring-4 focus:ring-[#E8DCCF]">
                    @error('address')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="phone" class="mb-2 block text-sm font-bold text-[#4A403A]">
                        Số điện thoại liên hệ
                    </label>
                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        value="{{ old('phone') }}"
                        maxlength="20"
                        placeholder="Nhập số điện thoại liên hệ"
                        class="w-full rounded-xl border border-[#DED0C2] bg-white px-4 py-3 text-sm outline-none transition focus:border-[#A6533C] focus:ring-4 focus:ring-[#E8DCCF]">
                    @error('phone')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-8 rounded-xl border border-[#E8DCCF] bg-[#F7F3EC]/50 p-5">
                    <h3 class="mb-4 text-base font-bold text-[#302B28]">Đơn giá điện, nước và phí dịch vụ</h3>
                    <p class="mb-4 text-sm text-[#F7F3EC]0">Nhập đơn giá áp dụng riêng cho nhà trọ này. Có thể để trống nếu chưa quy định.</p>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                        <div>
                            <label for="electricity_price" class="mb-2 block text-sm font-semibold text-[#4A403A]">Giá điện (đồng/kWh)</label>
                            <input type="text" inputmode="numeric" id="electricity_price" name="electricity_price"
                                value="{{ old('electricity_price') }}" min="0" step="1"
                                placeholder="Ví dụ: 3500"
                                class="w-full rounded-xl border border-[#DED0C2] bg-white px-4 py-3 text-sm outline-none focus:border-[#A6533C] focus:ring-4 focus:ring-[#E8DCCF]">
                            @error('electricity_price')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="water_price" class="mb-2 block text-sm font-semibold text-[#4A403A]">Giá nước (đồng/m³)</label>
                            <input type="text" inputmode="numeric" id="water_price" name="water_price"
                                value="{{ old('water_price') }}" min="0" step="1"
                                placeholder="Ví dụ: 15000"
                                class="w-full rounded-xl border border-[#DED0C2] bg-white px-4 py-3 text-sm outline-none focus:border-[#A6533C] focus:ring-4 focus:ring-[#E8DCCF]">
                            @error('water_price')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="service_fee" class="mb-2 block text-sm font-semibold text-[#4A403A]">Phí dịch vụ (đồng/tháng)</label>
                            <input type="text" inputmode="numeric" id="service_fee" name="service_fee"
                                value="{{ old('service_fee') }}" min="0" step="1"
                                placeholder="Ví dụ: 50000"
                                class="w-full rounded-xl border border-[#DED0C2] bg-white px-4 py-3 text-sm outline-none focus:border-[#A6533C] focus:ring-4 focus:ring-[#E8DCCF]">
                            @error('service_fee')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                <div class="mb-8">
                    <label for="images" class="mb-2 block text-sm font-bold text-[#4A403A]">
                        Hình ảnh nhà trọ
                    </label>

<div class="mt-3">
    <label for="images"
           class="inline-flex cursor-pointer items-center gap-2 rounded-xl bg-[#873E2D] px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#703A2C]">
        <span aria-hidden="true" class="text-xl font-bold leading-none">＋</span>
        Chọn hình ảnh
    </label>
<input
                        type="file"
                        id="images"
                        name="images[]"
                        accept=".jpg,.jpeg,.png,.webp"
                        multiple
                        class="sr-only">
    <p id="images-selected" class="mt-2 text-xs leading-6 text-[#F7F3EC]0">
        Chưa có hình ảnh nào được chọn.
    </p>
</div>

                    <p class="mt-2 text-xs text-[#F7F3EC]0">
                        Có thể chọn tối đa 5 ảnh, mỗi ảnh không quá 5 MB. Định dạng JPG, JPEG, PNG hoặc WEBP.
                    </p>
                    <p id="image-message" class="mt-2 text-sm text-red-600"></p>
                    <div id="image-preview" class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4"></div>
                </div>

                <div class="mb-8">
                    <label for="description" class="mb-2 block text-sm font-bold text-[#4A403A]">
                        Mô tả nhà trọ
                    </label>
                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        placeholder="Nhập thông tin giới thiệu về nhà trọ, vị trí, tiện ích hoặc các đặc điểm nổi bật..."
                        class="w-full resize-y rounded-xl border border-[#DED0C2] bg-white px-4 py-3 text-sm outline-none transition focus:border-[#A6533C] focus:ring-4 focus:ring-[#E8DCCF]">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-[#F1EAE1] pt-6 sm:flex-row sm:justify-end">
                    <a href="{{ route('nha-tro.index') }}"
                        class="inline-flex items-center justify-center rounded-xl border border-[#DED0C2] px-6 py-3 text-sm font-semibold text-[#655B54] transition hover:bg-[#F7F3EC]">
                        Quay lại
                    </a>

                    <button type="submit"
                        style="display:inline-flex;align-items:center;justify-content:center;gap:10px;background:#A6533C;color:#fff;padding:13px 28px;border:0;border-radius:12px;font-size:14px;font-weight:700;box-shadow:0 5px 12px rgba(166,83,60,.22);cursor:pointer">
                        <span aria-hidden="true" style="display:inline-flex;align-items:center;justify-content:center;width:23px;height:23px;border-radius:50%;background:#fff;color:#A6533C;font-size:19px;line-height:1">+</span>
                        <span>Lưu nhà trọ</span>
                    </button>
                </div>
            </form>
        </section>

        </div>
    </main>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('images');
    const preview = document.getElementById('image-preview');
    const message = document.getElementById('image-message');
    const display = document.getElementById('images-selected');

    if (!input || !preview || !message || !display) return;

    let selectedFiles = [];
    let isProcessing = false;
    const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    const maxSize = 5 * 1024 * 1024;

    async function areFilesEqual(firstFile, secondFile) {
        if (firstFile.size !== secondFile.size) return false;

        const [firstBuffer, secondBuffer] = await Promise.all([
            firstFile.arrayBuffer(),
            secondFile.arrayBuffer()
        ]);

        const firstBytes = new Uint8Array(firstBuffer);
        const secondBytes = new Uint8Array(secondBuffer);

        for (let i = 0; i < firstBytes.length; i++) {
            if (firstBytes[i] !== secondBytes[i]) return false;
        }

        return true;
    }

    function syncInput() {
        const dataTransfer = new DataTransfer();
        selectedFiles.forEach(item => dataTransfer.items.add(item.file));
        input.files = dataTransfer.files;
    }

    function renderPreview() {
        preview.innerHTML = '';

        display.textContent = selectedFiles.length
            ? 'Đã chọn ' + selectedFiles.length + '/5 hình ảnh.'
            : 'Chưa có hình ảnh nào được chọn.';

        selectedFiles.forEach((item, index) => {
            const wrapper = document.createElement('div');
            wrapper.className = 'overflow-hidden rounded-xl border border-[#E8DCCF] bg-[#F7F3EC]';

            const image = document.createElement('img');
            image.src = item.preview;
            image.alt = 'Ảnh xem trước ' + (index + 1);
            image.className = 'h-32 w-full object-cover';

            const removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.textContent = 'Xóa ảnh';
            removeButton.className = 'w-full px-2 py-2 text-xs font-semibold text-red-600 hover:bg-red-50';

            removeButton.addEventListener('click', function () {
                URL.revokeObjectURL(selectedFiles[index].preview);
                selectedFiles.splice(index, 1);
                syncInput();
                message.textContent = '';
                renderPreview();
            });

            wrapper.appendChild(image);
            wrapper.appendChild(removeButton);
            preview.appendChild(wrapper);
        });
    }

    input.addEventListener('change', async function () {
        if (isProcessing) return;

        const incomingFiles = Array.from(input.files || []);
        if (!incomingFiles.length) return;

        isProcessing = true;
        input.disabled = true;
        message.textContent = '';

        try {
            const newFiles = [];
            let duplicateFound = false;

            for (const file of incomingFiles) {
                if (!allowedTypes.includes(file.type) || file.size > maxSize) {
                    throw new Error('Ảnh phải có định dạng JPG, JPEG, PNG, WEBP và dung lượng không quá 5 MB.');
                }

                let isDuplicate = false;

                for (const item of selectedFiles) {
                    if (await areFilesEqual(file, item.file)) {
                        isDuplicate = true;
                        break;
                    }
                }

                if (!isDuplicate) {
                    for (const item of newFiles) {
                        if (await areFilesEqual(file, item.file)) {
                            isDuplicate = true;
                            break;
                        }
                    }
                }

                if (isDuplicate) {
                    duplicateFound = true;
                    continue;
                }

                newFiles.push({ file: file });
            }

            if (selectedFiles.length + newFiles.length > 5) {
                throw new Error('Mỗi nhà trọ chỉ được chọn tối đa 5 ảnh.');
            }

            if (duplicateFound) {
                message.textContent = 'Ảnh này đã được chọn trước đó. Ảnh trùng không được thêm vào.';
            }

            newFiles.forEach(item => {
                item.preview = URL.createObjectURL(item.file);
                selectedFiles.push(item);
            });

            syncInput();
            renderPreview();
        } catch (error) {
            message.textContent = error.message;
            syncInput();
        } finally {
            input.disabled = false;
            isProcessing = false;
        }
    });
});
</script>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const fields = ['electricity_price', 'water_price', 'service_fee'];

    fields.forEach(function (id) {
        const input = document.getElementById(id);
        if (!input) return;

        input.addEventListener('input', function () {
            const digits = this.value.replace(/\D/g, '');
            this.value = digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        });
    });

    const form = document.getElementById('electricity_price')?.closest('form');
    if (form) {
        form.addEventListener('submit', function () {
            fields.forEach(function (id) {
                const input = document.getElementById(id);
                if (input) input.value = input.value.replace(/\D/g, '');
            });
        });
    }
});
</script>

</body>
</html>
