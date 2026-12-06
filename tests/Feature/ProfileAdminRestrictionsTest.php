<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

uses(RefreshDatabase::class);

function createProfileUser(bool $isAdmin = false): User
{
    $user = User::create([
        'name' => 'Test User',
        'email' => $isAdmin ? 'admin@example.test' : 'user@example.test',
        'password' => 'original-password',
    ]);

    $user->forceFill(['is_admin' => $isAdmin])->save();

    return $user;
}

it('shows admin account details without editable controls', function () {
    $admin = createProfileUser(isAdmin: true);

    $response = $this->actingAs($admin)->get(route('profile.edit'));

    $response->assertOk()
        ->assertSeeText('Profile Information')
        ->assertSeeText('Test User')
        ->assertSeeText('admin@example.test')
        ->assertSeeText('Your profile information and email address are read-only and cannot be changed.')
        ->assertSeeText('Update Password')
        ->assertSeeText('Ensure your account is using a long, random password to stay secure.')
        ->assertSeeText('Admin passwords cannot be changed or reset.')
        ->assertSeeText('Delete Account')
        ->assertSeeText('Admin accounts cannot be deleted.')
        ->assertDontSee('name="name"', false)
        ->assertDontSee('name="email"', false)
        ->assertDontSee('name="current_password"', false)
        ->assertDontSee('name="password"', false)
        ->assertDontSee('name="password_confirmation"', false)
        ->assertDontSeeText('Save');
});

it('rejects admin profile information changes', function () {
    $admin = createProfileUser(isAdmin: true);

    $response = $this->actingAs($admin)->patch(route('profile.update'), [
        'name' => 'Changed Name',
        'email' => 'changed@example.test',
    ]);

    $response->assertForbidden();
    expect($admin->refresh()->name)->toBe('Test User');
    expect($admin->email)->toBe('admin@example.test');
});

it('rejects admin password changes', function () {
    $admin = createProfileUser(isAdmin: true);

    $response = $this->actingAs($admin)->put(route('password.update'), [
        'current_password' => 'original-password',
        'password' => 'replacement-password',
        'password_confirmation' => 'replacement-password',
    ]);

    $response->assertForbidden();
    expect(Hash::check('original-password', $admin->refresh()->password))->toBeTrue();
});

it('rejects admin password resets', function () {
    $admin = createProfileUser(isAdmin: true);
    $token = Password::createToken($admin);

    $response = $this->post(route('password.store'), [
        'token' => $token,
        'email' => $admin->email,
        'password' => 'replacement-password',
        'password_confirmation' => 'replacement-password',
    ]);

    $response->assertForbidden();
    expect(Hash::check('original-password', $admin->refresh()->password))->toBeTrue();
});

it('rejects admin account deletion', function () {
    $admin = createProfileUser(isAdmin: true);

    $response = $this->actingAs($admin)->delete(route('profile.destroy'), [
        'password' => 'original-password',
    ]);

    $response->assertForbidden();
    $this->assertModelExists($admin);
});

it('allows non-admin users to change their passwords', function () {
    $user = createProfileUser();

    $response = $this->actingAs($user)->put(route('password.update'), [
        'current_password' => 'original-password',
        'password' => 'replacement-password',
        'password_confirmation' => 'replacement-password',
    ]);

    $response->assertRedirect();
    expect(Hash::check('replacement-password', $user->refresh()->password))->toBeTrue();
});

it('allows non-admin users to update their profile information', function () {
    $user = createProfileUser();

    $response = $this->actingAs($user)->patch(route('profile.update'), [
        'name' => 'Updated User',
        'email' => 'updated@example.test',
    ]);

    $response->assertRedirect(route('profile.edit'));
    expect($user->refresh()->name)->toBe('Updated User');
    expect($user->email)->toBe('updated@example.test');
});

it('allows non-admin users to delete their accounts', function () {
    $user = createProfileUser();

    $response = $this->actingAs($user)->delete(route('profile.destroy'), [
        'password' => 'original-password',
    ]);

    $response->assertRedirect('/');
    $this->assertModelMissing($user);
});
