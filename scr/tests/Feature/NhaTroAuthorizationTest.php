
<?php

use App\Models\NhaTro;
use App\Models\User;

function createTestHouse(User $owner, string $name = 'Nhà trọ kiểm thử'): NhaTro
{
    return NhaTro::create([
        'user_id' => $owner->id,
        'name' => $name,
        'address' => 'Đường Nguyễn Đáng, Trà Vinh',
        'phone' => '0901234567',
        'description' => 'Nhà trọ phục vụ sinh viên TVU',
    ]);
}

test('landlord only sees their own houses', function () {
    $landlordA = User::factory()->create(['role' => 'landlord']);
    $landlordB = User::factory()->create(['role' => 'landlord']);

    createTestHouse($landlordA, 'Nhà trọ của A');
    createTestHouse($landlordB, 'Nhà trọ của B');

    $response = $this->actingAs($landlordA)->get(route('nha-tro.index'));

    $response->assertOk();
    $response->assertSee('Nhà trọ của A');
    $response->assertDontSee('Nhà trọ của B');
});

test('landlord cannot view another landlords house', function () {
    $landlordA = User::factory()->create(['role' => 'landlord']);
    $landlordB = User::factory()->create(['role' => 'landlord']);

    $houseB = createTestHouse($landlordB);

    $this->actingAs($landlordA)
        ->get(route('nha-tro.show', $houseB))
        ->assertForbidden();
});

test('landlord cannot edit another landlords house', function () {
    $landlordA = User::factory()->create(['role' => 'landlord']);
    $landlordB = User::factory()->create(['role' => 'landlord']);

    $houseB = createTestHouse($landlordB);

    $this->actingAs($landlordA)
        ->get(route('nha-tro.edit', $houseB))
        ->assertForbidden();
});

test('landlord cannot update another landlords house', function () {
    $landlordA = User::factory()->create(['role' => 'landlord']);
    $landlordB = User::factory()->create(['role' => 'landlord']);

    $houseB = createTestHouse($landlordB);

    $this->actingAs($landlordA)
        ->put(route('nha-tro.update', $houseB), [
            'name' => 'Tên đã bị thay đổi',
            'address' => 'Địa chỉ khác',
        ])
        ->assertForbidden();

    expect($houseB->fresh()->name)->toBe('Nhà trọ kiểm thử');
});

test('landlord cannot delete another landlords house', function () {
    $landlordA = User::factory()->create(['role' => 'landlord']);
    $landlordB = User::factory()->create(['role' => 'landlord']);

    $houseB = createTestHouse($landlordB);

    $this->actingAs($landlordA)
        ->delete(route('nha-tro.destroy', $houseB))
        ->assertForbidden();

    expect($houseB->fresh())->not->toBeNull();
});

test('admin can see houses belonging to different landlords', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $landlordA = User::factory()->create(['role' => 'landlord']);
    $landlordB = User::factory()->create(['role' => 'landlord']);
    $landlordB->update(['status' => 'inactive']);

    createTestHouse($landlordA, 'Nhà trọ A');
    createTestHouse($landlordB, 'Nhà trọ B');

    $this->actingAs($admin)
        ->get(route('nha-tro.index'))
        ->assertOk()
        ->assertSee('Nhà trọ A')
        ->assertSee('Nhà trọ B')
        ->assertDontSee(route('nha-tro.create'))
        ->assertDontSee(route('nha-tro.edit', NhaTro::where('name', 'Nhà trọ A')->first()))
        ->assertDontSee('data-delete-url=');
});

test('admin can view another landlords house', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $landlord = User::factory()->create(['role' => 'landlord']);

    $house = createTestHouse($landlord);

    $this->actingAs($admin)
        ->get(route('nha-tro.show', $house))
        ->assertOk()
        ->assertDontSee(route('nha-tro.edit', $house))
        ->assertDontSee(route('phong-tro.create'));
});

test('admin cannot create, edit, update or delete houses', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $landlord = User::factory()->create(['role' => 'landlord']);
    $house = createTestHouse($landlord);

    $this->actingAs($admin)
        ->get(route('nha-tro.create'))
        ->assertForbidden();

    $this->post(route('nha-tro.store'), [
        'name' => 'Nhà trọ admin tạo',
    ])->assertForbidden();

    $this->get(route('nha-tro.edit', $house))
        ->assertForbidden();

    $this->put(route('nha-tro.update', $house), [
        'name' => 'Tên bị sửa bởi admin',
    ])->assertForbidden();

    $this->delete(route('nha-tro.destroy', $house))
        ->assertForbidden();

    expect($house->fresh()->name)->toBe('Nhà trọ kiểm thử');
});

test('new house is assigned to the authenticated landlord', function () {
    $landlordA = User::factory()->create(['role' => 'landlord']);
    $landlordB = User::factory()->create(['role' => 'landlord']);

    $this->actingAs($landlordA)
        ->post(route('nha-tro.store'), [
            'name' => 'Nhà trọ mới',
            'address' => 'Đường Nguyễn Đáng, Trà Vinh',
            'electricity_price' => 3500,
            'water_price' => 15000,
            'service_fee' => 50000,
            'user_id' => $landlordB->id,
        ])
        ->assertRedirect(route('nha-tro.index'));

    $house = NhaTro::where('name', 'Nhà trọ mới')->first();

    expect($house)->not->toBeNull();
    expect($house->user_id)->toBe($landlordA->id);
});

test('locked landlord cannot write house data with an existing session', function () {
    $landlord = User::factory()->create(['role' => 'landlord']);
    $house = createTestHouse($landlord);

    $this->actingAs($landlord);
    $landlord->status = 'locked';
    $landlord->save();

    $this->post(route('nha-tro.store'), [
        'name' => 'Nhà trọ bị tạo trái phép',
        'address' => 'Địa chỉ kiểm thử',
        'electricity_price' => 3500,
        'water_price' => 15000,
        'service_fee' => 50000,
    ])->assertRedirect(route('login'));

    $this->actingAs($landlord)
        ->put(route('nha-tro.update', $house), [
            'name' => 'Tên bị sửa trái phép',
            'address' => 'Địa chỉ khác',
        ])
        ->assertRedirect(route('login'));

    $this->actingAs($landlord)
        ->delete(route('nha-tro.destroy', $house))
        ->assertRedirect(route('login'));

    $this->assertDatabaseMissing('houses', [
        'name' => 'Nhà trọ bị tạo trái phép',
    ]);
    expect($house->fresh()->name)->toBe('Nhà trọ kiểm thử');
});
