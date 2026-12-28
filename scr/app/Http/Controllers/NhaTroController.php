<?php

namespace App\Http\Controllers;

use App\Models\NhaTro;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class NhaTroController extends Controller
{
    private function authorizeView(NhaTro $nhaTro): void
    {
        $user = auth()->user();

        abort_unless(
            $user && (
                $user->role === 'admin'
                || (
                    $user->role === 'landlord'
                    && (int) $nhaTro->user_id === (int) $user->id
                )
            ),
            403,
            'Bạn không có quyền xem nhà trọ này.'
        );
    }

    private function authorizeManagement(NhaTro $nhaTro): void
    {
        $user = auth()->user();

        abort_unless(
            $user
                && $user->role === 'landlord'
                && (int) $nhaTro->user_id === (int) $user->id,
            403,
            'Bạn không có quyền quản lý nhà trọ này.'
        );
    }

    private function validateImageSelection(
        array $newImages,
        ?NhaTro $nhaTro = null,
        array $removeImageIds = []
    ): void {
        $existingImages = $nhaTro
            ? $nhaTro->hinhAnhs()
                ->when($removeImageIds, fn ($query) => $query->whereNotIn('id', $removeImageIds))
                ->get()
            : collect();

        if ($existingImages->count() + count($newImages) > 5) {
            throw ValidationException::withMessages([
                'images' => 'Mỗi nhà trọ chỉ được lưu tối đa 5 hình ảnh.',
            ]);
        }

        $existingHashes = [];

        foreach ($existingImages as $existingImage) {
            $storedPath = Storage::disk('public')->path($existingImage->image_path);

            if (is_file($storedPath)) {
                $existingHashes[] = hash_file('sha256', $storedPath);
            }
        }

        $newHashes = [];

        foreach ($newImages as $image) {
            $hash = hash_file('sha256', $image->getRealPath());

            if (in_array($hash, $existingHashes, true) || in_array($hash, $newHashes, true)) {
                throw ValidationException::withMessages([
                    'images' => 'Hình ảnh đã được chọn. Vui lòng chọn ảnh khác.',
                ]);
            }

            $newHashes[] = $hash;
        }
    }

    private function saveImages(Request $request, NhaTro $nhaTro): void
    {
        $images = $request->file('images', []);

        foreach ($images as $image) {
            $path = $image->store("houses/{$nhaTro->id}", 'public');

            $nhaTro->hinhAnhs()->create([
                'image_path' => $path,
                'is_primary' => !$nhaTro->hinhAnhs()->exists(),
                'sort_order' => $nhaTro->hinhAnhs()->count(),
            ]);
        }
    }

    public function index(): View
    {
        $user = auth()->user();

        abort_unless(
            $user && in_array($user->role, ['admin', 'landlord'], true),
            403,
            'Bạn không có quyền xem danh sách nhà trọ.'
        );

        $query = NhaTro::with(['chuTro', 'phongTros', 'hinhAnhs'])
            ->withCount([
                'phongTros',
                'phongTros as phong_da_thue_count' => function ($query) {
                    $query->where('status', 'da_thue');
                },
                'phongTros as phong_con_trong_count' => function ($query) {
                    $query->where('status', 'con_phong');
                },
                'phongTros as phong_ngung_kinh_doanh_count' => function ($query) {
                    $query->where('status', 'ngung_kinh_doanh');
                },
            ]);

        if ($user->role === 'landlord') {
            $query->where('user_id', $user->id);
        }

        $nhaTros = $query->latest()->get();

        return view('nha-tro.index', compact('nhaTros'));
    }

    public function create(): View
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'landlord',
            403,
            'Bạn không có quyền thêm nhà trọ.'
        );

        return view('nha-tro.create');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(
            $request->user() && $request->user()->role === 'landlord',
            403,
            'Bạn không có quyền thêm nhà trọ.'
        );

        $soNhaTroHienTai = NhaTro::where('user_id', $request->user()->id)->count();

        if ($soNhaTroHienTai >= 2) {
            return back()
                ->withInput()
                ->withErrors([
                    'house_limit' => 'Bạn đã đạt giới hạn tối đa 2 nhà trọ. Vui lòng xóa một nhà trọ hiện có nếu muốn thêm nhà mới.',
                ]);
        }

        foreach (['electricity_price', 'water_price', 'service_fee'] as $field) {
            if ($request->filled($field)) {
                $request->merge([
                    $field => preg_replace('/\D/', '', (string) $request->input($field)),
                ]);
            }
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'electricity_price' => 'required|integer|min:0',
            'water_price' => 'required|integer|min:0',
            'service_fee' => 'required|integer|min:0',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'electricity_price.required' => 'Vui lòng nhập giá điện.',
            'water_price.required' => 'Vui lòng nhập giá nước.',
            'service_fee.required' => 'Vui lòng nhập phí dịch vụ.',
        ]);

        $this->validateImageSelection($request->file('images', []));

        $nhaTro = NhaTro::create([
            'name' => $validated['name'],
            'address' => $validated['address'],
            'phone' => $validated['phone'] ?? null,
            'description' => $validated['description'] ?? null,
            'electricity_price' => $validated['electricity_price'] ?? null,
            'water_price' => $validated['water_price'] ?? null,
            'service_fee' => $validated['service_fee'] ?? null,
            'user_id' => $request->user()->id,
        ]);

        $this->saveImages($request, $nhaTro);

        return redirect()
            ->route('nha-tro.index')
            ->with('success', 'Thêm nhà trọ thành công!');
    }

    public function show(NhaTro $nhaTro): View
    {
        $this->authorizeView($nhaTro);

        $nhaTro->load(['phongTros', 'hinhAnhs']);

        return view('nha-tro.show', compact('nhaTro'));
    }

    public function edit(NhaTro $nhaTro): View
    {
        $this->authorizeManagement($nhaTro);

        $nhaTro->load('hinhAnhs');

        return view('nha-tro.edit', compact('nhaTro'));
    }

    public function update(Request $request, NhaTro $nhaTro): RedirectResponse
    {
        $this->authorizeManagement($nhaTro);

        foreach (['electricity_price', 'water_price', 'service_fee'] as $field) {
            if ($request->filled($field)) {
                $request->merge([
                    $field => preg_replace('/\D/', '', (string) $request->input($field)),
                ]);
            }
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'electricity_price' => 'required|integer|min:0',
            'water_price' => 'required|integer|min:0',
            'service_fee' => 'required|integer|min:0',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            'remove_images' => 'nullable|array',
            'remove_images.*' => 'integer',
            'primary_image_id' => 'nullable|integer',
        ], [
            'electricity_price.required' => 'Vui lòng nhập giá điện.',
            'water_price.required' => 'Vui lòng nhập giá nước.',
            'service_fee.required' => 'Vui lòng nhập phí dịch vụ.',
        ]);

        $this->validateImageSelection(
            $request->file('images', []),
            $nhaTro,
            $validated['remove_images'] ?? []
        );

        $nhaTro->update([
            'name' => $validated['name'],
            'address' => $validated['address'],
            'phone' => $validated['phone'] ?? null,
            'description' => $validated['description'] ?? null,
            'electricity_price' => $validated['electricity_price'] ?? null,
            'water_price' => $validated['water_price'] ?? null,
            'service_fee' => $validated['service_fee'] ?? null,
        ]);

        $removedImageIds = array_map(
            'intval',
            $validated['remove_images'] ?? []
        );

        if (!empty($removedImageIds)) {
            $imagesToRemove = $nhaTro->hinhAnhs()
                ->whereIn('id', $removedImageIds)
                ->get();

            foreach ($imagesToRemove as $image) {
                Storage::disk('public')->delete($image->image_path);
                $image->delete();
            }
        }

        $primaryImageId = $validated['primary_image_id'] ?? null;

        if (
            !empty($primaryImageId) &&
            !in_array((int) $primaryImageId, $removedImageIds, true)
        ) {
            $primaryImage = $nhaTro->hinhAnhs()
                ->whereKey($primaryImageId)
                ->first();

            abort_unless(
                $primaryImage,
                422,
                'Ảnh đại diện không hợp lệ.'
            );

            $nhaTro->hinhAnhs()->update(['is_primary' => false]);
            $primaryImage->update(['is_primary' => true]);
        }

        $this->saveImages($request, $nhaTro);

        if (!$nhaTro->hinhAnhs()->where('is_primary', true)->exists()) {
            $firstImage = $nhaTro->hinhAnhs()->orderBy('sort_order')->first();

            if ($firstImage) {
                $firstImage->update(['is_primary' => true]);
            }
        }

        return redirect()
            ->route('nha-tro.index')
            ->with('success', 'Cập nhật nhà trọ thành công!');
    }

    public function destroy(NhaTro $nhaTro): RedirectResponse
    {
        $this->authorizeManagement($nhaTro);

        if ($nhaTro->phongTros()->exists()) {
            return redirect()
                ->route('nha-tro.index')
                ->with('error', 'Không thể xóa nhà trọ vì vẫn còn phòng thuộc nhà trọ này. Vui lòng xử lý các phòng trước khi xóa nhà trọ.');
        }

        $nhaTro->load('hinhAnhs');

        foreach ($nhaTro->hinhAnhs as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $nhaTro->delete();

        return redirect()
            ->route('nha-tro.index')
            ->with('success', 'Xóa nhà trọ thành công!');
    }
}
