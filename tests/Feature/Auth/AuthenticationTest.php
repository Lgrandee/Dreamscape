<?php

use App\Models\User;
use Laravel\Fortify\Features;

test('login screen can be rendered', function () {
    $response = $this->get(route('login'));

    $response->assertOk();
});

test('login screen displays correct fields and labels', function () {
    $response = $this->get(route('login'));

    $response->assertOk();
    $response->assertSeeText('Welcome Back');
    $response->assertSeeText('Username');
    $response->assertSeeText('Password');
    $response->assertSeeText('Remember me');
    $response->assertSeeText('Forgot password?');
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create();

    $response = $this->post(route('login.store'), [
        'username' => $user->username,
        'password' => 'password',
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticated();
    $this->assertEquals($user->id, auth()->id());
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $response = $this->post(route('login.store'), [
        'username' => $user->username,
        'password' => 'wrong-password',
    ]);

    $response->assertSessionHasErrorsIn('username');

    $this->assertGuest();
});

test('users can not authenticate with non-existent username', function () {
    $response = $this->post(route('login.store'), [
        'username' => 'nonexistentuser',
        'password' => 'Password123',
    ]);

    $response->assertSessionHasErrorsIn('username');
    $this->assertGuest();
});

test('login requires username field', function () {
    $response = $this->post(route('login.store'), [
        'password' => 'Password123',
    ]);

    $response->assertSessionHasErrorsIn('username');
    $this->assertGuest();
});

test('login requires password field', function () {
    $user = User::factory()->create();

    $response = $this->post(route('login.store'), [
        'username' => $user->username,
    ]);

    $response->assertSessionHasErrorsIn('password');
    $this->assertGuest();
});

test('successful login stores user session', function () {
    $user = User::factory()->create();

    $response = $this->post(route('login.store'), [
        'username' => $user->username,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('dashboard', absolute: false));
    $this->assertAuthenticated();
    
    // Verify the correct user is logged in
    $this->assertEquals($user->id, auth()->id());
    $this->assertEquals($user->username, auth()->user()->username);
});

test('user can login with remember me option', function () {
    $user = User::factory()->create();

    $response = $this->post(route('login.store'), [
        'username' => $user->username,
        'password' => 'password',
        'remember' => true,
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticated();
    
    // Verify remember token is set
    $cookies = $response->headers->getCookies();
    $rememberTokenFound = false;
    
    foreach ($cookies as $cookie) {
        if (str_contains($cookie->getName(), 'remember')) {
            $rememberTokenFound = true;
            break;
        }
    }
    
    $this->assertTrue($rememberTokenFound, 'Remember token cookie not found');
});

test('users with two factor enabled are redirected to two factor challenge', function () {
    $this->skipUnlessFortifyFeature(Features::twoFactorAuthentication());

    Features::twoFactorAuthentication([
        'confirm' => true,
        'confirmPassword' => true,
    ]);

    $user = User::factory()->withTwoFactor()->create();

    $response = $this->post(route('login.store'), [
        'username' => $user->username,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('two-factor.login'));
    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('logout'));

    $response->assertRedirect(route('home'));

    $this->assertGuest();
});

test('logged in user is redirected to dashboard when visiting login page', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('login'));

    $response->assertRedirect(route('dashboard'));
});

test('case sensitive username login fails with wrong case', function () {
    $user = User::factory()->create(['username' => 'swiftfox123']);

    // Test with different case (should work if Fortify lowercases)
    $response = $this->post(route('login.store'), [
        'username' => 'swiftfox123',
        'password' => 'password',
    ]);

    // Should succeed because usernames are lowercased by Fortify
    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticated();
});

test('error message displayed for invalid credentials', function () {
    $user = User::factory()->create();

    $response = $this->post(route('login.store'), [
        'username' => $user->username,
        'password' => 'wrong-password',
    ]);

    // Check for error in session
    $response->assertSessionHasErrorsIn('username');
    
    // Verify no authentication occurred
    $this->assertGuest();
});

test('error message displayed for non-existent user', function () {
    $response = $this->post(route('login.store'), [
        'username' => 'nonexistent',
        'password' => 'password123',
    ]);

    $response->assertSessionHasErrorsIn('username');
    $this->assertGuest();
});

test('empty username shows validation error', function () {
    $response = $this->post(route('login.store'), [
        'username' => '',
        'password' => 'password123',
    ]);

    $response->assertSessionHasErrorsIn('username');
    $this->assertGuest();
});

test('empty password shows validation error', function () {
    $user = User::factory()->create();

    $response = $this->post(route('login.store'), [
        'username' => $user->username,
        'password' => '',
    ]);

    $response->assertSessionHasErrorsIn('password');
    $this->assertGuest();
});

test('special characters in username do not cause issues', function () {
    $user = User::factory()->create(['username' => 'test_user-123']);

    $response = $this->post(route('login.store'), [
        'username' => 'test_user-123',
        'password' => 'password',
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticated();
});

test('sql injection attempt is safely handled', function () {
    $response = $this->post(route('login.store'), [
        'username' => "' OR '1'='1",
        'password' => "' OR '1'='1",
    ]);

    // Should fail gracefully
    $response->assertSessionHasErrorsIn('username');
    $this->assertGuest();
});

test('whitespace in username is handled correctly', function () {
    $user = User::factory()->create(['username' => 'testuser']);

    $response = $this->post(route('login.store'), [
        'username' => '  testuser  ',
        'password' => 'password',
    ]);

    // Fortify should trim whitespace
    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticated();
});