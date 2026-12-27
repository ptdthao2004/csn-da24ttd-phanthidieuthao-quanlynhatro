
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Thêm sinh viên</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen bg-slate-50">

    <div class="container mx-auto max-w-2xl px-4 py-10">
        <div class="rounded-xl border border-slate-100 bg-white p-6 shadow-sm sm:p-8">

            <h1 class="mb-4 text-2xl font-bold text-slate-800">
                Thêm sinh viên
            </h1>

            <p class="mb-6 text-sm text-slate-500">
                Họ và tên là bắt buộc. Vui lòng nhập email hoặc số điện thoại,
                ít nhất một trong hai thông tin.
            </p>

            {{-- Hiển thị thông báo thành công nếu có --}}
            @if (session('success'))
                <div class="mb-5 rounded-lg border border-green-100 bg-green-50 p-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Hiển thị lỗi xác thực --}}
            @if ($errors->any())
                <div class="mb-5 rounded-lg border border-red-100 bg-red-50 p-4 text-sm text-red-700">
                    <p class="mb-2 font-semibold">
                        Vui lòng kiểm tra lại thông tin:
                    </p>

                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('sinh-vien.store') }}" method="POST">
                @csrf

                {{-- Họ và tên --}}
                <div class="mb-4">
                    <label for="full_name" class="mb-2 block font-medium text-slate-700">
                        Họ và tên <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="full_name"
                        name="full_name"
                        value="{{ old('full_name') }}"
                        required
                        maxlength="100"
                        class="w-full rounded-lg border border-slate-200 px-4 py-2 transition transition focus:border-[#F7F3EC]0 focus:outline-none focus:ring-2 focus:ring-[#E8DCCF] focus:ring-2 focus:ring-[#E8DCCF]"
                        placeholder="Nhập họ và tên"
                    >

                    @error('full_name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Số điện thoại --}}
                <div class="mb-4">
                    <label for="phone" class="mb-2 block font-medium text-slate-700">
                        Số điện thoại
                    </label>

                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        value="{{ old('phone') }}"
                        maxlength="20"
                        class="w-full rounded-lg border border-slate-200 px-4 py-2 transition transition focus:border-[#F7F3EC]0 focus:outline-none focus:ring-2 focus:ring-[#E8DCCF] focus:ring-2 focus:ring-[#E8DCCF]"
                        placeholder="Nhập số điện thoại"
                    >

                    @error('phone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="mb-4">
                    <label for="email" class="mb-2 block font-medium text-slate-700">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        maxlength="255"
                        class="w-full rounded-lg border border-slate-200 px-4 py-2 transition transition focus:border-[#F7F3EC]0 focus:outline-none focus:ring-2 focus:ring-[#E8DCCF] focus:ring-2 focus:ring-[#E8DCCF]"
                        placeholder="example@email.com"
                    >

                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Trường học --}}
                <div class="mb-6">
                    <label for="school" class="mb-2 block font-medium text-slate-700">
                        Trường học
                    </label>

                    <input
                        type="text"
                        id="school"
                        name="school"
                        value="{{ old('school') }}"
                        maxlength="150"
                        class="w-full rounded-lg border border-slate-200 px-4 py-2 transition transition focus:border-[#F7F3EC]0 focus:outline-none focus:ring-2 focus:ring-[#E8DCCF] focus:ring-2 focus:ring-[#E8DCCF]"
                        placeholder="Nhập tên trường học (không bắt buộc)"
                    >

                    @error('school')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nút thao tác --}}
                <div class="flex flex-wrap gap-3">
                    <button
                        type="submit"
                        class="rounded-lg bg-[#873E2D] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#703A2C]"
                    >
                        Lưu sinh viên
                    </button>

                    <a
                        href="{{ route('sinh-vien.index') }}"
                        class="rounded-lg bg-gray-200 px-5 py-2 font-medium text-slate-700 hover:bg-gray-300"
                    >
                        Quay lại
                    </a>
                </div>
            </form>

        </div>
    </div>

</body>
</html>
