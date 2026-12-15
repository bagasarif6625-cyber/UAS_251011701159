<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Password otomatis di-hash oleh cast "hashed" pada model User.
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator BRICKHUB',
                'password' => env('BRICKHUB_ADMIN_PASSWORD', 'admin123'),
            ],
        );
    }
}
