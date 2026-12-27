<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cổng tìm kiếm phòng trọ sinh viên</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        primary: '#873E2D',
                        'primary-dark': '#1d4ed8',
                        surface: '#f8fafc',
                        ink: '#172554'
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }

        html {
            scroll-behavior: smooth;
        }

        /* Hiệu ứng banner trang chủ */
        @keyframes banner-fade-up {
            from {
                opacity: 0;
                transform: translateY(18px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes banner-image-zoom {
            from { transform: scale(1); }
            to { transform: scale(1.03); }
        }

        .banner-image-motion {
            animation: banner-image-zoom 15s ease-out forwards;
            transform-origin: center;
        }

        .banner-content-motion {
            opacity: 0;
            animation: banner-fade-up .7s ease-out .12s forwards;
        }

        .banner-card-motion {
            opacity: 0;
            animation: banner-fade-up .7s ease-out .28s forwards;
        }

        .banner-cta-motion {
            transition: transform .25s ease, background-color .3s ease,
                        color .3s ease, box-shadow .3s ease;
        }

        .banner-cta-motion:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, .3);
        }

        .banner-info-link {
            transition: color .25s ease, transform .25s ease;
        }

        .banner-info-link:hover {
            color: #873E2D;
            transform: translateY(-1px);
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }

            .banner-image-motion,
            .banner-content-motion,
            .banner-card-motion {
                animation: none;
                opacity: 1;
                transform: none;
            }

            .banner-cta-motion,
            .banner-info-link {
                transition: none;
            }
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .room-card { transition: transform .2s ease, box-shadow .2s ease; }
        .room-card:hover { transform: translateY(-4px); }
        .modal-backdrop { background: rgba(15, 23, 42, .58); }
    </style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">

@php
    $roomCount = $phongTros->count();
@endphp

<header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#873E2D] text-white shadow-sm">
                    <span class="material-symbols-outlined text-[20px]">apartment</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-base font-bold tracking-tight text-[#873E2D]">Nhà Trọ TVU</span>
                    <span class="text-xs text-slate-500">Hệ Thống Quản Lý</span>
                </div>
            </a>

        <nav class="hidden items-center gap-7 text-sm font-semibold text-slate-600 md:flex">
            <a href="{{ route('home') }}" class="text-[#873E2D]">Trang chủ</a>
            <a href="#tim-phong" class="transition hover:text-[#873E2D]">Tìm phòng trọ</a>
            <a href="#gioi-thieu" class="transition hover:text-[#873E2D]">Giới thiệu</a>
        </nav>

        <div class="flex items-center gap-2">
            @auth
                <a href="{{ route('dashboard') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-[#A6533C] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#873E2D]">
                    <span class="material-symbols-outlined text-lg">dashboard</span>
                    <span class="hidden sm:inline">Trang quản lý</span>
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-[#C9A99A] hover:bg-[#F7F3EC] hover:text-[#873E2D]">
                    <span class="material-symbols-outlined text-lg">login</span>
                    Đăng nhập
                </a>
            @endauth
        </div>
    </div>
</header>

<main>
    <section class="relative isolate overflow-hidden bg-[#302B28]">
    <div class="absolute inset-0 -z-20">
        <img
            src="{{ asset('imagesQLNT/banner-nha-tro.png') }}"
            alt="Khu nhà trọ với không gian sân vườn xanh mát"
            class="banner-image-motion h-full w-full object-cover object-center"
        >
    </div>

    <div class="absolute inset-0 -z-10" style="background: linear-gradient(90deg, rgba(24,18,14,0.82) 0%, rgba(24,18,14,0.45) 48%, rgba(24,18,14,0.08) 100%);"></div>

    <div class="relative mx-auto grid max-w-7xl items-center gap-7 px-4 py-12 sm:px-6 md:grid-cols-2 md:py-16 lg:px-8">
        <div class="banner-content-motion">
            <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-white/30 bg-white/15 px-3 py-1.5 text-xs font-medium text-white backdrop-blur-sm">
                <span class="material-symbols-outlined text-lg">school</span>
                Không gian tìm kiếm phòng trọ sinh viên
            </div>

            <h1 class="max-w-2xl text-3xl font-extrabold leading-tight tracking-tight text-white [text-shadow:0_2px_8px_rgba(0,0,0,0.65)] sm:text-4xl">
                Tìm phòng trọ phù hợp,
                <span class="text-[#F5D0A9]">bắt đầu cuộc sống mới</span>
            </h1>

            <p class="mt-3 max-w-xl text-sm leading-6 text-white [text-shadow:0_1px_5px_rgba(0,0,0,0.75)] sm:text-base">
                Tra cứu thông tin phòng trọ, tham khảo giá thuê và tiện ích.
                Gửi yêu cầu liên hệ trực tiếp đến chủ trọ ngay trên website.
            </p>

            <a href="#tim-phong"
               class="mt-5 inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 font-bold text-[#703A2C] transition duration-300 hover:-translate-y-0.5 hover:bg-[#7C3F2C] hover:text-white banner-cta-motion" style="box-shadow: 0 8px 20px rgba(0,0,0,0.25);">
                <span class="material-symbols-outlined">search</span>
                Khám phá phòng trọ
            </a>
        </div>

        <div class="hidden md:block banner-card-motion">
            <div class="rounded-2xl border border-white/35 bg-white/20 p-4 shadow-2xl backdrop-blur-md">
                <div class="rounded-xl p-5 shadow-lg backdrop-blur-md" style="background: rgba(255,255,255,0.78); border: 1px solid rgba(255,255,255,0.5); backdrop-filter: blur(12px);">
                    <div class="flex items-center gap-3">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#E8DCCF] text-[#873E2D]">
                            <span class="material-symbols-outlined text-2xl">apartment</span>
                        </div>
                        <div>
                            <div class="font-bold text-slate-900">Thông tin phòng trọ</div>
                            <div class="text-sm text-slate-500">Dữ liệu được cập nhật từ hệ thống</div>
                        </div>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-3">
                        <div class="rounded-lg bg-[#F7F3EC]/90 p-3">
                            <div class="text-sm text-slate-500">Phòng đang hiển thị</div>
                            <div class="mt-1 text-3xl font-extrabold text-[#873E2D]">{{ $roomCount }}</div>
                        </div>

                        <div class="rounded-lg bg-slate-50/90 p-3">
                            <div class="text-sm text-slate-500">Trạng thái</div>
                            <div class="mt-2 flex items-center gap-2 font-bold text-emerald-700">
                                <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                                Còn phòng
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 rounded-lg border border-slate-200/70 bg-white/70 p-3">
                        <a href="#tim-phong" class="flex items-center gap-2 text-sm text-slate-600 transition hover:text-[#873E2D] hover:underline banner-info-link">
                            <span class="material-symbols-outlined text-[#A6533C]">verified_user</span>
                            Cập nhật trực tiếp từ danh sách phòng trống
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

    <section id="tim-phong" class="mx-auto max-w-7xl scroll-mt-24 px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-7 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <div class="text-sm font-bold uppercase tracking-wider text-[#873E2D]">Khám phá nơi ở</div>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">Tìm phòng trọ sinh viên</h2>
                <p class="mt-2 text-sm text-slate-500">Tìm kiếm theo tên phòng, nhà trọ, địa chỉ hoặc mức giá.</p>
            </div>
            <div class="inline-flex items-center gap-2 self-start rounded-xl bg-[#F7F3EC] px-4 py-2.5 text-sm font-semibold text-[#873E2D] sm:self-auto">
                <span class="material-symbols-outlined">meeting_room</span>
                {{ $roomCount }} phòng đang hiển thị
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
            <div class="grid gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <label for="room-search" class="mb-2 block text-sm font-semibold text-slate-700">Từ khóa tìm kiếm</label>
                    <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 focus-within:border-[#B77A65] focus-within:ring-2 focus-within:ring-[#E8DCCF]">
                        <span class="material-symbols-outlined text-slate-400">search</span>
                        <input id="room-search" type="search" placeholder="Tên phòng, nhà trọ, địa chỉ..."
                               class="w-full border-0 bg-transparent py-3 text-sm outline-none focus:ring-0">
                    </div>
                </div>
                <div class="md:col-span-3">
                    <label for="price-filter" class="mb-2 block text-sm font-semibold text-slate-700">Mức giá thuê</label>
                    <select id="price-filter" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-3 text-sm outline-none focus:border-[#B77A65] focus:ring-2 focus:ring-[#E8DCCF]">
                        <option value="">Tất cả mức giá</option>
                        <option value="under1">Dưới 1 triệu</option>
                        <option value="1to2">Từ 1 - 2 triệu</option>
                        <option value="2to3">Từ 2 - 3 triệu</option>
                        <option value="3to5">Từ 3 - 5 triệu</option>

                    </select>
                </div>
                <div class="md:col-span-3">
                    <label for="area-filter" class="mb-2 block text-sm font-semibold text-slate-700">Diện tích</label>
                    <select id="area-filter" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-3 text-sm outline-none focus:border-[#B77A65] focus:ring-2 focus:ring-[#E8DCCF]">
                        <option value="">Tất cả diện tích</option>
                        <option value="under20">Dưới 20 m²</option>
                        <option value="20to30">Từ 20 - 30 m²</option>
                        <option value="over30">Trên 30 m²</option>
                    </select>
                </div>
            </div>
            <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                <p class="text-xs text-slate-500">Bộ lọc áp dụng trên danh sách phòng đang hiển thị.</p>
                <button id="reset-filters" type="button" class="inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-[#873E2D] transition hover:bg-[#F7F3EC]">
                    <span class="material-symbols-outlined text-lg">restart_alt</span>
                    Xóa bộ lọc
                </button>
            </div>
        </div>

        <div class="mb-5 mt-9 flex items-center justify-between gap-3">
            <h3 class="text-xl font-bold text-slate-900">Danh sách phòng trọ</h3>
            <span id="result-count" class="text-sm font-medium text-slate-500">{{ $roomCount }} kết quả</span>
        </div>

        @if ($phongTros->isNotEmpty())
            <div id="room-grid" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($phongTros as $phong)
                    @php
                        $gia = (float) $phong->price;
                        $dienTich = (float) $phong->area;
                        $tienIch = $phong->amenities;
                        if (is_string($tienIch)) {
                            $decodedTienIch = json_decode($tienIch, true);
                            if (json_last_error() === JSON_ERROR_NONE && is_array($decodedTienIch)) {
                                $tienIch = $decodedTienIch;
                            } else {
                                $tienIch = array_filter(array_map('trim', preg_split('/[,;|]/', $tienIch)));
                            }
                        }
                        if (!is_array($tienIch)) {
                            $tienIch = [];
                        }
                        $searchText = strtolower(
                            ($phong->room_name ?? '') . ' ' .
                            ($phong->nhaTro->name ?? '') . ' ' .
                            ($phong->nhaTro->address ?? '') . ' ' .
                            ($phong->description ?? '') . ' ' .
                            implode(' ', $tienIch)
                        );
                    @endphp

                    <article class="room-card group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm hover:shadow-xl"
                             data-search="{{ $searchText }}"
                             data-price="{{ $gia }}"
                             data-area="{{ $dienTich }}">
                        @php
                            $anhDaiDien = $phong->hinhAnhs->firstWhere('is_primary', true)
                                ?? $phong->hinhAnhs->first();
                        @endphp
                        <div class="relative h-48 overflow-hidden bg-gradient-to-br from-[#E8DCCF] via-slate-100 to-[#F7F3EC]">
                            @if ($anhDaiDien)
                                <img
                                    src="{{ asset('storage/' . $anhDaiDien->image_path) }}"
                                    alt="Ảnh phòng {{ $phong->room_name }}"
                                    class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                    loading="lazy"
                                >
                            @else
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <div class="flex h-16 w-16 items-center justify-center rounded-3xl bg-white text-[#A6533C] shadow-lg">
                                        <span class="material-symbols-outlined text-4xl">home</span>
                                    </div>
                                </div>
                            @endif

                            <div class="absolute left-4 top-4 inline-flex items-center gap-2 rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-bold text-emerald-800 shadow-sm">
                                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                Còn phòng
                            </div>

                            <div class="absolute bottom-4 right-4 rounded-lg bg-white/90 px-3 py-1.5 text-xs font-semibold text-slate-600 shadow-sm">
                                {{ $dienTich > 0 ? rtrim(rtrim(number_format($dienTich, 1, '.', ''), '0'), '.') . ' m²' : 'Chưa cập nhật diện tích' }}
                            </div>
                        </div>

                        <div class="flex flex-1 flex-col p-3">
    <div class="min-w-0">
        <h4 class="truncate text-sm font-bold text-slate-900 transition group-hover:text-[#873E2D]">
            {{ $phong->room_name }}
        </h4>

        <div class="mt-1 flex items-center gap-1 text-[11px] text-slate-500">
            <span class="material-symbols-outlined text-sm text-[#A6533C]">location_on</span>
            <span class="truncate">
                {{ $phong->nhaTro->name ?? 'Chưa cập nhật tên nhà trọ' }}
                · {{ $phong->nhaTro->address ?? 'Chưa cập nhật địa chỉ' }}
            </span>
        </div>
    </div>

    <div class="mt-2 text-base font-extrabold tracking-tight text-[#873E2D]">
        {{ number_format($gia, 0, ',', '.') }}
        <span class="text-[10px] font-semibold text-slate-500">đ/tháng</span>
    </div>

    @if (count($tienIch))
        <div class="mt-2 flex flex-wrap gap-1.5">
            @foreach (array_slice($tienIch, 0, 3) as $item)
                <span class="rounded-md bg-slate-100 px-2 py-1 text-[10px] font-medium text-slate-600">{{ $item }}</span>
            @endforeach
            @if (count($tienIch) > 3)
                <span class="rounded-md bg-[#F7F3EC] px-2 py-1 text-[10px] font-semibold text-[#873E2D]">+{{ count($tienIch) - 3 }}</span>
            @endif
        </div>
    @elseif ($phong->description)
        <p class="mt-2 line-clamp-1 text-xs text-slate-500">{{ $phong->description }}</p>
    @endif

    <div class="mt-auto grid grid-cols-2 gap-2 border-t border-slate-100 pt-2.5">
        <a href="{{ route('phong-tro.show', $phong) }}"
           class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-slate-100 px-2 py-2 text-xs font-bold text-slate-700 transition hover:bg-slate-200">
            <span class="material-symbols-outlined text-lg">visibility</span>
            Chi tiết
        </a>
        @if (auth()->check() && in_array(auth()->user()->role, ['admin', 'landlord'], true))
            <button type="button" disabled
                    title="Chức năng liên hệ dành cho sinh viên và khách."
                    class="inline-flex cursor-not-allowed items-center justify-center gap-1.5 rounded-lg bg-slate-200 px-2 py-2 text-xs font-bold text-slate-500 shadow-sm">
                <span class="material-symbols-outlined text-lg">lock</span>
                Liên hệ
            </button>
        @else
            <button type="button"
                    onclick="openContactModal({{ $phong->id }}, @js($phong->room_name))"
                    class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-[#A6533C] px-2 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#873E2D]">
                <span class="material-symbols-outlined text-lg">send</span>
                Liên hệ
            </button>
        @endif
    </div>
</div>

                    </article>
                @endforeach
            </div>
            <div id="no-filter-results" class="mt-6 hidden rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
                <span class="material-symbols-outlined text-5xl text-slate-300">search_off</span>
                <h3 class="mt-3 text-lg font-bold text-slate-800">Không tìm thấy phòng phù hợp</h3>
                <p class="mt-1 text-sm text-slate-500">Bạn hãy thử thay đổi từ khóa hoặc bộ lọc tìm kiếm.</p>
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-[#F7F3EC] text-[#A6533C]">
                    <span class="material-symbols-outlined text-4xl">home_work</span>
                </div>
                <h3 class="mt-5 text-xl font-bold text-slate-900">Hiện chưa có phòng trọ đang mở thuê</h3>
                <p class="mt-2 text-sm text-slate-500">Thông tin phòng trọ sẽ được hiển thị tại đây khi có phòng còn trống.</p>
            </div>
        @endif
    </section>

    <section id="gioi-thieu" class="border-y border-slate-200 bg-white">
        <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <div class="text-xs font-bold uppercase tracking-wider text-[#873E2D]">Về website</div>
                <h2 class="mt-1.5 text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">
                    Hỗ trợ sinh viên tìm kiếm phòng trọ
                </h2>
                <p class="mt-2 text-sm leading-6 text-slate-600">
                    Website giúp sinh viên dễ dàng tìm kiếm, tham khảo thông tin phòng trọ và gửi yêu cầu liên hệ đến chủ trọ.
                </p>
            </div>

            <div class="mt-6 grid gap-3 md:grid-cols-3">
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 transition hover:border-[#DED0C2] hover:bg-[#F7F3EC]/50">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#E8DCCF] text-[#873E2D]">
                        <span class="material-symbols-outlined text-xl">manage_search</span>
                    </div>
                    <h3 class="mt-3 text-sm font-bold text-slate-900">Tìm kiếm thuận tiện</h3>
                    <p class="mt-1 text-xs leading-5 text-slate-500">
                        Tìm phòng theo thông tin, mức giá và diện tích phù hợp.
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 transition hover:border-emerald-200 hover:bg-emerald-50/50">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                        <span class="material-symbols-outlined text-xl">info</span>
                    </div>
                    <h3 class="mt-3 text-sm font-bold text-slate-900">Thông tin minh bạch</h3>
                    <p class="mt-1 text-xs leading-5 text-slate-500">
                        Tham khảo giá thuê, diện tích, tiện ích và tình trạng phòng.
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 transition hover:border-amber-200 hover:bg-amber-50/50">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-amber-100 text-amber-700">
                        <span class="material-symbols-outlined text-xl">contact_support</span>
                    </div>
                    <h3 class="mt-3 text-sm font-bold text-slate-900">Kết nối với chủ trọ</h3>
                    <p class="mt-1 text-xs leading-5 text-slate-500">
                        Gửi yêu cầu liên hệ để chủ trọ tiếp nhận và phản hồi.
                    </p>
                </div>
            </div>
        </div>
    </section>
</main>

<footer class="bg-slate-950 text-slate-300">
    <div class="mx-auto max-w-7xl px-4 pt-12 pb-8 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 lg:grid-cols-4 lg:gap-8">

            <div>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#873E2D] text-white shadow-sm">
                        <span class="material-symbols-outlined text-[20px]">apartment</span>
                    </span>
                    <span class="text-xl font-extrabold tracking-wide text-white">NHÀ TRỌ TVU</span>
                </a>
                <p class="mt-4 max-w-xs text-sm leading-7 text-slate-400">
                    Website quản lý và tìm kiếm phòng trọ sinh viên.
                </p>
                <div class="mt-5 inline-flex items-center gap-2 rounded-full border border-[#B77A65]/20 bg-[#F7F3EC]0/10 px-3 py-1.5 text-xs font-semibold text-[#C9A99A]">
                    <span class="h-2 w-2 rounded-full bg-[#B77A65]"></span>
                    Kết nối nhu cầu tìm phòng
                </div>
            </div>

            <div>
                <h3 class="mb-5 text-sm font-bold uppercase tracking-wider text-white">Khám phá</h3>
                <ul class="space-y-3 text-sm">
                    <li>
                        <a href="{{ route('home') }}" class="transition hover:text-[#B77A65]">Trang chủ</a>
                    </li>
                    <li>
                        <a href="#tim-phong" class="transition hover:text-[#B77A65]">Tìm phòng trọ</a>
                    </li>
                    <li>
                        <a href="#tim-phong" class="transition hover:text-[#B77A65]">Danh sách phòng trọ</a>
                    </li>
                </ul>
            </div>

            <div>
                <h3 class="mb-5 text-sm font-bold uppercase tracking-wider text-white">Hỗ trợ</h3>
                <ul class="space-y-3 text-sm">
                    <li>
                        <a href="#gioi-thieu" class="transition hover:text-[#B77A65]">Hướng dẫn tìm phòng</a>
                    </li>
                    <li>
                        <a href="#tim-phong" class="transition hover:text-[#B77A65]">Gửi yêu cầu liên hệ</a>
                    </li>
                    <li class="leading-6 text-slate-400">
                        Chọn phòng và nhấn nút Liên hệ để gửi thông tin đến chủ trọ.
                    </li>
                </ul>
            </div>

            <div>
                <h3 class="mb-5 text-sm font-bold uppercase tracking-wider text-white">Thông tin hệ thống</h3>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-start gap-2">
                        <span class="material-symbols-outlined text-lg text-[#B77A65]">location_on</span>
                        <span>Khu vực: Trà Vinh</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="material-symbols-outlined text-lg text-[#B77A65]">apartment</span>
                        <span>Nhà Trọ TVU</span>
                    </li>
                </ul>
            </div>

        </div>

        <div class="mt-6 border-t border-slate-800 pt-3 text-center text-xs text-slate-500">
            © {{ date('Y') }} Nhà Trọ TVU. Website quản lý và tìm kiếm phòng trọ sinh viên.
        </div>
    </div>
</footer>

<div id="contact-modal"
     class="modal-backdrop fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto p-3 backdrop-blur-sm sm:p-5"
     role="dialog" aria-modal="true" aria-labelledby="contact-modal-title">

    <div class="my-auto max-h-[92vh] w-full max-w-xl overflow-y-auto rounded-3xl bg-white shadow-2xl">

        {{-- Phần đầu Modal --}}
        <div class="relative overflow-hidden bg-gradient-to-br from-[#A6533C] via-[#9A5B45] to-[#873E2D] px-6 py-6 sm:px-8">
            <div class="absolute -right-8 -top-12 h-40 w-40 rounded-full bg-white/10"></div>
            <div class="absolute -bottom-16 right-24 h-36 w-36 rounded-full bg-white/10"></div>

            <div class="relative flex items-start justify-between gap-4">
                <div>
                    <div class="mb-3 inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1.5 text-xs font-semibold text-[#FFF8EF]">
                        <span class="material-symbols-outlined text-base">home</span>
                        NHÀ TRỌ TVU
                    </div>

                    <h3 id="contact-modal-title" class="text-2xl font-extrabold tracking-tight text-[#FFF8EF]">
                        Gửi yêu cầu liên hệ
                    </h3>

                    <p class="mt-2 max-w-sm text-sm leading-6 text-[#E8DCCF]">
                        Để lại thông tin để chủ trọ có thể tiếp nhận và liên hệ lại với bạn.
                    </p>
                </div>

                <button type="button"
                        onclick="closeContactModal()"
                        class="rounded-xl p-2 text-[#E8DCCF] transition hover:bg-white/15 hover:text-[#FFF8EF]"
                        aria-label="Đóng">
                    <span class="material-symbols-outlined text-2xl">close</span>
                </button>
            </div>
        </div>

        <div class="space-y-6 px-5 py-6 sm:px-8">

            {{-- Thông tin phòng --}}
            <section>
                <div class="mb-3 flex items-center gap-2">
                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#F7F3EC] text-sm font-bold text-[#A6533C]">01</span>
                    <h4 class="text-sm font-bold uppercase tracking-wide text-[#4A2C24]">
                        Phòng bạn quan tâm
                    </h4>
                </div>

                <div class="flex items-center gap-3 rounded-2xl border border-[#E8DCCF] bg-[#F7F3EC] p-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white text-[#A6533C] shadow-sm">
                        <span class="material-symbols-outlined text-2xl">apartment</span>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-medium text-[#8B7568]">Bạn đang quan tâm đến</p>
                        <div id="contact-room-name" class="mt-1 break-words font-bold text-[#4A2C24]">
                            Chưa chọn phòng
                        </div>
                    </div>
                </div>
            </section>

            <form id="contact-form"
                  method="POST"
                  action="#"
                  data-url-template="{{ route('phong-tro.yeu-cau.store', ['phongTro' => '__ROOM_ID__']) }}"
                  class="space-y-6">

                @csrf
                <input type="hidden" name="request_type" value="lien_he">
                <input type="hidden" name="room_id" id="contact-room-id" value="{{ old('room_id') }}">

                {{-- Thông tin người liên hệ --}}
                <section class="space-y-4">
                    <div class="flex items-center gap-2">
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#F7F3EC] text-sm font-bold text-[#A6533C]">02</span>
                        <h4 class="text-sm font-bold uppercase tracking-wide text-[#4A2C24]">
                            Thông tin liên hệ
                        </h4>
                    </div>

                    <div>
                        <label for="contact-name" class="mb-2 block text-sm font-semibold text-[#5B463C]">
                            Họ và tên <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xl text-[#9A8173]">person</span>
                            <input id="contact-name"
                                   name="contact_name"
                                   value="{{ old('contact_name') }}"
                                   required maxlength="100"
                                   class="w-full rounded-xl border border-[#E8DCCF] bg-[#FCFAF7] py-3 pl-11 pr-4 text-sm text-[#4A2C24] outline-none transition placeholder:text-[#B7A69A] focus:border-[#873E2D] focus:bg-white focus:ring-4 focus:ring-[#E8DCCF]"
                                   placeholder="Nhập họ và tên của bạn">
                        </div>
                        @error('contact_name')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="contact-email" class="mb-2 block text-sm font-semibold text-[#5B463C]">
                                Email
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xl text-[#9A8173]">mail</span>
                                <input id="contact-email"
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
                            <label for="contact-phone" class="mb-2 block text-sm font-semibold text-[#5B463C]">
                                Số điện thoại
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xl text-[#9A8173]">call</span>
                                <input id="contact-phone"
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

                {{-- Nội dung trao đổi --}}
                <section class="space-y-3">
                    <div class="flex items-center gap-2">
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#F7F3EC] text-sm font-bold text-[#A6533C]">03</span>
                        <h4 class="text-sm font-bold uppercase tracking-wide text-[#4A2C24]">
                            Nội dung trao đổi
                        </h4>
                    </div>

                    <div>
                        <label for="contact-message" class="mb-2 block text-sm font-semibold text-[#5B463C]">
                            Bạn muốn trao đổi điều gì? <span class="text-red-500">*</span>
                        </label>
                        <textarea id="contact-message"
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

                {{-- Nút thao tác --}}
                <div class="flex flex-col-reverse gap-3 border-t border-[#E8DCCF] pt-5 sm:flex-row sm:justify-end">
                    <button type="button"
                            onclick="closeContactModal()"
                            class="inline-flex items-center justify-center rounded-xl border border-[#E8DCCF] px-5 py-3 text-sm font-bold text-[#6B5145] transition hover:bg-[#FCFAF7]">
                        Hủy
                    </button>

                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#A6533C] px-6 py-3 text-sm font-bold text-white shadow-lg shadow-[#A6533C]/20 transition hover:-translate-y-0.5 hover:bg-[#873E2D] hover:shadow-[#A6533C]/30">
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
<script>
    const searchInput = document.getElementById('room-search');
    const priceFilter = document.getElementById('price-filter');
    const areaFilter = document.getElementById('area-filter');
    const roomCards = Array.from(document.querySelectorAll('.room-card'));
    const resultCount = document.getElementById('result-count');
    const noResults = document.getElementById('no-filter-results');

    function filterRooms() {
        const keyword = (searchInput?.value || '').trim().toLowerCase();
        const price = priceFilter?.value || '';
        const area = areaFilter?.value || '';
        let visible = 0;

        roomCards.forEach(card => {
            const text = card.dataset.search || '';
            const rent = Number(card.dataset.price || 0);
            const size = Number(card.dataset.area || 0);

            const matchKeyword = !keyword || text.includes(keyword);
            const matchPrice =
                !price ||
                (price === 'under1' && rent < 1000000) ||
                (price === '1to2' && rent >= 1000000 && rent < 2000000) ||
                (price === '2to3' && rent >= 2000000 && rent < 3000000) ||
                (price === '3to5' && rent >= 3000000 && rent <= 5000000);
            const matchArea =
                !area ||
                (area === 'under20' && size > 0 && size < 20) ||
                (area === '20to30' && size >= 20 && size <= 30) ||
                (area === 'over30' && size > 30);

            const show = matchKeyword && matchPrice && matchArea;
            card.classList.toggle('hidden', !show);
            if (show) visible++;
        });

        if (resultCount) resultCount.textContent = visible + ' kết quả';
        if (noResults) noResults.classList.toggle('hidden', visible !== 0 || roomCards.length === 0);
    }

    searchInput?.addEventListener('input', filterRooms);
    priceFilter?.addEventListener('change', filterRooms);
    areaFilter?.addEventListener('change', filterRooms);

    document.getElementById('reset-filters')?.addEventListener('click', () => {
        if (searchInput) searchInput.value = '';
        if (priceFilter) priceFilter.value = '';
        if (areaFilter) areaFilter.value = '';
        filterRooms();
    });

    const contactModal = document.getElementById('contact-modal');
    const contactForm = document.getElementById('contact-form');
    const contactRoomName = document.getElementById('contact-room-name');
    const contactRoomId = document.getElementById('contact-room-id');

    function openContactModal(roomId, roomName) {
        const template = contactForm.dataset.urlTemplate;
        contactForm.action = template.replace('__ROOM_ID__', roomId);
        contactRoomId.value = roomId;
        contactRoomName.textContent = roomName;
        contactModal.classList.remove('hidden');
        contactModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeContactModal() {
        contactModal.classList.add('hidden');
        contactModal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    contactModal?.addEventListener('click', event => {
        if (event.target === contactModal) closeContactModal();
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') closeContactModal();
    });

    @if ($errors->any() && old('room_id'))
        window.addEventListener('DOMContentLoaded', () => {
            openContactModal(
                @json(old('room_id')),
                'Phòng bạn đang quan tâm'
            );
        });
    @endif
</script>

</body>
</html>
