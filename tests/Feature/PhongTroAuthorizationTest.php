
<?php

use App\Models\NhaTro;
use App\Models\PhongTro;
use App\Models\User;

function createTestRoomHouse(User $owner, string $name): NhaTro
{
    return NhaTro::create([
        'user_id' => $owner->id,
        'name' => $name,
        'address' => 'Đường Nguyễn Đáng, Trà Vinh',
    ]);
}

function createTestRoom(NhaTro $house, string $roomName = 'P101'): PhongTro
{
    return PhongTro::create([
        'house_id' => $house->id,
        'room_name' => $roomName,
        'area' => 18,
        'price' => 1500000,
        'amenities' => 'Wifi',
        'status' => 'con_phong',
        'description' => 'Phòng kiểm thử',
    ]);
}

test('guests and students can view public room lists and details', function () {
    $landlord = User::factory()->create(['role' => 'landlord']);
    $house = createTestRoomHouse($landlord, 'Nhà trọ công khai');
    $room = createTestRoom($house);

    $this->get(route('phong-tro.index'))
        ->assertOk()
        ->assertSee($room->room_name);

    $this->get(route('phong-tro.show', $room))
        ->assertOk()
        ->assertSee($room->room_name);

    $student = User::factory()->create(['role' => 'student']);

    $this->actingAs($student)
        ->get(route('phong-tro.index'))
        ->assertOk()
        ->assertSee($room->room_name);

    $this->get(route('phong-tro.show', $room))
        ->assertOk()
        ->assertSee($room->room_name);
});

test('landlord only sees rooms belonging to their houses', function () {
    $landlordA = User::factory()->create(['role' => 'landlord']);
    $landlordB = User::factory()->create(['role' => 'landlord']);
    $roomA = createTestRoom(createTestRoomHouse($landlordA, 'Nhà trọ A'), 'P101');
    $roomB = createTestRoom(createTestRoomHouse($landlordB, 'Nhà trọ B'), 'P201');

    $this->actingAs($landlordA)
        ->get(route('phong-tro.index'))
        ->assertOk()
        ->assertSee($roomA->room_name)
        ->assertDontSee($roomB->room_name);
});

test('landlord cannot create a room in another landlords house', function () {
    $landlordA = User::factory()->create(['role' => 'landlord']);
    $landlordB = User::factory()->create(['role' => 'landlord']);

    $houseB = createTestRoomHouse($landlordB, 'Nhà trọ B');

    $this->actingAs($landlordA)
        ->post(route('phong-tro.store'), [
            'house_id' => $houseB->id,
            'room_name' => 'P201',
            'area' => 20,
            'price' => 1800000,
            'status' => 'con_phong',
        ])
        ->assertForbidden();

    expect(PhongTro::where('room_name', 'P201')->exists())->toBeFalse();
});

test('landlord cannot edit another landlords room', function () {
    $landlordA = User::factory()->create(['role' => 'landlord']);
    $landlordB = User::factory()->create(['role' => 'landlord']);

    $houseB = createTestRoomHouse($landlordB, 'Nhà trọ B');
    $roomB = createTestRoom($houseB);

    $this->actingAs($landlordA)
        ->get(route('phong-tro.edit', $roomB))
        ->assertForbidden();
});

test('landlord cannot update another landlords room', function () {
    $landlordA = User::factory()->create(['role' => 'landlord']);
    $landlordB = User::factory()->create(['role' => 'landlord']);

    $houseB = createTestRoomHouse($landlordB, 'Nhà trọ B');
    $roomB = createTestRoom($houseB);

    $this->actingAs($landlordA)
        ->put(route('phong-tro.update', $roomB), [
            'house_id' => $houseB->id,
            'room_name' => 'P999',
            'price' => 2000000,
            'status' => 'con_phong',
        ])
        ->assertForbidden();

    expect($roomB->fresh()->room_name)->toBe('P101');
});

test('landlord cannot delete another landlords room', function () {
    $landlordA = User::factory()->create(['role' => 'landlord']);
    $landlordB = User::factory()->create(['role' => 'landlord']);

    $houseB = createTestRoomHouse($landlordB, 'Nhà trọ B');
    $roomB = createTestRoom($houseB);

    $this->actingAs($landlordA)
        ->delete(route('phong-tro.destroy', $roomB))
        ->assertForbidden();

    expect($roomB->fresh())->not->toBeNull();
});

test('landlord cannot move their room into another landlords house', function () {
    $landlordA = User::factory()->create(['role' => 'landlord']);
    $landlordB = User::factory()->create(['role' => 'landlord']);

    $houseA = createTestRoomHouse($landlordA, 'Nhà trọ A');
    $houseB = createTestRoomHouse($landlordB, 'Nhà trọ B');

    $roomA = createTestRoom($houseA);

    $this->actingAs($landlordA)
        ->put(route('phong-tro.update', $roomA), [
            'house_id' => $houseB->id,
            'room_name' => 'P102',
            'area' => 20,
            'price' => 1800000,
            'status' => 'con_phong',
        ])
        ->assertForbidden();

    expect($roomA->fresh()->house_id)->toBe($houseA->id);
    expect($roomA->fresh()->room_name)->toBe('P101');
});

test('admin can view the room list without management actions', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $landlord = User::factory()->create(['role' => 'landlord']);
    $landlord->update(['status' => 'inactive']);

    $house = createTestRoomHouse($landlord, 'Nhà trọ B');
    $room = createTestRoom($house);

    $this->actingAs($admin)
        ->get(route('phong-tro.index'))
        ->assertOk()
        ->assertSee($room->room_name)
        ->assertDontSee(route('phong-tro.create'))
        ->assertDontSee(route('phong-tro.edit', $room))
        ->assertDontSee(route('phong-tro.destroy', $room));

    $this->get(route('phong-tro.show', $room))
        ->assertOk()
        ->assertSee($room->room_name)
        ->assertDontSee(route('phong-tro.edit', $room));
});

test('admin cannot create, edit, update or delete rooms', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $landlord = User::factory()->create(['role' => 'landlord']);

    $house = createTestRoomHouse($landlord, 'Nhà trọ B');
    $room = createTestRoom($house);

    $this->actingAs($admin)
        ->get(route('phong-tro.create'))
        ->assertForbidden();

    $this->post(route('phong-tro.store'), [
        'house_id' => $house->id,
        'room_name' => 'P202',
    ])->assertForbidden();

    $this->get(route('phong-tro.edit', $room))
        ->assertForbidden();

    $this->put(route('phong-tro.update', $room), [
        'house_id' => $house->id,
        'room_name' => 'P999',
        'price' => 1800000,
        'status' => 'con_phong',
    ])->assertForbidden();

    $this->delete(route('phong-tro.destroy', $room))
        ->assertForbidden();

    $this->assertDatabaseMissing('rooms', [
        'house_id' => $house->id,
        'room_name' => 'P202',
    ]);
    expect($room->fresh()->room_name)->toBe('P101');
});

test('locked landlord cannot write room data with an existing session', function () {
    $landlord = User::factory()->create(['role' => 'landlord']);
    $house = createTestRoomHouse($landlord, 'Nhà trọ bị khóa');
    $room = createTestRoom($house);

    $this->actingAs($landlord);
    $landlord->status = 'locked';
    $landlord->save();

    $this->post(route('phong-tro.store'), [
        'house_id' => $house->id,
        'room_name' => 'P202',
        'area' => 20,
        'price' => 1800000,
        'status' => 'con_phong',
    ])->assertRedirect(route('login'));

    $this->actingAs($landlord)
        ->put(route('phong-tro.update', $room), [
            'house_id' => $house->id,
            'room_name' => 'P999',
            'area' => 20,
            'price' => 1800000,
            'status' => 'con_phong',
        ])
        ->assertRedirect(route('login'));

    $this->actingAs($landlord)
        ->delete(route('phong-tro.destroy', $room))
        ->assertRedirect(route('login'));

    $this->assertDatabaseMissing('rooms', [
        'house_id' => $house->id,
        'room_name' => 'P202',
    ]);
    expect($room->fresh()->room_name)->toBe('P101');
});

test('landlord cannot create a room with the removed maintenance status', function () {
    $landlord = User::factory()->create(['role' => 'landlord']);
    $house = createTestRoomHouse($landlord, 'Nhà trọ kiểm thử');

    $this->actingAs($landlord)
        ->post(route('phong-tro.store'), [
            'house_id' => $house->id,
            'room_name' => 'P301',
            'area' => 18,
            'price' => 1500000,
            'status' => 'bao_tri',
        ])
        ->assertSessionHasErrors('status');

    expect(PhongTro::where('room_name', 'P301')->exists())->toBeFalse();
});

test('landlord cannot update a room to the removed maintenance status', function () {
    $landlord = User::factory()->create(['role' => 'landlord']);
    $house = createTestRoomHouse($landlord, 'Nhà trọ kiểm thử');
    $room = createTestRoom($house);

    $this->actingAs($landlord)
        ->put(route('phong-tro.update', $room), [
            'house_id' => $house->id,
            'room_name' => $room->room_name,
            'area' => $room->area,
            'price' => $room->price,
            'status' => 'bao_tri',
        ])
        ->assertSessionHasErrors('status');

    expect($room->fresh()->status)->toBe('con_phong');
});

test('landlord cannot manually change a rented room back to available', function () {
    $landlord = User::factory()->create(['role' => 'landlord']);
    $house = createTestRoomHouse($landlord, 'Nhà trọ kiểm thử');
    $room = createTestRoom($house);
    $room->update(['status' => 'da_thue']);

    $this->actingAs($landlord)
        ->put(route('phong-tro.update', $room), [
            'house_id' => $house->id,
            'room_name' => $room->room_name,
            'area' => $room->area,
            'price' => $room->price,
            'status' => 'con_phong',
        ])
        ->assertSessionHas('error');

    expect($room->fresh()->status)->toBe('da_thue');
});

test('landlord cannot manually discontinue a rented room', function () {
    $landlord = User::factory()->create(['role' => 'landlord']);
    $house = createTestRoomHouse($landlord, 'Nhà trọ kiểm thử');
    $room = createTestRoom($house);
    $room->update(['status' => 'da_thue']);

    $this->actingAs($landlord)
        ->put(route('phong-tro.update', $room), [
            'house_id' => $house->id,
            'room_name' => $room->room_name,
            'area' => $room->area,
            'price' => $room->price,
            'status' => 'ngung_kinh_doanh',
        ])
        ->assertSessionHas('error');

    expect($room->fresh()->status)->toBe('da_thue');
});
