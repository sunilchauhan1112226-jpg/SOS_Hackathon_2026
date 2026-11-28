<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@likelink.test'],
            [
                'name'     => 'System Administrator',
                'password' => 'ChangeMe!123',
                'role'     => UserRole::Admin,
                'status'   => 'active',
                'city'     => 'Itahari',
            ]
        );

        $this->command->info('Admin ready: admin@likelink.test');
    }
}
