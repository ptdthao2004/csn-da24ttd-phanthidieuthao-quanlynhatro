<?php

use App\Models\NhaTro;
use App\Models\PhongTro;
use App\Models\Rental;
use App\Models\SinhVien;
use App\Models\User;
use App\Models\YeuCauLienHe;

function createDashboardHouse(User $owner, string $name): NhaTro
{
    return NhaTro::create([
        'user_id' => $owner->id,
        'name' => $name,
        'address' => 'Đường Nguyễn Đáng, Trà Vinh',
    ]);
}

function createDashboardRoom(NhaTro $house, string $name): PhongTro
{
    return PhongTro::create([
        'house_id' => $house->id,
        'room_name' => $name,
        'area' => 18,
        'price' => 1500000,
        'status' => 'con_phong',
    ]);
}

function createDashboardContact(
    PhongTro $room,
    string $name,
    string $message,
    ?string $phone = null
): YeuCauLienHe {
    return YeuCauLienHe::create([
        'room_id' => $room->id,
        'message' => $message,
        'status' => 'cho_xu_ly',
        'contact_name' => $name,
        'contact_email' => null,
        'contact_phone' => $phone,
        'request_type' => 'lien_he',
    ]);
}

function setDashboardCreatedAt(NhaTro|YeuCauLienHe $model, int $seconds): void
{
    $createdAt = now()->addSeconds($seconds);

    $model->forceFill([
        'created_at' => $createdAt,
        'updated_at' => $createdAt,
    ])->save();
}

test('admin sees aggregate counts and two latest houses without contact details', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $landlordA = User::factory()->create(['role' => 'landlord']);
    $landlordB = User::factory()->create(['role' => 'landlord']);

    $oldHouse = createDashboardHouse($landlordA, 'Nhà trọ cũ nhất');
    $secondHouse = createDashboardHouse($landlordA, 'Nhà trọ thứ hai');
    $latestHouse = createDashboardHouse($landlordB, 'Nhà trọ mới nhất');
    setDashboardCreatedAt($oldHouse, 1);
    setDashboardCreatedAt($secondHouse, 2);
    setDashboardCreatedAt($latestHouse, 3);

    $room = createDashboardRoom($latestHouse, 'P101');
    $contact = createDashboardContact(
        $room,
        'Thông tin liên hệ bí mật',
        'Nội dung liên hệ bí mật',
        '0900000001'
    );
    createDashboardContact($room, 'Người liên hệ thứ hai', 'Yêu cầu thứ hai');

    $student = SinhVien::create([
        'user_id' => null,
        'full_name' => 'Sinh viên kiểm thử',
        'phone' => null,
        'email' => 'dashboard-student@example.com',
        'school' => null,
    ]);

    Rental::create([
        'contact_id' => $contact->id,
        'student_id' => $student->id,
        'room_id' => $room->id,
        'rent_amount' => 1500000,
        'deposit_amount' => 1500000,
        'move_in_date' => today(),
        'contract_end_date' => today()->addMonths(6),
        'status' => 'active',
    ]);

    $response = $this->actingAs($admin)->get(route('dashboard'));

    $response->assertOk()
        ->assertSee('Nhà trọ mới nhất')
        ->assertSee(route('nha-tro.show', $latestHouse))
        ->assertSee(route('nha-tro.show', $secondHouse))
        ->assertSee($secondHouse->name)
        ->assertSee($latestHouse->name)
        ->assertDontSee($oldHouse->name)
        ->assertSee('Yêu cầu liên hệ mới')
        ->assertDontSee('Thông tin liên hệ bí mật')
        ->assertDontSee('Nội dung liên hệ bí mật')
        ->assertDontSee('0900000001')
        ->assertDontSee(route('yeu-cau-lien-he.index'))
        ->assertViewHas('tongNhaTro', 3)
        ->assertViewHas('tongSinhVien', 1)
        ->assertViewHas('tongYeuCau', 2)
        ->assertViewHas('yeuCauChoXuLy', 2)
        ->assertViewHas('nhaTros', function ($houses) use ($secondHouse, $latestHouse) {
            return $houses->pluck('id')->all() === [$latestHouse->id, $secondHouse->id];
        })
        ->assertViewHas('yeuCauLienHes', fn ($requests) => $requests->isEmpty())
        ->assertViewHas('thongBaoLienHes', fn ($notifications) => $notifications->isEmpty());
});

test('landlord sees two owned houses and five newest owned contact requests', function () {
    $landlord = User::factory()->create(['role' => 'landlord']);
    $otherLandlord = User::factory()->create(['role' => 'landlord']);

    $oldHouse = createDashboardHouse($landlord, 'Nhà của chủ trọ cũ');
    $secondHouse = createDashboardHouse($landlord, 'Nhà của chủ trọ thứ hai');
    $latestHouse = createDashboardHouse($landlord, 'Nhà của chủ trọ mới nhất');
    $otherHouse = createDashboardHouse($otherLandlord, 'Nhà thuộc chủ trọ khác');
    setDashboardCreatedAt($oldHouse, 1);
    setDashboardCreatedAt($secondHouse, 2);
    setDashboardCreatedAt($latestHouse, 3);
    setDashboardCreatedAt($otherHouse, 100);

    $room = createDashboardRoom($latestHouse, 'P101');
    $otherRoom = createDashboardRoom($otherHouse, 'P201');
    $contacts = [];

    for ($index = 0; $index < 6; $index++) {
        $contact = createDashboardContact(
            $room,
            "Yêu cầu của chủ trọ {$index}",
            "Nội dung của chủ trọ {$index}",
            $index === 5 ? '0900000005' : null
        );
        setDashboardCreatedAt($contact, $index + 10);
        $contacts[] = $contact;
    }

    $otherContact = createDashboardContact(
        $otherRoom,
        'Yêu cầu của chủ trọ khác',
        'Nội dung của chủ trọ khác'
    );
    setDashboardCreatedAt($otherContact, 100);

    $response = $this->actingAs($landlord)->get(route('dashboard'));
    $expectedContactIds = array_map(
        fn (YeuCauLienHe $contact) => $contact->id,
        array_reverse(array_slice($contacts, 1))
    );

    $expectedDashboardContactIds = array_map(
        fn (YeuCauLienHe $contact) => $contact->id,
        array_reverse(array_slice($contacts, 4))
    );

    $response->assertOk()
        ->assertSee('Thông báo yêu cầu liên hệ')
        ->assertSee($secondHouse->name)
        ->assertSee($latestHouse->name)
        ->assertDontSee($oldHouse->name)
        ->assertDontSee($otherHouse->name)
        ->assertSee('Yêu cầu của chủ trọ 5')
        ->assertSee('0900000005')
        ->assertDontSee('Yêu cầu của chủ trọ 0')
        ->assertDontSee('Yêu cầu của chủ trọ khác')
        ->assertSee(route('yeu-cau-lien-he.index'))
        ->assertViewHas('tongNhaTro', 3)
        ->assertViewHas('tongYeuCau', 6)
        ->assertViewHas('yeuCauChoXuLy', 6)
        ->assertViewHas('nhaTros', function ($houses) use ($secondHouse, $latestHouse) {
            return $houses->pluck('id')->all() === [$latestHouse->id, $secondHouse->id];
        })
        ->assertViewHas('yeuCauLienHes', function ($requests) use ($expectedDashboardContactIds) {
            return $requests->pluck('id')->all() === $expectedDashboardContactIds;
        })
        ->assertViewHas('thongBaoLienHes', function ($notifications) use ($expectedContactIds) {
            return $notifications->pluck('id')->all() === $expectedContactIds;
        });
});
