
@props(['page' => 'login'])

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $page === 'register' ? 'Đăng ký Chủ trọ' : 'Đăng nhập' }} - Nhà Trọ TVU</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        terracotta: '#A6533C',
                        cream: '#F7F3EC',
                        brown: '#873E2D'
                    }
                }
            }
        };
    </script>

    <style>
        * { box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        /* Khung đăng nhập và đăng ký */
        .auth-card {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            width: 100%;
            max-width: 58rem;
            min-height: 520px;
        }

        /* Ô nhập liệu */
        .auth-input {
            width: 100%;
            height: 44px;
            border: 1px solid #D6D3D1;
            border-radius: 11px;
            background: #FAF9F7;
            padding: 0 14px 0 48px !important;
            font-size: 13px;
            line-height: 1.5;
            color: #302B28;
        }

        .auth-input:focus {
            background: white;
            border-color: #A6533C;
            --tw-ring-color: #E8DCCF;
        }

        .auth-input.pr-12 {
            padding-right: 48px !important;
        }

        .auth-input + button {
            z-index: 2;
        }

        /* Nhãn biểu mẫu */
        .auth-label {
            display: block;
            margin-bottom: 6px;
            color: #514943;
            font-size: 12px;
            font-weight: 700;
        }

        /* Nút đăng nhập và đăng ký */
        .auth-submit {
            min-height: 44px;
            border-radius: 11px;
            background: #A6533C;
            color: white;
            font-size: 13px;
            font-weight: 700;
            transition: background .2s;
        }

        .auth-submit:hover {
            background: #873E2D;
        }

        /* Hiển thị trên điện thoại */
        @media (max-width: 767px) {
            .auth-card {
                grid-template-columns: minmax(0, 1fr);
            }

            .auth-intro {
                min-height: 0 !important;
            }
        }
    </style>
</head>

<body class="min-h-screen bg-[#F7F3EC] font-sans text-[#302B28] antialiased">

    <header class="sticky top-0 z-30 border-b border-[#E8DCCF] bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6">

            <a href="{{ url('/') }}" class="flex min-w-0 items-center gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#A6533C] text-white shadow-md">
                    <span class="material-symbols-outlined text-2xl">apartment</span>
                </span>

                <span class="min-w-0">
                    <span class="block truncate text-base font-extrabold tracking-tight text-[#302B28]">
                        Nhà Trọ TVU
                    </span>
                    <span class="block text-xs text-[#81776F]">
                        Website quản lý nhà trọ sinh viên
                    </span>
                </span>
            </a>

            <nav class="flex shrink-0 items-center gap-1 text-xs font-semibold sm:gap-3 sm:text-sm">

                <a href="{{ url('/') }}" class="rounded-lg px-2 py-2 text-[#665D56] transition hover:bg-[#F7F3EC] hover:text-[#A6533C] sm:px-3">
                    <span class="material-symbols-outlined mr-1 align-middle text-lg">travel_explore</span>
                    <span class="hidden sm:inline">Cổng tìm phòng</span>
                    <span class="sm:hidden">Tìm phòng</span>
                </a>

                @if($page === 'register')
                    <a href="{{ route('login') }}" class="rounded-lg bg-[#A6533C] px-3 py-2 text-white transition hover:bg-[#873E2D] sm:px-4">
                        Đăng nhập
                    </a>
                @else
                    <a href="{{ route('register') }}" class="rounded-lg bg-[#A6533C] px-3 py-2 text-white transition hover:bg-[#873E2D] sm:px-4">
                        Đăng ký
                    </a>
                @endif

            </nav>
        </div>
    </header>

    <main class="flex w-full flex-1 items-center justify-center px-4 py-6 sm:px-6 sm:py-8">

        <div class="auth-card overflow-hidden rounded-3xl border border-[#E8DCCF] bg-white shadow-xl shadow-[#302B28]/10">

            <!-- KHU VỰC BIỂU MẪU -->
            <section class="flex min-w-0 flex-col justify-center p-5 sm:p-7 lg:p-8">

                @if($page === 'register')

                    <div class="mb-5">
                        <span class="mb-3 inline-flex items-center gap-2 rounded-full bg-[#F7F3EC] px-3 py-1.5 text-xs font-bold text-[#873E2D]">
                            <span class="material-symbols-outlined text-base">home_work</span>
                            Dành cho Chủ trọ
                        </span>

                        <h1 class="text-2xl font-extrabold tracking-tight text-[#302B28]">
                            Tạo tài khoản Chủ trọ
                        </h1>

                        <p class="mt-2 text-sm leading-6 text-[#81776F]">
                            Đăng ký để quản lý cơ sở nhà trọ và kết nối nhanh chóng với sinh viên.
                        </p>
                    </div>

                @else

                    <div class="mb-5">
                        <span class="mb-3 inline-flex items-center gap-2 rounded-full bg-[#F7F3EC] px-3 py-1.5 text-xs font-bold text-[#873E2D]">
                            <span class="material-symbols-outlined text-base">lock</span>
                            Khu vực quản lý
                        </span>

                        <h1 class="text-2xl font-extrabold tracking-tight text-[#302B28]">
                            Chào mừng bạn trở lại!
                        </h1>

                        <p class="mt-2 text-sm leading-6 text-[#81776F]">
                            Đăng nhập để quản lý nhà trọ, phòng trọ và tiếp nhận yêu cầu từ sinh viên.
                        </p>
                    </div>

                @endif

                {{ $slot }}

            </section>

            <!-- KHU VỰC GIỚI THIỆU -->
            <aside class="auth-intro relative flex min-w-0 flex-col justify-between overflow-hidden bg-gradient-to-br from-[#873E2D] via-[#703A2C] to-[#4A2C24] p-6 text-white sm:p-8">

                <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-white/10 blur-3xl"></div>

                <div class="pointer-events-none absolute -bottom-24 -left-24 h-80 w-80 rounded-full bg-[#B77A65]/20 blur-3xl"></div>

                <div class="relative z-10">

                    <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-2 text-xs font-semibold tracking-wide text-[#F7F3EC]">
                        <span class="material-symbols-outlined text-base">verified_user</span>
                        NỀN TẢNG QUẢN LÝ NHÀ TRỌ TVU
                    </span>

                    <h2 class="mt-7 text-3xl font-extrabold leading-tight tracking-tight">
                        Quản lý nhà trọ
                        <span class="text-[#E8C3B5]">đơn giản và hiệu quả.</span>
                    </h2>

                    <p class="mt-4 text-sm leading-6 text-[#E8DCCF]">
                        Hỗ trợ quản lý cơ sở, phòng trọ và tiếp nhận yêu cầu liên hệ từ sinh viên trên cùng một hệ thống.
                    </p>

                </div>

                <div class="relative z-10 my-7 space-y-3">

                    <div class="flex items-start gap-3 rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur-sm">
                        <span class="material-symbols-outlined text-2xl text-[#E8C3B5]">domain</span>
                        <div>
                            <p class="text-sm font-bold">Quản lý cơ sở nhà trọ</p>
                            <p class="mt-1 text-xs leading-5 text-[#DED0C2]">
                                Theo dõi thông tin và địa chỉ từng cơ sở.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur-sm">
                        <span class="material-symbols-outlined text-2xl text-[#E8C3B5]">bed</span>
                        <div>
                            <p class="text-sm font-bold">Quản lý phòng trọ</p>
                            <p class="mt-1 text-xs leading-5 text-[#DED0C2]">
                                Cập nhật giá thuê, tiện ích và tình trạng phòng.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur-sm">
                        <span class="material-symbols-outlined text-2xl text-[#E8C3B5]">mark_chat_unread</span>
                        <div>
                            <p class="text-sm font-bold">Tiếp nhận yêu cầu liên hệ</p>
                            <p class="mt-1 text-xs leading-5 text-[#DED0C2]">
                                Theo dõi yêu cầu từ sinh viên quan tâm phòng trọ.
                            </p>
                        </div>
                    </div>

                </div>

                <div class="relative z-10 border-t border-white/15 pt-4">
                    <p class="text-xs leading-5 text-[#DED0C2]">
                        <span class="material-symbols-outlined mr-1 align-middle text-base">school</span>
                        Website quản lý nhà trọ sinh viên – Trà Vinh
                    </p>
                </div>

            </aside>

        </div>
    </main>

</body>
</html>
