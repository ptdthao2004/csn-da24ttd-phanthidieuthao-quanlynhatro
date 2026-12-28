@extends('layouts.admin')

@section('title', 'Quản lý sinh viên | Nhà Trọ TVU')

@section('content')

@php
    $coDienThoai = $sinhViens->filter(fn ($sv) => filled($sv->phone))->count();
    $coEmail = $sinhViens->filter(fn ($sv) => filled($sv->email))->count();
    $coTruongHoc = $sinhViens->filter(fn ($sv) => filled($sv->school))->count();
@endphp

{{-- Tiêu đề trang --}}
<section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
    <div>
        <div class="mb-2 flex items-center gap-2 text-sm text-on-surface-variant">
            <span class="material-symbols-outlined text-lg">home</span>
            <span>Quản lý hệ thống</span>
            <span>/</span>
            <span class="font-medium text-primary">Sinh viên</span>
        </div>

        <h1 class="text-2xl font-bold tracking-tight text-on-surface md:text-3xl">
            Quản lý sinh viên
        </h1>

        <p class="mt-2 text-sm leading-6 text-on-surface-variant">
            Theo dõi thông tin và phòng trọ của sinh viên đang thuê.
        </p>
    </div>



    <a href="{{ route('sinh-vien.rentals.history') }}"
       class="inline-flex h-10 shrink-0 items-center justify-center gap-2 rounded-lg border border-primary/30 px-4 text-sm font-semibold text-primary transition hover:bg-primary/5">
        <span class="material-symbols-outlined text-lg">history</span>
        Lịch sử thuê
    </a>

</section>

{{-- Thông báo --}}
@if (session('success'))
    <div class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
        <span class="material-symbols-outlined text-xl">check_circle</span>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if (session('error'))
    <div class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        <span class="material-symbols-outlined text-xl">error</span>
        <span>{{ session('error') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        <div class="mb-2 flex items-center gap-2 font-semibold">
            <span class="material-symbols-outlined">error</span>
            Vui lòng kiểm tra lại thông tin
        </div>
        @foreach ($errors->all() as $error)
            <p class="mt-1">{{ $error }}</p>
        @endforeach
    </div>
@endif

{{-- Thống kê --}}
<section class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">

    <div class="rounded-2xl border border-outline-variant/40 bg-white p-4 shadow-sm">
        <div class="flex items-center justify-between gap-3">
            <p class="text-sm font-medium text-on-surface-variant">Sinh viên đang thuê</p>
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#F7F3EC] text-primary">
                <span class="material-symbols-outlined text-xl">groups</span>
            </div>
        </div>
        <p class="mt-2 text-3xl font-bold tracking-tight text-on-surface">
            {{ $sinhViens->count() }}
        </p>
        <p class="mt-1 text-xs text-on-surface-variant">Có lượt thuê đang hoạt động</p>
    </div>

    <div class="rounded-2xl border border-outline-variant/40 bg-white p-4 shadow-sm">
        <div class="flex items-center justify-between gap-3">
            <p class="text-sm font-medium text-on-surface-variant">Có số điện thoại</p>
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                <span class="material-symbols-outlined text-xl">call</span>
            </div>
        </div>
        <p class="mt-2 text-3xl font-bold tracking-tight text-on-surface">{{ $coDienThoai }}</p>
        <p class="mt-1 text-xs text-on-surface-variant">Hồ sơ có số liên hệ</p>
    </div>

    <div class="rounded-2xl border border-outline-variant/40 bg-white p-4 shadow-sm">
        <div class="flex items-center justify-between gap-3">
            <p class="text-sm font-medium text-on-surface-variant">Có email</p>
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-700">
                <span class="material-symbols-outlined text-xl">mail</span>
            </div>
        </div>
        <p class="mt-2 text-3xl font-bold tracking-tight text-on-surface">{{ $coEmail }}</p>
        <p class="mt-1 text-xs text-on-surface-variant">Hồ sơ có địa chỉ email</p>
    </div>

    <div class="rounded-2xl border border-outline-variant/40 bg-white p-4 shadow-sm">
        <div class="flex items-center justify-between gap-3">
            <p class="text-sm font-medium text-on-surface-variant">Có thông tin trường</p>
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                <span class="material-symbols-outlined text-xl">school</span>
            </div>
        </div>
        <p class="mt-2 text-3xl font-bold tracking-tight text-on-surface">{{ $coTruongHoc }}</p>
        <p class="mt-1 text-xs text-on-surface-variant">Hồ sơ đã cập nhật trường học</p>
    </div>

</section>

{{-- Danh sách sinh viên --}}
<section class="overflow-hidden rounded-2xl border border-outline-variant/40 bg-white shadow-sm">

    <div class="border-b border-outline-variant/30 px-5 py-5 md:px-6">
        <div class="flex flex-col justify-between gap-4 xl:flex-row xl:items-center">
            <div class="min-w-0 xl:shrink-0">
                <h2 class="text-lg font-bold text-on-surface">Danh sách sinh viên</h2>
                <p class="mt-1 text-sm text-on-surface-variant xl:whitespace-nowrap">
                    Tra cứu và quản lý thông tin sinh viên trong hệ thống.
                </p>
            </div>

        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full table-fixed text-left text-xs">
            <colgroup>
                <col style="width: 18%">
                <col style="width: 9%">
                <col style="width: 14%">
                <col style="width: 13%">
                <col style="width: 19%">
                <col style="width: 15%">
                <col style="width: 12%">
            </colgroup>
            <thead class="bg-surface-container-low text-xs font-semibold uppercase tracking-wider text-on-surface-variant">
                <tr>
                    <th class="break-words px-2 py-3">Sinh viên</th>
                    <th class="break-words px-2 py-3">Phòng đang thuê</th>
                    <th class="break-words px-2 py-3">Nhà trọ</th>
                    <th class="break-words px-2 py-3">Số điện thoại</th>
                    <th class="break-words px-2 py-3">Email</th>
                    <th class="break-words px-2 py-3">Trường học</th>
                    <th class="px-2 py-3 text-right">Thao tác</th>
                </tr>
            </thead>

            <tbody id="studentTableBody" class="divide-y divide-outline-variant/20">

                @forelse ($sinhViens as $sinhVien)
                    <tr
                        class="student-row transition-colors hover:bg-surface-container-low/70"
                        data-school="{{ $sinhVien->school ?? '' }}"
                    >
                        <td class="whitespace-nowrap px-2 py-3">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary/10 text-sm font-bold text-primary">
                                    {{ mb_strtoupper(mb_substr($sinhVien->full_name ?? 'S', 0, 1)) }}
                                </div>
                                <span class="font-semibold text-on-surface">
                                    {{ $sinhVien->full_name }}
                                </span>
                            </div>
                        </td>

                        <td class="whitespace-nowrap px-2 py-3 font-medium text-on-surface">
                            {{ $sinhVien->rentals->first()?->phongTro?->room_name ?? 'Chưa cập nhật' }}
                        </td>
                        <td class="break-words px-2 py-3 text-on-surface-variant">
                            {{ $sinhVien->rentals->first()?->phongTro?->nhaTro?->name ?? 'Chưa cập nhật' }}
                        </td>
                        <td class="break-words px-2 py-3 text-on-surface-variant">
                            {{ $sinhVien->phone ?: 'Chưa cập nhật' }}
                        </td>

                        <td class="break-words px-2 py-3 text-on-surface-variant">
                            {{ $sinhVien->email ?: 'Chưa cập nhật' }}
                        </td>

                        <td class="break-words px-2 py-3 text-on-surface-variant">
                            {{ $sinhVien->school ?: 'Chưa cập nhật' }}
                        </td>

                        <td class="whitespace-nowrap px-2 py-3">
                            <div class="flex flex-col items-end justify-center gap-2">

                                @php
                                    $luotThue = $sinhVien->rentals->first();
                                @endphp

                                @if ($luotThue)
                                    <button
    type="button"
    onclick="document.getElementById('returnModal-{{ $luotThue->id }}').showModal()"
    class="inline-flex h-9 items-center gap-1.5 rounded-lg bg-error/10 px-3 text-xs font-semibold text-error transition hover:bg-error/20"
>
    <span class="material-symbols-outlined text-base">logout</span>
    Trả phòng
</button>

<dialog
    id="returnModal-{{ $luotThue->id }}"
    class="m-auto max-h-[90vh] w-[calc(100%-2rem)] max-w-lg overflow-y-auto overscroll-contain rounded-2xl border border-outline-variant bg-white p-0 shadow-2xl backdrop:bg-black/40"
>
    <div class="p-6">
        <div class="mb-5 flex items-start justify-between gap-3">
            <div>
                <h3 class="text-xl font-bold text-on-surface">Xác nhận trả phòng</h3>
                <p class="mt-1 text-sm text-on-surface-variant">
                    Vui lòng kiểm tra thông tin trước khi xác nhận.
                </p>
            </div>
            <button
                type="button"
                onclick="this.closest('dialog').close()"
                class="rounded-lg p-1 text-on-surface-variant transition hover:bg-gray-100"
                aria-label="Đóng"
            >
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <div class="mb-5 rounded-xl bg-surface-container-low p-4">
            <h4 class="mb-3 text-sm font-semibold text-on-surface">Thông tin sinh viên</h4>

            <div class="space-y-3 text-sm">
                <div class="flex justify-between gap-3">
                    <span class="text-on-surface-variant">Họ tên</span>
                    <span class="text-right font-semibold text-on-surface">{{ $sinhVien->full_name }}</span>
                </div>
                <div class="flex justify-between gap-3">
                    <span class="text-on-surface-variant">Phòng</span>
                    <span class="font-semibold text-on-surface">{{ $luotThue->phongTro?->room_name ?? 'Chưa cập nhật' }}</span>
                </div>
                <div class="flex justify-between gap-3">
                    <span class="text-on-surface-variant">Ngày bắt đầu thuê</span>
                    <span class="font-semibold text-on-surface">{{ $luotThue->move_in_date->format('d/m/Y') }}</span>
                </div>
            </div>
        </div>

        <form
            action="{{ route('sinh-vien.rentals.end', $luotThue) }}"
            method="POST"
        >
            @csrf
            @method('PATCH')

            <label
                for="actual_move_out_date_{{ $luotThue->id }}"
                class="mb-2 block text-sm font-semibold text-on-surface"
            >
                Ngày trả phòng thực tế
            </label>

            <input
                type="date"
                id="actual_move_out_date_{{ $luotThue->id }}"
                name="actual_move_out_date"
                value="{{ now()->toDateString() }}"
                min="{{ $luotThue->move_in_date->format('Y-m-d') }}"
                max="{{ now()->toDateString() }}"
                required
                class="h-11 w-full rounded-lg border border-outline-variant bg-white px-3 text-sm text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"
            >

            <p class="mt-2 text-xs text-on-surface-variant">
                Ngày trả không được trước ngày bắt đầu thuê hoặc sau ngày hiện tại.
            </p>

            <div class="mt-6 flex flex-wrap justify-end gap-3">
                <button
                    type="button"
                    onclick="this.closest('dialog').close()"
                    class="h-10 rounded-lg border border-outline-variant px-4 text-sm font-semibold text-on-surface transition hover:bg-gray-50"
                >
                    Hủy
                </button>

                <button
                    type="submit"
                    class="inline-flex h-10 shrink-0 items-center justify-center gap-2 whitespace-nowrap rounded-lg bg-red-600 px-4 text-sm font-semibold text-white transition hover:bg-red-700"
                >
                    <span class="material-symbols-outlined text-base">check_circle</span>
                    Xác nhận trả phòng
                </button>
            </div>
        </form>
    </div>
</dialog>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr id="emptyStudentRow">
                        <td colspan="7" class="px-6 py-16 text-center">
                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-surface-container-low text-outline">
                                <span class="material-symbols-outlined text-3xl">groups</span>
                            </div>
                            <p class="mt-4 font-semibold text-on-surface">Chưa có sinh viên đang thuê phòng</p>
                            <p class="mt-1 text-sm text-on-surface-variant">
                                Sinh viên sẽ xuất hiện tại đây sau khi Chủ trọ xác nhận đã nhận tiền đặt cọc.
                            </p>
                        </td>
                    </tr>
                @endforelse

                <tr id="noSearchResult" class="hidden">
                    <td colspan="7" class="px-6 py-12 text-center">
                        <span class="material-symbols-outlined text-3xl text-outline">search_off</span>
                        <p class="mt-2 text-sm text-on-surface-variant">
                            Không tìm thấy sinh viên phù hợp.
                        </p>
                    </td>
                </tr>

            </tbody>
        </table>
    </div>

    <div class="flex flex-col justify-between gap-2 border-t border-outline-variant/30 px-5 py-4 text-xs text-on-surface-variant sm:flex-row sm:items-center md:px-6">
        <span>Danh sách sinh viên có lượt thuê đang hoạt động</span>
    </div>

</section>

@endsection

@push('scripts')

@endpush
