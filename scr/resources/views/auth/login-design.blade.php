<x-guest-layout page="login">
    <form id="login-form" method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label class="auth-label">Chọn phân quyền đăng nhập <span class="text-rose-500">*</span></label>
            <div class="grid grid-cols-2 gap-3">
                <label id="role-admin-label" class="role-option cursor-pointer rounded-xl border-2 p-3 transition">
                    <input class="sr-only" type="radio" name="login_role" value="admin" {{ old('login_role', 'admin') === 'admin' ? 'checked' : '' }}>
                    <span class="mb-2 flex items-center justify-between">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#A6533C] text-white">
                            <span class="material-symbols-outlined">admin_panel_settings</span>
                        </span>
                        <span class="role-check material-symbols-outlined text-xl">check_circle</span>
                    </span>
                    <span class="block text-sm font-bold text-[#302B28]">Quản trị viên</span>
                    <span class="mt-1 block text-xs leading-5 text-[#81776F]">Quản lý toàn bộ hệ thống</span>
                </label>

                <label id="role-landlord-label" class="role-option cursor-pointer rounded-xl border-2 p-3 transition">
                    <input class="sr-only" type="radio" name="login_role" value="landlord" {{ old('login_role') === 'landlord' ? 'checked' : '' }}>
                    <span class="mb-2 flex items-center justify-between">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#E8DCCF] text-[#873E2D]">
                            <span class="material-symbols-outlined">home_work</span>
                        </span>
                        <span class="role-check material-symbols-outlined text-xl">radio_button_unchecked</span>
                    </span>
                    <span class="block text-sm font-bold text-[#302B28]">Chủ trọ</span>
                    <span class="mt-1 block text-xs leading-5 text-[#81776F]">Quản lý cơ sở và phòng trọ</span>
                </label>
            </div>
            @error('login_role')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="login" class="auth-label">Số điện thoại hoặc Email <span class="text-rose-500">*</span></label>
            <div class="relative">
                <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xl text-[#81776F]">person</span>
                <input id="login" name="login" type="text" value="{{ old('login') }}" required autofocus autocomplete="username" placeholder="Nhập số điện thoại hoặc email" class="auth-input">
            </div>
            @error('login')
                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="mb-1.5 flex items-center justify-between">
                <label for="login-password" class="auth-label mb-0">Mật khẩu <span class="text-rose-500">*</span></label>
                <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#A6533C] hover:underline">Quên mật khẩu?</a>
            </div>
            <div class="relative">
                <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xl text-[#81776F]">lock</span>
                <input id="login-password" name="password" type="password" required autocomplete="current-password" placeholder="Nhập mật khẩu" class="auth-input pr-12">
                <button type="button" onclick="toggleAuthPassword('login-password', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-[#81776F] hover:text-[#A6533C]" aria-label="Hiện hoặc ẩn mật khẩu">
                    <span class="material-symbols-outlined">visibility</span>
                </button>
            </div>
            @error('password')
                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex cursor-pointer items-center gap-2 text-xs text-[#665D56]">
            <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }} class="h-4 w-4 rounded border-[#D6C8BB] text-[#A6533C] focus:ring-[#E8DCCF]">
            Ghi nhớ phiên đăng nhập
        </label>

        <button id="login-submit" type="submit" class="auth-submit flex w-full items-center justify-center gap-2 px-5">
            <span class="material-symbols-outlined" id="login-submit-icon">admin_panel_settings</span>
            <span id="login-submit-text">Đăng nhập Quản trị viên</span>
        </button>
    </form>

    <div class="mt-5 border-t border-[#EEE7E0] pt-4 text-center text-xs leading-5 text-[#665D56]">
        Bạn là Chủ trọ và chưa có tài khoản?
        <a href="{{ route('register') }}" class="font-bold text-[#A6533C] hover:text-[#873E2D] hover:underline">Đăng ký tài khoản Chủ trọ</a>
    </div>

    <script>
        function toggleAuthPassword(id, button) {
            const field = document.getElementById(id);
            const icon = button.querySelector('.material-symbols-outlined');
            field.type = field.type === 'password' ? 'text' : 'password';
            icon.textContent = field.type === 'password' ? 'visibility' : 'visibility_off';
        }

        function updateLoginRole() {
            const selected = document.querySelector('input[name="login_role"]:checked')?.value || 'admin';
            document.querySelectorAll('.role-option').forEach(label => {
                const input = label.querySelector('input');
                const active = input.value === selected;
                label.classList.toggle('border-[#A6533C]', active);
                label.classList.toggle('bg-[#F7F3EC]', active);
                label.classList.toggle('border-[#E8DCCF]', !active);
                label.classList.toggle('bg-white', !active);
                label.querySelector('.role-check').textContent = active ? 'check_circle' : 'radio_button_unchecked';
                label.querySelector('.role-check').classList.toggle('text-[#A6533C]', active);
                label.querySelector('.role-check').classList.toggle('text-[#C9BFB6]', !active);
            });

            document.getElementById('login-submit-text').textContent =
                selected === 'admin' ? 'Đăng nhập Quản trị viên' : 'Đăng nhập Chủ trọ';
            document.getElementById('login-submit-icon').textContent =
                selected === 'admin' ? 'admin_panel_settings' : 'home_work';
        }

        document.querySelectorAll('input[name="login_role"]').forEach(input => {
            input.addEventListener('change', updateLoginRole);
        });
        updateLoginRole();
    </script>
</x-guest-layout>
