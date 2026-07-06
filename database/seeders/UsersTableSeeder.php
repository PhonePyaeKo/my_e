<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name'     => 'Administrator',
                'email'    => 'admin@gmail.com',
                'phone'    => '09797809783',
                'password' => bcrypt('password'),
                'status'   => true,
            ],
        ];

        foreach ($users as $user) {
            $userData = User::where('email', $user['email'])->first();
            if (!$userData) {
                User::create($user);
            }
        }
    }
}
