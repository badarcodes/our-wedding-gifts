<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Seed the two equal-access accounts for Our Wedding Gifts.
     */
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Mempelai Pria',
                'email' => 'pria@ourweddinggifts.com',
                'password' => 'seserahan123',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Mempelai Wanita',
                'email' => 'wanita@ourweddinggifts.com',
                'password' => 'seserahan123',
                'email_verified_at' => now(),
            ],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => $account['password'],
                    'email_verified_at' => $account['email_verified_at'],
                ]
            );
        }
    }
}
