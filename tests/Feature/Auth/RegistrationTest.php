<?php

use App\Models\Notification;
use App\Models\User;
use Laravel\Fortify\Features;

beforeEach(function () {
    $this->skipUnlessFortifyFeature(Features::registration());
});

test('registration screen can be rendered', function () {
    $response = $this->get(route('register'));

    $response->assertOk();
});

test('new users can register with valid username and password', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'John Doe',
        'username' => 'johndoe',
        'email' => 'test@example.com',
        'password' => 'Password123',
        'password_confirmation' => 'Password123',
    ]);

    $response->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticated();
    
    $user = User::where('username', 'johndoe')->first();
    $this->assertNotNull($user);
    $this->assertEquals('John Doe', $user->name);
    $this->assertEquals('test@example.com', $user->email);
});

test('registration fails with duplicate username', function () {
    User::create([
        'name' => 'Existing User',
        'username' => 'existinguser',
        'email' => 'existing@example.com',
        'password' => bcrypt('Password123'),
    ]);

    $response = $this->post(route('register.store'), [
        'name' => 'John Doe',
        'username' => 'existinguser',
        'email' => 'test@example.com',
        'password' => 'Password123',
        'password_confirmation' => 'Password123',
    ]);

    $response->assertSessionHasErrors('username');
    $this->assertFalse(User::where('email', 'test@example.com')->exists());
});

test('registration fails with weak password', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'John Doe',
        'username' => 'johndoe',
        'email' => 'test@example.com',
        'password' => 'weak',
        'password_confirmation' => 'weak',
    ]);

    $response->assertSessionHasErrors('password');
});

test('registration fails with invalid username format', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'John Doe',
        'username' => 'john@doe',
        'email' => 'test@example.com',
        'password' => 'Password123',
        'password_confirmation' => 'Password123',
    ]);

    $response->assertSessionHasErrors('username');
});

test('registration fails with short username', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'John Doe',
        'username' => 'ab',
        'email' => 'test@example.com',
        'password' => 'Password123',
        'password_confirmation' => 'Password123',
    ]);

    $response->assertSessionHasErrors('username');
});

test('successful registration confirms user creation', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Jane Smith',
        'username' => 'janesmith',
        'email' => 'jane@example.com',
        'password' => 'SecurePass456',
        'password_confirmation' => 'SecurePass456',
    ]);

    $response->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertTrue(User::where('username', 'janesmith')->exists());
    $user = User::where('username', 'janesmith')->first();
    $this->assertEquals('Jane Smith', $user->name);
    $this->assertEquals('jane@example.com', $user->email);
});

test('welcome notification is created after successful registration', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Welcome User',
        'username' => 'welcomeuser',
        'email' => 'welcome@example.com',
        'password' => 'Password123',
        'password_confirmation' => 'Password123',
    ]);

    $response->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $user = User::where('username', 'welcomeuser')->first();
    $this->assertNotNull($user);

    // Verify welcome notification was created
    $notification = Notification::where('user_id', $user->id)->first();
    $this->assertNotNull($notification);
    $this->assertStringContainsString('Welkom', $notification->message);
    $this->assertStringContainsString('account is succesvol aangemaakt', $notification->message);
    $this->assertFalse($notification->is_read);
});

test('user is automatically logged in after registration', function () {
    $this->post(route('register.store'), [
        'name' => 'Auto Login User',
        'username' => 'autologinuser',
        'email' => 'autologin@example.com',
        'password' => 'Password123',
        'password_confirmation' => 'Password123',
    ]);

    $this->assertAuthenticated();
    $user = User::where('username', 'autologinuser')->first();
    $this->assertEquals($user->id, auth()->id());
});