<x-guest-layout page="register">
    <form method="POST" action="{{ route('register') }}" class="space-y-3">
        @csrf

        <div>
            <label for="name" class="auth-label">Họ và tên <span class="text-rose-500">*</span></label>
            <div class="relative">
                <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xl text-[#81776F]">person</span>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Nhập họ và tên" class="auth-input">
            </div>
            @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="auth-label">Email</label>
            <div class="relative">
                <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xl text-[#81776F]">mail</span>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" placeholder="example@gmail.com" class="auth-input">
            </div>
            @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="phone" class="auth-label">Số điện thoại</label>
            <div class="relative">
                <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xl text-[#81776F]">call</span>
                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" placeholder="Nhập số điện thoại" class="auth-input">
            </div>
            @error('phone') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            <p class="mt-1 text-xs text-[#81776F]">Cần cung cấp ít nhất email hoặc số điện thoại.</p>
        </div>

        <div>
            <label for="register-password" class="auth-label">Mật khẩu <span class="text-rose-500">*</span></label>
            <div class="relative">
                <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xl text-[#81776F]">lock</span>
                <input id="register-password" name="password" type="password" required autocomplete="new-password" placeholder="Tạo mật khẩu" class="auth-input pr-12">
                <button type="button" onclick="toggleAuthPassword('register-password', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-[#81776F] hover:text-[#A6533C]" aria-label="Hiện hoặc ẩn mật khẩu">
                    <span class="material-symbols-outlined">visibility</span>
                </button>
            </div>
            @error('password') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="auth-label">Xác nhận mật khẩu <span class="text-rose-500">*</span></label>
            <div class="relative">
                <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xl text-[#81776F]">lock_reset</span>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="Nhập lại mật khẩu" class="auth-input pr-12">
                <button type="button" onclick="toggleAuthPassword('password_confirmation', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-[#81776F] hover:text-[#A6533C]" aria-label="Hiện hoặc ẩn mật khẩu">
                    <span class="material-symbols-outlined">visibility</span>
                </button>
            </div>
            @error('password_confirmation') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="auth-submit flex w-full items-center justify-center gap-2 px-5">
            <span class="material-symbols-outlined">person_add</span>
            Đăng ký tài khoản Chủ trọ
        </button>
    </form>

    <div class="mt-5 border-t border-[#EEE7E0] pt-4 text-center text-xs text-[#665D56]">
        Đã có tài khoản?
        <a href="{{ route('login') }}" class="font-bold text-[#A6533C] hover:text-[#873E2D] hover:underline">Đăng nhập ngay</a>
    </div>

    <script>
        function toggleAuthPassword(id, button) {
            const field = document.getElementById(id);
            const icon = button.querySelector('.material-symbols-outlined');
            field.type = field.type === 'password' ? 'text' : 'password';
            icon.textContent = field.type === 'password' ? 'visibility' : 'visibility_off';
        }
    </script>
</x-guest-layout>
