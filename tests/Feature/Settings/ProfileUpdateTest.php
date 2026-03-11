<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

test('profile page is displayed', function () {
    $this->actingAs($user = User::factory()->create());

    $this->get(route('profile.edit'))->assertOk();
});

test('profile information can be updated', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $response = Livewire::test('pages::settings.profile')
        ->set('name', 'Test User')
        ->set('username', 'testuser')
        ->set('email', 'test@example.com')
        ->call('updateProfileInformation');

    $response->assertHasNoErrors();

    $user->refresh();

    expect($user->name)->toEqual('Test User');
    expect($user->username)->toEqual('testuser');
    expect($user->email)->toEqual('test@example.com');
    expect($user->email_verified_at)->toBeNull();
});

test('email verification status is unchanged when email address is unchanged', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $response = Livewire::test('pages::settings.profile')
        ->set('name', 'Test User')
        ->set('username', $user->username)
        ->set('email', $user->email)
        ->call('updateProfileInformation');

    $response->assertHasNoErrors();

    expect($user->refresh()->email_verified_at)->not->toBeNull();
});

test('user can upload an avatar', function () {
    Storage::fake('public');
    
    $user = User::factory()->create(['username' => 'testuser123']);

    $this->actingAs($user);

    $file = UploadedFile::fake()->image('avatar.jpg', 100, 100);

    $response = Livewire::test('pages::settings.profile')
        ->set('name', $user->name)
        ->set('username', $user->username)
        ->set('email', $user->email)
        ->set('avatar', $file)
        ->call('updateProfileInformation');

    $response->assertHasNoErrors();

    $user->refresh();

    expect($user->avatar)->not->toBeNull();
    expect($user->avatar)->toMatch('/^avatars\//');
    Storage::disk('public')->assertExists($user->avatar);
});

test('user avatar is deleted when replaced', function () {
    Storage::fake('public');
    
    $user = User::factory()->create(['username' => 'testuser123']);
    
    // Upload initial avatar
    $file1 = UploadedFile::fake()->image('avatar1.jpg', 100, 100);
    $path1 = $file1->store('avatars', 'public');
    $user->update(['avatar' => $path1]);
    
    Storage::disk('public')->assertExists($path1);

    $this->actingAs($user);

    // Upload new avatar
    $file2 = UploadedFile::fake()->image('avatar2.jpg', 100, 100);

    $response = Livewire::test('pages::settings.profile')
        ->set('name', $user->name)
        ->set('username', $user->username)
        ->set('email', $user->email)
        ->set('avatar', $file2)
        ->call('updateProfileInformation');

    $response->assertHasNoErrors();

    $user->refresh();

    expect($user->avatar)->not->toEqual($path1);
    Storage::disk('public')->assertMissing($path1);
});

test('user can remove avatar', function () {
    Storage::fake('public');
    
    $user = User::factory()->create(['username' => 'testuser123']);
    
    // Upload avatar
    $file = UploadedFile::fake()->image('avatar.jpg', 100, 100);
    $path = $file->store('avatars', 'public');
    $user->update(['avatar' => $path]);
    
    Storage::disk('public')->assertExists($path);

    $this->actingAs($user);

    $response = Livewire::test('pages::settings.profile')
        ->call('removeAvatar');

    $response->assertHasNoErrors();

    $user->refresh();

    expect($user->avatar)->toBeNull();
    Storage::disk('public')->assertMissing($path);
});

test('avatar upload requires valid image file', function () {
    Storage::fake('public');
    
    $user = User::factory()->create(['username' => 'testuser123']);

    $this->actingAs($user);

    $file = UploadedFile::fake()->create('invalid.txt', 1024);

    $response = Livewire::test('pages::settings.profile')
        ->set('name', $user->name)
        ->set('username', $user->username)
        ->set('email', $user->email)
        ->set('avatar', $file)
        ->call('updateProfileInformation');

    $response->assertHasErrors('avatar');
    
    $user->refresh();
    expect($user->avatar)->toBeNull();
});

test('user can delete their account', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $response = Livewire::test('pages::settings.delete-user-modal')
        ->set('password', 'password')
        ->call('deleteUser');

    $response
        ->assertHasNoErrors()
        ->assertRedirect('/');

    expect($user->fresh())->toBeNull();
    expect(auth()->check())->toBeFalse();
});

test('correct password must be provided to delete account', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $response = Livewire::test('pages::settings.delete-user-modal')
        ->set('password', 'wrong-password')
        ->call('deleteUser');

    $response->assertHasErrors(['password']);

    expect($user->fresh())->not->toBeNull();
});