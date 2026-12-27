<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Nhà Trọ TVU')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#A6533C',
                        'primary-container': '#873E2D',
                        'on-primary': '#ffffff',
                        secondary: '#737D61',
                        tertiary: '#9A7045',
                        surface: '#F7F3EC',
                        'surface-container-low': '#F1EAE1',
                        'surface-container': '#E8DCCF',
                        'surface-container-high': '#DED0C2',
                        'surface-container-lowest': '#ffffff',
                        'on-surface': '#302B28',
                        'on-surface-variant': '#655B54',
                        outline: '#81776F',
                        'outline-variant': '#E1D5C9',
                        'error-container': '#ffdad6',
                        'on-error-container': '#93000a',
                    },
                    spacing: {
                        'space-xs': '0.25rem',
                        'space-sm': '0.5rem',
                        'space-md': '1rem',
                        'space-lg': '1.5rem',
                        'space-xl': '2rem',
                        gutter: '1.5rem',
                    },
                    fontFamily: {
                        body: ['Inter', 'sans-serif'],
                        display: ['Inter', 'sans-serif'],
                        'headline-lg': ['Inter', 'sans-serif'],
                        caption: ['Inter', 'sans-serif'],
                        'body-sm': ['Inter', 'sans-serif'],
                        'body-md': ['Inter', 'sans-serif'],
                        'body-lg': ['Inter', 'sans-serif'],
                        'title-md': ['Inter', 'sans-serif'],
                        'label-sm': ['Inter', 'sans-serif'],
                        'label-md': ['Inter', 'sans-serif'],
                        'headline-sm': ['Inter', 'sans-serif'],
                        'headline-md': ['Inter', 'sans-serif'],
                    },
                    fontSize: {
                        'headline-lg': ['30px', { lineHeight: '38px', fontWeight: '700' }],
                        caption: ['11px', { lineHeight: '14px', fontWeight: '600' }],
                        'body-sm': ['13px', { lineHeight: '18px' }],
                        'title-md': ['16px', { lineHeight: '24px', fontWeight: '600' }],
                        'label-sm': ['12px', { lineHeight: '16px', fontWeight: '500' }],
                        'label-md': ['14px', { lineHeight: '20px', fontWeight: '500' }],
                        'body-md': ['14px', { lineHeight: '20px' }],
                        'headline-sm': ['20px', { lineHeight: '28px', fontWeight: '600' }],
                        'body-lg': ['16px', { lineHeight: '26px' }],
                        'headline-md': ['24px', { lineHeight: '32px', fontWeight: '600' }],
                    }
                }
            }
        };
    </script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Inter, sans-serif;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>

    @stack('styles')
</head>

<body class="bg-surface text-on-surface antialiased">

    <aside class="hidden md:flex fixed left-0 top-0 z-50 h-screen w-64 flex-col justify-between bg-surface-container-low shadow-sm">
        <div>
            <div class="flex h-16 items-center gap-3 px-6">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-primary text-white">
                    <span class="material-symbols-outlined">apartment</span>
                </div>
                <span class="text-lg font-bold tracking-tight text-primary">Nhà Trọ TVU</span>
            </div>

            <nav class="space-y-1 px-3">
                @auth
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 rounded-xl px-3.5 py-3 transition
                   {{ request()->routeIs('dashboard') ? 'bg-primary-container text-white' : 'text-on-surface-variant hover:bg-surface-container-high' }}">
                    <span class="material-symbols-outlined">space_dashboard</span>
                    <span class="text-sm font-medium">Tổng quan</span>
                </a>

                @if (in_array(auth()->user()->role, ['admin', 'landlord'], true))
                <a href="{{ route('nha-tro.index') }}"
                   class="flex items-center gap-3 rounded-xl px-3.5 py-3 transition
                   {{ request()->routeIs('nha-tro.*') ? 'bg-primary-container text-white' : 'text-on-surface-variant hover:bg-surface-container-high' }}">
                    <span class="material-symbols-outlined">holiday_village</span>
                    <span class="text-sm font-medium">{{ auth()->user()->role === 'admin' ? 'Danh sách nhà trọ' : 'Quản lý nhà trọ' }}</span>
                </a>
                @endif

                <a href="{{ route('phong-tro.index') }}"
                   class="flex items-center gap-3 rounded-xl px-3.5 py-3 transition
                   {{ request()->routeIs('phong-tro.*') ? 'bg-primary-container text-white' : 'text-on-surface-variant hover:bg-surface-container-high' }}">
                    <span class="material-symbols-outlined">meeting_room</span>
                    <span class="text-sm font-medium">{{ auth()->user()->role === 'landlord' ? 'Quản lý phòng trọ' : 'Danh sách phòng trọ' }}</span>
                </a>

                @if (auth()->user()->role === 'landlord')
                <a href="{{ route('yeu-cau-lien-he.index') }}"
                   class="flex items-center gap-3 rounded-xl px-3.5 py-3 transition
                   {{ request()->routeIs('yeu-cau-lien-he.*') ? 'bg-primary-container text-white' : 'text-on-surface-variant hover:bg-surface-container-high' }}">
                    <span class="material-symbols-outlined">contact_mail</span>
                    <span class="text-sm font-medium">Yêu cầu liên hệ</span>
                </a>

                <a href="{{ route('sinh-vien.index') }}"
                   class="flex items-center gap-3 rounded-xl px-3.5 py-3 transition
                   {{ request()->routeIs('sinh-vien.*') ? 'bg-primary-container text-white' : 'text-on-surface-variant hover:bg-surface-container-high' }}">
                    <span class="material-symbols-outlined">school</span>
                    <span class="text-sm font-medium">Quản lý sinh viên</span>
                </a>


                @endif
                @endauth
            </nav>
        </div>

    </aside>

    <div class="min-h-screen md:pl-64">
        <header class="fixed left-0 right-0 top-0 z-40 flex h-16 items-center justify-between border-b border-outline-variant/30 bg-white/90 px-4 shadow-sm backdrop-blur md:left-64 md:px-8">
            <div class="flex items-center gap-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-primary text-white md:hidden">
                    <span class="material-symbols-outlined">apartment</span>
                </div>
                <span class="font-semibold text-primary md:hidden">Nhà Trọ TVU</span>
                <span class="hidden text-sm text-on-surface-variant md:block">Hệ thống quản lý nhà trọ sinh viên</span>
            </div>

            <div class="flex items-center gap-3">
                @if(auth()->check() && in_array(auth()->user()->role, ['admin', 'landlord'], true))
                <div class="relative" id="notification-wrapper">
                    <button
                        type="button"
                        id="notification-toggle"
                        aria-label="{{ auth()->user()->role === 'admin' ? 'Thông báo nhà trọ mới' : 'Thông báo yêu cầu liên hệ' }}"
                        aria-expanded="false"
                        aria-controls="notification-panel"
                        class="relative rounded-lg p-2 text-on-surface-variant transition hover:bg-surface-container-low hover:text-on-surface"
                    >
                        <span class="material-symbols-outlined">notifications</span>

                        @if(auth()->user()->role === 'admin')
                            @if(($nhaTros ?? collect())->count() > 0)
                                <span class="absolute -right-1 -top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-red-600 px-1 text-[10px] font-bold text-white">
                                    {{ $nhaTros->count() > 99 ? '99+' : $nhaTros->count() }}
                                </span>
                            @endif
                        @elseif(($yeuCauChoXuLy ?? 0) > 0)
                            <span class="absolute -right-1 -top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-red-600 px-1 text-[10px] font-bold text-white">
                                {{ $yeuCauChoXuLy > 99 ? '99+' : $yeuCauChoXuLy }}
                            </span>
                        @endif
                    </button>

                    <div
                        id="notification-panel"
                        hidden
                        class="absolute right-0 top-full z-[100] mt-3 w-[360px] max-w-[calc(100vw-2rem)] overflow-hidden rounded-xl border border-[#E8DCCF] bg-white shadow-xl"
                    >
                        <div class="flex items-center justify-between border-b border-[#E8DCCF] px-4 py-3">
                            <div>
                                @if(auth()->user()->role === 'admin')
                                    <h3 class="text-sm font-semibold text-[#302B28]">Nhà trọ mới nhất</h3>
                                    <p class="mt-0.5 text-xs text-[#81776F]">2 nhà trọ mới nhất trên toàn hệ thống</p>
                                @else
                                    <h3 class="text-sm font-semibold text-[#302B28]">Thông báo mới</h3>
                                    <p class="mt-0.5 text-xs text-[#81776F]">
                                        {{ $yeuCauChoXuLy ?? 0 }} yêu cầu đang chờ xử lý
                                    </p>
                                @endif
                            </div>
                            <span class="material-symbols-outlined text-[#A6533C]">notifications_active</span>
                        </div>

                        <div class="max-h-[360px] overflow-y-auto">
                            @if(auth()->user()->role === 'admin')
                                @forelse ($nhaTros ?? collect() as $nhaTro)
                                    <a href="{{ route('nha-tro.show', $nhaTro) }}"
                                       class="block border-b border-[#E8DCCF] px-4 py-3 transition hover:bg-[#F7F3EC]">
                                        <div class="flex items-start justify-between gap-3">
                                            <div class="min-w-0">
                                                <p class="truncate text-sm font-semibold text-[#302B28]">
                                                    {{ $nhaTro->name }}
                                                </p>
                                                <p class="mt-1 truncate text-xs text-[#655B54]">
                                                    {{ $nhaTro->address }}
                                                </p>
                                            </div>
                                            <time class="shrink-0 text-[11px] text-[#81776F]">
                                                {{ $nhaTro->created_at?->diffForHumans() ?? '' }}
                                            </time>
                                        </div>
                                    </a>
                                @empty
                                    <div class="px-4 py-8 text-center">
                                        <span class="material-symbols-outlined text-3xl text-[#81776F]">notifications_off</span>
                                        <p class="mt-2 text-sm text-[#655B54]">Chưa có nhà trọ mới.</p>
                                    </div>
                                @endforelse
                            @else
                                @forelse ($thongBaoLienHes ?? [] as $thongBao)
                                    <a href="{{ route('yeu-cau-lien-he.index') }}"
                                       class="block border-b border-[#E8DCCF] px-4 py-3 transition hover:bg-[#F7F3EC]">
                                        <div class="flex items-start justify-between gap-3">
                                            <div class="min-w-0">
                                                <p class="truncate text-sm font-semibold text-[#302B28]">
                                                    {{ $thongBao->contact_name ?: ($thongBao->sinhVien?->full_name ?? 'Người liên hệ') }}
                                                </p>
                                                <p class="mt-1 truncate text-xs text-[#655B54]">
                                                    Phòng {{ $thongBao->phongTro?->room_name ?? 'Chưa xác định' }}
                                                    · {{ $thongBao->phongTro?->nhaTro?->name ?? 'Chưa xác định nhà trọ' }}
                                                </p>
                                                @if ($thongBao->message)
                                                    <p class="mt-1 truncate text-xs text-[#81776F]">
                                                        {{ $thongBao->message }}
                                                    </p>
                                                @endif
                                            </div>
                                            <time class="shrink-0 text-[11px] text-[#81776F]">
                                                {{ $thongBao->created_at?->diffForHumans() ?? '' }}
                                            </time>
                                        </div>
                                    </a>
                                @empty
                                    <div class="px-4 py-8 text-center">
                                        <span class="material-symbols-outlined text-3xl text-[#81776F]">notifications_off</span>
                                        <p class="mt-2 text-sm text-[#655B54]">Chưa có yêu cầu liên hệ.</p>
                                    </div>
                                @endforelse
                            @endif
                        </div>
                    </div>
                </div>


                @endif
                @auth
                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-primary text-white">
                    <span class="material-symbols-outlined">person</span>
                </div>
                <div class="hidden sm:block">
                    <div class="text-sm font-semibold">{{ auth()->user()->name ?? 'Người dùng' }}</div>
                    <div class="text-xs text-on-surface-variant">
                        {{ auth()->user()->role === 'admin' ? 'Quản trị viên' : 'Chủ trọ' }}
                    </div>
                </div>

                <a href="{{ route('profile.edit') }}"
                   class="inline-flex items-center gap-1.5 rounded-lg border border-[#E8DCCF] px-3 py-2 text-xs font-semibold text-[#655B54] transition hover:bg-[#F7F3EC] sm:text-sm">
                    <span class="material-symbols-outlined text-lg">manage_accounts</span>
                    <span>Tài khoản</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 rounded-lg bg-[#A6533C] px-3 py-2 text-xs font-semibold text-white transition hover:bg-[#873E2D] sm:text-sm">
                        <span class="material-symbols-outlined text-lg">logout</span>
                        <span>Đăng xuất</span>
                    </button>
                </form>
                @endauth
            </div>
        </header>

        <main class="px-4 pb-10 pt-24 md:px-8">
            <div class="mx-auto w-full max-w-screen-2xl space-y-8">
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const wrapper = document.getElementById('notification-wrapper');
            const toggle = document.getElementById('notification-toggle');
            const panel = document.getElementById('notification-panel');

            if (!wrapper || !toggle || !panel) return;

            function closeNotifications() {
                panel.hidden = true;
                toggle.setAttribute('aria-expanded', 'false');
            }

            toggle.addEventListener('click', function (event) {
                event.stopPropagation();
                const isOpening = panel.hidden;
                panel.hidden = !isOpening;
                toggle.setAttribute('aria-expanded', String(isOpening));
            });

            document.addEventListener('click', function (event) {
                if (!wrapper.contains(event.target)) closeNotifications();
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') closeNotifications();
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
