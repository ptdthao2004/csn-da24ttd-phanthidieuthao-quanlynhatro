<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết nhà trọ | Nhà Trọ TVU</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0,0" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: #F7F3EC;
            color: #302B28;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .page-shell { max-width: 1180px; margin: auto; padding: 35px 24px 60px; }
        .top-header {
            background: linear-gradient(120deg, #873E2D, #A6533C);
            color: white;
            padding: 27px 24px;
            box-shadow: 0 5px 20px rgba(74,44,36,.13);
        }
        .header-inner {
            max-width: 1180px; margin: auto;
            display: flex; align-items: center; gap: 15px;
        }
        .brand-icon {
            width: 48px; height: 48px; border-radius: 15px;
            display: grid; place-items: center;
            background: rgba(255,255,255,.16);
        }
        .brand-icon span { font-size: 29px; }
        .header-title { font-size: 20px; font-weight: 800; letter-spacing: -.4px; }
        .header-subtitle { margin-top: 5px; color: #F4DED5; font-size: 13px; }
        .breadcrumb {
            display: flex; align-items: center; gap: 8px;
            color: #81776F; font-size: 13px; margin-bottom: 24px;
        }
        .breadcrumb a { color: #A6533C; text-decoration: none; font-weight: 600; }
        .heading-row {
            display: flex; align-items: flex-end; justify-content: space-between;
            gap: 18px; margin-bottom: 24px;
        }
        .eyebrow {
            color: #A6533C; font-size: 11px; font-weight: 800;
            letter-spacing: 1.2px; text-transform: uppercase;
        }
        h1 {
            margin: 7px 0 0; font-size: clamp(25px, 4vw, 34px);
            line-height: 1.2; font-weight: 800; letter-spacing: -1px;
        }
        .heading-description { margin-top: 8px; color: #81776F; font-size: 14px; }
        .btn {
            min-height: 44px; display: inline-flex; align-items: center;
            justify-content: center; gap: 8px; padding: 0 18px;
            border-radius: 10px; text-decoration: none; font-size: 13px;
            font-weight: 700; transition: .2s; white-space: nowrap;
        }
        .btn-primary { background: #A6533C; color: white; box-shadow: 0 4px 10px rgba(166,83,60,.16); }
        .btn-primary:hover { background: #873E2D; transform: translateY(-1px); }
        .btn-outline { color: #873E2D; background: white; border: 1px solid #E8DCCF; }
        .btn-outline:hover { background: #FBF5EF; }
        .details-card {
            background: white; border: 1px solid #E8DCCF;
            border-radius: 17px; overflow: hidden;
            box-shadow: 0 5px 20px rgba(74,44,36,.045);
        }
        .card-heading {
            padding: 20px 24px; border-bottom: 1px solid #F0E9E1;
            display: flex; align-items: center; gap: 11px;
        }
        .heading-icon {
            width: 39px; height: 39px; border-radius: 12px;
            display: grid; place-items: center;
            background: #F8EDE7; color: #A6533C;
        }
        .card-heading h2 { margin: 0; font-size: 16px; font-weight: 800; }
        .card-heading p { margin: 4px 0 0; font-size: 12px; color: #81776F; }
        .details-grid {
            padding: 23px 24px; display: grid;
            grid-template-columns: repeat(2,minmax(0,1fr)); gap: 17px;
        }
        .info-item {
            padding: 17px; border: 1px solid #F0E9E1;
            border-radius: 12px; background: #FFFEFC; min-width: 0;
        }
        .info-label {
            display: flex; align-items: center; gap: 7px;
            color: #81776F; font-size: 12px; font-weight: 600; margin-bottom: 10px;
        }
        .info-label .material-symbols-outlined { color: #A6533C; font-size: 18px; }
        .info-value { font-size: 14px; line-height: 1.7; font-weight: 700; overflow-wrap: anywhere; }
        .description-item { grid-column: 1 / -1; }
        .description-value { color: #655B54; font-weight: 400; white-space: pre-line; }
        .section-heading {
            display: flex; justify-content: space-between; align-items: center;
            gap: 15px; margin: 34px 0 17px;
        }
        .section-heading h2 { margin: 0; font-size: 21px; font-weight: 800; letter-spacing: -.5px; }
        .section-heading p { margin: 6px 0 0; color: #81776F; font-size: 13px; }
        .room-grid { display: grid; grid-template-columns: repeat(3,minmax(0,1fr)); gap: 17px; }
        .room-card {
            background: white; border: 1px solid #E8DCCF;
            border-radius: 15px; padding: 19px;
            box-shadow: 0 4px 15px rgba(74,44,36,.035);
            transition: .2s; min-width: 0;
        }
        .room-card:hover { transform: translateY(-3px); box-shadow: 0 9px 22px rgba(74,44,36,.09); }
        .room-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
        .room-icon {
            width: 43px; height: 43px; display: grid; place-items: center;
            border-radius: 12px; background: #F8EDE7; color: #A6533C;
        }
        .room-icon span { font-size: 24px; }
        .room-tag {
            padding: 6px 9px; border-radius: 20px;
            color: #737D61; background: #EEF1E9;
            font-size: 10px; font-weight: 700;
        }
        .room-name { margin: 17px 0 7px; font-size: 17px; font-weight: 800; }
        .room-price { color: #A6533C; font-size: 18px; font-weight: 800; }
        .room-price small { font-size: 11px; font-weight: 500; color: #81776F; }
        .room-meta {
            display: flex; align-items: center; gap: 7px;
            margin-top: 15px; padding-top: 13px;
            border-top: 1px solid #F0E9E1; color: #655B54; font-size: 12px;
        }
        .room-meta .material-symbols-outlined { font-size: 17px; color: #A6533C; }
        .room-link {
            margin-top: 17px; width: 100%; min-height: 41px;
            display: flex; align-items: center; justify-content: center; gap: 7px;
            border-radius: 9px; background: #A6533C; color: white;
            text-decoration: none; font-size: 12px; font-weight: 700;
            transition: .2s;
        }
        .room-link:hover { background: #873E2D; }
        .empty-state {
            padding: 38px 20px; background: white; border: 1px dashed #DCCABB;
            border-radius: 15px; text-align: center; color: #81776F;
        }
        .empty-state .material-symbols-outlined {
            display: block; color: #B77A65; font-size: 38px; margin-bottom: 10px;
        }
        .footer-actions {
            margin-top: 30px; padding-top: 20px;
            border-top: 1px solid #E8DCCF;
        }
        @media(max-width: 760px) {
            .page-shell { padding: 25px 16px 40px; }
            .top-header { padding: 20px 16px; }
            .heading-row { align-items: flex-start; flex-direction: column; }
            .details-grid { grid-template-columns: 1fr; padding: 16px; }
            .description-item { grid-column: auto; }
            .room-grid { grid-template-columns: repeat(2,minmax(0,1fr)); }
        }
        @media(max-width: 480px) {
            .room-grid { grid-template-columns: 1fr; }
            .section-heading { align-items: flex-start; flex-direction: column; }
            .section-heading .btn { width: 100%; }
            .header-title { font-size: 17px; }
            .breadcrumb { flex-wrap: wrap; }
        }
    </style>
</head>
<body>
    <header class="top-header">
        <div class="header-inner">
            <div class="brand-icon">
                <span class="material-symbols-outlined">apartment</span>
            </div>
            <div>
                <div class="header-title">Nhà Trọ TVU</div>
                <div class="header-subtitle">Hệ thống quản lý nhà trọ sinh viên</div>
            </div>
        </div>
    </header>

    <main class="page-shell">
        <div class="breadcrumb">
            <a href="{{ route('nha-tro.index') }}">Quản lý nhà trọ</a>
            <span class="material-symbols-outlined" style="font-size:16px">chevron_right</span>
            <span>Chi tiết nhà trọ</span>
        </div>

        <div class="heading-row">
            <div>
                <div class="eyebrow">Thông tin cơ sở lưu trú</div>
                <h1>{{ $nhaTro->name }}</h1>
                <p class="heading-description">Thông tin chi tiết và danh sách phòng thuộc nhà trọ này.</p>
            </div>
            @if (auth()->user()->role === 'landlord')
                <a href="{{ route('nha-tro.edit', $nhaTro->id) }}" class="btn btn-primary">
                    <span class="material-symbols-outlined" style="font-size:18px">edit</span>
                    Chỉnh sửa nhà trọ
                </a>
            @endif
        </div>

        <section class="details-card">
            <div class="card-heading">
                <div class="heading-icon">
                    <span class="material-symbols-outlined">domain</span>
                </div>
                <div>
                    <h2>Thông tin nhà trọ</h2>
                    <p>Thông tin cơ bản của cơ sở lưu trú</p>
                </div>
            </div>

            <div class="details-grid">
                <div class="info-item">
                    <div class="info-label">
                        <span class="material-symbols-outlined">location_on</span>
                        Địa chỉ
                    </div>
                    <div class="info-value">{{ $nhaTro->address }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">
                        <span class="material-symbols-outlined">call</span>
                        Số điện thoại
                    </div>
                    <div class="info-value">{{ $nhaTro->phone ?? 'Chưa cập nhật' }}</div>
                </div>

                <div class="info-item description-item">
                    <div class="info-label">
                        <span class="material-symbols-outlined">description</span>
                        Mô tả nhà trọ
                    </div>
                    <div class="info-value description-value">{{ $nhaTro->description ?? 'Chưa có mô tả' }}</div>
                </div>
            </div>
        </section>

        <section>
            <div class="section-heading">
                <div>
                    <h2>Danh sách phòng trọ</h2>
                    <p>Các phòng hiện có tại cơ sở này</p>
                </div>
                @if (auth()->user()->role === 'landlord')
                    <a href="{{ route('phong-tro.create') }}" class="btn btn-primary">
                        <span class="material-symbols-outlined" style="font-size:19px">add</span>
                        Thêm phòng trọ
                    </a>
                @endif
            </div>

            @if ($nhaTro->phongTros->isEmpty())
                <div class="empty-state">
                    <span class="material-symbols-outlined">meeting_room</span>
                    <div style="font-weight:700;color:#302B28;margin-bottom:5px">Chưa có phòng trọ</div>
                    <div style="font-size:13px">Nhà trọ này hiện chưa có phòng nào. Hãy thêm phòng trọ để bắt đầu quản lý.</div>
                </div>
            @else
                <div class="room-grid">
                    @foreach ($nhaTro->phongTros as $phong)
                        <article class="room-card">
                            <div class="room-top">
                                <div class="room-icon">
                                    <span class="material-symbols-outlined">bed</span>
                                </div>
                                <span class="room-tag">Phòng trọ</span>
                            </div>

                            <h3 class="room-name">{{ $phong->room_name }}</h3>

                            <div class="room-price">
                                {{ number_format((float) $phong->price, 0, ',', '.') }}
                                <small>VNĐ/tháng</small>
                            </div>

                            @if ($phong->area)
                                <div class="room-meta">
                                    <span class="material-symbols-outlined">straighten</span>
                                    Diện tích: {{ $phong->area }} m²
                                </div>
                            @endif

                            <a href="{{ route('phong-tro.show', $phong->id) }}" class="room-link">
                                Xem chi tiết phòng
                                <span class="material-symbols-outlined" style="font-size:17px">arrow_forward</span>
                            </a>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        <div class="footer-actions">
            <a href="{{ route('nha-tro.index') }}" class="btn btn-outline">
                <span class="material-symbols-outlined" style="font-size:18px">arrow_back</span>
                Quay lại danh sách nhà trọ
            </a>
        </div>
    </main>
</body>
</html>
