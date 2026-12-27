<?php

namespace App\Http\Controllers;

use App\Models\PhongTro;
use App\Models\Rental;
use App\Models\SinhVien;
use App\Models\YeuCauLienHe;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class YeuCauLienHeController extends Controller
{
    /**
     * Sinh viên gửi yêu cầu liên hệ hoặc đặt phòng.
     */
    public function store(Request $request, PhongTro $phongTro): RedirectResponse
    {
        if (in_array($request->user()?->role, ['admin', 'landlord'], true)) {
            abort(403, 'Chức năng liên hệ và đặt phòng dành cho sinh viên và khách.');
        }

        // Không nhận yêu cầu đối với phòng thuộc chủ trọ đã bị khóa.
        $phongTro->loadMissing('nhaTro.chuTro');

        abort_unless(
            $phongTro->nhaTro?->chuTro?->status === 'active',
            404
        );

        $validated = $request->validate([
            'request_type' => [
                'required',
                Rule::in(['lien_he', 'dat_phong']),
            ],
            'contact_name' => ['required', 'string', 'max:100'],
            'contact_email' => [
                'nullable',
                'email',
                'max:255',
                'required_without:contact_phone',
            ],
            'contact_phone' => [
                'nullable',
                'string',
                'max:20',
                'required_without:contact_email',
            ],
            'message' => ['required', 'string', 'max:3000'],
        ], [
            'contact_name.required' => 'Vui lòng nhập họ tên.',
            'contact_email.email' => 'Email không đúng định dạng.',
            'contact_email.required_without' => 'Vui lòng nhập email hoặc số điện thoại.',
            'contact_phone.required_without' => 'Vui lòng nhập email hoặc số điện thoại.',
            'message.required' => 'Vui lòng nhập nội dung yêu cầu.',
            'request_type.required' => 'Vui lòng chọn loại yêu cầu.',
        ]);

        if (
            $validated['request_type'] === 'dat_phong'
            && $phongTro->status !== 'con_phong'
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'request_type' => 'Phòng này hiện không còn trống để gửi yêu cầu đặt phòng.',
                ]);
        }

        YeuCauLienHe::create([
            'student_id' => null,
            'room_id' => $phongTro->id,
            'message' => $validated['message'],
            'status' => 'cho_xu_ly',
            'contact_name' => $validated['contact_name'],
            'contact_email' => $validated['contact_email'] ?? null,
            'contact_phone' => $validated['contact_phone'] ?? null,
            'request_type' => $validated['request_type'],
        ]);

        return redirect()
            ->route('phong-tro.show', $phongTro)
            ->with('success', 'Đã gửi yêu cầu thành công. Chủ trọ sẽ liên hệ lại với bạn.');
    }

    /**
     * Hiển thị danh sách yêu cầu liên hệ.
     */
    public function index(): View
    {
        $query = YeuCauLienHe::with([
            'phongTro.nhaTro',
            'sinhVien',
        ])->latest('id');

        $user = auth()->user();

        if (! $user || $user->role !== 'landlord') {
            abort(403, 'Bạn không có quyền truy cập chức năng này.');
        }

        $query->whereHas('phongTro.nhaTro', function ($subQuery) use ($user) {
            $subQuery->where('user_id', $user->id);
        });

        // Dữ liệu thông báo trên thanh tiêu đề, dùng chung phạm vi phân quyền.
        $yeuCauChoXuLy = (clone $query)
            ->reorder()
            ->where('status', 'cho_xu_ly')
            ->count();

        $thongBaoLienHes = (clone $query)
            ->reorder()
            ->with(['phongTro.nhaTro', 'sinhVien'])
            ->latest('id')
            ->take(5)
            ->get();

        $thongKe = [
            'tong' => (clone $query)->reorder()->count(),
            'cho_xu_ly' => (clone $query)->reorder()->where('status', 'cho_xu_ly')->count(),
            'da_huy' => (clone $query)->reorder()->where('status', 'da_huy')->count(),
            'da_hoan_tat' => (clone $query)->reorder()->where('status', 'da_hoan_tat')->count(),
        ];

        $yeuCaus = $query->paginate(15);

        $emails = $yeuCaus->pluck('contact_email')->filter()->unique()->values();
        $phones = $yeuCaus->pluck('contact_phone')->filter()->unique()->values();

        $students = SinhVien::with([
            'rentals' => function ($rentalQuery) {
                $rentalQuery
                    ->where('status', 'active')
                    ->whereDate('move_in_date', '<=', today())
                    ->whereRaw(
                        'COALESCE(actual_move_out_date, contract_end_date) >= ?',
                        [today()->toDateString()]
                    )
                    ->with('phongTro.nhaTro');
            },
        ])
            ->where(function ($studentQuery) use ($emails, $phones) {
                if ($emails->isNotEmpty()) {
                    $studentQuery->whereIn('email', $emails);
                }

                if ($phones->isNotEmpty()) {
                    $method = $emails->isNotEmpty() ? 'orWhereIn' : 'whereIn';
                    $studentQuery->{$method}('phone', $phones);
                }
            })
            ->get();

        $yeuCaus->getCollection()->transform(function ($yeuCau) use ($students) {
            $matchedStudents = $students->filter(function ($student) use ($yeuCau) {
                return (
                    $yeuCau->student_id
                    && (int) $student->id === (int) $yeuCau->student_id
                ) || (
                    $yeuCau->contact_email
                    && $student->email === $yeuCau->contact_email
                ) || (
                    $yeuCau->contact_phone
                    && $student->phone === $yeuCau->contact_phone
                );
            });

            $yeuCau->setRelation('matchedStudents', $matchedStudents);

            return $yeuCau;
        });

        return view('yeu-cau-lien-he.index', compact(
            'yeuCaus',
            'thongKe',
            'yeuCauChoXuLy',
            'thongBaoLienHes'
        ));
    }

    /**
     * Cập nhật trạng thái yêu cầu liên hệ.
     */
    public function update(
        Request $request,
        YeuCauLienHe $yeuCauLienHe
    ): RedirectResponse {
        $user = $request->user();

        if (! $user || $user->role !== 'landlord') {
            abort(403, 'Bạn không có quyền xử lý yêu cầu.');
        }

        $this->authorizeRequest($yeuCauLienHe, $user);

        if ($yeuCauLienHe->status !== 'cho_xu_ly') {
            return back()->withErrors([
                'status' => 'Yêu cầu này đã được xử lý, không thể thay đổi trạng thái lần nữa.',
            ]);
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(['da_huy', 'da_hoan_tat'])],
        ], [
            'status.required' => 'Không xác định được thao tác.',
        ]);

        if (
            $validated['status'] === 'da_hoan_tat'
            && $yeuCauLienHe->request_type !== 'lien_he'
        ) {
            abort(403, 'Chỉ yêu cầu liên hệ thông thường mới được đánh dấu hoàn tất.');
        }

        // Chỉ cập nhật trạng thái; giữ nguyên phản hồi và dữ liệu cũ.
        $yeuCauLienHe->update([
            'status' => $validated['status'],
        ]);

        $message = $validated['status'] === 'da_hoan_tat'
            ? 'Đã đánh dấu yêu cầu hoàn tất.'
            : 'Đã hủy yêu cầu thành công.';

        return redirect()
            ->route('yeu-cau-lien-he.index')
            ->with('success', $message);
    }

    /**
     * Xác nhận thuê phòng và tạo hồ sơ sinh viên.
     */
    public function confirmRental(
        Request $request,
        YeuCauLienHe $yeuCauLienHe
    ): RedirectResponse {
        $user = $request->user();

        if (! $user || $user->role !== 'landlord') {
            abort(403, 'Chỉ chủ trọ mới có quyền xác nhận thuê phòng.');
        }

        $this->authorizeRequest($yeuCauLienHe, $user);

        $validated = $request->validate([
            'agreed_rent' => [
                'required',
                'numeric',
                'min:1',
                'max:9999999999.99',
            ],
            'move_in_date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
            'deposit_amount' => [
                'required',
                'numeric',
                'min:1',
                'max:9999999999.99',
            ],
            'deposit_status' => [
                'required',
                Rule::in(['unpaid', 'paid']),
            ],
            'contract_months' => [
                'required',
                'integer',
                'min:1',
                'max:120',
            ],
            'rental_terms' => [
                'required',
                'string',
                'max:5000',
            ],
        ], [
            'agreed_rent.required' => 'Vui lòng nhập giá thuê đã thỏa thuận.',
            'agreed_rent.numeric' => 'Giá thuê phải là số hợp lệ.',
            'agreed_rent.min' => 'Giá thuê phải lớn hơn 0.',
            'move_in_date.required' => 'Vui lòng chọn ngày nhận phòng.',
            'move_in_date.after_or_equal' => 'Ngày nhận phòng không được trước ngày hôm nay.',
            'deposit_amount.required' => 'Vui lòng nhập tiền đặt cọc.',
            'deposit_status.required' => 'Vui lòng chọn trạng thái đặt cọc.',
            'deposit_status.in' => 'Trạng thái đặt cọc không hợp lệ.',
            'contract_months.required' => 'Vui lòng nhập thời hạn thuê.',
            'contract_months.min' => 'Thời hạn thuê tối thiểu là 1 tháng.',
            'rental_terms.required' => 'Vui lòng nhập điều kiện thuê phòng.',
        ]);

        if (
            round((float) $validated['deposit_amount'], 2) <= 0
            || round((float) $validated['deposit_amount'], 2)
                !== round((float) $validated['agreed_rent'], 2)
        ) {
            return back()->withErrors([
                'deposit_amount' => 'Tiền đặt cọc phải bằng đúng 1 tháng tiền thuê đã thỏa thuận và lớn hơn 0.',
            ])->withInput();
        }

        if ($yeuCauLienHe->request_type !== 'dat_phong') {
            return back()->withErrors([
                'rental' => 'Chỉ có thể xác nhận thuê từ yêu cầu đặt phòng.',
            ]);
        }

        if (
            $yeuCauLienHe->status === 'da_huy'
            || $yeuCauLienHe->status === 'da_hoan_tat'
            || $yeuCauLienHe->confirmed_at !== null
        ) {
            return back()->withErrors([
                'rental' => 'Yêu cầu này đã bị hủy hoặc đã được xác nhận trước đó.',
            ]);
        }

        // Tính ngày kết thúc hợp đồng từ ngày bắt đầu và số tháng thuê.
        $contractEndDate = Carbon::parse(
            $validated['move_in_date']
        )->addMonthsNoOverflow(
            (int) $validated['contract_months']
        )->subDay()->toDateString();

        DB::transaction(function () use (
            $yeuCauLienHe,
            $validated,
            $contractEndDate
        ) {
            $room = PhongTro::whereKey($yeuCauLienHe->room_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($room->status !== 'con_phong') {
                throw ValidationException::withMessages([
                    'rental' => 'Phòng này không còn trống. Không thể xác nhận thuê.',
                ]);
            }

            // Tìm hồ sơ sinh viên theo email và số điện thoại độc lập.
            $studentByEmail = $yeuCauLienHe->contact_email
                ? SinhVien::where('email', $yeuCauLienHe->contact_email)->first()
                : null;

            $studentByPhone = $yeuCauLienHe->contact_phone
                ? SinhVien::where('phone', $yeuCauLienHe->contact_phone)->first()
                : null;

            // Phát hiện email và số điện thoại thuộc hai hồ sơ khác nhau.
            if (
                $studentByEmail
                && $studentByPhone
                && $studentByEmail->id !== $studentByPhone->id
            ) {
                throw ValidationException::withMessages([
                    'rental' => 'Email và số điện thoại đang thuộc hai hồ sơ sinh viên khác nhau. Vui lòng kiểm tra lại.',
                ]);
            }

            $student = null;

            if ($yeuCauLienHe->student_id) {
                $student = SinhVien::find($yeuCauLienHe->student_id);
            }

            // Kiểm tra thông tin liên hệ có khớp hồ sơ đã liên kết không.
            if (
                $student
                && (
                    ($studentByEmail && $studentByEmail->id !== $student->id)
                    || ($studentByPhone && $studentByPhone->id !== $student->id)
                )
            ) {
                throw ValidationException::withMessages([
                    'rental' => 'Thông tin liên hệ không khớp với hồ sơ sinh viên đã liên kết. Vui lòng kiểm tra lại.',
                ]);
            }

            $student = $student ?? $studentByEmail ?? $studentByPhone;

            // Tạo hồ sơ sinh viên nếu chưa tồn tại.
            if (! $student) {
                $student = SinhVien::create([
                    'user_id' => null,
                    'full_name' => $yeuCauLienHe->contact_name,
                    'phone' => $yeuCauLienHe->contact_phone,
                    'email' => $yeuCauLienHe->contact_email,
                ]);
            }

            // Kiểm tra trùng khoảng thời gian thuê nếu xác nhận đã nhận cọc ngay.
            if ($validated['deposit_status'] === 'paid') {
                $studentDateConflict = Rental::where('student_id', $student->id)
                    ->whereDate('move_in_date', '<=', $contractEndDate)
                    ->whereRaw(
                        'COALESCE(actual_move_out_date, contract_end_date) >= ?',
                        [$validated['move_in_date']]
                    )
                    ->exists();

                $roomDateConflict = Rental::where('room_id', $room->id)
                    ->whereDate('move_in_date', '<=', $contractEndDate)
                    ->whereRaw(
                        'COALESCE(actual_move_out_date, contract_end_date) >= ?',
                        [$validated['move_in_date']]
                    )
                    ->exists();

                if ($studentDateConflict) {
                    throw ValidationException::withMessages([
                        'rental' => 'Sinh viên đã có lượt thuê trùng thời gian với ngày thuê đã chọn.',
                    ]);
                }

                if ($roomDateConflict) {
                    throw ValidationException::withMessages([
                        'rental' => 'Phòng này đã có lượt thuê trùng thời gian với khoảng ngày đã chọn.',
                    ]);
                }
            }

            // Cập nhật trạng thái phòng.
            $room->update([
                'status' => 'da_thue',
            ]);

            // Lưu thông tin xác nhận và hợp đồng.
            $yeuCauLienHe->update([
                'student_id' => $student->id,
                'agreed_rent' => $validated['agreed_rent'],
                'move_in_date' => $validated['move_in_date'],
                'rental_terms' => $validated['rental_terms'],
                'deposit_amount' => $validated['deposit_amount'],
                'deposit_status' => $validated['deposit_status'],
                'deposit_paid_at' => $validated['deposit_status'] === 'paid' ? now() : null,
                'contract_months' => $validated['contract_months'],
                'contract_end_date' => $contractEndDate,
                'confirmed_at' => now(),
                'status' => 'da_hoan_tat',
            ]);

            // Tạo lượt thuê ngay nếu tiền cọc đã được xác nhận thanh toán.
            if ($validated['deposit_status'] === 'paid') {
                Rental::create([
                    'contact_id' => $yeuCauLienHe->id,
                    'student_id' => $student->id,
                    'room_id' => $room->id,
                    'rent_amount' => $validated['agreed_rent'],
                    'deposit_amount' => $validated['deposit_amount'],
                    'move_in_date' => $validated['move_in_date'],
                    'contract_end_date' => $contractEndDate,
                    'status' => 'active',
                ]);
            }
        });

        return redirect()
            ->route('yeu-cau-lien-he.index')
            ->with('success', 'Đã xác nhận thuê phòng và cập nhật hồ sơ sinh viên thành công.');
    }

    /**
     * Xác nhận đã nhận tiền đặt cọc cho hợp đồng hiện có.
     */
    public function markDepositPaid(
        Request $request,
        YeuCauLienHe $yeuCauLienHe
    ): RedirectResponse {
        $user = $request->user();

        if (! $user || $user->role !== 'landlord') {
            abort(403, 'Chỉ chủ trọ mới được xác nhận thanh toán tiền cọc.');
        }

        $this->authorizeRequest($yeuCauLienHe, $user);

        $result = DB::transaction(function () use ($yeuCauLienHe) {
            $contact = YeuCauLienHe::whereKey($yeuCauLienHe->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $contact->status !== 'da_hoan_tat'
                || ! $contact->confirmed_at
                || $contact->deposit_status !== 'unpaid'
            ) {
                return 'invalid_status';
            }

            if (
                (float) $contact->deposit_amount <= 0
                || (float) $contact->agreed_rent <= 0
                || round((float) $contact->deposit_amount, 2)
                    !== round((float) $contact->agreed_rent, 2)
            ) {
                return 'invalid_deposit';
            }

            if (
                ! $contact->student_id
                || ! $contact->room_id
                || ! $contact->move_in_date
                || ! $contact->contract_end_date
            ) {
                return 'missing_information';
            }

            $student = DB::table('students')
                ->where('id', $contact->student_id)
                ->lockForUpdate()
                ->first();

            if (! $student) {
                return 'missing_student';
            }

            $room = DB::table('rooms')
                ->where('id', $contact->room_id)
                ->lockForUpdate()
                ->first();

            if (! $room) {
                return 'missing_room';
            }

            if ($room->status !== 'da_thue') {
                return 'invalid_room_status';
            }

            if (Rental::where('contact_id', $contact->id)->exists()) {
                return 'already_exists';
            }

            $studentDateConflict = Rental::where('student_id', $contact->student_id)
                ->whereDate('move_in_date', '<=', $contact->contract_end_date)
                ->whereRaw(
                    'COALESCE(actual_move_out_date, contract_end_date) >= ?',
                    [$contact->move_in_date]
                )
                ->exists();

            if ($studentDateConflict) {
                return 'student_date_conflict';
            }

            $roomDateConflict = Rental::where('room_id', $contact->room_id)
                ->whereDate('move_in_date', '<=', $contact->contract_end_date)
                ->whereRaw(
                    'COALESCE(actual_move_out_date, contract_end_date) >= ?',
                    [$contact->move_in_date]
                )
                ->exists();

            if ($roomDateConflict) {
                return 'room_date_conflict';
            }

            Rental::create([
                'contact_id' => $contact->id,
                'student_id' => $contact->student_id,
                'room_id' => $contact->room_id,
                'rent_amount' => $contact->agreed_rent,
                'deposit_amount' => $contact->deposit_amount,
                'move_in_date' => $contact->move_in_date,
                'contract_end_date' => $contact->contract_end_date,
                'status' => 'active',
            ]);

            $contact->update([
                'deposit_status' => 'paid',
                'deposit_paid_at' => now(),
            ]);

            return 'created';
        });

        if ($result !== 'created') {
            $messages = [
                'invalid_status' => 'Yêu cầu không ở trạng thái chờ xác nhận tiền cọc.',
                'invalid_deposit' => 'Tiền cọc phải bằng đúng một tháng tiền thuê và lớn hơn 0.',
                'missing_information' => 'Hợp đồng thiếu thông tin sinh viên, phòng hoặc ngày thuê.',
                'already_exists' => 'Yêu cầu này đã có hồ sơ lượt thuê.',
                'student_date_conflict' => 'Sinh viên đã có lượt thuê trùng thời gian với ngày thuê đã chọn.',
                'room_date_conflict' => 'Phòng này đã có lượt thuê trùng thời gian với khoảng ngày đã chọn.',
                'missing_student' => 'Không tìm thấy hồ sơ sinh viên. Không thể xác nhận tiền cọc.',
                'missing_room' => 'Không tìm thấy phòng trọ. Không thể xác nhận tiền cọc.',
                'invalid_room_status' => 'Phòng trọ không ở trạng thái đã thuê. Không thể xác nhận tiền cọc.',
            ];

            return back()->with(
                'error',
                $messages[$result] ?? 'Không thể xác nhận tiền cọc.'
            );
        }

        return redirect()
            ->route('yeu-cau-lien-he.index')
            ->with('success', 'Đã xác nhận nhận tiền cọc và tạo hồ sơ thuê phòng thành công.');
    }

    /**
     * Kiểm tra quyền xử lý yêu cầu.
     */
    private function authorizeRequest(
        YeuCauLienHe $yeuCauLienHe,
        $user
    ): void {
        if (! $user || $user->role !== 'landlord') {
            abort(403, 'Bạn không có quyền xử lý yêu cầu này.');
        }

        $nhaTro = $yeuCauLienHe->phongTro?->nhaTro;

        if (! $nhaTro || (int) $nhaTro->user_id !== (int) $user->id) {
            abort(403, 'Bạn không có quyền xử lý yêu cầu thuộc nhà trọ khác.');
        }
    }
}
