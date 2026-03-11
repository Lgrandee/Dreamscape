<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a default admin account if it doesn't exist
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'admin@dreamscape.local',
                'password' => Hash::make('admin@dreamscape'),
                'email_verified_at' => now(),
                'role' => 'Beheerder',
            ]
        );

        $this->command->info('✅ Admin account created/verified!');
        $this->command->info('   Username: admin');
        $this->command->info('   Password: admin@dreamscape');
        $this->command->info('   Email: admin@dreamscape.local');
    }
}
