@extends('layouts.admin')

@section('title', 'Tổng quan - Nhà Trọ TVU')

@push('styles')
<style>
@layer base { html, body { margin: 0; padding: 0; } body { overscroll-behavior: none; } main > :first-child { margin-top: 0 !important; } main > :last-child { margin-bottom: 0 !important; } } ::-webkit-scrollbar { display: block; height: 8px; } ::-webkit-scrollbar-thumb { background: #aab3c5; border-radius: 8px; }
/* Responsive: bang hoat dong phong tro */
#room-activity-table-wrap {
    display: block;
    width: 100%;
    max-width: 100%;
    min-width: 0;
    overflow-x: auto;
    overflow-y: hidden;
    -webkit-overflow-scrolling: touch;
}

#room-activity-table {
    width: 100%;
    min-width: 850px;
    table-layout: fixed;
    border-collapse: collapse;
}

#room-activity-table th,
#room-activity-table td {
    vertical-align: middle;
    overflow-wrap: normal;
}

#room-activity-table th:nth-child(1),
#room-activity-table td:nth-child(1),
#room-activity-table th:nth-child(4),
#room-activity-table td:nth-child(4),
#room-activity-table th:nth-child(5),
#room-activity-table td:nth-child(5),
#room-activity-table th:nth-child(6),
#room-activity-table td:nth-child(6) {
    white-space: nowrap;
}

@media (max-width: 768px) {
    #room-activity-table {
        min-width: 850px;
    }
}
</style>
@endpush

@section('content')

<div class="flex flex-col w-full min-w-0">
<!-- Work Area Header -->
<div class="mb-space-xl flex flex-col gap-5">

    <div class="flex flex-col gap-space-xs">
        <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">
            Tổng quan hệ thống
        </h1>
        <p class="font-body-md text-body-md text-on-surface-variant max-w-2xl">
            Chào mừng trở lại! Xem nhanh tình trạng phòng, nhà trọ và các yêu cầu liên hệ mới nhất từ sinh viên.
        </p>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        @if (auth()->user()->role === 'landlord')
            <a class="flex min-h-[52px] items-center justify-center gap-2 rounded-xl border border-outline-variant/50 bg-surface-container-lowest px-4 py-3 font-label-md text-label-md text-on-surface shadow-sm transition hover:-translate-y-0.5 hover:border-primary hover:bg-surface-container-low hover:shadow-md"
               href="{{ route('nha-tro.create') }}">
                <span class="material-symbols-outlined text-[20px] text-primary">domain_add</span>
                <span>Thêm nhà trọ</span>
            </a>
        @endif

        @if (auth()->user()->role === 'landlord')
            <a class="flex min-h-[52px] items-center justify-center gap-2 rounded-xl bg-primary px-4 py-3 font-label-md text-label-md text-on-primary shadow-sm transition hover:-translate-y-0.5 hover:bg-primary-container hover:shadow-md"
               href="{{ route('phong-tro.create') }}">
                <span class="material-symbols-outlined text-[20px]">add_home</span>
                <span>Thêm phòng trọ mới</span>
            </a>
        @endif

        <a class="flex min-h-[52px] items-center justify-center gap-2 rounded-xl border border-outline-variant/50 bg-surface-container-lowest px-4 py-3 font-label-md text-label-md text-on-surface shadow-sm transition hover:-translate-y-0.5 hover:border-primary hover:bg-surface-container-low hover:shadow-md"
           href="{{ route('home') }}">
            <span class="material-symbols-outlined text-[20px] text-primary">public</span>
            <span>Xem trang công khai</span>
        </a>

    </div>
</div>

<!-- KPI Metric Summary Row -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-lg mb-space-xl">
<!-- KPI 1: Houses -->
<div class="p-6 bg-surface-container-lowest rounded-xl shadow-sm flex h-full flex-col relative overflow-hidden group hover:shadow-md transition min-h-[220px]">
<div class="absolute -right-4 -bottom-4 w-24 h-24 bg-surface-container rounded-full opacity-60 pointer-events-none group-hover:scale-110 transition-transform"></div>
<div class="flex min-h-[56px] items-center justify-between mb-space-md">
<span class="font-label-md text-label-md text-on-surface-variant">Tổng số nhà trọ</span>
<div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[22px]">apartment</span>
</div>
</div>
<div>
<div class="flex items-baseline gap-space-xs">
<span class="font-display text-[2.75rem] sm:text-5xl text-on-surface tracking-tight leading-none whitespace-nowrap">{{ $tongNhaTro }}</span>
<span class="font-body-sm text-body-sm text-on-surface-variant whitespace-nowrap">cơ sở</span>
</div>
<p class="font-caption text-caption text-secondary mt-space-xs flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">check_circle</span>
          Dữ liệu nhà trọ thực tế trong hệ thống
        </p>
</div>
</div>
<!-- KPI 2: Rooms Status -->
<div class="p-6 bg-surface-container-lowest rounded-xl shadow-sm flex h-full flex-col relative overflow-hidden group hover:shadow-md transition min-h-[220px]">
<div class="flex min-h-[56px] items-center justify-between mb-space-md">
<span class="font-label-md text-label-md text-on-surface-variant">Tổng số phòng trọ</span>
<div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[22px]">meeting_room</span>
</div>
</div>
<div>
<div class="flex items-baseline gap-space-xs">
<span class="font-display text-[2.75rem] sm:text-5xl text-on-surface tracking-tight leading-none whitespace-nowrap">{{ $tongPhong }}</span>
<span class="font-body-sm text-body-sm text-on-surface-variant whitespace-nowrap">phòng</span>
</div>
<!-- Occupancy Bar -->
<div class="w-full bg-surface-container h-2 rounded-full mt-2 overflow-hidden flex">
<div class="bg-primary h-full" style="width: {{ $tongPhong > 0 ? ($phongDaThue / $tongPhong) * 100 : 0 }}%;" title="Đang thuê: {{ $phongDaThue }}"></div>
<div class="bg-secondary-fixed-dim h-full" style="width: {{ $tongPhong > 0 ? ($phongConTrong / $tongPhong) * 100 : 0 }}%;" title="Còn trống: {{ $phongConTrong }}"></div>
<div class="bg-slate-500 h-full" style="width: {{ $tongPhong > 0 ? ($phongNgungKinhDoanh / $tongPhong) * 100 : 0 }}%;" title="Ngừng kinh doanh: {{ $phongNgungKinhDoanh }}"></div>
</div>
<div class="flex items-center justify-between font-caption text-caption text-on-surface-variant mt-2 pt-1">
<span class="flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-primary inline-block"></span>{{ $phongDaThue }} thuê</span>
<span class="flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-secondary-fixed-dim inline-block"></span>{{ $phongConTrong }} trống</span>
<span class="flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-slate-500 inline-block"></span>{{ $phongNgungKinhDoanh }} ngừng</span>
</div>
</div>
</div>
<!-- KPI 3: Active Students -->
<div class="p-6 bg-surface-container-lowest rounded-xl shadow-sm flex h-full flex-col relative overflow-hidden group hover:shadow-md transition min-h-[220px]">
<div class="absolute -right-4 -bottom-4 w-24 h-24 bg-surface-container-high rounded-full opacity-40 pointer-events-none group-hover:scale-110 transition-transform"></div>
<div class="flex min-h-[56px] items-center justify-between mb-space-md">
<span class="font-label-md text-label-md text-on-surface-variant">Tổng số sinh viên</span>
<div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[22px]">group</span>
</div>
</div>
<div>
<div class="flex items-baseline gap-space-xs">
<span class="font-display text-[2.75rem] sm:text-5xl text-on-surface tracking-tight leading-none whitespace-nowrap">{{ $tongSinhVien ?? "—" }}</span>
<span class="font-body-sm text-body-sm text-on-surface-variant whitespace-nowrap">sinh viên</span>
</div>
<p class="font-caption text-caption text-on-surface-variant mt-space-xs flex items-center gap-1">
<span class="material-symbols-outlined text-[14px] text-primary">assignment_turned_in</span>
          Đang lưu trú có hợp đồng
        </p>
</div>
</div>
<!-- KPI 4: Pending Inquiries -->
<div class="p-6 bg-surface-container-lowest rounded-xl shadow-sm flex h-full flex-col relative overflow-hidden group hover:shadow-md transition min-h-[220px]">
<div class="flex min-h-[56px] items-center justify-between mb-space-md">
<span class="font-label-md text-label-md text-on-surface-variant">Yêu cầu liên hệ mới</span>
<div class="w-10 h-10 rounded-lg bg-tertiary-fixed flex items-center justify-center text-on-tertiary-fixed">
<span class="material-symbols-outlined text-[22px]">mark_chat_unread</span>
</div>
</div>
<div>
<div class="flex items-baseline gap-space-sm">
<span class="font-display text-[2.75rem] sm:text-5xl text-on-surface tracking-tight leading-none whitespace-nowrap">{{ $tongYeuCau }}</span>
<span class="px-2 py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-caption text-caption animate-pulse">
            {{ $yeuCauChoXuLy }} chờ xử lý
          </span>
</div>
<p class="font-caption text-caption text-on-surface-variant mt-space-xs flex items-center gap-1">
<span class="material-symbols-outlined text-[14px] text-tertiary">call</span>
          Tổng yêu cầu liên hệ trong hệ thống
        </p>
</div>
</div>
</div>
<!-- Bento Grid: Main Function Modules & Recent Inquiries -->
<div class="grid grid-cols-1 {{ $isAdmin ? 'lg:grid-cols-1' : 'lg:grid-cols-12' }} gap-space-lg mb-space-xl items-stretch">

    <!-- Left Column: Quản lý nhà trọ và chức năng -->
    <div class="{{ $isAdmin ? 'lg:col-span-1' : 'lg:col-span-7' }} flex flex-col gap-gutter min-w-0">

        <!-- Danh sách nhà trọ -->
        <section class="bg-surface-container-lowest rounded-xl shadow-sm p-space-lg flex flex-col h-full">
            <div class="flex items-center justify-between gap-3 mb-space-md">
                <div class="flex items-center gap-space-sm min-w-0">
                    <div class="w-9 h-9 shrink-0 rounded-lg bg-primary-fixed flex items-center justify-center text-on-primary-fixed-variant">
                        <span class="material-symbols-outlined text-[21px]">holiday_village</span>
                    </div>
                    <div class="min-w-0">
                        <h2 class="font-headline-sm text-headline-sm text-on-surface">Danh sách nhà trọ</h2>
                        <p class="font-caption text-caption text-on-surface-variant">{{ $tongNhaTro }} cơ sở nhà trọ trong hệ thống</p>
                    </div>
                </div>
                @if (! $isAdmin)
                    <a href="{{ route('nha-tro.index') }}" class="shrink-0 font-label-md text-label-md text-primary hover:underline inline-flex items-center gap-1">
                        Chi tiết <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </a>
                @endif
            </div>

            <div class="grid grid-cols-1 gap-space-lg">
                @forelse ($nhaTros as $nhaTro)
                    @php
                        $soPhong = $nhaTro->phongTros->count();
                        $soPhongTrong = $nhaTro->phongTros->where('status', 'con_phong')->count();
                        $soPhongDaThue = $nhaTro->phongTros->where('status', 'da_thue')->count();
                        $tyLeDaThue = $soPhong > 0 ? ($soPhongDaThue / $soPhong) * 100 : 0;
                        $giaThapNhat = $nhaTro->phongTros->min('price');
                        $giaCaoNhat = $nhaTro->phongTros->max('price');
                    @endphp

                    <article class="p-space-md rounded-xl bg-surface-container-low hover:bg-surface-container transition flex flex-col justify-between gap-3 min-w-0">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-start justify-between gap-2 mb-2">
                                <h3 class="font-title-md text-title-md text-on-surface break-words">{{ $nhaTro->name }}</h3>
                                <span class="px-2 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-caption text-caption whitespace-nowrap">
                                    {{ $soPhongTrong }}/{{ $soPhong }} phòng trống
                                </span>
                            </div>
                            <p class="font-body-sm text-body-sm text-on-surface-variant flex items-start gap-1 min-w-0 mb-3">
                                <span class="material-symbols-outlined text-[16px] shrink-0">location_on</span>
                                <span class="min-w-0 flex-1 truncate" title="{{ $nhaTro->address }}">{{ $nhaTro->address }}</span>
                            </p>

                            <div class="mt-3 mb-1">
                                <div class="flex items-center justify-between gap-2 mb-1.5">
                                    <span class="font-caption text-caption text-on-surface-variant">Tình trạng phòng</span>
                                    <span class="font-caption text-caption font-semibold text-on-surface">
                                        {{ $soPhongDaThue }}/{{ $soPhong }} đã thuê
                                    </span>
                                </div>
                                <div class="h-2 w-full overflow-hidden rounded-full bg-outline-variant/30"
                                     role="progressbar"
                                     aria-label="Tỷ lệ phòng đã thuê"
                                     aria-valuemin="0"
                                     aria-valuemax="100"
                                     aria-valuenow="{{ round($tyLeDaThue) }}">
                                    <div class="h-full rounded-full bg-primary transition-all duration-300"
                                         style="width: {{ $tyLeDaThue }}%">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-outline-variant/30">
                            <span class="font-caption text-caption text-on-surface-variant">
                                @if ($giaThapNhat !== null)
                                    {{ number_format($giaThapNhat / 1000000, 1, ',', '.') }}
                                    @if ($giaCaoNhat != $giaThapNhat)
                                        – {{ number_format($giaCaoNhat / 1000000, 1, ',', '.') }}
                                    @endif
                                    triệu/tháng
                                @else
                                    Chưa có phòng
                                @endif
                            </span>
                            @if (! $isAdmin)
                                <a href="{{ route('nha-tro.index') }}" class="px-3 py-1.5 rounded-lg bg-surface-container-highest text-on-surface font-label-sm text-label-sm hover:bg-primary hover:text-on-primary transition">
                                    Quản lý
                                </a>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="col-span-full p-space-lg rounded-xl bg-surface-container-low text-center">
                        <span class="material-symbols-outlined text-3xl text-on-surface-variant">apartment</span>
                        <p class="font-body-sm text-body-sm text-on-surface-variant whitespace-nowrap mt-2">Chưa có nhà trọ nào trong hệ thống.</p>
                    </div>
                @endforelse
            </div>
        </section>

        </div>

    <!-- Right Column: Tổng quan hoạt động -->
    @unless ($isAdmin)
    <div class="lg:col-span-5 flex flex-col gap-space-md min-w-0">

        <!-- Yêu cầu liên hệ gần đây -->
        <section class="bg-surface-container-lowest rounded-xl shadow-sm p-space-lg min-w-0 h-full flex flex-col">
            <div class="flex items-center justify-between gap-2 mb-space-md">
                <div class="flex items-center gap-space-sm min-w-0">
                    <div class="w-9 h-9 shrink-0 rounded-lg bg-tertiary-fixed flex items-center justify-center text-on-tertiary-fixed">
                        <span class="material-symbols-outlined text-[21px]">mark_chat_unread</span>
                    </div>
                    <div class="min-w-0">
                        <h2 class="font-headline-sm text-headline-sm text-on-surface">Yêu cầu liên hệ mới</h2>
                        <p class="font-caption text-caption text-on-surface-variant">{{ $yeuCauLienHes->count() }} yêu cầu mới nhất</p>
                    </div>
                </div>
                <span class="px-2 py-1 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-caption text-caption whitespace-nowrap">
                    {{ $yeuCauChoXuLy }} chờ xử lý
                </span>
            </div>

            <div class="flex flex-col gap-space-sm">
                @forelse ($yeuCauLienHes as $yeuCau)
                    <article class="p-space-md rounded-xl bg-surface-container-low hover:bg-surface-container transition min-w-0">
                        <div class="flex items-start justify-between gap-2 mb-2">
                            <div class="min-w-0">
                                <h3 class="font-title-md text-title-md text-on-surface break-words">
                                    {{ $yeuCau->contact_name ?: ($yeuCau->sinhVien?->full_name ?? 'Người liên hệ') }}
                                </h3>
                                <p class="font-caption text-caption text-on-surface-variant mt-0.5">
                                    {{ $yeuCau->created_at?->diffForHumans() ?? '—' }}
                                </p>
                            </div>
                            <span class="shrink-0 px-2 py-1 rounded-full bg-primary-fixed text-on-primary-fixed-variant font-caption text-caption">
                                {{ [
    'cho_xu_ly' => 'Chờ xử lý',
    'da_phan_hoi' => 'Đã phản hồi',
    'da_huy' => 'Đã hủy',
    'da_hoan_tat' => 'Đã hoàn tất',
][$yeuCau->status ?? ''] ?? 'Chưa xác định' }}
                            </span>
                        </div>

                        <div class="flex flex-col gap-1 text-on-surface-variant font-body-sm text-body-sm">
                            @if ($yeuCau->contact_phone)
                                <p class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[16px] text-primary">call</span>
                                    <span>{{ $yeuCau->contact_phone }}</span>
                                </p>
                            @endif
                            <p class="flex items-center gap-2 min-w-0">
                                <span class="material-symbols-outlined text-[16px] text-primary shrink-0">meeting_room</span>
                                <span class="break-words">{{ $yeuCau->phongTro?->room_name ?? 'Chưa xác định phòng' }} · {{ $yeuCau->phongTro?->nhaTro?->name ?? 'Chưa xác định nhà trọ' }}</span>
                            </p>
                        </div>

                        @if ($yeuCau->message)
                            <p class="mt-2 pt-2 border-t border-outline-variant/30 font-caption text-caption text-on-surface-variant">
                                {{ $yeuCau->message }}
                            </p>
                        @endif
                    </article>
                @empty
                    <div class="py-7 px-4 rounded-xl bg-surface-container-low text-center">
                        <span class="material-symbols-outlined text-3xl text-on-surface-variant">inbox</span>
                        <p class="font-body-sm text-body-sm text-on-surface-variant whitespace-nowrap mt-2">Chưa có yêu cầu liên hệ mới.</p>
                    </div>
                @endforelse
            </div>

            @if (! $isAdmin)
                <a href="{{ route('yeu-cau-lien-he.index') }}" class="mt-space-md pt-space-sm border-t border-outline-variant/30 font-label-md text-label-md text-primary hover:underline inline-flex items-center gap-1">
                    Xem tất cả yêu cầu
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
            @endif
        </section>

    </div>
    @endunless
</div>



<!-- Section 4: Recent Room Activity Table -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-lg flex flex-col mb-space-md w-full min-w-0">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm mb-space-lg">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-lg bg-primary-fixed flex items-center justify-center text-on-primary-fixed-variant">
<span class="material-symbols-outlined text-[20px]">history_toggle_off</span>
</div>
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface">Hoạt động phòng trọ gần đây</h2>
</div>
</div>
</div>
<!-- Data Table Container -->
<div id="room-activity-table-wrap" class="w-full min-w-0">
<table id="room-activity-table" class="w-full text-left font-body-sm text-body-sm">
<colgroup>
    <col style="width: 12%">
    <col style="width: 25%">
    <col style="width: 22%">
    <col style="width: 19%">
    <col style="width: 22%">
</colgroup>
<thead class="bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider">
<tr>
    <th class="px-4 py-3 rounded-l-lg">Mã phòng</th>
    <th class="px-4 py-3">Nhà trọ / cơ sở</th>
    <th class="px-4 py-3">Diện tích &amp; tiện ích</th>
    <th class="px-4 py-3">Giá thuê / tháng</th>
    <th class="px-4 py-3 rounded-r-lg">Trạng thái</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container">
@forelse ($phongTros as $phongTro)
<tr class="hover:bg-surface-container-low/60 transition-colors">
    <td class="px-4 py-4 font-bold text-primary whitespace-nowrap">
        {{ $phongTro->room_name }}
    </td>

    <td class="px-4 py-4">
        <div class="font-semibold text-on-surface truncate"
             title="{{ $phongTro->nhaTro?->name ?? 'Chưa xác định' }}">
            {{ $phongTro->nhaTro?->name ?? 'Chưa xác định' }}
        </div>
        <div class="mt-1 font-caption text-caption text-on-surface-variant line-clamp-2"
             title="{{ $phongTro->nhaTro?->address ?? 'Chưa có địa chỉ' }}">
            {{ $phongTro->nhaTro?->address ?? 'Chưa có địa chỉ' }}
        </div>
    </td>

    <td class="px-4 py-4 text-on-surface-variant">
        <div class="font-medium text-on-surface whitespace-nowrap">
            {{ $phongTro->area !== null ? number_format((float) $phongTro->area, 2, ',', '.') . ' m²' : 'Chưa cập nhật' }}
        </div>
        @if ($phongTro->amenities)
            <div class="mt-1 text-xs text-on-surface-variant truncate"
                 title="{{ $phongTro->amenities }}">
                {{ $phongTro->amenities }}
            </div>
        @else
            <div class="mt-1 text-xs text-on-surface-variant">Tiêu chuẩn cơ bản</div>
        @endif
    </td>

    <td class="px-4 py-4 font-bold text-primary whitespace-nowrap tabular-nums">
        {{ number_format((float) $phongTro->price, 0, ',', '.') }} đ
    </td>

    <td class="px-4 py-4">
        @php
            $trangThai = [
                'con_phong' => 'Còn phòng',
                'da_thue' => 'Đã thuê',
                'ngung_kinh_doanh' => 'Ngừng kinh doanh',
            ];
            $nhanTrangThai = $trangThai[$phongTro->status] ?? $phongTro->status;
        @endphp

        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full font-caption text-caption font-medium whitespace-nowrap
            {{ $phongTro->status === 'con_phong' ? 'bg-emerald-50 text-emerald-700' : '' }}
            {{ $phongTro->status === 'da_thue' ? 'bg-surface-container-high text-primary' : '' }}
            {{ $phongTro->status === 'ngung_kinh_doanh' ? 'bg-slate-100 text-slate-700' : '' }}">
            <span class="w-1.5 h-1.5 rounded-full
                {{ $phongTro->status === 'con_phong' ? 'bg-emerald-600' : '' }}
                {{ $phongTro->status === 'da_thue' ? 'bg-primary' : '' }}
                {{ $phongTro->status === 'ngung_kinh_doanh' ? 'bg-slate-500' : '' }}"></span>
            {{ $nhanTrangThai }}
        </span>
    </td>

</tr>
@empty
<tr>
    <td colspan="5" class="px-4 py-8 text-center text-on-surface-variant">
        Chưa có phòng trọ nào trong hệ thống.
    </td>
</tr>
@endforelse
</tbody>
</table>
</div>
<div class="mt-space-md pt-space-sm flex items-center justify-between">
<span class="font-caption text-caption text-on-surface-variant">Hiển thị {{ $phongTros->count() }} / {{ $tongPhong }} phòng gần đây</span>

</div>
</div>
</div>

@endsection
