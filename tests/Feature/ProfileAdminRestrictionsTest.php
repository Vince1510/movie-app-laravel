<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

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

it('hides password and account deletion controls from admins', function () {
    $admin = createProfileUser(isAdmin: true);

    $response = $this->actingAs($admin)->get(route('profile.edit'));

    $response->assertOk()
        ->assertDontSeeText('Update Password')
        ->assertDontSeeText('Delete Account');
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

it('allows non-admin users to delete their accounts', function () {
    $user = createProfileUser();

    $response = $this->actingAs($user)->delete(route('profile.destroy'), [
        'password' => 'original-password',
    ]);

    $response->assertRedirect('/');
    $this->assertModelMissing($user);
});
