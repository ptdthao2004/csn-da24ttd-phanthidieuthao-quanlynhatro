@extends('layouts.admin')

@section('title', 'Lịch sử thuê | Nhà Trọ TVU')

@section('content')
<section class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
    <div>
        <div class="mb-1 flex items-center gap-2 text-sm text-on-surface-variant">
            <span class="material-symbols-outlined text-lg">home</span>
            <span>Quản lý hệ thống</span>
            <span>/</span>
            <a href="{{ route('sinh-vien.index') }}" class="hover:text-primary">Sinh viên</a>
            <span>/</span>
            <span class="font-medium text-primary">Lịch sử thuê</span>
        </div>

        <h1 class="text-2xl font-bold tracking-tight text-on-surface md:text-3xl">
            Lịch sử thuê phòng
        </h1>

        <p class="mt-1 text-sm leading-5 text-on-surface-variant">
            Theo dõi các lượt thuê đã hoàn tất và thông tin trả phòng của sinh viên.
        </p>
    </div>

    <a href="{{ route('sinh-vien.index') }}"
       class="inline-flex h-10 items-center justify-center gap-2 rounded-lg border border-outline-variant px-4 text-sm font-semibold text-on-surface transition hover:bg-surface-container-low">
        <span class="material-symbols-outlined text-lg">arrow_back</span>
        Quản lý sinh viên
    </a>
</section>

<section class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
    <div class="rounded-xl border border-outline-variant/30 bg-surface p-4">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-on-surface-variant">Tổng lượt thuê đã hoàn tất</p>
            <span class="material-symbols-outlined rounded-lg bg-primary/10 p-2 text-primary">history</span>
        </div>
        <p class="mt-2 text-3xl font-bold text-on-surface">
            {{ number_format($luotThues->total()) }}
        </p>
        <p class="mt-1 text-xs text-on-surface-variant">Các lượt thuê đã được xác nhận trả phòng</p>
    </div>

    <div class="rounded-xl border border-outline-variant/30 bg-surface p-4">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-on-surface-variant">Số lượt trên trang này</p>
            <span class="material-symbols-outlined rounded-lg bg-emerald-50 p-2 text-emerald-700">assignment_turned_in</span>
        </div>
        <p class="mt-2 text-3xl font-bold text-on-surface">
            {{ $luotThues->count() }}
        </p>
        <p class="mt-1 text-xs text-on-surface-variant">Tối đa 15 lượt thuê mỗi trang</p>
    </div>
</section>

<form method="GET" action="{{ route('sinh-vien.rentals.history') }}"
    class="mt-4 rounded-xl border border-outline-variant/30 bg-surface p-4">
    <div class="mb-3">
        <h2 class="font-bold text-on-surface">Tra cứu lịch sử thuê</h2>
        <p class="mt-1 text-xs text-on-surface-variant">
            Lọc các lượt thuê đã hoàn tất theo sinh viên hoặc phòng trọ.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
        <div>
            <label for="student_id" class="mb-2 block text-sm font-medium text-on-surface">
                Theo sinh viên
            </label>
            <select id="student_id" name="student_id"
                class="h-11 w-full rounded-lg border border-outline-variant bg-surface px-3 text-sm text-on-surface">
                <option value="">Tất cả sinh viên</option>
                @foreach ($sinhViens as $sinhVien)
                    <option value="{{ $sinhVien->id }}"
                        @selected((string) request('student_id') === (string) $sinhVien->id)>
                        {{ $sinhVien->full_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="room_id" class="mb-2 block text-sm font-medium text-on-surface">
                Theo phòng
            </label>
            <select id="room_id" name="room_id"
                class="h-11 w-full rounded-lg border border-outline-variant bg-surface px-3 text-sm text-on-surface">
                <option value="">Tất cả phòng</option>
                @foreach ($phongTros as $phongTro)
                    <option value="{{ $phongTro->id }}"
                        @selected((string) request('room_id') === (string) $phongTro->id)>
                        {{ $phongTro->room_name }} — {{ $phongTro->nhaTro?->name ?? 'Nhà trọ' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex items-end gap-2">
            <button type="submit"
                class="inline-flex h-11 flex-1 items-center justify-center gap-2 rounded-lg bg-primary px-4 text-sm font-semibold text-white transition hover:opacity-90">
                <span class="material-symbols-outlined text-lg">search</span>
                Tra cứu
            </button>
            <a href="{{ route('sinh-vien.rentals.history') }}"
                class="inline-flex h-11 items-center justify-center rounded-lg border border-outline-variant px-4 text-sm font-semibold text-on-surface transition hover:bg-surface-container-low">
                Đặt lại
            </a>
        </div>
    </div>
</form>

<section class="mt-4 overflow-hidden rounded-xl border border-outline-variant/30 bg-surface">
    <div class="flex flex-col justify-between gap-2 border-b border-outline-variant/30 px-4 py-3 sm:flex-row sm:items-center">
        <div>
            <h2 class="font-bold text-on-surface">Danh sách lượt thuê đã trả phòng</h2>
            <p class="mt-1 text-xs text-on-surface-variant">
                Lịch sử được lưu giữ để phục vụ tra cứu, không bị xóa khi sinh viên trả phòng.
            </p>
        </div>
        <span class="inline-flex w-fit items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
            <span class="material-symbols-outlined text-sm">check_circle</span>
            Đã hoàn tất
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[1150px] text-left text-sm">
            <thead class="bg-surface-container-low text-xs font-semibold uppercase tracking-wider text-on-surface-variant">
                <tr>
                    <th class="px-3 py-3">Sinh viên</th>
                    <th class="px-3 py-3">Phòng</th>
                    <th class="px-3 py-3">Nhà trọ</th>
                    <th class="px-3 py-3">Ngày bắt đầu</th>
                    <th class="px-3 py-3">Kết thúc hợp đồng</th>
                    <th class="px-3 py-3">Ngày trả thực tế</th>
                    <th class="px-3 py-3 text-right">Tiền thuê/tháng</th>
                    <th class="px-3 py-3 text-center">Trạng thái</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-outline-variant/20">
                @forelse ($luotThues as $luotThue)
                    <tr class="transition-colors hover:bg-surface-container-low/60">
                        <td class="px-3 py-3">
                            <p class="font-semibold text-on-surface">
                                {{ $luotThue->sinhVien?->full_name ?? 'Không còn hồ sơ' }}
                            </p>
                            <p class="mt-1 text-xs text-on-surface-variant">
                                {{ $luotThue->sinhVien?->phone ?: 'Chưa cập nhật số điện thoại' }}
                            </p>
                        </td>

                        <td class="whitespace-nowrap px-3 py-3 font-semibold text-on-surface">
                            {{ $luotThue->phongTro?->room_name ?? 'Không còn phòng' }}
                        </td>

                        <td class="px-3 py-3 text-on-surface-variant">
                            {{ $luotThue->phongTro?->nhaTro?->name ?? 'Không còn nhà trọ' }}
                        </td>

                        <td class="whitespace-nowrap px-3 py-3 text-on-surface-variant">
                            {{ $luotThue->move_in_date?->format('d/m/Y') ?? '—' }}
                        </td>

                        <td class="whitespace-nowrap px-3 py-3 text-on-surface-variant">
                            {{ $luotThue->contract_end_date?->format('d/m/Y') ?? '—' }}
                        </td>

                        <td class="whitespace-nowrap px-3 py-3 font-semibold text-on-surface">
                            {{ $luotThue->actual_move_out_date?->format('d/m/Y') ?? '—' }}
                        </td>

                        <td class="whitespace-nowrap px-3 py-3 text-right font-medium text-on-surface">
                            {{ number_format((float) $luotThue->rent_amount, 0, ',', '.') }} đ
                        </td>

                        <td class="whitespace-nowrap px-3 py-3 text-center">
                            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                <span class="material-symbols-outlined text-sm">check_circle</span>
                                Đã trả phòng
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-10 text-center">
                            <span class="material-symbols-outlined text-4xl text-outline">history</span>
                            <p class="mt-3 font-semibold text-on-surface">
                                Chưa có lịch sử thuê phòng
                            </p>
                            <p class="mt-1 text-sm text-on-surface-variant">
                                Các lượt thuê sẽ xuất hiện tại đây sau khi được xác nhận trả phòng.
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($luotThues->hasPages())
        <div class="border-t border-outline-variant/30 px-3 py-3">
            {{ $luotThues->links() }}
        </div>
    @endif
</section>
@endsection
