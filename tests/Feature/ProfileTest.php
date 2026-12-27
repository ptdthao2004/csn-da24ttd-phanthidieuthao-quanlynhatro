<?php

use App\Models\User;

test('profile page is displayed for admin', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)
        ->get('/profile')
        ->assertOk();
});

test('profile information can be updated', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)
        ->patch('/profile', [
            'name' => 'Test User',
            'email' => 'test@example.com',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    expect($admin->fresh()->name)->toBe('Test User')
        ->and($admin->fresh()->email)->toBe('test@example.com')
        ->and($admin->fresh()->email_verified_at)->toBeNull();
});

test('email verification status is unchanged when email address is unchanged', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)
        ->patch('/profile', [
            'name' => 'Test User',
            'email' => $admin->email,
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    expect($admin->fresh()->email_verified_at)->not->toBeNull();
});

test('admin can lock a landlord account', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $landlord = User::factory()->create([
        'role' => 'landlord',
        'status' => 'active',
    ]);

    $this->actingAs($admin)
        ->patch(route('profile.landlords.toggle-status', $landlord), [
            'status' => 'locked',
        ])
        ->assertRedirect('/profile');

    expect($landlord->fresh()->status)->toBe('locked');
});

test('admin can unlock a landlord account', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $landlord = User::factory()->create([
        'role' => 'landlord',
        'status' => 'locked',
    ]);

    $this->actingAs($admin)
        ->patch(route('profile.landlords.toggle-status', $landlord), [
            'status' => 'active',
        ])
        ->assertRedirect('/profile');

    expect($landlord->fresh()->status)->toBe('active');
});

test('admin cannot change status of a non-landlord account', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $anotherAdmin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)
        ->patch(route('profile.landlords.toggle-status', $anotherAdmin), [
            'status' => 'locked',
        ])
        ->assertForbidden();

    expect($anotherAdmin->fresh()->status)->toBe('active');
});
