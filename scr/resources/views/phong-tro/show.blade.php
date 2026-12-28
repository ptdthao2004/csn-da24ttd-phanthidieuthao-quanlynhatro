<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết phòng trọ | Nhà Trọ TVU</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 text-slate-800">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#873E2D] text-white shadow-sm">
                    <span class="material-symbols-outlined text-[20px]">apartment</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-base font-bold tracking-tight text-[#873E2D]">Nhà Trọ TVU</span>
                    <span class="text-xs text-slate-500">Hệ Thống Quản Lý</span>
                </div>
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-5 py-8 lg:px-8 lg:py-10">
        <div class="mb-7 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="mb-2 text-sm font-semibold text-[#873E2D]">NHÀ TRỌ TVU / CHI TIẾT PHÒNG</p>
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 md:text-3xl">
                    Thông tin chi tiết phòng trọ
                </h1>
                <p class="mt-2 text-sm text-slate-500">
                    Xem thông tin phòng và gửi yêu cầu liên hệ trực tiếp đến chủ trọ.
                </p>
            </div>

            <div class="flex flex-col gap-2 sm:flex-row lg:shrink-0">
                @auth
                    @if (
                        auth()->user()->role === 'landlord' &&
                        (int) ($phongTro->nhaTro->user_id ?? 0) === (int) auth()->id()
                    )
                        <a href="{{ route('phong-tro.edit', $phongTro->id) }}"
                           class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-xl bg-amber-500 px-4 text-sm font-bold text-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:bg-amber-600 hover:shadow-md sm:w-[200px]">
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                 stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 20h9"/>
                                <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                            </svg>
                            Chỉnh sửa phòng trọ
                        </a>
                    @endif
                @endauth

                <a href="{{ route('home') }}"
                   class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-xl bg-[#F7F3EC] px-4 text-sm font-semibold text-[#873E2D] transition duration-200 hover:bg-[#E8DCCF] sm:w-[200px]">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round"
                         stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 12H5"/>
                        <path d="m12 19-7-7 7-7"/>
                    </svg>
                    Quay lại tìm phòng
                </a>
            </div>
        </div>
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 items-start gap-6 lg:gap-8">
            <!-- Thông tin phòng -->
            <section class="overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-md shadow-slate-200/60 ">

                <!-- Tiêu đề và trạng thái -->
                <div class="p-6">
                    <div class="mb-3 flex items-center justify-between gap-2">


                        @switch($phongTro->status)
                            @case('con_phong')
                                <span class="shrink-0 rounded-full bg-green-50 px-3 py-1 text-[11px] font-bold text-green-700">
                                    ● Còn phòng
                                </span>
                                @break
                            @case('da_thue')
                                <span class="shrink-0 rounded-full bg-red-50 px-3 py-1 text-[11px] font-bold text-red-700">
                                    ● Đã thuê
                                </span>
                                @break
                            @default
                                <span class="shrink-0 rounded-full bg-slate-100 px-3 py-1 text-[11px] font-bold text-slate-600">
                                    ● Ngừng kinh doanh
                                </span>
                        @endswitch
                    </div>

                    <div class="flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <h2 class="text-2xl font-extrabold text-slate-900">
                                {{ $phongTro->room_name }}
                            </h2>
                            <p class="mt-1 truncate text-sm font-medium text-slate-500">
                                <span class="mr-1 text-[#A6533C]">⌂</span>
                                {{ $phongTro->nhaTro->name ?? 'Chưa cập nhật tên nhà trọ' }}
                            </p>
                        </div>
                    </div>

                </div>

                <!-- Hình ảnh phòng -->
                <div class="px-6 pb-6">
                    <div class="mb-3 flex items-center justify-between">
                        <h3 class="text-sm font-bold text-slate-800">Hình ảnh phòng trọ</h3>
                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">
                            {{ $phongTro->hinhAnhs->count() }} hình ảnh
                        </span>
                    </div>

                    @php($mainImage = $phongTro->hinhAnhs->first())

                    @if ($mainImage)
                        <button type="button"
                                data-gallery-item
                                data-gallery-index="0"
                                data-gallery-src="{{ \Illuminate\Support\Facades\Storage::url($mainImage->image_path) }}"
                                aria-label="Xem ảnh phòng trọ"
                                class="group relative block h-64 w-full overflow-hidden rounded-2xl bg-slate-100 focus:outline-none focus:ring-4 focus:ring-[#DED0C2] sm:h-80 lg:h-[460px]">
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($mainImage->image_path) }}"
                                 alt="Phòng {{ $phongTro->room_name }}"
                                 class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            <span class="absolute bottom-2 right-2 rounded-lg bg-white/95 px-3 py-1.5 text-[11px] font-bold text-slate-800 shadow">
                                Xem tất cả ảnh ↗
                            </span>
                        </button>

                        @if ($phongTro->hinhAnhs->count() > 1)
                            <div class="mt-2 grid grid-cols-5 gap-2">
                                @foreach ($phongTro->hinhAnhs->skip(1) as $index => $image)
                                    <button type="button"
                                            data-gallery-item
                                            data-gallery-index="{{ $index + 1 }}"
                                            data-gallery-src="{{ \Illuminate\Support\Facades\Storage::url($image->image_path) }}"
                                            aria-label="Xem hình ảnh {{ $index + 2 }}"
                                            class="group aspect-[4/3] overflow-hidden rounded-xl bg-slate-100 focus:outline-none focus:ring-2 focus:ring-[#C9A99A]">
                                        <img src="{{ \Illuminate\Support\Facades\Storage::url($image->image_path) }}"
                                             alt="Hình ảnh phòng {{ $phongTro->room_name }} - {{ $index + 2 }}"
                                             loading="lazy"
                                             class="h-full w-full object-cover transition duration-300 group-hover:scale-110">
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    @else
                        <div class="flex h-64 items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-slate-50 sm:h-80 lg:h-[420px]">
                            <p class="text-xs text-slate-500">Phòng trọ chưa có hình ảnh.</p>
                        </div>
                    @endif
                </div>

                <!-- Thông tin ngắn gọn -->
                <div class="border-t border-slate-100 px-6 py-5">
                    <div class="grid grid-cols-2 gap-3">
                        <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4 shadow-sm">
                            <p class="text-xs font-medium text-slate-500">Diện tích</p>
                            <p class="mt-1 text-sm font-bold text-slate-800">
                                {{ $phongTro->area ? $phongTro->area . ' m²' : 'Chưa cập nhật' }}
                            </p>
                        </div>

                        <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4 shadow-sm">
                            <p class="text-xs font-medium text-slate-500">Tiện ích</p>
                            @if (filled($phongTro->amenities))
                                <div class="mt-2 flex flex-wrap gap-2">
                                    @foreach (preg_split('/[,;|、\\n]+/', (string) $phongTro->amenities) as $amenity)
                                        @if (trim($amenity) !== '')
                                            <span class="inline-flex items-center rounded-lg border border-[#E8DCCF] bg-[#F7F3EC] px-2.5 py-1 text-xs font-semibold text-[#873E2D]">
                                                <span class="mr-1">✦</span>{{ trim($amenity) }}
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            @else
                                <p class="mt-2 text-xs font-medium text-slate-400">Chủ trọ chưa cập nhật tiện ích</p>
                            @endif
                        </div>
                        <div class="col-span-2 flex items-center rounded-2xl border border-[#E8DCCF] bg-gradient-to-r from-[#F7F3EC] to-[#F7F3EC] px-5 py-4 shadow-sm">
                            <div>
                                <p class="text-[11px] font-bold tracking-wide text-slate-500">
                                    GIÁ THUÊ / THÁNG
                                </p>
                                <p class="mt-1 text-2xl font-extrabold tracking-tight text-[#873E2D] md:text-3xl">
                                    {{ number_format((float) $phongTro->price, 0, ',', '.') }}
                                    <span class="text-sm font-bold">VNĐ</span>
                                </p>
                            </div>
                        </div>

                        <div class="col-span-2 rounded-2xl border border-slate-100 bg-slate-50 p-4 shadow-sm">
                            <p class="text-xs font-medium text-slate-500">Địa chỉ</p>
                            <p class="mt-1 text-sm font-semibold leading-5 text-slate-800">
                                {{ $phongTro->nhaTro->address ?? 'Chưa cập nhật địa chỉ' }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            @if (!auth()->check() || auth()->user()->role === 'student')
            <!-- Nút đặt phòng và liên hệ -->
            <section class="lg:col-span-2">
                <div class="grid grid-cols-2 gap-3 sm:gap-4">
                    @if ($phongTro->status === 'con_phong')
                        <button type="button" onclick="openRoomRequestModal('booking-request-modal')"
                            class="flex min-h-14 items-center justify-center gap-2 rounded-xl bg-[#873E2D] px-3 py-3 text-sm font-bold text-white shadow-md transition hover:bg-[#703A2C] sm:px-5">
                            <span>Đặt phòng</span>
                        </button>
                        <button type="button" onclick="openRoomRequestModal('contact-request-modal')"
                            class="flex min-h-14 items-center justify-center gap-2 rounded-xl border border-[#DED0C2] bg-white px-3 py-3 text-sm font-bold text-[#873E2D] shadow-sm transition hover:bg-[#F7F3EC] sm:px-5">
                            <span>Liên hệ chủ trọ</span>
                        </button>
                    @else
                        <button type="button" onclick="openRoomRequestModal('contact-request-modal')"
                            class="col-span-2 flex min-h-14 items-center justify-center rounded-xl bg-[#873E2D] px-5 py-3 text-sm font-bold text-white shadow-md transition hover:bg-[#703A2C]">
                            Liên hệ khi có phòng trống
                        </button>
                    @endif
                </div>
            </section>

            @elseif (auth()->check() && auth()->user()->role === 'landlord')
                <section class="lg:col-span-2 rounded-2xl border border-[#E8DCCF] bg-[#F7F3EC] p-5 sm:p-6">
                    @if ((int) ($phongTro->nhaTro->user_id ?? 0) === (int) auth()->id())
                        <p class="text-sm font-bold text-[#873E2D]">Đây là phòng trọ thuộc nhà trọ do bạn quản lý.</p>
                        <p class="mt-1 text-sm text-slate-600">Bạn có thể sử dụng nút Chỉnh sửa phòng trọ phía trên để cập nhật phòng.</p>
                    @else
                        <p class="text-sm font-bold text-[#873E2D]">Bạn đang đăng nhập với vai trò Chủ trọ.</p>
                        <p class="mt-1 text-sm text-slate-600">Chức năng liên hệ và gửi yêu cầu thuê phòng dành cho sinh viên.</p>
                    @endif
                </section>
            @elseif (auth()->check() && auth()->user()->role === 'admin')
                <section class="lg:col-span-2 rounded-2xl border border-[#E8DCCF] bg-[#F7F3EC] p-5 sm:p-6">
                    <p class="text-sm font-bold text-[#873E2D]">Bạn đang đăng nhập với vai trò Quản trị viên.</p>
                </section>
            @endif
                        @if (!auth()->check() || auth()->user()->role === 'student')
<!-- Popup đặt phòng -->
            @if ($phongTro->status === 'con_phong')
                <div id="booking-request-modal"
                     class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-slate-900/60 p-3 backdrop-blur-sm sm:p-5"
                     role="dialog" aria-modal="true">
                    <div class="my-auto max-h-[92vh] w-full max-w-xl overflow-y-auto rounded-3xl bg-white shadow-2xl">
                        <div class="bg-gradient-to-r from-[#873E2D] to-[#F7F3EC]0 px-6 py-6 text-white sm:px-8">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-xs font-bold tracking-wider text-[#E8DCCF]">NHÀ TRỌ TVU</p>
                                    <h2 class="mt-2 text-xl font-extrabold">Xác nhận đặt giữ chỗ phòng {{ $phongTro->room_name }}</h2>
                                    <p class="mt-2 text-sm text-[#E8DCCF]">Vui lòng cung cấp thông tin để chủ trọ xác nhận yêu cầu của bạn.</p>
                                </div>
                                <button type="button" onclick="closeRoomRequestModal('booking-request-modal')"
                                    class="rounded-lg px-3 py-1 text-2xl text-white hover:bg-white/15" aria-label="Đóng">×</button>
                            </div>
                        </div>
                        <div class="space-y-5 p-6 sm:p-8">
                            <div class="rounded-xl border border-[#E8DCCF] bg-[#F7F3EC] p-4 text-sm">
                                <p class="font-bold text-[#4A2C24]">Phòng {{ $phongTro->room_name }}</p>
                                <p class="mt-1 text-slate-600">Giá thuê: {{ number_format((float) $phongTro->price, 0, ',', '.') }} VNĐ/tháng</p>
                                <p class="mt-1 text-slate-600">Địa chỉ: {{ $phongTro->nhaTro->address ?? 'Chưa cập nhật' }}</p>
                            </div>
                            @if ($errors->any() && old('request_type') === 'dat_phong')
                                <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                                    @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                                </div>
                            @endif
                            <form action="{{ route('phong-tro.yeu-cau.store', $phongTro) }}" method="POST" class="space-y-4">
                                @csrf
                                <input type="hidden" name="request_type" value="dat_phong">
                                <div>
                                    <label for="booking-contact-name" class="mb-2 block text-sm font-semibold">Họ và tên <span class="text-red-500">*</span></label>
                                    <input id="booking-contact-name" name="contact_name" value="{{ old('contact_name') }}" required maxlength="100" autocomplete="name"
                                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-[#A6533C] focus:ring-4 focus:ring-[#E8DCCF]" placeholder="Nhập họ và tên">
                                </div>
                                <div>
                                    <label for="booking-contact-phone" class="mb-2 block text-sm font-semibold">Số điện thoại</label>
                                    <input id="booking-contact-phone" name="contact_phone" type="tel" value="{{ old('contact_phone') }}" maxlength="20" autocomplete="tel"
                                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-[#A6533C] focus:ring-4 focus:ring-[#E8DCCF]" placeholder="Nhập số điện thoại">
                                </div>
                                <div>
                                    <label for="booking-contact-email" class="mb-2 block text-sm font-semibold">Địa chỉ email</label>
                                    <input id="booking-contact-email" name="contact_email" type="email" value="{{ old('contact_email') }}" maxlength="255" autocomplete="email"
                                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-[#A6533C] focus:ring-4 focus:ring-[#E8DCCF]" placeholder="example@email.com">
                                    <p class="mt-2 text-xs text-slate-500">Vui lòng cung cấp email hoặc số điện thoại.</p>
                                </div>
                                <div>
                                    <label for="booking-message" class="mb-2 block text-sm font-semibold">Nội dung yêu cầu</label>
                                    <textarea id="booking-message" name="message" rows="3" maxlength="3000" required
                                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-[#A6533C] focus:ring-4 focus:ring-[#E8DCCF]">{{ old('message', 'Tôi muốn đặt giữ chỗ phòng ' . $phongTro->room_name . '. Vui lòng liên hệ và xác nhận thông tin với tôi.') }}</textarea>
                                </div>
                                <p class="text-xs leading-5 text-slate-500">Đây là yêu cầu đặt giữ chỗ chờ chủ trọ xác nhận, không phải xác nhận thuê phòng tự động.</p>
                                <button type="submit" class="w-full rounded-xl bg-[#873E2D] px-5 py-3.5 text-sm font-bold text-white hover:bg-[#703A2C]">Gửi yêu cầu đặt phòng</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Popup liên hệ tư vấn -->
            <div id="contact-request-modal"
                 class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-slate-900/60 p-3 backdrop-blur-sm sm:p-5"
                 role="dialog" aria-modal="true" aria-labelledby="contact-modal-title">
                <div class="my-auto max-h-[92vh] w-full max-w-xl overflow-y-auto rounded-3xl bg-white shadow-2xl">

                    <div class="relative overflow-hidden bg-gradient-to-br from-[#A6533C] via-[#9A5B45] to-[#873E2D] px-6 py-6 sm:px-8">
                        <div class="absolute -right-8 -top-12 h-40 w-40 rounded-full bg-white/10"></div>
                        <div class="absolute -bottom-16 right-24 h-36 w-36 rounded-full bg-white/10"></div>

                        <div class="relative flex items-start justify-between gap-4">
                            <div>
                                <div class="mb-3 inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1.5 text-xs font-semibold text-[#FFF8EF]">
                                    <span class="material-symbols-outlined text-base">home</span>
                                    NHÀ TRỌ TVU
                                </div>
                                <h2 id="contact-modal-title" class="text-2xl font-extrabold tracking-tight text-[#FFF8EF]">
                                    Gửi yêu cầu liên hệ
                                </h2>
                                <p class="mt-2 max-w-sm text-sm leading-6 text-[#E8DCCF]">
                                    Để lại thông tin để chủ trọ có thể tiếp nhận và liên hệ lại với bạn.
                                </p>
                            </div>

                            <button type="button"
                                    onclick="closeRoomRequestModal('contact-request-modal')"
                                    class="rounded-xl p-2 text-[#E8DCCF] transition hover:bg-white/15 hover:text-[#FFF8EF]"
                                    aria-label="Đóng">
                                <span class="material-symbols-outlined text-2xl">close</span>
                            </button>
                        </div>
                    </div>

                    <div class="space-y-6 px-5 py-6 sm:px-8">

                        <section>
                            <div class="mb-3 flex items-center gap-2">
                                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#F7F3EC] text-sm font-bold text-[#A6533C]">01</span>
                                <h3 class="text-sm font-bold uppercase tracking-wide text-[#4A2C24]">
                                    Phòng bạn quan tâm
                                </h3>
                            </div>

                            <div class="flex items-center gap-3 rounded-2xl border border-[#E8DCCF] bg-[#F7F3EC] p-4">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white text-[#A6533C] shadow-sm">
                                    <span class="material-symbols-outlined text-2xl">apartment</span>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-medium text-[#8B7568]">Bạn đang quan tâm đến</p>
                                    <p class="mt-1 break-words font-bold text-[#4A2C24]">
                                        Phòng {{ $phongTro->room_name }}
                                    </p>
                                    <p class="mt-1 text-xs text-[#8B7568]">
                                        {{ $phongTro->nhaTro->address ?? 'Chưa cập nhật địa chỉ' }}
                                    </p>
                                </div>
                            </div>
                        </section>

                        @if ($errors->any() && old('request_type') === 'lien_he')
                            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                                @foreach ($errors->all() as $error)
                                    <p>{{ $error }}</p>
                                @endforeach
                            </div>
                        @endif

                        <form action="{{ route('phong-tro.yeu-cau.store', $phongTro) }}"
                              method="POST"
                              class="space-y-6">
                            @csrf
                            <input type="hidden" name="request_type" value="lien_he">

                            <section class="space-y-4">
                                <div class="flex items-center gap-2">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#F7F3EC] text-sm font-bold text-[#A6533C]">02</span>
                                    <h3 class="text-sm font-bold uppercase tracking-wide text-[#4A2C24]">
                                        Thông tin liên hệ
                                    </h3>
                                </div>

                                <div>
                                    <label for="consult-contact-name" class="mb-2 block text-sm font-semibold text-[#5B463C]">
                                        Họ và tên <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xl text-[#9A8173]">person</span>
                                        <input id="consult-contact-name"
                                               name="contact_name"
                                               value="{{ old('contact_name') }}"
                                               required maxlength="100" autocomplete="name"
                                               class="w-full rounded-xl border border-[#E8DCCF] bg-[#FCFAF7] py-3 pl-11 pr-4 text-sm text-[#4A2C24] outline-none transition placeholder:text-[#B7A69A] focus:border-[#873E2D] focus:bg-white focus:ring-4 focus:ring-[#E8DCCF]"
                                               placeholder="Nhập họ và tên của bạn">
                                    </div>
                                    @error('contact_name')
                                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="consult-contact-email" class="mb-2 block text-sm font-semibold text-[#5B463C]">Email</label>
                                        <div class="relative">
                                            <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xl text-[#9A8173]">mail</span>
                                            <input id="consult-contact-email"
                                                   name="contact_email"
                                                   type="email"
                                                   value="{{ old('contact_email') }}"
                                                   class="w-full rounded-xl border border-[#E8DCCF] bg-[#FCFAF7] py-3 pl-11 pr-3 text-sm text-[#4A2C24] outline-none transition placeholder:text-[#B7A69A] focus:border-[#873E2D] focus:bg-white focus:ring-4 focus:ring-[#E8DCCF]"
                                                   placeholder="Email của bạn">
                                        </div>
                                        @error('contact_email')
                                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="consult-contact-phone" class="mb-2 block text-sm font-semibold text-[#5B463C]">Số điện thoại</label>
                                        <div class="relative">
                                            <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xl text-[#9A8173]">call</span>
                                            <input id="consult-contact-phone"
                                                   name="contact_phone"
                                                   type="tel"
                                                   value="{{ old('contact_phone') }}"
                                                   class="w-full rounded-xl border border-[#E8DCCF] bg-[#FCFAF7] py-3 pl-11 pr-3 text-sm text-[#4A2C24] outline-none transition placeholder:text-[#B7A69A] focus:border-[#873E2D] focus:bg-white focus:ring-4 focus:ring-[#E8DCCF]"
                                                   placeholder="Số điện thoại">
                                        </div>
                                        @error('contact_phone')
                                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="flex items-start gap-2 rounded-xl bg-[#F7F3EC] px-3.5 py-3 text-xs leading-5 text-[#6B4636]">
                                    <span class="material-symbols-outlined mt-0.5 text-base">info</span>
                                    <p>Vui lòng cung cấp ít nhất email hoặc số điện thoại để chủ trọ có thể liên hệ với bạn.</p>
                                </div>
                            </section>

                            <section class="space-y-3">
                                <div class="flex items-center gap-2">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#F7F3EC] text-sm font-bold text-[#A6533C]">03</span>
                                    <h3 class="text-sm font-bold uppercase tracking-wide text-[#4A2C24]">
                                        Nội dung trao đổi
                                    </h3>
                                </div>

                                <div>
                                    <label for="consult-message" class="mb-2 block text-sm font-semibold text-[#5B463C]">
                                        Bạn muốn trao đổi điều gì? <span class="text-red-500">*</span>
                                    </label>
                                    <textarea id="consult-message"
                                              name="message"
                                              rows="4"
                                              required maxlength="3000"
                                              class="w-full resize-y rounded-xl border border-[#E8DCCF] bg-[#FCFAF7] px-4 py-3 text-sm leading-6 text-[#4A2C24] outline-none transition placeholder:text-[#B7A69A] focus:border-[#873E2D] focus:bg-white focus:ring-4 focus:ring-[#E8DCCF]"
                                              placeholder="Ví dụ: Tôi muốn hỏi thêm về giá thuê, tiện ích và thời gian có thể đến xem phòng...">{{ old('message') }}</textarea>
                                    @error('message')
                                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </section>

                            @error('request_type')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror

                            <div class="flex flex-col-reverse gap-3 border-t border-[#E8DCCF] pt-5 sm:flex-row sm:justify-end">
                                <button type="button"
                                        onclick="closeRoomRequestModal('contact-request-modal')"
                                        class="inline-flex items-center justify-center rounded-xl border border-[#E8DCCF] px-5 py-3 text-sm font-bold text-[#6B5145] transition hover:bg-[#FCFAF7]">
                                    Hủy
                                </button>
                                <button type="submit"
                                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#A6533C] px-6 py-3 text-sm font-bold text-white shadow-lg shadow-[#A6533C]/20 transition hover:-translate-y-0.5 hover:bg-[#873E2D]">
                                    <span class="material-symbols-outlined text-lg">send</span>
                                    Gửi yêu cầu liên hệ
                                </button>
                            </div>
                        </form>

                        <div class="flex items-center justify-center gap-2 text-center text-xs text-[#9A8173]">
                            <span class="material-symbols-outlined text-base">verified_user</span>
                            Thông tin được gửi đến chủ trọ để tiếp nhận yêu cầu liên hệ.
                        </div>
                    </div>
                </div>
            </div>

                        @endif

<script>
                function openRoomRequestModal(id) {
                    const modal = document.getElementById(id);
                    if (!modal) return;
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                    document.body.classList.add('overflow-hidden');
                }

                function closeRoomRequestModal(id) {
                    const modal = document.getElementById(id);
                    if (!modal) return;
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                    document.body.classList.remove('overflow-hidden');
                }

                document.querySelectorAll('#booking-request-modal, #contact-request-modal').forEach(function (modal) {
                    modal.addEventListener('click', function (event) {
                        if (event.target === modal) closeRoomRequestModal(modal.id);
                    });
                });

                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape') {
                        closeRoomRequestModal('booking-request-modal');
                        closeRoomRequestModal('contact-request-modal');
                    }
                });

                @if ($errors->any() && in_array(old('request_type'), ['lien_he', 'dat_phong'], true))
                    window.addEventListener('DOMContentLoaded', function () {
                        openRoomRequestModal(@json(old('request_type') === 'dat_phong' ? 'booking-request-modal' : 'contact-request-modal'));
                    });
                @endif
            </script>

        </div>


    </main>


    <!-- Cửa sổ xem hình ảnh -->
    <dialog id="room-image-dialog"
            class="m-auto max-h-[95vh] w-[min(96vw,1100px)] max-w-none overflow-hidden rounded-2xl bg-slate-950 p-0 text-white backdrop:bg-slate-950/90">
        <div class="flex items-center justify-between border-b border-white/10 px-4 py-3">
            <p id="gallery-counter" class="text-sm font-semibold">Hình ảnh</p>
            <button type="button" id="gallery-close"
                    class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-xl hover:bg-white/20"
                    aria-label="Đóng cửa sổ">×</button>
        </div>

        <div class="relative flex min-h-[260px] items-center justify-center overflow-hidden bg-black"
             style="height: min(72vh, 720px);">
            <button type="button" id="gallery-prev"
                    class="absolute left-3 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-black/60 text-2xl hover:bg-black/80"
                    aria-label="Ảnh trước">‹</button>

            <img id="gallery-large-image" src="" alt="Hình ảnh phòng trọ"
                 class="max-h-full max-w-full object-contain transition-transform duration-200"
                 style="transform: scale(1);">

            <button type="button" id="gallery-next"
                    class="absolute right-3 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-black/60 text-2xl hover:bg-black/80"
                    aria-label="Ảnh tiếp theo">›</button>
        </div>

        <div class="flex flex-wrap items-center justify-center gap-3 px-4 py-4">
            <button type="button" id="gallery-zoom-out"
                    class="rounded-lg bg-white/10 px-4 py-2 text-sm font-semibold hover:bg-white/20">− Thu nhỏ</button>
            <button type="button" id="gallery-zoom-reset"
                    class="rounded-lg bg-white/10 px-4 py-2 text-sm font-semibold hover:bg-white/20">Đặt lại</button>
            <button type="button" id="gallery-zoom-in"
                    class="rounded-lg bg-white/10 px-4 py-2 text-sm font-semibold hover:bg-white/20">+ Phóng to</button>
        </div>
    </dialog>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const items = Array.from(document.querySelectorAll('[data-gallery-item]'));
            const dialog = document.getElementById('room-image-dialog');

            if (!items.length || !dialog) return;

            const largeImage = document.getElementById('gallery-large-image');
            const counter = document.getElementById('gallery-counter');
            const prevButton = document.getElementById('gallery-prev');
            const nextButton = document.getElementById('gallery-next');

            let currentIndex = 0;
            let zoom = 1;

            function resetZoom() {
                zoom = 1;
                largeImage.style.transform = 'scale(1)';
            }

            function showImage(index) {
                currentIndex = (index + items.length) % items.length;

                largeImage.src = items[currentIndex].dataset.gallerySrc;
                largeImage.alt = 'Hình ảnh phòng trọ ' + (currentIndex + 1);
                counter.textContent = 'Hình ảnh ' + (currentIndex + 1) + ' / ' + items.length;

                resetZoom();

                prevButton.classList.toggle('hidden', items.length < 2);
                nextButton.classList.toggle('hidden', items.length < 2);
            }

            items.forEach(function (item) {
                item.addEventListener('click', function () {
                    showImage(Number(item.dataset.galleryIndex));
                    dialog.showModal();
                });
            });

            prevButton.addEventListener('click', function () {
                showImage(currentIndex - 1);
            });

            nextButton.addEventListener('click', function () {
                showImage(currentIndex + 1);
            });

            document.getElementById('gallery-close').addEventListener('click', function () {
                dialog.close();
            });

            document.getElementById('gallery-zoom-in').addEventListener('click', function () {
                zoom = Math.min(zoom + 0.25, 4);
                largeImage.style.transform = 'scale(' + zoom + ')';
            });

            document.getElementById('gallery-zoom-out').addEventListener('click', function () {
                zoom = Math.max(zoom - 0.25, 1);
                largeImage.style.transform = 'scale(' + zoom + ')';
            });

            document.getElementById('gallery-zoom-reset').addEventListener('click', resetZoom);

            dialog.addEventListener('click', function (event) {
                if (event.target === dialog) dialog.close();
            });

            dialog.addEventListener('close', resetZoom);

            document.addEventListener('keydown', function (event) {
                if (!dialog.open) return;

                if (event.key === 'ArrowLeft') showImage(currentIndex - 1);
                if (event.key === 'ArrowRight') showImage(currentIndex + 1);
            });
        });
    </script>

    <footer class="mt-10 border-t border-slate-200 bg-white py-6">
        <p class="text-center text-xs text-slate-500">
            © {{ date('Y') }} Nhà Trọ TVU – Website quản lý nhà trọ sinh viên
        </p>
    </footer>
</body>
</html>
