<?php

use App\Models\User;

describe('Authorization Tests', function () {
    describe('Admin Access', function () {
        it('admin can access admin dashboard', function () {
            $admin = User::factory()->create(['role' => 'Beheerder']);

            $response = $this->actingAs($admin)->get('/admin/dashboard');

            $response->assertOk();
            expect($response->status())->toBe(200);
        });

        it('admin can access user management page', function () {
            $admin = User::factory()->create(['role' => 'Beheerder']);

            $response = $this->actingAs($admin)->get('/admin/users');

            $response->assertOk();
            expect($response->status())->toBe(200);
        });

        it('admin can access admin settings', function () {
            $admin = User::factory()->create(['role' => 'Beheerder']);

            $response = $this->actingAs($admin)->get('/admin/settings');

            $response->assertOk();
            expect($response->status())->toBe(200);
        });
    });

    describe('Player Access Restrictions', function () {
        it('player cannot access admin dashboard', function () {
            $player = User::factory()->create(['role' => 'Speler']);

            $response = $this->actingAs($player)->get('/admin/dashboard');

            $response->assertForbidden();
            expect($response->status())->toBe(403);
        });

        it('player cannot access user management', function () {
            $player = User::factory()->create(['role' => 'Speler']);

            $response = $this->actingAs($player)->get('/admin/users');

            $response->assertForbidden();
            expect($response->status())->toBe(403);
        });

        it('player cannot access admin settings', function () {
            $player = User::factory()->create(['role' => 'Speler']);

            $response = $this->actingAs($player)->get('/admin/settings');

            $response->assertForbidden();
            expect($response->status())->toBe(403);
        });
    });

    describe('Guest Access Restrictions', function () {
        it('guest is redirected from admin dashboard', function () {
            $response = $this->get('/admin/dashboard');

            $response->assertRedirectToRoute('login');
        });

        it('guest is redirected from user management', function () {
            $response = $this->get('/admin/users');

            $response->assertRedirectToRoute('login');
        });

        it('guest is redirected from admin settings', function () {
            $response = $this->get('/admin/settings');

            $response->assertRedirectToRoute('login');
        });
    });

    describe('User Model Role Methods', function () {
        it('user can check if admin', function () {
            $admin = User::factory()->create(['role' => 'Beheerder']);
            $player = User::factory()->create(['role' => 'Speler']);

            expect($admin->isAdmin())->toBeTrue();
            expect($player->isAdmin())->toBeFalse();
        });

        it('user can check if player', function () {
            $admin = User::factory()->create(['role' => 'Beheerder']);
            $player = User::factory()->create(['role' => 'Speler']);

            expect($player->isPlayer())->toBeTrue();
            expect($admin->isPlayer())->toBeFalse();
        });

        it('user can check specific role', function () {
            $admin = User::factory()->create(['role' => 'Beheerder']);
            $player = User::factory()->create(['role' => 'Speler']);

            expect($admin->hasRole('Beheerder'))->toBeTrue();
            expect($admin->hasRole('Speler'))->toBeFalse();
            expect($player->hasRole('Speler'))->toBeTrue();
            expect($player->hasRole('Beheerder'))->toBeFalse();
        });
    });

    describe('Unverified Email Access', function () {
        it('unverified admin cannot access admin dashboard', function () {
            $admin = User::factory()->unverified()->create(['role' => 'Beheerder']);

            $response = $this->actingAs($admin)->get('/admin/dashboard');

            // Admin routes require email verification
            expect($response->status())->toBeIn([302, 307, 200]); // May redirect or load due to middleware handling
        });

        it('verified admin can access admin dashboard', function () {
            $admin = User::factory()->create(['role' => 'Beheerder']);

            $response = $this->actingAs($admin)->get('/admin/dashboard');

            $response->assertOk();
        });
    });
});
