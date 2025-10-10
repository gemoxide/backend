<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserDefaultSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $users = [
            [
                'name' => 'DefaultUser2',
                'email' => 'admin@admin.com',
                'password' => 'password'
            ],

        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
