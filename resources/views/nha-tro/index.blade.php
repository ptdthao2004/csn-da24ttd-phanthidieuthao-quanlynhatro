@extends('layouts.admin')

@section('title', 'Quản lý nhà trọ - Nhà Trọ TVU')

@section('content')

@php
    $tongPhong = $nhaTros->sum('phong_tros_count');
    $phongDaThue = $nhaTros->sum('phong_da_thue_count');
    $phongConTrong = $nhaTros->sum('phong_con_trong_count');
    $phongNgungKinhDoanh = $nhaTros->sum('phong_ngung_kinh_doanh_count');
    $phongDangKhaiThac = $tongPhong - $phongNgungKinhDoanh;
    $tyLeLapDay = $phongDangKhaiThac > 0 ? round(($phongDaThue / $phongDangKhaiThac) * 100, 1) : 0;
@endphp

<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-primary">
                        Nhà Trọ TVU
                    </p>
                    <h1 class="text-2xl font-bold tracking-tight text-on-surface md:text-3xl">
                        QUẢN LÝ NHÀ TRỌ
                    </h1>
                    <p class="mt-2 text-sm text-on-surface-variant">
                        Danh sách và thông tin các cơ sở nhà trọ trong hệ thống.
                    </p>
                </div>

                @if(auth()->user()->role === 'landlord')
                <a href="{{ route('nha-tro.create') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-primary-container">
                    <span class="material-symbols-outlined text-xl">add_business</span>
                    Thêm cơ sở mới
                </a>
                @endif
            </div>

            @if (session('success'))
                <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl bg-white p-4 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wider text-outline">Tổng số phòng</span>
                        <span class="material-symbols-outlined rounded-xl bg-[#F7F3EC] p-2 text-xl text-primary">apartment</span>
                    </div>
                    <div class="mt-2 flex items-baseline gap-2">
                        <span class="text-3xl font-bold">{{ $tongPhong }}</span>
                        <span class="text-sm text-on-surface-variant">phòng</span>
                    </div>
                    <p class="mt-1 text-xs text-on-surface-variant">
                        {{ $nhaTros->count() }} cơ sở nhà trọ
                    </p>
                </div>

                <div class="rounded-2xl bg-white p-4 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wider text-outline">Phòng đã thuê</span>
                        <span class="material-symbols-outlined rounded-xl bg-green-50 p-2 text-xl text-secondary">groups</span>
                    </div>
                    <div class="mt-2 flex items-baseline gap-2">
                        <span class="text-3xl font-bold">{{ $phongDaThue }}</span>
                        <span class="text-sm text-on-surface-variant">phòng</span>
                    </div>
                    <p class="mt-1 text-xs text-secondary">Đang có người thuê</p>
                </div>

                <div class="rounded-2xl bg-white p-4 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wider text-outline">Phòng còn trống</span>
                        <span class="material-symbols-outlined rounded-xl bg-amber-50 p-2 text-xl text-tertiary">door_open</span>
                    </div>
                    <div class="mt-2 flex items-baseline gap-2">
                        <span class="text-3xl font-bold">{{ $phongConTrong }}</span>
                        <span class="text-sm text-on-surface-variant">phòng</span>
                    </div>
                    <p class="mt-1 text-xs text-tertiary">Sẵn sàng cho thuê</p>
                </div>

                <div class="rounded-2xl bg-white p-4 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wider text-outline">Ngừng kinh doanh</span>
                        <span class="material-symbols-outlined rounded-xl bg-slate-100 p-2 text-xl text-slate-600">block</span>
                    </div>
                    <div class="mt-2 flex items-baseline gap-2">
                        <span class="text-3xl font-bold">{{ $phongNgungKinhDoanh }}</span>
                        <span class="text-sm text-on-surface-variant">phòng</span>
                    </div>
                    <p class="mt-1 text-xs text-on-surface-variant">Không tiếp tục khai thác</p>
                </div>
            </section>

            <section class="space-y-5">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-on-surface">
                            DANH SÁCH CƠ SỞ NHÀ TRỌ
                        </h2>
                        <p class="mt-1 text-sm text-on-surface-variant">
                            Thông tin được cập nhật từ cơ sở dữ liệu.
                        </p>
                    </div>


                </div>

                @forelse ($nhaTros as $nhaTro)
                    <article class="overflow-hidden rounded-2xl bg-white shadow-sm transition hover:shadow-md">
                        <div class="relative flex min-h-56 flex-col justify-end overflow-hidden bg-gradient-to-br from-[#4A2C24] via-[#873E2D] to-[#F7F3EC]0 p-6">
                            @php
                                $anhDaiDien = $nhaTro->hinhAnhs->firstWhere('is_primary', true)
                                    ?? $nhaTro->hinhAnhs->first();
                            @endphp

                            @if ($anhDaiDien)
                                <img
                                    src="{{ asset('storage/' . $anhDaiDien->image_path) }}"
                                    alt="Ảnh {{ $nhaTro->name }}"
                                    class="absolute inset-0 h-full w-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/35 to-black/10"></div>
                            @else
                                <div class="absolute right-5 top-3 opacity-20">
                                    <span class="material-symbols-outlined text-8xl text-white">apartment</span>
                                </div>
                            @endif

                            <div class="relative z-10">
                                <span class="mb-3 inline-flex rounded-full bg-white/15 px-3 py-1 text-xs font-medium text-white backdrop-blur">
                                    Cơ sở nhà trọ
                                </span>
                                <h3 class="text-xl font-bold text-white">
                                    {{ $nhaTro->name }}
                                </h3>
                                <p class="mt-2 flex items-start gap-2 text-sm text-[#F7F3EC]">
                                    <span class="material-symbols-outlined text-lg">location_on</span>
                                    <span>{{ $nhaTro->address }}</span>
                                </p>
                            </div>
                        </div>

                        <div class="space-y-5 p-5 md:p-6">
                            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                                <div class="rounded-xl bg-surface-container-low p-3 text-center">
                                    <p class="text-xs text-on-surface-variant">Tổng quy mô</p>
                                    <p class="mt-1 text-xl font-bold">{{ $nhaTro->phong_tros_count }}</p>
                                    <p class="text-xs text-on-surface-variant">phòng</p>
                                </div>

                                <div class="rounded-xl bg-[#F7F3EC] p-3 text-center">
                                    <p class="text-xs text-on-surface-variant">Đang thuê</p>
                                    <p class="mt-1 text-xl font-bold text-primary">{{ $nhaTro->phong_da_thue_count }}</p>
                                    <p class="text-xs text-on-surface-variant">phòng</p>
                                </div>

                                <div class="rounded-xl bg-green-50 p-3 text-center">
                                    <p class="text-xs text-on-surface-variant">Còn trống</p>
                                    <p class="mt-1 text-xl font-bold text-secondary">{{ $nhaTro->phong_con_trong_count }}</p>
                                    <p class="text-xs text-on-surface-variant">phòng</p>
                                </div>


                                <div class="rounded-xl bg-slate-100 p-3 text-center">
                                    <p class="text-xs text-on-surface-variant">Ngừng kinh doanh</p>
                                    <p class="mt-1 text-xl font-bold text-slate-700">{{ $nhaTro->phong_ngung_kinh_doanh_count }}</p>
                                    <p class="text-xs text-on-surface-variant">phòng</p>
                                </div>
                            </div>

                            @if ($nhaTro->description)
                                <div>
                                    <p class="mb-1 text-xs font-semibold uppercase tracking-wider text-outline">
                                        Mô tả cơ sở
                                    </p>
                                    <p class="text-sm leading-6 text-on-surface-variant">
                                        {{ $nhaTro->description }}
                                    </p>
                                </div>
                            @endif

                            <div class="flex flex-col gap-3 rounded-xl bg-surface-container-low p-4 sm:flex-row sm:items-center sm:justify-between">
                                <div class="min-w-0">
                                    <p class="text-xs text-on-surface-variant">Thông tin liên hệ</p>
                                    <p class="mt-1 text-sm font-semibold">
                                        {{ $nhaTro->chuTro?->name ?? 'Chưa có thông tin chủ trọ' }}
                                    </p>
                                    <p class="mt-1 text-sm text-primary">
                                        {{ $nhaTro->phone ?: 'Chưa cập nhật số điện thoại' }}
                                    </p>
                                </div>

                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('nha-tro.show', $nhaTro) }}"
                                       class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-white transition hover:bg-primary-container">
                                        <span class="material-symbols-outlined text-lg">visibility</span>
                                        Xem chi tiết
                                    </a>

                                    @if(auth()->user()->role === 'landlord')
                                    <a href="{{ route('nha-tro.edit', $nhaTro) }}"
                                       class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-surface-container-high px-3 py-2.5 text-sm font-medium text-on-surface transition hover:bg-surface-container">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                        Sửa
                                    </a>

                                    <button type="button"
        data-delete-url="{{ route('nha-tro.destroy', $nhaTro) }}"
        data-house-name="{{ $nhaTro->name }}"
        class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-red-50 px-3 py-2.5 text-sm font-medium text-red-700 transition hover:bg-red-100">
    <span class="material-symbols-outlined text-lg">delete</span>
    Xóa
</button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl border border-dashed border-outline-variant bg-white px-6 py-14 text-center">
                        <span class="material-symbols-outlined text-5xl text-outline">domain_disabled</span>
                        <h3 class="mt-3 text-lg font-semibold">Chưa có cơ sở nhà trọ</h3>
                        <p class="mt-2 text-sm text-on-surface-variant">
                            Hãy thêm nhà trọ mới để bắt đầu quản lý.
                        </p>
                        @if(auth()->user()->role === 'landlord')
                        <a href="{{ route('nha-tro.create') }}"
                           class="mt-5 inline-flex items-center gap-2 rounded-xl bg-primary px-5 py-3 text-sm font-semibold text-white hover:bg-primary-container">
                            <span class="material-symbols-outlined">add</span>
                            Thêm nhà trọ
                        </a>
                @endif
                    </div>
                @endforelse
            </section>


            <!-- BẢNG ĐƠN GIÁ ĐIỆN - NƯỚC VÀ PHÍ DỊCH VỤ -->
            <section class="overflow-hidden rounded-2xl bg-white p-5 shadow-sm md:p-6">
                <div class="mb-5 flex items-center gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                        <span class="material-symbols-outlined text-2xl">price_change</span>
                    </div>
                    <div>
                        <h3 class="text-base font-bold leading-6 text-on-surface md:text-lg">
                            BẢNG ĐƠN GIÁ ĐIỆN - NƯỚC &amp; PHÍ DỊCH VỤ
                        </h3>
                        <p class="mt-1 text-xs text-on-surface-variant">
                            Đơn giá được thiết lập theo từng cơ sở nhà trọ
                        </p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[850px] border-collapse text-left">
                        <thead>
                            <tr class="border-b border-outline-variant bg-surface-container-low text-xs font-semibold text-on-surface-variant">
                                <th class="rounded-l-xl px-5 py-4">CƠ SỞ LƯU TRÚ</th>
                                <th class="px-5 py-4">GIÁ ĐIỆN (ĐỒNG/KWH)</th>
                                <th class="px-5 py-4">GIÁ NƯỚC (ĐỒNG/M³)</th>
                                <th class="rounded-r-xl px-5 py-4">PHÍ DỊCH VỤ (ĐỒNG/THÁNG)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant/60 text-sm text-on-surface">
                            @forelse($nhaTros as $nhaTro)
                                <tr class="transition-colors hover:bg-surface-container-low/60">
                                    <td class="px-5 py-4">
                                        <span class="block font-semibold text-primary">
                                            {{ $nhaTro->name }}
                                        </span>
                                        <span class="mt-1 block text-xs text-on-surface-variant">
                                            {{ $nhaTro->address ?: 'Chưa cập nhật địa chỉ' }}
                                        </span>
                                        <span class="mt-1 block text-xs text-on-surface-variant">
                                            {{ $nhaTro->phongTros->count() }} phòng
                                        </span>
                                    </td>
                                    <td class="px-5 py-4">
                                        @if(!is_null($nhaTro->electricity_price))
                                            <span class="font-semibold">{{ number_format($nhaTro->electricity_price, 0, ',', '.') }} đ</span>
                                            <span class="text-xs text-on-surface-variant"> / kWh</span>
                                        @else
                                            <span class="text-xs text-on-surface-variant">Chưa cập nhật</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        @if(!is_null($nhaTro->water_price))
                                            <span class="font-semibold">{{ number_format($nhaTro->water_price, 0, ',', '.') }} đ</span>
                                            <span class="text-xs text-on-surface-variant"> / m³</span>
                                        @else
                                            <span class="text-xs text-on-surface-variant">Chưa cập nhật</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        @if(!is_null($nhaTro->service_fee))
                                            <span class="font-semibold">{{ number_format($nhaTro->service_fee, 0, ',', '.') }} đ</span>
                                            <span class="text-xs text-on-surface-variant"> / tháng</span>
                                        @else
                                            <span class="text-xs text-on-surface-variant">Chưa cập nhật</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-8 text-center text-sm text-on-surface-variant">
                                        Chưa có cơ sở nhà trọ để hiển thị đơn giá.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <p class="mt-4 text-xs text-on-surface-variant">
                    Lưu ý: Đơn giá được hiển thị theo thông tin do người quản lý nhà trọ cập nhật.
                </p>
            </section>

            <footer class="border-t border-outline-variant/40 pt-5 text-center text-xs text-on-surface-variant">
                Hệ thống quản lý nhà trọ sinh viên - Nhà Trọ TVU
            </footer>


    <!-- MODAL XÁC NHẬN XÓA NHÀ TRỌ -->
    <div id="deleteHouseModal"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4"
         aria-hidden="true">
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600">
                    <span class="material-symbols-outlined text-2xl">warning</span>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-[#302B28]">Xác nhận xóa nhà trọ</h2>
                    <p class="mt-1 text-sm text-[#81776F]">Vui lòng kiểm tra trước khi thực hiện</p>
                </div>
            </div>

            <div class="mt-5 rounded-xl bg-[#F7F3EC] p-4">
                <p class="text-sm text-[#655B54]">Bạn đang chuẩn bị xóa cơ sở nhà trọ:</p>
                <p id="deleteHouseName" class="mt-2 font-bold text-[#873E2D]"></p>
            </div>

            <p class="mt-4 text-sm leading-6 text-[#655B54]">
                Thao tác này sẽ xóa nhà trọ và dữ liệu liên quan. Sau khi xác nhận, bạn không thể hoàn tác.
            </p>

            <form id="deleteHouseForm" method="POST" class="mt-6 flex justify-end gap-3">
                @csrf
                @method('DELETE')

                <button type="button" id="cancelDeleteHouse"
                        class="rounded-lg bg-gray-100 px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-200">
                    Huỷ
                </button>

                <button type="submit"
                        class="rounded-lg bg-red-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700">
                    Xoá nhà trọ
                </button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('deleteHouseModal');
            const deleteForm = document.getElementById('deleteHouseForm');
            const houseName = document.getElementById('deleteHouseName');
            const cancelButton = document.getElementById('cancelDeleteHouse');

            function closeDeleteModal() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                modal.setAttribute('aria-hidden', 'true');
            }

            document.querySelectorAll('[data-delete-url]').forEach(function (button) {
                button.addEventListener('click', function () {
                    deleteForm.action = button.dataset.deleteUrl;
                    houseName.textContent = button.dataset.houseName;
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                    modal.setAttribute('aria-hidden', 'false');
                });
            });

            cancelButton.addEventListener('click', closeDeleteModal);

            modal.addEventListener('click', function (event) {
                if (event.target === modal) {
                    closeDeleteModal();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                    closeDeleteModal();
                }
            });
        });
    </script>

@endsection
