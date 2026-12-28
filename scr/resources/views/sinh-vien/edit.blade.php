@extends('layouts.app')

@section('content')

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
.student-form-page {
    font-family: 'Inter', sans-serif;
}
.student-form-page input {
    font-family: inherit;
}
</style>


<div class="student-form-page mx-auto max-w-2xl px-4 py-8">
    <div class="rounded-xl border border-slate-100 bg-white p-6 shadow-sm">
        <h1 class="mb-6 text-2xl font-bold text-slate-800">Sửa thông tin sinh viên</h1>

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-100 bg-red-50 p-4 text-sm text-red-700">
                <p class="font-semibold mb-2">Vui lòng kiểm tra lại thông tin:</p>
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('sinh-vien.update', $sinhVien) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="full_name" class="mb-2 block text-sm font-medium text-slate-700">Họ và tên <span class="text-red-600">*</span></label>
                <input type="text" id="full_name" name="full_name"
                    value="{{ old('full_name', $sinhVien->full_name) }}"
                    required maxlength="100"
                    class="w-full rounded-lg border border-slate-200 px-4 py-3 text-sm text-slate-800 transition focus:border-[#F7F3EC]0 focus:outline-none focus:ring-2 focus:ring-[#E8DCCF]">
                @error('full_name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="phone" class="mb-2 block text-sm font-medium text-slate-700">Số điện thoại</label>
                <input type="text" id="phone" name="phone"
                    value="{{ old('phone', $sinhVien->phone) }}"
                    maxlength="20"
                    class="w-full rounded-lg border border-slate-200 px-4 py-3 text-sm text-slate-800 transition focus:border-[#F7F3EC]0 focus:outline-none focus:ring-2 focus:ring-[#E8DCCF]">
                @error('phone')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="email" class="mb-2 block text-sm font-medium text-slate-700">Email</label>
                <input type="email" id="email" name="email"
                    value="{{ old('email', $sinhVien->email) }}"
                    maxlength="255"
                    class="w-full rounded-lg border border-slate-200 px-4 py-3 text-sm text-slate-800 transition focus:border-[#F7F3EC]0 focus:outline-none focus:ring-2 focus:ring-[#E8DCCF]">
                @error('email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-slate-500">Cần nhập ít nhất email hoặc số điện thoại.</p>
            </div>

            <div class="mb-6">
                <label for="school" class="mb-2 block text-sm font-medium text-slate-700">Trường học</label>
                <input type="text" id="school" name="school"
                    value="{{ old('school', $sinhVien->school) }}"
                    maxlength="150"
                    class="w-full rounded-lg border border-slate-200 px-4 py-3 text-sm text-slate-800 transition focus:border-[#F7F3EC]0 focus:outline-none focus:ring-2 focus:ring-[#E8DCCF]">
                @error('school')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="submit"
                    class="rounded-lg bg-[#873E2D] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#703A2C]">
                    Lưu thay đổi
                </button>

                <a href="{{ route('sinh-vien.index') }}"
                    class="rounded-lg border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                    Quay lại
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
