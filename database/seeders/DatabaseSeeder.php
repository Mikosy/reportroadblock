<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([StateSeeder::class, LgaSeeder::class, OfficeSeeder::class]);

        User::firstOrCreate(
            ['email' => env('JRB_ADMIN_EMAIL', 'admin@jrb.gov.ng')],
            [
                'name' => 'JRB Admin',
                'password' => env('JRB_ADMIN_PASSWORD', 'ChangeMe!123'),
                'role' => UserRole::Admin,
                'email_verified_at' => now(),
            ]
        );
    }
}