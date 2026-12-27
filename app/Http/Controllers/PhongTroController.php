<?php

namespace App\Http\Controllers;

use App\Models\HinhAnhPhongTro;
use App\Models\NhaTro;
use App\Models\PhongTro;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PhongTroController extends Controller
{
    private function authorizeManagement(PhongTro $phongTro): void
    {
        $user = auth()->user();

        abort_unless(
            $user
                && $user->role === 'landlord'
                && $phongTro->nhaTro
                && (int) $phongTro->nhaTro->user_id === (int) $user->id,
            403,
            'Bạn không có quyền quản lý phòng trọ này.'
        );
    }

    private function availableHouses()
    {
        $user = auth()->user();

        abort_unless(
            $user && $user->role === 'landlord',
            403,
            'Bạn không có quyền quản lý phòng trọ.'
        );

        return NhaTro::where('user_id', $user->id)
            ->orderBy('name')
            ->get();
    }

    private function saveImages(Request $request, PhongTro $phongTro): void
    {
        $images = $request->file('images', []);

        foreach ($images as $image) {
            $path = $image->store("rooms/{$phongTro->id}", 'public');

            $phongTro->hinhAnhs()->create([
                'image_path' => $path,
                'is_primary' => ! $phongTro->hinhAnhs()->exists(),
                'sort_order' => $phongTro->hinhAnhs()->count(),
            ]);
        }
    }

    private function validateUniqueRoomImages(
        Request $request,
        int $houseId,
        ?int $excludeRoomId = null
    ): void {
        $existingImages = HinhAnhPhongTro::query()
            ->whereHas('phongTro', function ($query) use ($houseId, $excludeRoomId) {
                $query->where('house_id', $houseId);

                if ($excludeRoomId !== null) {
                    $query->where('id', '!=', $excludeRoomId);
                }
            })
            ->get();

        $existingHashes = [];

        foreach ($existingImages as $existingImage) {
            $storedPath = Storage::disk('public')->path($existingImage->image_path);

            if (is_file($storedPath)) {
                $existingHashes[] = hash_file('sha256', $storedPath);
            }
        }

        $newHashes = [];

        foreach ($request->file('images', []) as $image) {
            $hash = hash_file('sha256', $image->getRealPath());

            if (
                in_array($hash, $existingHashes, true)
                || in_array($hash, $newHashes, true)
            ) {
                throw ValidationException::withMessages([
                    'images' => 'Hình ảnh này đã được sử dụng trong một phòng khác thuộc cùng nhà trọ. Vui lòng chọn ảnh khác.',
                ]);
            }

            $newHashes[] = $hash;
        }
    }

    public function index(): View
    {
        $user = auth()->user();

        $query = PhongTro::with(['nhaTro', 'hinhAnhs']);

        if (! $user || $user->role !== 'admin') {
            $query->whereHas('nhaTro.chuTro', function ($ownerQuery) {
                $ownerQuery->where('status', 'active');
            });
        }

        // Chủ trọ chỉ xem phòng thuộc cơ sở của mình.
        if ($user && $user->role === 'landlord') {
            $query->whereHas('nhaTro', function ($houseQuery) use ($user) {
                $houseQuery->where('user_id', $user->id);
            });
        }

        $phongTros = $query->latest()->get();

        return view('phong-tro.index', compact('phongTros'));
    }

    public function create(): View
    {
        $nhaTros = $this->availableHouses();

        return view('phong-tro.create', compact('nhaTros'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        abort_unless(
            $user && $user->role === 'landlord',
            403,
            'Bạn không có quyền thêm phòng trọ.'
        );

        $validated = $request->validate([
            'house_id' => ['required', 'integer', 'exists:houses,id'],
            'room_name' => ['required', 'string', 'max:255'],
            'area' => ['nullable', 'numeric', 'min:15'],
            'price' => ['required', 'numeric', 'min:500000'],
            'amenities' => ['nullable', 'string'],
            'status' => ['required', 'in:con_phong'],
            'description' => ['nullable', 'string'],
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'house_id.required' => 'Vui lòng chọn cơ sở nhà trọ.',
            'house_id.exists' => 'Cơ sở nhà trọ được chọn không hợp lệ.',
            'area.min' => 'Diện tích phòng phải từ 15 m² trở lên.',
            'price.min' => 'Giá thuê phải từ 500.000 VNĐ/tháng trở lên.',
        ]);

        $houseQuery = NhaTro::whereKey($validated['house_id']);

        $houseQuery->where('user_id', $user->id);

        abort_unless(
            $houseQuery->exists(),
            403,
            'Bạn không có quyền thêm phòng vào nhà trọ này.'
        );

        $this->validateUniqueRoomImages(
            $request,
            (int) $validated['house_id']
        );

        unset($validated['images']);

        $phongTro = PhongTro::create($validated);

        $this->saveImages($request, $phongTro);

        return redirect()->route('phong-tro.index')
            ->with('success', 'Thêm phòng trọ thành công!');
    }

    public function show(PhongTro $phongTro): View
    {
        $phongTro->load(['nhaTro.chuTro', 'hinhAnhs']);

        if (auth()->user()?->role !== 'admin') {
            abort_unless(
                $phongTro->nhaTro?->chuTro?->status === 'active',
                404
            );
        }

        return view('phong-tro.show', compact('phongTro'));
    }

    public function showManagement(PhongTro $phongTro): View
    {
        $this->authorizeManagement($phongTro);
        $phongTro->load(['nhaTro', 'hinhAnhs']);

        $user = auth()->user();
        $roomsQuery = PhongTro::query()->orderBy('id', 'asc');

        $roomsQuery->whereHas('nhaTro', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        });

        $roomIds = $roomsQuery->pluck('id')->values();
        $viTri = $roomIds->search((int) $phongTro->id);
        $maPhongHienThi = $viTri !== false ? $viTri + 1 : null;

        return view('phong-tro.show-management', compact(
            'phongTro',
            'maPhongHienThi'
        ));
    }

    public function edit(PhongTro $phongTro): View
    {
        $this->authorizeManagement($phongTro);
        $phongTro->load('hinhAnhs');
        $nhaTros = $this->availableHouses();

        $hasActiveRental = $phongTro->rentals()
            ->where('status', 'active')
            ->exists();

        $hasUnpaidConfirmedContact = $phongTro->yeuCauLienHes()
            ->where('status', 'da_hoan_tat')
            ->whereNotNull('confirmed_at')
            ->where('deposit_status', 'unpaid')
            ->exists();

        $roomDetailsLocked = $hasActiveRental || $hasUnpaidConfirmedContact;

        return view('phong-tro.edit', compact(
            'phongTro',
            'nhaTros',
            'roomDetailsLocked'
        ));
    }

    public function update(Request $request, PhongTro $phongTro): RedirectResponse
    {
        $this->authorizeManagement($phongTro);

        $validated = $request->validate([
            'house_id' => ['required', 'integer', 'exists:houses,id'],
            'room_name' => ['required', 'string', 'max:255'],
            'area' => ['nullable', 'numeric', 'min:15'],
            'price' => ['required', 'numeric', 'min:500000'],
            'amenities' => ['nullable', 'string'],
            'status' => ['required', 'in:con_phong,da_thue,ngung_kinh_doanh'],
            'description' => ['nullable', 'string'],
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_images' => ['nullable', 'array'],
            'remove_images.*' => ['integer'],
            'primary_image_id' => ['nullable', 'integer'],
        ], [
            'house_id.required' => 'Vui lòng chọn cơ sở nhà trọ.',
            'house_id.exists' => 'Cơ sở nhà trọ được chọn không hợp lệ.',
            'area.min' => 'Diện tích phòng phải từ 15 m² trở lên.',
            'price.min' => 'Giá thuê phải từ 500.000 VNĐ/tháng trở lên.',
        ]);

        // Chỉ cho phép người quản lý chọn hai trạng thái thông thường.
        // Đã thuê là trạng thái được hệ thống quản lý.
        if (
            $phongTro->status === 'da_thue'
            ? $validated['status'] !== $phongTro->status
            : ! in_array($validated['status'], ['con_phong', 'ngung_kinh_doanh'], true)
        ) {
            return back()->with('error',
                'Không thể tự thay đổi trạng thái Đã thuê. Trạng thái này được hệ thống quản lý.'
            )->withInput();
        }

        $user = auth()->user();
        $houseQuery = NhaTro::whereKey($validated['house_id']);

        $houseQuery->where('user_id', $user->id);

        abort_unless(
            $houseQuery->exists(),
            403,
            'Bạn không có quyền chuyển phòng sang nhà trọ này.'
        );

        // Không chuyển phòng sang cơ sở khác nếu đã có lịch sử liên quan.
        if (
            (int) $validated['house_id'] !== (int) $phongTro->house_id
            && (
                $phongTro->rentals()->exists()
                || $phongTro->yeuCauLienHes()->exists()
            )
        ) {
            return back()->with('error',
                'Không thể chuyển phòng sang cơ sở khác vì phòng đã có lịch sử thuê hoặc yêu cầu liên hệ.'
            )->withInput();
        }

        // Bảo vệ phòng đang có hợp đồng thuê hoặc hợp đồng chờ thanh toán cọc.
        $hasActiveRental = $phongTro->rentals()
            ->where('status', 'active')
            ->exists();

        $hasUnpaidConfirmedContact = $phongTro->yeuCauLienHes()
            ->where('status', 'da_hoan_tat')
            ->whereNotNull('confirmed_at')
            ->where('deposit_status', 'unpaid')
            ->exists();

        // Khóa diện tích, giá thuê và tiện ích khi phòng đang thuê hoặc chờ thanh toán cọc.
        $roomDetailsLocked = $hasActiveRental || $hasUnpaidConfirmedContact;

        if ($roomDetailsLocked) {
            $currentArea = $phongTro->area === null
                ? null
                : (float) $phongTro->area;

            $newArea = ($validated['area'] ?? null) === null
                ? null
                : (float) $validated['area'];

            $currentPrice = (float) $phongTro->price;
            $newPrice = (float) $validated['price'];

            $currentAmenities = trim((string) ($phongTro->amenities ?? ''));
            $newAmenities = trim((string) ($validated['amenities'] ?? ''));

            if (
                $currentArea !== $newArea
                || $currentPrice !== $newPrice
                || $currentAmenities !== $newAmenities
            ) {
                return back()->with('error',
                    'Không thể thay đổi diện tích, giá thuê hoặc tiện ích khi phòng đang có người thuê hoặc đã xác nhận thuê nhưng chưa thanh toán tiền cọc.'
                )->withInput();
            }
        }

        if (
            $validated['status'] !== 'da_thue'
            && ($hasActiveRental || $hasUnpaidConfirmedContact)
        ) {
            return back()->with('error',
                'Không thể thay đổi trạng thái phòng vì đang có hợp đồng thuê hoặc hợp đồng đã xác nhận nhưng chưa thanh toán tiền cọc.'
            )->withInput();
        }

        $removeImageIds = $phongTro->hinhAnhs()
            ->whereIn('id', $request->input('remove_images', []))
            ->pluck('id');

        $remainingImageCount = $phongTro->hinhAnhs()->count()
            - $removeImageIds->count();

        $newImageCount = count($request->file('images', []));

        if ($remainingImageCount + $newImageCount > 5) {
            throw ValidationException::withMessages([
                'images' => 'Mỗi phòng trọ chỉ được có tối đa 5 ảnh. Vui lòng xóa bớt ảnh cũ hoặc chọn ít ảnh hơn.',
            ]);
        }

        $this->validateUniqueRoomImages(
            $request,
            (int) $validated['house_id'],
            (int) $phongTro->id
        );

        // Kiểm tra ảnh trùng với ảnh cũ và giữa các ảnh mới.
        $existingImages = $phongTro->hinhAnhs()
            ->whereNotIn('id', $removeImageIds)
            ->get();

        $existingHashes = [];

        foreach ($existingImages as $existingImage) {
            $storedPath = Storage::disk('public')->path($existingImage->image_path);

            if (is_file($storedPath)) {
                $existingHashes[] = hash_file('sha256', $storedPath);
            }
        }

        $newHashes = [];

        foreach ($request->file('images', []) as $image) {
            $hash = hash_file('sha256', $image->getRealPath());

            if (in_array($hash, $existingHashes, true) || in_array($hash, $newHashes, true)) {
                throw ValidationException::withMessages([
                    'images' => 'Hình ảnh đã được chọn. Vui lòng chọn ảnh khác.',
                ]);
            }

            $newHashes[] = $hash;
        }

        // Khi chuyển cơ sở, kiểm tra các ảnh cũ được giữ lại tại cơ sở đích.
        if ((int) $validated['house_id'] !== (int) $phongTro->house_id) {
            $destinationImages = HinhAnhPhongTro::query()
                ->whereHas('phongTro', function ($query) use ($validated) {
                    $query->where('house_id', $validated['house_id']);
                })
                ->get();

            $destinationHashes = [];

            foreach ($destinationImages as $destinationImage) {
                $path = Storage::disk('public')->path($destinationImage->image_path);

                if (is_file($path)) {
                    $destinationHashes[] = hash_file('sha256', $path);
                }
            }

            foreach ($existingImages as $existingImage) {
                $path = Storage::disk('public')->path($existingImage->image_path);

                if (
                    is_file($path)
                    && in_array(hash_file('sha256', $path), $destinationHashes, true)
                ) {
                    throw ValidationException::withMessages([
                        'images' => 'Ảnh đang giữ lại đã được sử dụng trong một phòng thuộc cơ sở đích. Vui lòng xóa hoặc thay ảnh trước khi chuyển cơ sở.',
                    ]);
                }
            }
        }

        unset($validated['images'], $validated['remove_images'], $validated['primary_image_id']);

        $phongTro->update($validated);

        if (! empty($request->input('remove_images'))) {
            $imagesToRemove = $phongTro->hinhAnhs()
                ->whereIn('id', $request->input('remove_images'))
                ->get();

            foreach ($imagesToRemove as $image) {
                Storage::disk('public')->delete($image->image_path);
                $image->delete();
            }
        }

        if ($request->filled('primary_image_id')) {
            $primaryImage = $phongTro->hinhAnhs()
                ->whereKey($request->input('primary_image_id'))
                ->first();

            abort_unless($primaryImage, 422, 'Ảnh đại diện không hợp lệ.');

            $phongTro->hinhAnhs()->update(['is_primary' => false]);
            $primaryImage->update(['is_primary' => true]);
        }

        $this->saveImages($request, $phongTro);

        if (! $phongTro->hinhAnhs()->where('is_primary', true)->exists()) {
            $firstImage = $phongTro->hinhAnhs()->orderBy('sort_order')->first();

            if ($firstImage) {
                $firstImage->update(['is_primary' => true]);
            }
        }

        return redirect()->route('phong-tro.index')
            ->with('success', 'Cập nhật phòng trọ thành công!');
    }

    public function destroy(PhongTro $phongTro): RedirectResponse
    {
        $this->authorizeManagement($phongTro);

        if ($phongTro->yeuCauLienHes()->exists()) {
            return redirect()->route('phong-tro.index')
                ->with('error', 'Không thể xóa phòng trọ vì đã có yêu cầu liên hệ liên quan.');
        }

        if ($phongTro->rentals()->exists()) {
            return redirect()->route('phong-tro.index')
                ->with('error', 'Không thể xóa phòng trọ vì đã có lịch sử thuê. Bạn nên chuyển phòng sang trạng thái ngừng kinh doanh nếu không tiếp tục sử dụng.');
        }

        $phongTro->load('hinhAnhs');

        foreach ($phongTro->hinhAnhs as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $phongTro->delete();

        return redirect()->route('phong-tro.index')
            ->with('success', 'Xóa phòng trọ thành công!');
    }
}
