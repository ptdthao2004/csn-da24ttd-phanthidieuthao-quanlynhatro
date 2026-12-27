@extends('layouts.admin')

@section('title', 'Quản lý yêu cầu liên hệ | Nhà Trọ TVU')

@push('styles')
@vite(['resources/css/app.css', 'resources/js/app.js'])
<style>


        .nav-link:hover {
            color: #873E2D;
            background: #E8DCCF;
        }

        .nav-link.active {
            color: #fff;
            background: #873E2D;
            font-weight: 600;
        }


        .nav-link .material-symbols-outlined { font-size: 20px; }

        .notification-toggle:hover { background:#F7F3EC; }

        .notification-panel[hidden] { display:none; }

        .notification-item:hover { background:#F7F3EC; }

        .account-action:hover { background:#F7F3EC; }

        .account-action.logout { color:#A6533C; }

        .account-action .material-symbols-outlined { font-size:18px; }

        @media (max-width:760px) {
            .account-action .action-label { display:none; }

        }


        .content { max-width: 1500px; margin: auto; }


        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 25px;
        }


        .eyebrow {
            color: #81776F;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .04em;
            text-transform: uppercase;
            margin-bottom: 6px;
        }


        h1 {
            margin: 0;
            color: #302B28;
            font-size: 24px;
            line-height: 1.3;
            font-weight: 700;
            letter-spacing: -.6px;
            text-transform: uppercase;
        }


        .subtitle {
            color: #655B54;
            margin: 8px 0 0;
            line-height: 1.6;
            font-size: 14px;
        }


        .new-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 12px;
            border-radius: 8px;
            color: #A6533C;
            background: #F7F3EC;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }
.panel {
            background: #fff;
            border: 1px solid #E8DCCF;
            border-radius: 14px;
            box-shadow: 0 2px 8px rgba(15,23,42,.025);
            overflow: hidden;
        }


        .panel-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 20px 22px;
            border-bottom: 1px solid #E8DCCF;
        }


        .panel-title {
            margin: 0;
            color: #302B28;
            font-size: 16px;
            font-weight: 800;
        }


        .panel-caption {
            margin: 5px 0 0;
            color: #81776F;
            font-size: 11px;
        }


        .total-pill {
            padding: 7px 11px;
            border-radius: 8px;
            background: #F7F3EC;
            color: #A6533C;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }


        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 15px 22px;
            border-bottom: 1px solid #E8DCCF;
        }


        .filters { display: flex; flex-wrap: wrap; gap: 7px; }


        .filter-btn {
            padding: 8px 12px;
            border: 1px solid #E8DCCF;
            border-radius: 8px;
            background: #fff;
            color: #81776F;
            font: inherit;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }


        .filter-btn:hover,
        .filter-btn.active {
            color: #A6533C;
            background: #F7F3EC;
            border-color: #E8DCCF;
        }


        .refresh-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 11px;
            border: 1px solid #E8DCCF;
            border-radius: 8px;
            color: #655B54;
            background: #fff;
            font: inherit;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }


        .table-wrap { width: 100%; overflow: visible; }


        table {
            display: block;
            width: 100%;
            min-width: 0;
            border-collapse: collapse;
        }


        thead { display: none; }


        tbody#requestTable {
            display: grid;
            gap: 16px;
        }


        .request-row {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            background: #fff;
            border: 1px solid #E8DCCF;
            border-radius: 12px;
            overflow: hidden;
        }


        .request-row:hover { background: #fff; }


        .request-row > td {
            min-width: 0;
            padding: 16px;
            border-top: 0;
            color: #655B54;
            vertical-align: top;
            font-size: 12px;
        }


        .request-row > td:nth-child(-n+4) {
            border-bottom: 1px solid #eee7df;
        }


        .request-row > .reply-cell {
            grid-column: 1 / -1;
            min-width: 0;
            padding: 17px;
            background: #FCFAF7;
        }


        .request-code {
            color: #81776F;
            font-size: 10px;
            font-weight: 700;
            margin-bottom: 7px;
        }


        .student-name {
            color: #302B28;
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 6px;
        }


        .contact-line {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-top: 5px;
            color: #81776F;
            overflow-wrap: anywhere;
        }


        .contact-line .material-symbols-outlined {
            font-size: 14px;
            color: #81776F;
        }


        .active-rental-warning {
            display: inline-flex;
            align-items: flex-start;
            gap: 5px;
            margin-top: 8px;
            padding: 6px 9px;
            border: 1px solid #F2D28B;
            border-radius: 7px;
            background: #FFF8E7;
            color: #946200;
            font-size: 11px;
            font-weight: 600;
            line-height: 1.5;
        }


        .active-rental-warning .material-symbols-outlined {
            font-size: 15px;
            flex-shrink: 0;
        }


        .room-name {
            color: #302B28;
            font-weight: 700;
            margin-bottom: 5px;
        }


        .house-name { color: #81776F; font-size: 11px; }


        .request-message {
            max-width: none;
            color: #655B54;
            line-height: 1.6;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }


        .type-label {
            display: inline-block;
            margin-top: 7px;
            padding: 4px 7px;
            border-radius: 6px;
            color: #655B54;
            background: #F7F3EC;
            font-size: 10px;
            font-weight: 700;
        }


        .date-text {
            color: #81776F;
            font-size: 11px;
            white-space: normal;
        }


        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }


        .status::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }


        .status-pending {
            color: #8A6A32;
            background: #F5EEDB;
        }

        .status-replied {
            color: #52786C;
            background: #E4EFEB;
        }

        .status-completed {
            color: #64734E;
            background: #E8EEE2;
        }

        .status-cancelled {
            color: #81776F;
            background: #EEE9E3;
        }


        .reply-cell { min-width: 235px; }


        .request-actions {
            display: grid;
            gap: 12px;
        }

        .complete-request-form,
        .cancel-request-form {
            margin: 0;
            width: 100%;
        }

        .complete-request-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: 100%;
            min-height: 38px;
            padding: 9px 12px;
            border: 1px solid #52786C;
            border-radius: 8px;
            background: #52786C;
            color: #fff;
            font: inherit;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            transition: background .2s ease;
        }

        .complete-request-btn:hover {
            background: #3F6257;
        }

        .complete-request-form + .cancel-request-form {
            margin-top: 8px;
        }

        .cancel-request-form .save-btn {
            width: 100%;
            min-height: 38px;
        }


        .request-actions > summary {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 12px;
            border: 1px solid #E8DCCF;
            border-radius: 8px;
            background: #FBF6F0;
            color: #873E2D;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            list-style: none;
        }


        .request-actions > summary::-webkit-details-marker {
            display: none;
        }


        .request-actions[open] > summary {
            background: #F3E8DF;
        }


        .request-actions-chevron {
            transition: transform .2s ease;
        }


        .request-actions[open] .request-actions-chevron {
            transform: rotate(180deg);
        }


        .deposit-paid-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            width: 100%;
            margin-top: 10px;
            padding: 10px 12px;
            border: 0;
            border-radius: 8px;
            background: #52786C;
            color: #fff;
            font: inherit;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
        }


        .deposit-paid-btn:hover {
            background: #416458;
        }


        .filter-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 20px;
            height: 20px;
            padding: 0 6px;
            margin-left: 4px;
            border-radius: 999px;
            background: rgba(135, 62, 45, 0.09);
            color: #873E2D;
            font-size: 11px;
            font-weight: 700;
        }


        .filter-btn.active .filter-count {
            background: rgba(255, 255, 255, 0.2);
            color: inherit;
        }


        .reply-form { display: grid; gap: 8px; }


        .reply-form textarea,
        .reply-form select {
            width: 100%;
            min-width: 0;
            border: 1px solid #E8DCCF;
            border-radius: 8px;
            padding: 9px 10px;
            color: #302B28;
            background: #fff;
            font: inherit;
            font-size: 11px;
            outline: none;
        }


        .reply-form textarea { min-height: 58px; resize: vertical; }


        .reply-form textarea:focus,
        .reply-form select:focus {
            border-color: #A6533C;
            box-shadow: 0 0 0 3px rgba(166,83,60,.09);
        }


        .save-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 6px;
            padding: 9px 12px;
            border: 0;
            border-radius: 8px;
            background: #873E2D;
            color: #fff;
            font: inherit;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
        }


        .save-btn:hover { background: #A6533C; }


        /* Biểu mẫu xác nhận thuê */

        .confirm-form {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 14px;
            padding: 16px;
            border: 1px solid #E8DCCF;
            border-radius: 10px;
            background: #fff;
        }


        .confirm-title {
            grid-column: 1 / -1;
            color: #873E2D;
            font-size: 13px;
            font-weight: 800;
            padding-bottom: 5px;
        }


        .form-field { min-width: 0; }


        .form-field.full-width { grid-column: 1 / -1; }


        .confirm-form label {
            display: block;
            color: #655B54;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 6px;
        }


        .confirm-form input,
        .confirm-form textarea,
        .confirm-form select {
            width: 100%;
            min-width: 0;
            min-height: 40px;
            padding: 9px 10px;
            border: 1px solid #E8DCCF;
            border-radius: 7px;
            color: #302B28;
            background: #fff;
            font: inherit;
            font-size: 12px;
        }


        .confirm-form textarea {
            min-height: 82px;
            resize: vertical;
        }


        .confirm-form input:focus,
        .confirm-form textarea:focus,
        .confirm-form select:focus {
            outline: none;
            border-color: #A6533C;
            box-shadow: 0 0 0 3px rgba(166,83,60,.08);
        }


        .field-hint {
            display: block;
            margin-top: 5px;
            color: #81776F;
            font-size: 10px;
            line-height: 1.5;
        }


        .contract-end-preview {
            display: flex;
            align-items: center;
            min-height: 40px;
            padding: 9px 10px;
            border: 1px dashed #D8B8A9;
            border-radius: 7px;
            color: #873E2D;
            background: #FCFAF7;
            font-size: 12px;
            font-weight: 700;
        }


        .confirm-btn {
            grid-column: 1 / -1;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 6px;
            padding: 11px;
            border: 0;
            border-radius: 8px;
            color: #fff;
            background: #A6533C;
            font: inherit;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
        }


        .confirm-btn:hover { background: #873E2D; }


        /* Thông tin hợp đồng đã xác nhận */

        .rental-summary {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            padding: 15px;
            border: 1px solid #E8DCCF;
            border-radius: 10px;
            background: #fff;
            color: #302B28;
            font-size: 11px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }


        .summary-heading {
            grid-column: 1 / -1;
            display: flex;
            align-items: center;
            gap: 7px;
            color: #873E2D;
            font-size: 13px;
            font-weight: 800;
            padding-bottom: 8px;
            border-bottom: 1px solid #E8DCCF;
        }


        .summary-item {
            padding: 9px;
            border-radius: 7px;
            background: #FCFAF7;
        }


        .summary-label {
            display: block;
            color: #81776F;
            font-size: 10px;
            font-weight: 600;
            margin-bottom: 4px;
        }


        .summary-value {
            color: #302B28;
            font-size: 12px;
            font-weight: 700;
        }


        .summary-item.full-width { grid-column: 1 / -1; }


        .rental-terms {
            white-space: pre-line;
            font-weight: 400;
        }


        .deposit-paid { color: #287A50; }

        .deposit-unpaid { color: #A6533C; }


        .readonly-note {
            grid-column: 1 / -1;
            color: #81776F;
            font-size: 10px;
            line-height: 1.5;
            padding-top: 5px;
        }


        .alert {
            padding: 12px 15px;
            border-radius: 9px;
            margin-bottom: 17px;
            font-size: 12px;
            font-weight: 600;
        }


        .alert-success {
            color: #A6533C;
            background: #F7F3EC;
            border: 1px solid #E8DCCF;
        }


        .alert-error {
            color: #b91c1c;
            background: #fef2f2;
            border: 1px solid #fecaca;
        }


        .empty { padding: 65px 20px; text-align: center; }


        .empty-icon {
            width: 55px;
            height: 55px;
            display: grid;
            place-items: center;
            margin: 0 auto 14px;
            border-radius: 15px;
            color: #873E2D;
            background: #F7F3EC;
        }


        .empty-icon .material-symbols-outlined { font-size: 27px; }


        .empty h3 {
            margin: 0 0 7px;
            color: #302B28;
            font-size: 15px;
        }


        .empty p { margin: 0; color: #81776F; font-size: 12px; }


        .pagination {
            padding: 17px 22px;
            border-top: 1px solid #E8DCCF;
        }


        .no-result {
            display: none;
            padding: 30px;
            color: #81776F;
            text-align: center;
        }


        @media (max-width: 1100px) {

            .request-row { grid-template-columns: repeat(2,minmax(0,1fr)); }

            .reply-form {
                grid-template-columns: minmax(0,1fr) minmax(150px,.7fr);
            }

            .reply-form .save-btn { grid-column: 1 / -1; }

        }


        @media (max-width: 760px) {
            .page-heading { flex-direction: column; gap: 12px; }

            h1 { font-size: 21px; }






            .panel-head { padding: 15px; }

            .toolbar { padding: 12px 14px; }

            .filters { gap: 5px; }

            .filter-btn { padding: 7px 9px; font-size: 10px; }

        }


        @media (max-width: 600px) {
            .request-row { grid-template-columns: minmax(0,1fr); }

            .request-row > .reply-cell {
                grid-column: 1;
                padding: 13px;
            }

            .confirm-form { grid-template-columns: minmax(0,1fr); }

            .confirm-title,
            .form-field.full-width,
            .confirm-btn {
                grid-column: 1;
            }

            .rental-summary { grid-template-columns: minmax(0,1fr); }

            .summary-heading,
            .summary-item.full-width,
            .readonly-note {
                grid-column: 1;
            }

            .reply-form { grid-template-columns: minmax(0,1fr); }

            .reply-form .save-btn { grid-column: 1; }

        }




</style>
@endpush

@section('content')
@php
    $tongYeuCau = $thongKe['tong'];
    $choXuLy = $thongKe['cho_xu_ly'];
    $daHuy = $thongKe['da_huy'];
    $daHoanTat = $thongKe['da_hoan_tat'];
@endphp

<div class="content">


    <section class="page-heading">
        <div>
            <div class="eyebrow">Không gian quản lý</div>
            <h1>Quản lý yêu cầu liên hệ</h1>
            <p class="subtitle">
                Theo dõi thông tin sinh viên, phòng trọ quan tâm và xử lý yêu cầu trên hệ thống.
            </p>
        </div>

    </section>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            <div>Vui lòng kiểm tra lại thông tin:</div>
            <ul style="margin:8px 0 0 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4 mb-6">
        <div class="rounded-2xl border border-outline-variant/40 bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <p class="text-sm font-medium text-on-surface-variant">Tổng yêu cầu</p>
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#F7F3EC] text-primary">
                    <span class="material-symbols-outlined text-xl">inbox</span>
                </div>
            </div>
            <p class="mt-2 text-3xl font-bold tracking-tight text-on-surface">{{ $tongYeuCau }}</p>
            <p class="mt-1 text-xs text-on-surface-variant">Tổng số yêu cầu liên hệ trong hệ thống</p>
        </div>

        <div class="rounded-2xl border border-outline-variant/40 bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <p class="text-sm font-medium text-on-surface-variant">Chờ xử lý</p>
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                    <span class="material-symbols-outlined text-xl">schedule</span>
                </div>
            </div>
            <p class="mt-2 text-3xl font-bold tracking-tight text-on-surface">{{ $choXuLy }}</p>
            <p class="mt-1 text-xs text-on-surface-variant">Yêu cầu đang chờ được xử lý</p>
        </div>

        <div class="rounded-2xl border border-outline-variant/40 bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <p class="text-sm font-medium text-on-surface-variant">Đã hủy</p>
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#EEE9E3] text-[#81776F]">
                    <span class="material-symbols-outlined text-xl">block</span>
                </div>
            </div>
            <p class="mt-2 text-3xl font-bold tracking-tight text-on-surface">{{ $daHuy }}</p>
            <p class="mt-1 text-xs text-on-surface-variant">Yêu cầu đã được hủy</p>
        </div>

        <div class="rounded-2xl border border-outline-variant/40 bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <p class="text-sm font-medium text-on-surface-variant">Đã hoàn tất</p>
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                    <span class="material-symbols-outlined text-xl">task_alt</span>
                </div>
            </div>
            <p class="mt-2 text-3xl font-bold tracking-tight text-on-surface">{{ $daHoanTat }}</p>
            <p class="mt-1 text-xs text-on-surface-variant">Yêu cầu đã hoàn tất xử lý</p>
        </div>
    </section>

    <section class="panel">

        <div class="panel-head">
            <div>
                <h2 class="panel-title">Danh sách yêu cầu liên hệ</h2>
                <p class="panel-caption">
                    Thông tin được lấy trực tiếp từ cơ sở dữ liệu.
                </p>
            </div>
            <span class="total-pill">{{ $tongYeuCau }} yêu cầu</span>
        </div>

        <div class="toolbar">
            <div class="filters">
                <button type="button" class="filter-btn active" data-filter="all">
                    Tất cả <span class="filter-count">{{ $tongYeuCau }}</span>
                </button>
                <button type="button" class="filter-btn" data-filter="cho_xu_ly">
                    Chờ xử lý <span class="filter-count">{{ $choXuLy }}</span>
                </button>
                <button type="button" class="filter-btn" data-filter="da_huy">
                    Đã hủy <span class="filter-count">{{ $daHuy }}</span>
                </button>
                <button type="button" class="filter-btn" data-filter="da_hoan_tat">
                    Đã hoàn tất <span class="filter-count">{{ $daHoanTat }}</span>
                </button>
            </div>

        </div>

        @if ($yeuCaus->isEmpty())

            <div class="empty">
                <div class="empty-icon">
                    <span class="material-symbols-outlined">mark_email_unread</span>
                </div>
                <h3>Chưa có yêu cầu liên hệ</h3>
                <p>Các yêu cầu do sinh viên gửi sẽ được hiển thị tại đây.</p>
            </div>

        @else

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Thời gian & sinh viên</th>
                            <th>Phòng trọ quan tâm</th>
                            <th>Nội dung yêu cầu</th>
                            <th>Trạng thái</th>
                            <th>Phản hồi & cập nhật</th>
                        </tr>
                    </thead>

                    <tbody id="requestTable">

                    @foreach ($yeuCaus as $yeuCau)

                        @php
                            $trangThai = $yeuCau->status ?? 'cho_xu_ly';

                            $tenTrangThai = [
                                'cho_xu_ly' => 'Chờ xử lý',
                                'da_phan_hoi' => 'Đã phản hồi',
                                'da_huy' => 'Đã hủy',
                                'da_hoan_tat' => 'Đã hoàn tất',
                            ][$trangThai] ?? 'Chưa xác định';

                            $tenLienHe = data_get($yeuCau, 'contact_name')
                                ?: data_get($yeuCau, 'sinhVien.full_name')
                                ?: 'Chưa cập nhật';

                            $dienThoai = data_get($yeuCau, 'contact_phone')
                                ?: data_get($yeuCau, 'sinhVien.phone')
                                ?: 'Chưa cập nhật';

                            $email = data_get($yeuCau, 'contact_email')
                                ?: data_get($yeuCau, 'sinhVien.email')
                                ?: 'Chưa cập nhật';

                            $tenPhong = data_get($yeuCau, 'phongTro.room_name')
                                ?: 'Chưa cập nhật';

                            $tenNhaTro = data_get($yeuCau, 'phongTro.nhaTro.name')
                                ?: 'Chưa cập nhật';

                            $tuKhoa = mb_strtolower(
                                $tenLienHe.' '.$dienThoai.' '.$email.' '.$tenPhong.' '.$tenNhaTro.' '.($yeuCau->message ?? '')
                            );

                            $daXacNhan = $trangThai === 'da_hoan_tat';
                            $tienCoc = (float) ($yeuCau->deposit_amount ?? 0);
                        @endphp

                        <tr class="request-row"
                            data-status="{{ $trangThai }}"
                            data-search="{{ $tuKhoa }}">

                            <td>
                                <div class="request-code">MÃ YÊU CẦU #{{ $yeuCau->id }}</div>

                                <div class="student-name">{{ $tenLienHe }}</div>

                                <div class="contact-line">
                                    <span class="material-symbols-outlined">call</span>
                                    {{ $dienThoai }}
                                </div>

                                <div class="contact-line">
                                    <span class="material-symbols-outlined">mail</span>
                                    {{ $email }}
                                </div>

                                @foreach ($yeuCau->matchedStudents ?? collect() as $matchedStudent)
                                    @foreach ($matchedStudent->rentals as $activeRental)
                                        <div class="active-rental-warning">
                                            <span class="material-symbols-outlined">warning</span>
                                            <span>
                                                Đang thuê phòng
                                                @if ($activeRental->phongTro)
                                                    {{ $activeRental->phongTro->room_name }}
                                                @endif
                                                @if ($activeRental->phongTro?->nhaTro)
                                                    ở {{ $activeRental->phongTro->nhaTro->name }}
                                                @endif
                                            </span>
                                        </div>
                                    @endforeach
                                @endforeach

                                <div class="date-text" style="margin-top:9px;">
                                    {{ optional($yeuCau->created_at)->timezone('Asia/Ho_Chi_Minh')->format('H:i · d/m/Y') ?? 'Chưa xác định' }}
                                </div>
                            </td>

                            <td>
                                <div class="room-name">{{ $tenPhong }}</div>
                                <div class="house-name">{{ $tenNhaTro }}</div>

                                <span class="type-label">
                                    {{ ($yeuCau->request_type ?? '') === 'dat_phong' ? 'Yêu cầu đặt phòng' : 'Yêu cầu liên hệ' }}
                                </span>
                            </td>

                            <td>
                                <div class="request-message">
                                    {{ $yeuCau->message ?: 'Không có nội dung.' }}
                                </div>
                            </td>

                            <td>
                                <span class="status
                                    {{ $trangThai === 'cho_xu_ly' ? 'status-pending' : '' }}
                                    {{ $trangThai === 'da_phan_hoi' ? 'status-replied' : '' }}
                                    {{ $trangThai === 'da_huy' ? 'status-cancelled' : '' }}
                                    {{ $trangThai === 'da_hoan_tat' ? 'status-completed' : '' }}">
                                    {{ $tenTrangThai }}
                                </span>
                            </td>

                            <td class="reply-cell">

                                @if ($daXacNhan && $yeuCau->request_type === 'dat_phong')

                                    <div class="rental-summary">

                                        <div class="summary-heading">
                                            <span class="material-symbols-outlined">verified</span>
                                            THÔNG TIN HỢP ĐỒNG THUÊ PHÒNG
                                        </div>

                                        <div class="summary-item">
                                            <span class="summary-label">Giá thuê mỗi tháng</span>
                                            <span class="summary-value">
                                                {{ number_format((float) $yeuCau->agreed_rent, 0, ',', '.') }} đ
                                            </span>
                                        </div>

                                        <div class="summary-item">
                                            <span class="summary-label">Tiền đặt cọc</span>
                                            <span class="summary-value">
                                                {{ number_format($tienCoc, 0, ',', '.') }} đ
                                            </span>
                                        </div>

                                        <div class="summary-item">
                                            <span class="summary-label">Trạng thái đặt cọc</span>
                                            <span class="summary-value {{ ($yeuCau->deposit_status ?? 'unpaid') === 'paid' ? 'deposit-paid' : 'deposit-unpaid' }}">
                                                {{ ($yeuCau->deposit_status ?? 'unpaid') === 'paid' ? 'Đã thanh toán' : 'Chưa thanh toán' }}
                                            </span>
                                        </div>

                                        <div class="summary-item">
                                            @if (($yeuCau->deposit_status ?? 'unpaid') === 'paid' && $yeuCau->deposit_paid_at)
                                            <div class="summary-item">
                                                <span class="summary-label">Thời điểm nhận tiền cọc</span>
                                                <span class="summary-value">
                                                    {{ $yeuCau->deposit_paid_at->copy()->timezone('Asia/Ho_Chi_Minh')->format('H:i:s · d/m/Y') }}
                                                </span>
                                            </div>
                                        @endif
                                        <span class="summary-label">Ngày bắt đầu thuê</span>
                                            <span class="summary-value">
                                                {{ optional($yeuCau->move_in_date)->format('d/m/Y') ?? 'Chưa cập nhật' }}
                                            </span>
                                        </div>

                                        <div class="summary-item">
                                            <span class="summary-label">Thời hạn hợp đồng</span>
                                            <span class="summary-value">
                                                {{ $yeuCau->contract_months ?? 'Chưa cập nhật' }}
                                                {{ $yeuCau->contract_months ? 'tháng' : '' }}
                                            </span>
                                        </div>

                                        <div class="summary-item">
                                            <span class="summary-label">Ngày kết thúc hợp đồng</span>
                                            <span class="summary-value">
                                                {{ optional($yeuCau->contract_end_date)->format('d/m/Y') ?? 'Chưa cập nhật' }}
                                            </span>
                                        </div>







                                        <div class="summary-item full-width">
                                            <span class="summary-label">Điều khoản thuê</span>
                                            <span class="summary-value rental-terms">
                                                {{ $yeuCau->rental_terms ?: 'Chưa cập nhật' }}
                                            </span>
                                        </div>

                                        <div class="summary-item full-width">
                                            <span class="summary-label">Thời điểm xác nhận</span>
                                            <span class="summary-value">
                                                {{ $yeuCau->confirmed_at ? $yeuCau->confirmed_at->timezone('Asia/Ho_Chi_Minh')->format('H:i · d/m/Y') : 'Chưa xác định' }}
                                            </span>
                                        </div>

                                        <div class="readonly-note">
                                            Hợp đồng đã được xác nhận. Thông tin đặt cọc đang được hiển thị theo dữ liệu đã lưu.
                                        </div>

                                    </div>

                                    @if (
                                        auth()->user()->role === 'landlord'
                                        && $yeuCau->request_type === 'dat_phong'
                                        && $yeuCau->status === 'da_hoan_tat'
                                        && $yeuCau->confirmed_at
                                        && ($yeuCau->deposit_status ?? 'unpaid') === 'unpaid'
                                    )
                                        <form
                                            action="{{ route('yeu-cau-lien-he.mark-deposit-paid', $yeuCau) }}"
                                            method="POST"
                                            class="deposit-paid-form"
                                            data-student="{{ $tenLienHe }}"
                                            data-room="{{ $tenPhong }}"
                                            data-rent="{{ (float) ($yeuCau->agreed_rent ?? 0) }}"
                                            data-deposit="{{ $tienCoc }}"
                                            data-move-in="{{ optional($yeuCau->move_in_date)->format('d/m/Y') ?? 'Chưa cập nhật' }}"
                                            data-duration="{{ $yeuCau->contract_months ?? 'Chưa cập nhật' }}"
                                            data-end-date="{{ optional($yeuCau->contract_end_date)->format('d/m/Y') ?? 'Chưa cập nhật' }}"
                                        >
                                            @csrf
                                            <button type="submit" class="deposit-paid-btn">
                                                <span class="material-symbols-outlined" style="font-size:16px;">payments</span>
                                                Xác nhận đã thanh toán cọc
                                            </button>
                                        </form>
                                    @endif

                                @else

                                    @if (
                                        auth()->user()->role === 'landlord'
                                        && (
                                            (
                                                ($yeuCau->request_type ?? '') === 'dat_phong'
                                                && $trangThai !== 'da_huy'
                                            )
                                            || $trangThai === 'cho_xu_ly'
                                        )
                                    )
                                        <details class="request-actions">
                                            <summary>
                                                <span class="material-symbols-outlined" style="font-size:16px;">edit_note</span>
                                                Xử lý yêu cầu
                                                <span class="material-symbols-outlined request-actions-chevron" style="font-size:17px;">expand_more</span>
                                            </summary>

                                            @if (
                                                ($yeuCau->request_type ?? '') === 'dat_phong'
                                                && $trangThai !== 'da_huy'
                                            )

                                    <form
                                        action="{{ route('yeu-cau-lien-he.confirm-rental', $yeuCau) }}"
                                        method="POST"
                                        class="confirm-form"
                                        data-contract-form
                                    >
                                        @csrf

                                        <div class="confirm-title">
                                            <span class="material-symbols-outlined"
                                                style="font-size:16px;vertical-align:middle;">description</span>
                                            THÔNG TIN XÁC NHẬN THUÊ PHÒNG
                                        </div>

                                        <div class="form-field">
                                            <label>Giá thuê thỏa thuận (VNĐ/tháng) *</label>
                                            <input
                                                type="text"
                                                name="agreed_rent"
                                                inputmode="numeric"
                                                data-currency-format
                                                required
                                                value="{{ old('agreed_rent', data_get($yeuCau, 'phongTro.price', '')) }}"
                                                placeholder="Ví dụ: 1.500.000"
                                            >
                                        </div>

                                        <div class="form-field">
                                            <label>Tiền đặt cọc (VNĐ)</label>
                                            <input
                                                type="text"
                                                name="deposit_amount"
                                                inputmode="numeric"
                                                data-currency-format
                                                data-deposit-amount
                                                readonly
                                                required
                                                value="{{ old('agreed_rent', data_get($yeuCau, 'phongTro.price', '')) }}"
                                            >
                                        </div>
                                        <div class="form-field">
                                            <label>Trạng thái đặt cọc *</label>
                                            <select name="deposit_status" required>
                                                <option value="unpaid" {{ old('deposit_status', 'unpaid') === 'unpaid' ? 'selected' : '' }}>
                                                    Chưa thanh toán
                                                </option>
                                                <option value="paid" {{ old('deposit_status') === 'paid' ? 'selected' : '' }}>
                                                    Đã thanh toán
                                                </option>
                                            </select>
                                        </div>

                                        <div class="form-field">
                                            <label>Ngày bắt đầu thuê *</label>
                                            <input
                                                type="date"
                                                name="move_in_date"
                                                min="{{ now()->toDateString() }}"
                                                required
                                                value="{{ old('move_in_date') }}"
                                                data-move-in
                                            >
                                        </div>

                                        <div class="form-field">
                                            <label>Thời hạn hợp đồng *</label>
                                            <select name="contract_months" required data-contract-months>
                                                <option value="">Chọn thời hạn</option>
                                                @foreach ([1, 3, 6, 9, 12, 18, 24, 36] as $months)
                                                    <option value="{{ $months }}" {{ (string) old('contract_months') === (string) $months ? 'selected' : '' }}>
                                                        {{ $months }} tháng
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>





                                        <div class="form-field full-width">
                                            <label>Điều khoản thuê *</label>
                                            <textarea
                                                name="rental_terms"
                                                maxlength="5000"
                                                required
                                                placeholder="Nhập các thỏa thuận về tiền thuê, tiền cọc, thời hạn thuê, trách nhiệm hai bên..."
                                            >{{ old('rental_terms') }}</textarea>
                                        </div>

                                        <button type="submit" class="confirm-btn">
                                            <span class="material-symbols-outlined" style="font-size:16px;">task_alt</span>
                                            Xác nhận thuê phòng
                                        </button>
                                    </form>

                                @endif

                                            @if ($trangThai === 'cho_xu_ly')

                                        @if (($yeuCau->request_type ?? '') === 'lien_he')
                                            <form
                                                action="{{ route('yeu-cau-lien-he.update', $yeuCau) }}"
                                                method="POST"
                                                class="complete-request-form"
                                            >
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="da_hoan_tat">
                                                <button type="submit" class="complete-request-btn">
                                                    <span class="material-symbols-outlined" style="font-size:15px;">task_alt</span>
                                                    Đánh dấu đã hoàn tất
                                                </button>
                                            </form>
                                        @endif

                                    <form
                                        action="{{ route('yeu-cau-lien-he.update', $yeuCau) }}"
                                        method="POST"
                                        class="cancel-request-form"
                                    >
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="da_huy">
                                        <button type="submit" class="save-btn">
                                            <span class="material-symbols-outlined" style="font-size:15px;">cancel</span>
                                            Hủy yêu cầu
                                        </button>
                                    </form>
                                            @endif

                                        </details>
                                    @endif
                                @endif

                            </td>
                        </tr>

                    @endforeach

                    </tbody>
                </table>
            </div>

            <div id="noResult" class="no-result">
                Không tìm thấy yêu cầu phù hợp.
            </div>

            <div class="pagination">
                {{ $yeuCaus->links() }}
            </div>

        @endif

    </section>


</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Tìm kiếm và lọc yêu cầu
const rows = Array.from(document.querySelectorAll('.request-row'));
    const buttons = Array.from(document.querySelectorAll('.filter-btn'));
    const noResult = document.getElementById('noResult');

    let currentFilter = 'all';

    function applyFilters() {

        let visible = 0;

        rows.forEach(function (row) {
            const statusMatch =
                currentFilter === 'all' ||
                row.dataset.status === currentFilter;
            const show = statusMatch;

            row.style.display = show ? '' : 'none';

            if (show) visible++;
        });

        if (noResult) {
            noResult.style.display = visible === 0 ? 'block' : 'none';
        }
    }

    buttons.forEach(function (button) {
        button.addEventListener('click', function () {
            currentFilter = button.dataset.filter || 'all';

            buttons.forEach(function (item) {
                item.classList.toggle('active', item === button);
            });

            applyFilters();
        });
    });

    // Định dạng giá thuê và tiền đặt cọc theo VNĐ
    function formatCurrencyInput(input) {
        const digits = input.value.replace(/\D/g, '');
        input.value = digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function normalizeCurrencyInputs(form) {
        form.querySelectorAll('[data-currency-format]').forEach(function (input) {
            input.value = input.value.replace(/\./g, '');
        });
    }

    document.querySelectorAll('[data-currency-format]').forEach(function (input) {
        input.addEventListener('input', function () {
            formatCurrencyInput(input);
        });
        formatCurrencyInput(input);
    });

    // Kiểm tra biểu mẫu và đồng bộ tiền đặt cọc.
    document.querySelectorAll('[data-contract-form]').forEach(function (form) {
        form.querySelectorAll('input, select, textarea').forEach(function (field) {
            field.addEventListener('invalid', function () {
                if (field.validity.valueMissing) {
                    field.setCustomValidity('Vui lòng điền đầy đủ thông tin bắt buộc trước khi tiếp tục.');
                } else if (field.validity.typeMismatch) {
                    field.setCustomValidity('Vui lòng nhập thông tin đúng định dạng.');
                } else if (field.validity.rangeUnderflow) {
                    field.setCustomValidity('Giá trị không được nhỏ hơn mức cho phép.');
                } else {
                    field.setCustomValidity('Vui lòng kiểm tra lại thông tin đã nhập.');
                }
            });

            field.addEventListener('input', function () {
                field.setCustomValidity('');
            });

            field.addEventListener('change', function () {
                field.setCustomValidity('');
            });
        });

        const agreedRentInput = form.querySelector('[name="agreed_rent"]');
        const depositInput = form.querySelector('[data-deposit-amount]');

        function syncDepositAmount() {
            if (!agreedRentInput || !depositInput) return;

            const digits = agreedRentInput.value.replace(/\\D/g, '');
            depositInput.value = digits.replace(/\\B(?=(\\d{3})+(?!\\d))/g, '.');
        }

        agreedRentInput?.addEventListener('input', syncDepositAmount);
        syncDepositAmount();
    });



    });

    // Xác nhận trước khi gửi biểu mẫu thuê phòng
    document.querySelectorAll('.confirm-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            if (typeof Swal === 'undefined') {
                if (confirm('Bạn có chắc chắn muốn xác nhận cho thuê phòng này không?')) {
                    normalizeCurrencyInputs(form);
                    form.submit();
                }
                return;
            }

            Swal.fire({
                title: 'Xác nhận cho thuê phòng?',
                text: 'Hệ thống sẽ lưu thông tin hợp đồng và chuyển trạng thái phòng sang đã thuê.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Xác nhận thuê',
                cancelButtonText: 'Hủy bỏ',
                reverseButtons: true,
                focusCancel: true,
                confirmButtonColor: '#A6533C',
                cancelButtonColor: '#81776F',
                background: '#FFFDF9',
                color: '#302B28'
            }).then(function (result) {
                if (result.isConfirmed) {
                    normalizeCurrencyInputs(form);
                    form.submit();
                }
            });
        });
    });

});

    // Xác nhận trước khi hủy yêu cầu liên hệ.
    document.querySelectorAll('.cancel-request-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            if (typeof Swal === 'undefined') {
                if (confirm('Bạn có chắc chắn muốn hủy yêu cầu này không?')) {
                    form.submit();
                }
                return;
            }

            Swal.fire({
                title: 'Hủy yêu cầu này?',
                text: 'Yêu cầu sẽ chuyển sang trạng thái Đã hủy.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Xác nhận hủy',
                cancelButtonText: 'Quay lại',
                reverseButtons: true,
                focusCancel: true,
                confirmButtonColor: '#A6533C',
                cancelButtonColor: '#81776F',
                background: '#FFFDF9',
                color: '#302B28'
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    // Xác nhận đã nhận tiền đặt cọc bằng SweetAlert2
    document.querySelectorAll('.deposit-paid-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            if (typeof Swal === 'undefined') {
                alert('Không tải được hộp thoại xác nhận. Vui lòng tải lại trang và thử lại.');
                return;
            }

            const formatVND = function (value) {
                return new Intl.NumberFormat('vi-VN').format(Number(value) || 0) + ' đ';
            };

            Swal.fire({
                title: 'Xác nhận đã nhận tiền cọc?',
                html: '<div style="text-align:left;line-height:1.8">'
                    + '<p><strong>Sinh viên:</strong> ' + form.dataset.student + '</p>'
                    + '<p><strong>Phòng:</strong> ' + form.dataset.room + '</p>'
                    + '<p><strong>Tiền đặt cọc:</strong> <strong style="color:#A6533C">'
                    + formatVND(form.dataset.deposit) + '</strong></p>'
                    + '</div>',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Xác nhận',
                cancelButtonText: 'Hủy',
                reverseButtons: true,
                focusCancel: true,
                confirmButtonColor: '#A6533C',
                cancelButtonColor: '#81776F',
                background: '#FFFDF9',
                color: '#302B28'
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });


    // Xác nhận trước khi đánh dấu yêu cầu liên hệ hoàn tất.
    document.querySelectorAll('.complete-request-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            if (typeof Swal === 'undefined') {
                if (confirm('Bạn có chắc chắn muốn đánh dấu yêu cầu này đã hoàn tất không?')) {
                    form.submit();
                }
                return;
            }

            Swal.fire({
                title: 'Đánh dấu yêu cầu đã hoàn tất?',
                text: 'Yêu cầu liên hệ sẽ chuyển sang trạng thái Đã hoàn tất.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Xác nhận hoàn tất',
                cancelButtonText: 'Quay lại',
                reverseButtons: true,
                focusCancel: true,
                confirmButtonColor: '#A6533C',
                cancelButtonColor: '#81776F',
                background: '#FFFDF9',
                color: '#302B28'
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

</script>
@endpush
