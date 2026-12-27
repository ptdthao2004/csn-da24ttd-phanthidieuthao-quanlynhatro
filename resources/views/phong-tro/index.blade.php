@extends('layouts.admin')

@section('title', 'Quản lý phòng trọ - Nhà Trọ TVU')

@section('content')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .room-management-page,
        .room-management-page * {
            font-family: 'Inter', sans-serif;
        }
    </style>
    @php
        $tongSoPhong = $phongTros->count();
        $soPhongTrong = $phongTros->where('status', 'con_phong')->count();
        $soPhongThue = $phongTros->where('status', 'da_thue')->count();
        $soPhongNgungKinhDoanh = $phongTros->where('status', 'ngung_kinh_doanh')->count();
    @endphp

    <div class="room-management-page space-y-6 text-on-surface">
        <div class="space-y-6">

            {{-- Tiêu đề và thao tác --}}
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-primary">
                        Hệ thống quản lý nhà trọ sinh viên
                    </p>
                    <h1 class="text-2xl font-bold uppercase tracking-tight text-on-surface md:text-3xl">
                        Quản lý phòng trọ
                    </h1>
                    <p class="mt-2 text-sm text-on-surface-variant">
                        Theo dõi danh sách, giá thuê và tình trạng phòng trọ.
                    </p>
                </div>
                @auth
                    @if (auth()->check() && auth()->user()->role === 'landlord')
                        <a href="{{ route('phong-tro.create') }}"
                           class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-primary-container">
                            <span class="text-lg">+</span>
                            Thêm phòng mới
                        </a>
                    @endif
                @endauth
            </div>
            {{-- Thông báo --}}
            @if (session('success'))
                <div class="rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-medium text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-medium text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Thống kê --}}
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="group rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Phòng hiển thị</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-[#F7F3EC] text-xl text-[#873E2D] transition group-hover:scale-110">▦</span>
                    </div>
                    <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900">{{ $tongSoPhong }}</p>
                    <p class="mt-1 text-xs text-slate-400">Theo danh sách đang hiển thị</p>
                </div>

                <div class="group rounded-2xl border border-green-200 bg-white p-4 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Còn phòng</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-green-50 text-xl text-green-700 transition group-hover:scale-110">✓</span>
                    </div>
                    <p class="mt-2 text-3xl font-bold tracking-tight text-green-700">{{ $soPhongTrong }}</p>
                    <p class="mt-1 text-xs text-slate-400">Sẵn sàng cho thuê</p>
                </div>

                <div class="group rounded-2xl border border-[#DED0C2] bg-white p-4 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Đã thuê</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-[#F7F3EC] text-xl text-[#873E2D] transition group-hover:scale-110">⌂</span>
                    </div>
                    <p class="mt-2 text-3xl font-bold tracking-tight text-[#873E2D]">{{ $soPhongThue }}</p>
                    <p class="mt-1 text-xs text-slate-400">Phòng đang có người thuê</p>
                </div>

                <div class="group rounded-2xl border border-slate-300 bg-white p-4 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Ngừng kinh doanh</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-100 text-xl text-slate-600 transition group-hover:scale-110">⊘</span>
                    </div>
                    <p class="mt-2 text-3xl font-bold tracking-tight text-slate-700">{{ $soPhongNgungKinhDoanh }}</p>
                    <p class="mt-1 text-xs text-slate-400">Không tiếp tục cho thuê</p>
                </div>
            </div>
            {{-- Danh sách phòng --}}
            <section class="overflow-hidden rounded-2xl border border-outline-variant/40 bg-white shadow-sm">
                <div class="flex flex-col justify-between gap-2 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Danh sách phòng trọ</h2>
                    </div>
                </div>

                @if ($phongTros->isEmpty())
                    <div class="px-5 py-16 text-center">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-3xl text-slate-400">⌂</div>
                        <h3 class="mt-4 font-semibold text-slate-800">Chưa tìm thấy phòng trọ</h3>
                        <p class="mt-1 text-sm text-slate-500">Hiện chưa có phòng trọ nào trong danh sách.</p>
                    </div>
                @else
                    <div class="w-full overflow-x-auto">
                        <table class="w-full min-w-[900px] table-fixed text-left text-xs sm:text-sm">
                            <colgroup>
                                @if (auth()->check() && auth()->user()->role === 'admin')
                                    <col style="width: 12%">
                                    <col style="width: 25%">
                                    <col style="width: 17%">
                                    <col style="width: 22%">
                                    <col style="width: 24%">
                                @else
                                    <col style="width: 10%">
                                    <col style="width: 18%">
                                    <col style="width: 22%">
                                    <col style="width: 17%">
                                    <col style="width: 13%">
                                    <col style="width: 20%">
                                @endif
                            </colgroup>
                            <thead class="bg-surface-container-low text-xs uppercase tracking-wider text-on-surface-variant">
                                <tr>
                                    <th class="px-2 py-4 font-semibold">Mã phòng</th>
                                    <th class="px-2 py-4 font-semibold">Nhà trọ / cơ sở</th>
                                    <th class="px-2 py-4 font-semibold">Diện tích & tiện ích</th>
                                    <th class="px-2 py-4 font-semibold">Giá niêm yết / tháng</th>
                                    <th class="px-3 py-4 font-semibold">Trạng thái</th>
                                    @if (auth()->check() && auth()->user()->role === 'landlord')
                                        <th class="px-2 py-4 text-right font-semibold">Thao tác</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($phongTros as $phong)
                                    <tr class="transition hover:bg-slate-50/80">
                                        <td class="px-2 py-4">
                                            <span class="font-bold text-slate-900">{{ $phong->room_name }}</span>
                                        </td>
                                        <td class="px-2 py-4">
                                            <div class="break-words font-medium text-slate-700"
                                                 title="{{ $phong->nhaTro->name ?? 'Chưa cập nhật' }}">
                                                {{ $phong->nhaTro->name ?? 'Chưa cập nhật' }}
                                            </div>
                                        </td>
                                        <td class="px-2 py-4">
                                            <div class="break-words font-semibold text-slate-800">
                                                {{ $phong->area !== null ? $phong->area . ' m²' : 'Chưa cập nhật' }}
                                            </div>
                                            @if ($phong->amenities)
                                                <div class="mt-1 break-words text-xs text-slate-500"
                                                     title="{{ $phong->amenities }}">
                                                    {{ $phong->amenities }}
                                                </div>
                                            @else
                                            @endif
                                        </td>
                                        <td class="px-2 py-4 font-bold tabular-nums text-[#873E2D]">
                                            {{ number_format((float) $phong->price, 0, ',', '.') }} đ
                                        </td>
                                        <td class="px-3 py-4">
                                            @if ($phong->status === 'con_phong')
                                                <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">Còn phòng</span>
                                            @elseif ($phong->status === 'da_thue')
                                                <span class="inline-flex rounded-full bg-[#F7F3EC] px-3 py-1 text-xs font-semibold text-[#873E2D]">Đã thuê</span>
                                            @else
                                                <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">Ngừng kinh doanh</span>
                                            @endif
                                        </td>
                                        @if (auth()->check() && auth()->user()->role === 'landlord')
                                        <td class="px-2 py-4">
                                            <div class="flex flex-wrap items-center justify-end gap-1">


                                                @auth
                                                    @if (auth()->user()->role === 'landlord' && (int) ($phong->nhaTro->user_id ?? 0) === (int) auth()->id())
                                                        <a href="{{ route('phong-tro.edit', $phong->id) }}"
                                                           class="rounded-lg bg-[#F7F3EC] px-3 py-2 text-xs font-semibold text-[#873E2D] transition hover:bg-[#E8DCCF]">
                                                            Sửa
                                                        </a>

                                                        <form action="{{ route('phong-tro.destroy', $phong->id) }}" method="POST"
                                                              onsubmit="return openDeleteRoomModal(this)">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100">
                                                                Xóa
                                                            </button>
                                                        </form>
                                                    @endif
                                                @endauth
                                            </div>
                                        </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

        </div>
    </div>

    {{-- Modal xác nhận xóa phòng trọ --}}
    <div id="deleteRoomModal"
         class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/50 p-4"
         role="dialog"
         aria-modal="true"
         aria-labelledby="deleteRoomTitle">
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-red-50 text-red-600">
                <span class="material-symbols-outlined text-3xl">delete</span>
            </div>

            <div class="mt-4 text-center">
                <h2 id="deleteRoomTitle" class="text-lg font-bold text-[#302B28]">
                    Xác nhận xóa phòng trọ?
                </h2>
                <p class="mt-2 text-sm leading-6 text-[#655B54]">
                    Bạn có chắc chắn muốn xóa phòng trọ này không? Thao tác này không thể hoàn tác.
                </p>
            </div>

            <div class="mt-6 flex justify-center gap-3">
                <button type="button"
                        onclick="closeDeleteRoomModal()"
                        class="rounded-xl border border-[#E1D5C9] px-5 py-2.5 text-sm font-semibold text-[#655B54] transition hover:bg-[#F7F3EC]">
                    Hủy
                </button>
                <button type="button"
                        onclick="confirmDeleteRoom()"
                        class="rounded-xl bg-red-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700">
                    Xóa phòng trọ
                </button>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            let deleteRoomForm = null;

            function openDeleteRoomModal(form) {
                deleteRoomForm = form;

                const modal = document.getElementById('deleteRoomModal');
                modal.classList.remove('hidden');
                modal.classList.add('flex');

                return false;
            }

            function closeDeleteRoomModal() {
                const modal = document.getElementById('deleteRoomModal');
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                deleteRoomForm = null;
            }

            function confirmDeleteRoom() {
                if (!deleteRoomForm) return;

                const form = deleteRoomForm;
                deleteRoomForm = null;
                form.submit();
            }

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeDeleteRoomModal();
                }
            });

            document.getElementById('deleteRoomModal').addEventListener('click', function (event) {
                if (event.target === this) {
                    closeDeleteRoomModal();
                }
            });
        </script>
    @endpush

@endsection
