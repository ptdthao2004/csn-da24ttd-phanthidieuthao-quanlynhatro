@extends('layouts.admin')

@section('title', 'Tổng quan - Nhà Trọ TVU')

@section('content')


    <div class="min-h-screen bg-gray-100 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8 rounded-2xl bg-gradient-to-r from-[#873E2D] to-indigo-600 p-8 text-white shadow-lg">
                <p class="text-sm font-medium text-[#E8DCCF]">
                    HỆ THỐNG QUẢN LÝ NHÀ TRỌ SINH VIÊN
                </p>

                <h1 class="mt-3 text-3xl font-bold">
                    Xin chào, {{ Auth::user()->name }}!
                </h1>

                <p class="mt-3 text-[#E8DCCF]">
                    Chào mừng bạn đến với trang quản trị hệ thống.
                </p>
            </div>

            <div class="mb-6">
                <h3 class="text-xl font-bold text-gray-800">
                    Chức năng quản lý
                </h3>
                <p class="mt-1 text-sm text-gray-500">
                    Chọn chức năng bạn muốn sử dụng.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">

                <a href="{{ route('nha-tro.index') }}"
                   class="rounded-2xl bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#E8DCCF] text-2xl">
                        🏢
                    </div>
                    <h4 class="mt-5 text-lg font-bold text-gray-800">
                        Quản lý nhà trọ
                    </h4>
                    <p class="mt-2 text-sm leading-6 text-gray-500">
                        Xem và quản lý thông tin các nhà trọ trong hệ thống.
                    </p>
                    <span class="mt-5 inline-block font-semibold text-[#A6533C]">
                        Truy cập →
                    </span>
                </a>

                <a href="{{ route('phong-tro.index') }}"
                   class="rounded-2xl bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-100 text-2xl">
                        🏠
                    </div>
                    <h4 class="mt-5 text-lg font-bold text-gray-800">
                        Quản lý phòng trọ
                    </h4>
                    <p class="mt-2 text-sm leading-6 text-gray-500">
                        Theo dõi danh sách phòng, giá thuê và tình trạng phòng.
                    </p>
                    <span class="mt-5 inline-block font-semibold text-green-600">
                        Truy cập →
                    </span>
                </a>

                @if (auth()->user()->role === 'landlord')
                    <a href="{{ route('sinh-vien.index') }}"
                       class="rounded-2xl bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-100 text-2xl">
                            👨‍🎓
                        </div>
                        <h4 class="mt-5 text-lg font-bold text-gray-800">
                            Quản lý sinh viên
                        </h4>
                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            Xem và quản lý thông tin sinh viên thuê trọ.
                        </p>
                        <span class="mt-5 inline-block font-semibold text-purple-600">
                            Truy cập →
                        </span>
                    </a>
                @else
                    <div title="Chỉ chủ trọ mới có quyền xem danh sách sinh viên."
                         class="cursor-not-allowed rounded-2xl bg-white p-6 opacity-60 shadow-sm">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-100 text-2xl">
                            👨‍🎓
                        </div>
                        <h4 class="mt-5 text-lg font-bold text-gray-800">
                            Quản lý sinh viên
                        </h4>
                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            Xem và quản lý thông tin sinh viên thuê trọ.
                        </p>
                        <span class="mt-5 inline-flex items-center gap-1 font-semibold text-gray-500">
                            <span class="material-symbols-outlined text-lg">lock</span>
                            Không có quyền truy cập
                        </span>
                    </div>
                @endif

            </div>

            <div class="mt-8 rounded-2xl border border-[#E8DCCF] bg-white p-6 shadow-sm">
                <h3 class="font-bold text-gray-800">
                    Thông tin tài khoản
                </h3>
                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-sm text-gray-500">Tên tài khoản</p>
                        <p class="mt-1 font-medium text-gray-800">
                            {{ Auth::user()->name }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Email</p>
                        <p class="mt-1 font-medium text-gray-800">
                            {{ Auth::user()->email }}
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
