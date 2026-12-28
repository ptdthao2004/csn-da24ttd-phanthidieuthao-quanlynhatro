<?php

use App\Models\NhaTro;
use App\Models\PhongTro;
use App\Models\User;
use App\Models\YeuCauLienHe;

function createContactTestRoom(User $owner, string $name = 'P101', string $status = 'con_phong'): PhongTro
{
    $house = NhaTro::create([
        'user_id' => $owner->id,
        'name' => 'Nhà trọ kiểm thử',
        'address' => 'Đường Nguyễn Đáng, Trà Vinh',
    ]);

    return PhongTro::create([
        'house_id' => $house->id,
        'room_name' => $name,
        'area' => 18,
        'price' => 1500000,
        'amenities' => 'Wifi',
        'status' => $status,
        'description' => 'Phòng kiểm thử',
    ]);
}

function createContactTestRequest(PhongTro $room): YeuCauLienHe
{
    return YeuCauLienHe::create([
        'room_id' => $room->id,
        'message' => 'Tôi muốn tìm hiểu phòng trọ.',
        'status' => 'cho_xu_ly',
        'contact_name' => 'Nguyễn Văn A',
        'contact_email' => 'a@example.com',
        'contact_phone' => null,
        'request_type' => 'lien_he',
    ]);
}

test('guest can submit a contact request for a room', function () {
    $owner = User::factory()->create(['role' => 'landlord']);
    $room = createContactTestRoom($owner);

    $this->post(route('phong-tro.yeu-cau.store', $room), [
        'request_type' => 'lien_he',
        'contact_name' => 'Nguyễn Văn A',
        'contact_email' => 'a@example.com',
        'message' => 'Tôi muốn tìm hiểu phòng trọ.',
    ])->assertRedirect(route('phong-tro.show', $room));

    $this->assertDatabaseHas('contacts', [
        'room_id' => $room->id,
        'contact_name' => 'Nguyễn Văn A',
        'status' => 'cho_xu_ly',
    ]);
});

test('guest can submit a booking request for an available room', function () {
    $owner = User::factory()->create(['role' => 'landlord']);
    $room = createContactTestRoom($owner);

    $this->post(route('phong-tro.yeu-cau.store', $room), [
        'request_type' => 'dat_phong',
        'contact_name' => 'Nguyễn Văn A',
        'contact_email' => 'a@example.com',
        'message' => 'Tôi muốn đặt phòng.',
    ])->assertRedirect(route('phong-tro.show', $room));

    $this->assertDatabaseHas('contacts', [
        'room_id' => $room->id,
        'request_type' => 'dat_phong',
        'status' => 'cho_xu_ly',
        'contact_name' => 'Nguyễn Văn A',
    ]);
});

test('student can submit a booking request for an available room', function () {
    $student = User::factory()->create(['role' => 'student']);
    $owner = User::factory()->create(['role' => 'landlord']);
    $room = createContactTestRoom($owner);

    $this->actingAs($student)
        ->post(route('phong-tro.yeu-cau.store', $room), [
            'request_type' => 'dat_phong',
            'contact_name' => 'Sinh viên kiểm thử',
            'contact_email' => 'student-booking@example.com',
            'message' => 'Tôi muốn đặt phòng.',
        ])
        ->assertRedirect(route('phong-tro.show', $room));

    $this->assertDatabaseHas('contacts', [
        'room_id' => $room->id,
        'request_type' => 'dat_phong',
        'status' => 'cho_xu_ly',
        'contact_name' => 'Sinh viên kiểm thử',
    ]);
});

test('admin cannot post directly to the public contact request endpoint', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $owner = User::factory()->create(['role' => 'landlord']);
    $room = createContactTestRoom($owner);

    $this->actingAs($admin)
        ->post(route('phong-tro.yeu-cau.store', $room), [
            'request_type' => 'lien_he',
            'contact_name' => 'Người gửi kiểm thử',
            'contact_email' => 'admin-request@example.com',
            'message' => 'Yêu cầu kiểm thử.',
        ])
        ->assertForbidden();

    $this->assertDatabaseMissing('contacts', [
        'room_id' => $room->id,
        'contact_email' => 'admin-request@example.com',
    ]);
});

test('student can submit a contact request for a room', function () {
    $student = User::factory()->create(['role' => 'student']);
    $owner = User::factory()->create(['role' => 'landlord']);
    $room = createContactTestRoom($owner);

    $this->actingAs($student)
        ->post(route('phong-tro.yeu-cau.store', $room), [
            'request_type' => 'lien_he',
            'contact_name' => 'Sinh viên kiểm thử',
            'contact_email' => 'student@example.com',
            'message' => 'Tôi muốn tìm hiểu phòng trọ.',
        ])
        ->assertRedirect(route('phong-tro.show', $room));

    $this->assertDatabaseHas('contacts', [
        'room_id' => $room->id,
        'contact_name' => 'Sinh viên kiểm thử',
        'status' => 'cho_xu_ly',
    ]);
});

test('guest cannot submit a booking request for an occupied room', function () {
    $owner = User::factory()->create(['role' => 'landlord']);
    $room = createContactTestRoom($owner, 'P102', 'da_thue');

    $this->post(route('phong-tro.yeu-cau.store', $room), [
        'request_type' => 'dat_phong',
        'contact_name' => 'Nguyễn Văn A',
        'contact_email' => 'a@example.com',
        'message' => 'Tôi muốn đặt phòng.',
    ])->assertSessionHasErrors('request_type');

    $this->assertDatabaseMissing('contacts', [
        'room_id' => $room->id,
        'request_type' => 'dat_phong',
    ]);
});

test('landlord only sees contact requests belonging to their rooms', function () {
    $landlordA = User::factory()->create(['role' => 'landlord']);
    $landlordB = User::factory()->create(['role' => 'landlord']);

    $roomA = createContactTestRoom($landlordA, 'P101');
    $roomB = createContactTestRoom($landlordB, 'P201');

    $requestA = createContactTestRequest($roomA);
    $requestB = createContactTestRequest($roomB);

    $this->actingAs($landlordA)
        ->get(route('yeu-cau-lien-he.index'))
        ->assertOk()
        ->assertViewHas('yeuCaus', function ($requests) use ($requestA, $requestB) {
            return $requests->contains('id', $requestA->id)
                && ! $requests->contains('id', $requestB->id);
        });
});

test('landlord cannot update another landlords contact request', function () {
    $landlordA = User::factory()->create(['role' => 'landlord']);
    $landlordB = User::factory()->create(['role' => 'landlord']);

    $roomB = createContactTestRoom($landlordB);
    $requestB = createContactTestRequest($roomB);

    $this->actingAs($landlordA)
        ->put(route('yeu-cau-lien-he.update', $requestB), [
            'status' => 'da_huy',
        ])
        ->assertForbidden();

    expect($requestB->fresh()->status)->toBe('cho_xu_ly');
});

test('landlord can cancel their own contact request', function () {
    $landlord = User::factory()->create(['role' => 'landlord']);
    $room = createContactTestRoom($landlord);
    $contact = createContactTestRequest($room);

    $this->actingAs($landlord)
        ->put(route('yeu-cau-lien-he.update', $contact), [
            'status' => 'da_huy',
        ])
        ->assertRedirect(route('yeu-cau-lien-he.index'));

    expect($contact->fresh()->status)->toBe('da_huy');
});

test('admin cannot view or process contact requests', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $landlord = User::factory()->create(['role' => 'landlord']);

    $room = createContactTestRoom($landlord);
    $contact = createContactTestRequest($room);

    $this->actingAs($admin)
        ->get(route('yeu-cau-lien-he.index'))
        ->assertForbidden();

    $this->put(route('yeu-cau-lien-he.update', $contact), [
        'status' => 'da_huy',
    ])->assertForbidden();

    $this->post(route('yeu-cau-lien-he.confirm-rental', $contact))
        ->assertForbidden();

    $this->post(route('yeu-cau-lien-he.mark-deposit-paid', $contact))
        ->assertForbidden();

    expect($contact->fresh()->status)->toBe('cho_xu_ly');
});

test('locked landlord cannot view or process contact requests with an existing session', function () {
    $landlord = User::factory()->create(['role' => 'landlord']);
    $room = createContactTestRoom($landlord);
    $contact = createContactTestRequest($room);

    $this->actingAs($landlord);
    $landlord->status = 'locked';
    $landlord->save();

    $this->get(route('yeu-cau-lien-he.index'))
        ->assertRedirect(route('login'));

    $this->actingAs($landlord)
        ->put(route('yeu-cau-lien-he.update', $contact), [
            'status' => 'da_huy',
        ])
        ->assertRedirect(route('login'));

    $this->actingAs($landlord)
        ->post(route('yeu-cau-lien-he.confirm-rental', $contact))
        ->assertRedirect(route('login'));

    $this->actingAs($landlord)
        ->post(route('yeu-cau-lien-he.mark-deposit-paid', $contact))
        ->assertRedirect(route('login'));

    expect($contact->fresh()->status)->toBe('cho_xu_ly');
});
