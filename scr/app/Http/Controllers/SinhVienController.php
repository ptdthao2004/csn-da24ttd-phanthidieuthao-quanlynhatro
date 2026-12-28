<?php

namespace App\Http\Controllers;

use App\Models\SinhVien;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SinhVienController extends Controller
{
    /**
     * Hiển thị danh sách sinh viên đang có lượt thuê.
     */
    public function index()
    {
        $user = auth()->user();

        if (! $user || $user->role !== 'landlord') {
            abort(403, 'Bạn không có quyền xem danh sách sinh viên.');
        }

        $query = SinhVien::query()
            ->whereHas('rentals', function ($rentalQuery) {
                $rentalQuery->where('status', 'active');
            })
            ->with([
                'rentals' => function ($rentalQuery) {
                    $rentalQuery->where('status', 'active')
                        ->with('phongTro.nhaTro');
                },
            ]);

        if ($user->role === 'landlord') {
            $query->whereHas('rentals', function ($rentalQuery) use ($user) {
                $rentalQuery->where('status', 'active')
                    ->whereHas('phongTro.nhaTro', function ($houseQuery) use ($user) {
                        $houseQuery->where('user_id', $user->id);
                    });
            });
        }

        $sinhViens = $query->latest()->get();

        return view('sinh-vien.index', compact('sinhViens'));
    }

    /**
     * Hiển thị lịch sử các lượt thuê đã hoàn tất.
     */
    public function rentalHistory(Request $request)
    {
        $user = auth()->user();

        if (! $user || $user->role !== 'landlord') {
            abort(403, 'Bạn không có quyền xem lịch sử thuê.');
        }

        $validated = $request->validate([
            'student_id' => ['nullable', 'integer', 'exists:students,id'],
            'room_id' => ['nullable', 'integer', 'exists:rooms,id'],
        ]);

        $query = Rental::query()
            ->where('status', 'completed')
            ->whereNotNull('actual_move_out_date')
            ->with(['sinhVien', 'phongTro.nhaTro']);

        if ($user->role === 'landlord') {
            $query->whereHas('phongTro.nhaTro', function ($houseQuery) use ($user) {
                $houseQuery->where('user_id', $user->id);
            });
        }

        if (! empty($validated['student_id'])) {
            $query->where('student_id', $validated['student_id']);
        }

        if (! empty($validated['room_id'])) {
            $query->where('room_id', $validated['room_id']);
        }

        $luotThues = $query
            ->orderByDesc('actual_move_out_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $sinhViens = SinhVien::query()
            ->whereHas('rentals', function ($rentalQuery) use ($user) {
                $rentalQuery->where('status', 'completed')
                    ->whereNotNull('actual_move_out_date');

                if ($user->role === 'landlord') {
                    $rentalQuery->whereHas('phongTro.nhaTro', function ($houseQuery) use ($user) {
                        $houseQuery->where('user_id', $user->id);
                    });
                }
            })
            ->orderBy('full_name')
            ->get();

        $phongTros = \App\Models\PhongTro::query()
            ->whereHas('rentals', function ($rentalQuery) use ($user) {
                $rentalQuery->where('status', 'completed')
                    ->whereNotNull('actual_move_out_date');

                if ($user->role === 'landlord') {
                    $rentalQuery->whereHas('phongTro.nhaTro', function ($houseQuery) use ($user) {
                        $houseQuery->where('user_id', $user->id);
                    });
                }
            })
            ->with('nhaTro')
            ->orderBy('room_name')
            ->get();

        return view('sinh-vien.rental-history', compact(
            'luotThues',
            'sinhViens',
            'phongTros'
        ));
    }

    public function create()
    {
        return view('sinh-vien.create');
    }

    /**
     * Thêm hồ sơ sinh viên, không tạo tài khoản đăng nhập.
     */
    public function store(Request $request)
    {
        if (blank($request->input('email')) && blank($request->input('phone'))) {
            return back()
                ->withErrors([
                    'phone' => 'Vui lòng nhập email hoặc số điện thoại.',
                    'email' => 'Vui lòng nhập email hoặc số điện thoại.',
                ])
                ->withInput();
        }

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:100'],
            'phone' => [
                'required_without_all:email',
                'nullable',
                'string',
                'max:20',
                Rule::unique('students', 'phone'),
            ],
            'email' => [
                'required_without_all:phone',
                'nullable',
                'email',
                'max:255',
                Rule::unique('students', 'email'),
            ],
            'school' => ['nullable', 'string', 'max:150'],
        ], [
            'full_name.required' => 'Vui lòng nhập họ và tên.',
            'phone.required_without_all' => 'Vui lòng nhập email hoặc số điện thoại.',
            'phone.unique' => 'Số điện thoại đã được sử dụng.',
            'email.required_without_all' => 'Vui lòng nhập email hoặc số điện thoại.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email đã được sử dụng.',
        ]);

        SinhVien::create([
            'user_id' => null,
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'school' => $validated['school'] ?? null,
        ]);

        return redirect()
            ->route('sinh-vien.index')
            ->with('success', 'Thêm hồ sơ sinh viên thành công.');
    }

    /**
     * Hiển thị biểu mẫu sửa thông tin sinh viên.
     */
    public function edit(SinhVien $sinhVien)
    {
        $user = User::find($sinhVien->user_id);

        if ($user && $user->role === 'admin') {
            abort(403, 'Không thể chỉnh sửa tài khoản quản trị viên.');
        }

        if ($user && DB::table('houses')->where('user_id', $user->id)->exists()) {
            abort(403, 'Không thể chỉnh sửa tài khoản đang quản lý nhà trọ.');
        }

        return view('sinh-vien.edit', compact('sinhVien'));
    }

    /**
     * Chỉ cập nhật hồ sơ sinh viên, không cập nhật tài khoản người dùng.
     */
    public function update(Request $request, SinhVien $sinhVien)
    {
        $user = User::find($sinhVien->user_id);

        if ($user && $user->role === 'admin') {
            abort(403, 'Không thể chỉnh sửa tài khoản quản trị viên.');
        }

        if ($user && DB::table('houses')->where('user_id', $user->id)->exists()) {
            abort(403, 'Không thể chỉnh sửa tài khoản đang quản lý nhà trọ.');
        }

        if (blank($request->input('email')) && blank($request->input('phone'))) {
            return back()
                ->withErrors([
                    'phone' => 'Vui lòng nhập email hoặc số điện thoại.',
                    'email' => 'Vui lòng nhập email hoặc số điện thoại.',
                ])
                ->withInput();
        }

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:100'],
            'phone' => [
                'required_without_all:email',
                'nullable',
                'string',
                'max:20',
                Rule::unique('students', 'phone')->ignore($sinhVien->id),
            ],
            'email' => [
                'required_without_all:phone',
                'nullable',
                'email',
                'max:255',
                Rule::unique('students', 'email')->ignore($sinhVien->id),
            ],
            'school' => ['nullable', 'string', 'max:150'],
        ], [
            'full_name.required' => 'Vui lòng nhập họ và tên.',
            'phone.required_without_all' => 'Vui lòng nhập email hoặc số điện thoại.',
            'phone.unique' => 'Số điện thoại đã được sử dụng.',
            'email.required_without_all' => 'Vui lòng nhập email hoặc số điện thoại.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email đã được sử dụng.',
        ]);

        $sinhVien->update([
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'school' => $validated['school'] ?? null,
        ]);

        return redirect()
            ->route('sinh-vien.index')
            ->with('success', 'Cập nhật thông tin sinh viên thành công.');
    }

    /**
     * Kết thúc lượt thuê và giải phóng phòng khi đủ điều kiện.
     */
    public function endRental(Request $request, Rental $rental)
    {
        $user = auth()->user();

        if (! $user || $user->role !== 'landlord') {
            abort(403, 'Bạn không có quyền thực hiện trả phòng.');
        }

        $validated = $request->validate([
            'actual_move_out_date' => [
                'required',
                'date',
                'after_or_equal:' . $rental->move_in_date->format('Y-m-d'),
                'before_or_equal:today',
            ],
        ], [
            'actual_move_out_date.required' => 'Vui lòng chọn ngày trả phòng thực tế.',
            'actual_move_out_date.date' => 'Ngày trả phòng không hợp lệ.',
            'actual_move_out_date.after_or_equal' => 'Ngày trả phòng không được trước ngày bắt đầu thuê.',
            'actual_move_out_date.before_or_equal' => 'Ngày trả phòng không được ở tương lai.',
        ]);

        $result = DB::transaction(function () use ($rental, $user, $validated) {
            $lockedRental = Rental::whereKey($rental->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRental->status !== 'active') {
                return 'already_completed';
            }

            $room = DB::table('rooms')
                ->where('id', $lockedRental->room_id)
                ->lockForUpdate()
                ->first();

            if (! $room) {
                return 'missing_room';
            }

            if ($user->role === 'landlord') {
                $houseOwnerId = DB::table('houses')
                    ->where('id', $room->house_id)
                    ->value('user_id');

                if ((int) $houseOwnerId !== (int) $user->id) {
                    abort(403, 'Bạn không có quyền trả phòng thuộc nhà trọ này.');
                }
            }

            $lockedRental->update([
                'actual_move_out_date' => $validated['actual_move_out_date'],
                'status' => 'completed',
            ]);

            $hasActiveRental = Rental::where('room_id', $room->id)
                ->where('status', 'active')
                ->exists();

            $hasUnpaidConfirmedContract = DB::table('contacts')
                ->where('room_id', $room->id)
                ->where('status', 'da_hoan_tat')
                ->whereNotNull('confirmed_at')
                ->where('deposit_status', 'unpaid')
                ->exists();

            if (
                $room->status === 'da_thue'
                && ! $hasActiveRental
                && ! $hasUnpaidConfirmedContract
            ) {
                DB::table('rooms')
                    ->where('id', $room->id)
                    ->update(['status' => 'con_phong']);
            }

            return 'success';
        });

        if ($result === 'already_completed') {
            return redirect()->route('sinh-vien.index')
                ->with('error', 'Lượt thuê này đã được kết thúc trước đó.');
        }

        if ($result === 'missing_room') {
            return redirect()->route('sinh-vien.index')
                ->with('error', 'Không tìm thấy phòng của lượt thuê này.');
        }

        return redirect()->route('sinh-vien.index')
            ->with('success', 'Đã xác nhận trả phòng và cập nhật lịch sử thuê.');
    }

    /**
     * Xóa hồ sơ sinh viên khi chưa có lịch sử liên hệ hoặc thuê.
     */
    public function destroy(SinhVien $sinhVien)
    {
        $user = User::find($sinhVien->user_id);

        if ($user && $user->role === 'admin') {
            abort(403, 'Không thể xóa tài khoản quản trị viên.');
        }

        if (
            DB::table('contacts')->where('student_id', $sinhVien->id)->exists()
            || DB::table('rentals')->where('student_id', $sinhVien->id)->exists()
        ) {
            return redirect()
                ->route('sinh-vien.index')
                ->with('error', 'Sinh viên đã có lịch sử liên hệ hoặc thuê phòng, không thể xóa để bảo toàn dữ liệu.');
        }

        if ($user && DB::table('houses')->where('user_id', $user->id)->exists()) {
            return redirect()
                ->route('sinh-vien.index')
                ->with('error', 'Tài khoản đang quản lý nhà trọ, không thể xóa.');
        }

        // Chỉ xóa hồ sơ sinh viên, không xóa tài khoản users liên kết.
        $sinhVien->delete();

        return redirect()
            ->route('sinh-vien.index')
            ->with('success', 'Đã xóa hồ sơ sinh viên.');
    }
}
