<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium tracking-wide text-[#A6533C]">HỆ THỐNG NHÀ TRỌ TVU</p>
            <h2 class="mt-1 text-2xl font-bold tracking-tight text-[#302B28]">
                Quản lý tài khoản
            </h2>
            <p class="mt-1 text-sm text-[#81776F]">
                Quản lý thông tin cá nhân, bảo mật và tài khoản người dùng.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#F7F3EC] py-8 sm:py-10">
        <div class="mx-auto max-w-7xl space-y-7 px-4 sm:px-6 lg:px-8">

            @if(auth()->user()->role === 'landlord' && auth()->user()->must_change_password)
                <div class="rounded-2xl border border-amber-300 bg-amber-50 p-5">
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-amber-700">lock_reset</span>
                        <div>
                            <h3 class="font-semibold text-amber-900">Yêu cầu đổi mật khẩu</h3>
                            <p class="mt-1 text-sm text-amber-800">
                                Quản trị viên đã đặt lại mật khẩu cho tài khoản của bạn.
                                Vui lòng nhập mật khẩu tạm ở mục Đổi mật khẩu và tạo mật khẩu mới
                                trước khi tiếp tục sử dụng các chức năng quản lý.
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            @if(auth()->user()->role === 'admin')
                <section class="grid gap-4 sm:grid-cols-3">
                    <div class="rounded-2xl border border-[#E8DCCF] bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-[#655B54]">Tổng tài khoản Chủ trọ</p>
                            <span class="material-symbols-outlined text-2xl text-[#A6533C]">groups</span>
                        </div>
                        <p class="mt-3 text-3xl font-bold text-[#302B28]">{{ $landlords->count() }}</p>
                        <p class="mt-1 text-xs text-[#81776F]">Tài khoản trong hệ thống</p>
                    </div>

                    <div class="rounded-2xl border border-[#E8DCCF] bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-[#655B54]">Đang hoạt động</p>
                            <span class="material-symbols-outlined text-2xl text-green-600">check_circle</span>
                        </div>
                        <p class="mt-3 text-3xl font-bold text-green-700">
                            {{ $landlords->where('status', 'active')->count() }}
                        </p>
                        <p class="mt-1 text-xs text-[#81776F]">Có thể đăng nhập hệ thống</p>
                    </div>

                    <div class="rounded-2xl border border-[#E8DCCF] bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-[#655B54]">Đã khóa</p>
                            <span class="material-symbols-outlined text-2xl text-red-600">lock</span>
                        </div>
                        <p class="mt-3 text-3xl font-bold text-red-700">
                            {{ $landlords->where('status', 'locked')->count() }}
                        </p>
                        <p class="mt-1 text-xs text-[#81776F]">Tài khoản đang bị khóa</p>
                    </div>
                </section>
            @endif

            <section class="overflow-hidden rounded-2xl border border-[#E8DCCF] bg-white shadow-sm">
                <div class="border-b border-[#E8DCCF] px-5 py-5 sm:px-7">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#F7F3EC]">
                            <span class="material-symbols-outlined text-2xl text-[#A6533C]">person</span>
                        </div>
                        <div>
                            <h3 class="font-bold text-[#302B28]">Thông tin cá nhân</h3>
                            <p class="mt-1 text-sm text-[#81776F]">Cập nhật thông tin tài khoản của bạn.</p>
                        </div>
                    </div>
                </div>
                <div class="p-5 sm:p-7">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </section>

            <section class="overflow-hidden rounded-2xl border border-[#E8DCCF] bg-white shadow-sm">
                <div class="border-b border-[#E8DCCF] px-5 py-5 sm:px-7">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#F7F3EC]">
                            <span class="material-symbols-outlined text-2xl text-[#A6533C]">shield_lock</span>
                        </div>
                        <div>
                            <h3 class="font-bold text-[#302B28]">Bảo mật tài khoản</h3>
                            <p class="mt-1 text-sm text-[#81776F]">Thay đổi mật khẩu để bảo vệ tài khoản.</p>
                        </div>
                    </div>
                </div>
                <div class="p-5 sm:p-7">
                    @include('profile.partials.update-password-form')
                </div>
            </section>

            @if(auth()->user()->role === 'admin')
                <section class="overflow-hidden rounded-2xl border border-[#E8DCCF] bg-white shadow-sm">
                    <div class="border-b border-[#E8DCCF] px-5 py-5 sm:px-7">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-center gap-3">
                                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#F7F3EC]">
                                    <span class="material-symbols-outlined text-2xl text-[#A6533C]">manage_accounts</span>
                                </div>
                                <div>
                                    <h3 class="font-bold text-[#302B28]">Quản lý tài khoản Chủ trọ</h3>
                                    <p class="mt-1 text-sm text-[#81776F]">
                                        Khóa, mở khóa hoặc cấp lại mật khẩu cho tài khoản Chủ trọ.
                                    </p>
                                </div>
                            </div>
                            <span class="inline-flex w-fit rounded-full bg-[#F7F3EC] px-3 py-1.5 text-xs font-semibold text-[#873E2D]">
                                {{ $landlords->count() }} tài khoản
                            </span>
                        </div>
                    </div>

                    <div class="p-5 sm:p-7">
                        <div class="mb-5 rounded-xl border border-[#E8DCCF] bg-[#F7F3EC] p-4">
                            <div class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-[#A6533C]">info</span>
                                <p class="text-sm leading-6 text-[#655B54]">
                                    Khi đặt lại mật khẩu, hệ thống tạo mật khẩu tạm mới.
                                    Chủ trọ phải đổi mật khẩu sau khi đăng nhập.
                                    Việc khóa tài khoản không xóa nhà trọ, phòng trọ hoặc lịch sử thuê.
                                </p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            @forelse($landlords as $landlord)
                                <article class="rounded-xl border border-[#E8DCCF] p-4 transition hover:border-[#CBA895] sm:p-5">
                                    <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                                        <div class="flex min-w-0 items-start gap-4">
                                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#F7F3EC]">
                                                <span class="material-symbols-outlined text-2xl text-[#A6533C]">person</span>
                                            </div>
                                            <div class="min-w-0">
                                                <h4 class="font-bold text-[#302B28]">{{ $landlord->name }}</h4>
                                                <p class="mt-1 break-all text-sm text-[#655B54]">
                                                    <span class="material-symbols-outlined mr-1 inline-block align-middle text-base">mail</span>
                                                    {{ $landlord->email ?: 'Chưa cập nhật email' }}
                                                </p>
                                                <p class="mt-1 text-sm text-[#655B54]">
                                                    <span class="material-symbols-outlined mr-1 inline-block align-middle text-base">call</span>
                                                    {{ $landlord->phone ?: 'Chưa cập nhật số điện thoại' }}
                                                </p>

                                                <div class="mt-3 flex flex-wrap gap-2">
                                                    @if($landlord->status === 'active')
                                                        <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                                            Đang hoạt động
                                                        </span>
                                                    @else
                                                        <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">
                                                            Đã khóa
                                                        </span>
                                                    @endif

                                                    @if($landlord->must_change_password)
                                                        <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-800">
                                                            Chờ đổi mật khẩu
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex flex-wrap gap-2 lg:justify-end">
                                            <form method="POST"
                                                  action="{{ route('profile.landlords.reset-password', $landlord) }}"
                                                  data-reset-form
                                                  data-landlord-name="{{ $landlord->name }}">
                                                @csrf
                                                <button type="submit"
                                                        class="inline-flex items-center gap-2 rounded-lg border border-[#A6533C] px-3.5 py-2.5 text-sm font-semibold text-[#A6533C] transition hover:bg-[#F7F3EC]">
                                                    <span class="material-symbols-outlined text-lg">lock_reset</span>
                                                    Đặt lại mật khẩu
                                                </button>
                                            </form>

                                            <form method="POST"
                                                  action="{{ route('profile.landlords.toggle-status', $landlord) }}"
                                                  data-landlord-action="{{ $landlord->status === 'active' ? 'lock' : 'unlock' }}"
                                                  data-landlord-name="{{ $landlord->name }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status"
                                                       value="{{ $landlord->status === 'active' ? 'locked' : 'active' }}">

                                                @if($landlord->status === 'active')
                                                    <button type="submit"
                                                            class="inline-flex items-center gap-2 rounded-lg bg-red-50 px-3.5 py-2.5 text-sm font-semibold text-red-700 transition hover:bg-red-100">
                                                        <span class="material-symbols-outlined text-lg">lock</span>
                                                        Khóa tài khoản
                                                    </button>
                                                @else
                                                    <button type="submit"
                                                            class="inline-flex items-center gap-2 rounded-lg bg-green-50 px-3.5 py-2.5 text-sm font-semibold text-green-700 transition hover:bg-green-100">
                                                        <span class="material-symbols-outlined text-lg">lock_open</span>
                                                        Mở khóa
                                                    </button>
                                                @endif
                                            </form>
                                        </div>
                                    </div>
                                </article>
                            @empty
                                <div class="rounded-xl border border-dashed border-[#D8C8B8] py-12 text-center">
                                    <span class="material-symbols-outlined text-4xl text-[#B8A99B]">group_off</span>
                                    <p class="mt-3 font-semibold text-[#655B54]">Chưa có tài khoản Chủ trọ</p>
                                    <p class="mt-1 text-sm text-[#81776F]">Các tài khoản Chủ trọ sẽ hiển thị tại đây.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </section>
            @endif
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('form[data-landlord-action]').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();

                const action = form.dataset.landlordAction;
                const name = form.dataset.landlordName;
                const isLocking = action === 'lock';

                Swal.fire({
                    title: isLocking ? 'Xác nhận khóa tài khoản?' : 'Xác nhận mở khóa?',
                    text: isLocking
                        ? `Bạn có chắc muốn khóa tài khoản Chủ trọ ${name}?`
                        : `Bạn có chắc muốn mở khóa tài khoản Chủ trọ ${name}?`,
                    icon: isLocking ? 'warning' : 'question',
                    showCancelButton: true,
                    confirmButtonText: isLocking ? 'Khóa tài khoản' : 'Mở khóa',
                    cancelButtonText: 'Hủy',
                    confirmButtonColor: isLocking ? '#A6533C' : '#18864B',
                    cancelButtonColor: '#81776F',
                    reverseButtons: true,
                    focusCancel: true
                }).then(function (result) {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        document.querySelectorAll('form[data-reset-form]').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();

                const name = form.dataset.landlordName;

                Swal.fire({
                    title: 'Xác nhận đặt lại mật khẩu?',
                    text: `Hệ thống sẽ tạo mật khẩu tạm mới cho tài khoản ${name}. Mật khẩu hiện tại sẽ không còn sử dụng được.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Đặt lại mật khẩu',
                    cancelButtonText: 'Hủy',
                    confirmButtonColor: '#A6533C',
                    cancelButtonColor: '#81776F',
                    reverseButtons: true,
                    focusCancel: true
                }).then(function (result) {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        @if(session('temporary_password'))
            const temporaryPassword = @json(session('temporary_password'));

            Swal.fire({
                icon: 'success',
                title: 'Đặt lại mật khẩu thành công',
                html: `
                    <p class="mb-3 text-sm text-gray-600">
                        Mật khẩu tạm của <strong>${temporaryPassword.name}</strong>:
                    </p>
                    <div class="flex items-center gap-2 rounded-lg border border-gray-200 bg-gray-50 p-3">
                        <input id="temporary-password-value"
                               type="text"
                               readonly
                               value="${temporaryPassword.password}"
                               class="min-w-0 flex-1 border-0 bg-transparent text-center font-mono font-bold text-gray-900 focus:ring-0">
                        <button id="copy-temporary-password"
                                type="button"
                                class="rounded-lg bg-[#A6533C] px-3 py-2 text-sm font-semibold text-white">
                            Sao chép
                        </button>
                    </div>
                    <p class="mt-3 text-xs text-amber-700">
                        Hãy gửi mật khẩu này cho Chủ trọ an toàn. Mật khẩu chỉ được hiển thị trong lần này.
                    </p>
                `,
                confirmButtonText: 'Đã lưu mật khẩu',
                confirmButtonColor: '#A6533C',
                allowOutsideClick: false,
                didOpen: function () {
                    const copyButton = document.getElementById('copy-temporary-password');
                    const passwordInput = document.getElementById('temporary-password-value');

                    copyButton.addEventListener('click', async function () {
                        try {
                            await navigator.clipboard.writeText(temporaryPassword.password);
                            copyButton.textContent = 'Đã sao chép';
                        } catch (error) {
                            passwordInput.select();
                            document.execCommand('copy');
                            copyButton.textContent = 'Đã sao chép';
                        }
                    });
                }
            });
        @endif

        @if(session('password-change-required'))
            Swal.fire({
                icon: 'warning',
                title: 'Bạn cần đổi mật khẩu',
                text: @json(session('password-change-required')),
                confirmButtonText: 'Đã hiểu',
                confirmButtonColor: '#A6533C'
            });
        @endif

        @if(session('status'))
            const statusMessage = @json(session('status'));

            if (statusMessage === 'profile-updated') {
                Swal.fire({
                    icon: 'success',
                    title: 'Cập nhật thành công',
                    text: 'Thông tin cá nhân đã được cập nhật.',
                    confirmButtonColor: '#A6533C',
                    timer: 2200,
                    timerProgressBar: true
                });
            } else if (statusMessage === 'password-updated') {
                Swal.fire({
                    icon: 'success',
                    title: 'Đổi mật khẩu thành công',
                    text: 'Mật khẩu tài khoản đã được cập nhật.',
                    confirmButtonColor: '#A6533C',
                    timer: 2200,
                    timerProgressBar: true
                });
            } else {
                const isUnlocked = statusMessage.includes('mở khóa');

                Swal.fire({
                    icon: 'success',
                    title: isUnlocked ? 'Đã mở khóa thành công!' : 'Đã khóa tài khoản!',
                    text: statusMessage,
                    confirmButtonColor: '#A6533C',
                    timer: 2200,
                    timerProgressBar: true
                });
            }
        @endif
    });
    </script>
</x-app-layout>
