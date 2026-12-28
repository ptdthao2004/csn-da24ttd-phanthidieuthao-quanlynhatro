<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết phòng trọ | Nhà Trọ TVU</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: Inter, sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400; }
        @media(max-width:767px) {
            .sidebar { display:none; }
            .main-content { margin-left:0 !important; }
            .top-header { left:0 !important; }
        }
    </style>
</head>
<body class="min-h-screen bg-[#F7F3EC] text-[#302B28]">
<aside class="sidebar fixed inset-y-0 left-0 z-50 flex w-64 flex-col justify-between border-r border-[#E8DCCF] bg-[#F7F3EC]">
    <div>
        <div class="flex h-16 items-center gap-3 bg-[#F7F3EC] px-6">
            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#A6533C] text-white">
                <span class="material-symbols-outlined">apartment</span>
            </div>
            <div>
                <p class="text-sm font-bold text-[#873E2D]">Nhà Trọ Sinh Viên</p>
                <p class="text-[10px] font-medium uppercase tracking-wider text-[#81776F]">Hệ thống quản lý</p>
            </div>
        </div>
        <div class="px-6 pb-2 pt-6 text-[10px] font-bold uppercase tracking-widest text-[#81776F]">Quản trị cơ sở</div>
        <nav class="space-y-1 px-3">
            @foreach([
                ['dashboard','dashboard','Tổng quan'],
                ['nha-tro.index','holiday_village','Quản lý nhà trọ'],
                ['phong-tro.index','meeting_room','Quản lý phòng trọ'],
                ['sinh-vien.index','school','Quản lý sinh viên'],
                ['yeu-cau-lien-he.index','contact_mail','Yêu cầu liên hệ']
            ] as [$routeName,$symbol,$label])
                <a href="{{ route($routeName) }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium {{ $routeName === 'phong-tro.index' ? 'bg-[#A6533C] text-white' : 'text-[#655B54] hover:bg-[#F7F3EC] hover:text-[#873E2D]' }}">
                    <span class="material-symbols-outlined text-xl">{{ $symbol }}</span>{{ $label }}
                </a>
            @endforeach
        </nav>
    </div>
</aside>

<div class="main-content ml-64 min-h-screen">
    <header class="top-header fixed left-64 right-0 top-0 z-40 flex h-16 items-center justify-between border-b border-[#E8DCCF] bg-white/95 px-5 backdrop-blur-xl sm:px-8">
        <div class="flex items-center gap-2 text-sm text-[#81776F]">
            <span class="material-symbols-outlined">home</span>
            <span>Quản lý phòng trọ</span>
            <span class="material-symbols-outlined">chevron_right</span>
            <span class="font-semibold text-[#302B28]">Chi tiết phòng</span>
        </div>
        <div class="flex items-center gap-3">
            <div class="hidden text-right sm:block">
                <p class="text-sm font-semibold text-[#302B28]">{{ auth()->user()->name }}</p>
                <p class="text-[11px] text-[#81776F]">{{ auth()->user()->role === 'admin' ? 'Quản trị viên' : 'Chủ trọ' }}</p>
            </div>
            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-[#A6533C] text-white">
                <span class="material-symbols-outlined">person</span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" aria-label="Đăng xuất" class="flex h-9 w-9 items-center justify-center rounded-lg text-[#81776F] hover:bg-red-50 hover:text-red-600">
                    <span class="material-symbols-outlined">logout</span>
                </button>
            </form>
        </div>
    </header>

    <main class="px-4 pb-10 pt-24 sm:px-8">
        <div class="mx-auto max-w-6xl">
            <div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <div class="mb-2 flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-[#A6533C]">
                        <span class="material-symbols-outlined">meeting_room</span>Thông tin phòng
                    </div>
                    <h1 class="text-2xl font-bold text-[#302B28] sm:text-3xl">Chi tiết phòng trọ</h1>
                    <p class="mt-2 text-sm text-[#81776F]">Thông tin phòng trọ đang được quản lý trong hệ thống.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('phong-tro.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-[#E8DCCF] bg-white px-4 py-2.5 text-sm font-semibold text-[#655B54] hover:text-[#873E2D]">
                        <span class="material-symbols-outlined">arrow_back</span>Danh sách phòng
                    </a>
                    <a href="{{ route('phong-tro.edit', $phongTro) }}" class="inline-flex items-center gap-2 rounded-xl bg-[#A6533C] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#873E2D]">
                        <span class="material-symbols-outlined">edit</span>Chỉnh sửa
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="mb-5 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">{{ session('success') }}</div>
            @endif

            <section class="overflow-hidden rounded-2xl border border-[#E8DCCF] bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#E8DCCF] px-5 py-5 sm:px-7">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#A6533C]">Mã phòng #{{ $phongTro->id }}</p>
                        <h2 class="mt-1 text-2xl font-bold text-[#302B28]">{{ $phongTro->room_name }}</h2>
                        <p class="mt-1 text-sm text-[#81776F]">{{ $phongTro->nhaTro->name ?? 'Chưa cập nhật tên nhà trọ' }}</p>
                    </div>
                    @switch($phongTro->status)
                        @case('con_phong')
                            <span class="rounded-full bg-green-50 px-4 py-2 text-sm font-bold text-green-700">Còn phòng</span>
                            @break
                        @case('da_thue')
                            <span class="rounded-full bg-red-50 px-4 py-2 text-sm font-bold text-red-700">Đã thuê</span>
                            @break
                        @default
                            <span class="rounded-full bg-slate-100 px-4 py-2 text-sm font-bold text-slate-600">Ngừng kinh doanh</span>
                    @endswitch
                </div>

                <div class="p-5 sm:p-7">
                    <h3 class="mb-4 font-bold text-[#302B28]">Hình ảnh phòng trọ</h3>
                    @if($phongTro->hinhAnhs->isNotEmpty())
                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                            @foreach($phongTro->hinhAnhs as $image)
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($image->image_path) }}"
                                     alt="Phòng {{ $phongTro->room_name }}"
                                     class="h-44 w-full rounded-xl bg-[#E8DCCF] object-cover sm:h-56">
                            @endforeach
                        </div>
                    @else
                        <div class="flex h-40 items-center justify-center rounded-xl border border-dashed border-[#D8C8B9] bg-[#F7F3EC] text-sm text-[#81776F]">
                            Phòng trọ chưa có hình ảnh.
                        </div>
                    @endif
                </div>

                <div class="grid gap-4 border-t border-[#E8DCCF] p-5 sm:grid-cols-2 sm:p-7">
                    <div class="rounded-xl bg-[#F7F3EC] p-4">
                        <p class="text-xs font-medium text-[#81776F]">Giá thuê / tháng</p>
                        <p class="mt-2 text-2xl font-bold text-[#873E2D]">{{ number_format((float)$phongTro->price,0,',','.') }} VNĐ</p>
                    </div>
                    <div class="rounded-xl bg-[#F7F3EC] p-4">
                        <p class="text-xs font-medium text-[#81776F]">Diện tích</p>
                        <p class="mt-2 text-lg font-bold text-[#302B28]">{{ $phongTro->area ? $phongTro->area.' m²' : 'Chưa cập nhật' }}</p>
                    </div>
                    <div class="rounded-xl bg-[#F7F3EC] p-4 sm:col-span-2">
                        <p class="text-xs font-medium text-[#81776F]">Tiện ích</p>
                        @if(filled($phongTro->amenities))
                            <div class="mt-2 flex flex-wrap gap-2">
                                @foreach(preg_split('/[,;|、\n]+/', (string)$phongTro->amenities) as $amenity)
                                    @if(trim($amenity) !== '')
                                        <span class="rounded-lg border border-[#E8DCCF] bg-[#F7F3EC] px-3 py-1.5 text-xs font-semibold text-[#873E2D]">{{ trim($amenity) }}</span>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div class="rounded-xl bg-[#F7F3EC] p-4 sm:col-span-2">
                        <p class="text-xs font-medium text-[#81776F]">Địa chỉ nhà trọ</p>
                        <p class="mt-2 text-sm font-semibold text-[#302B28]">{{ $phongTro->nhaTro->address ?? 'Chưa cập nhật địa chỉ' }}</p>
                    </div>
                </div>
            </section>
        </div>
    </main>
</div>
</body>
</html>
