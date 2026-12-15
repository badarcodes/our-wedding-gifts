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
                'name' => 'Badar',
                'username' => 'Badar',
                'password' => 'Nikah2028!',
            ],
            [
                'name' => 'Riri',
                'username' => 'Riri',
                'password' => 'Nikah2028!',
            ],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['username' => $account['username']],
                [
                    'name' => $account['name'],
                    'password' => $account['password'],
                ]
            );
        }
    }
}
