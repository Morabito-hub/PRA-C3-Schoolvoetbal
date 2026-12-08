<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $testUser = User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => 'password'],
        );

        $testUser->forceFill(['email_verified_at' => now()])->save();

        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Beheerder', 'password' => 'password'],
        );

        $admin->forceFill([
            'email_verified_at' => now(),
            'role' => User::ROLE_ADMIN,
        ])->save();

        $this->call(TournamentDemoSeeder::class);
    }
}
