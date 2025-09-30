<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Super Admin',
                'last_name' => '',
                'email' => 'super@gmail.com',
                'password' => bcrypt(12345678),
                'role_id' => 1,
            ],
            [
                'name' => 'Admin',
                'last_name' => '',
                'email' => 'admin@gmail.com',
                'password' => bcrypt(12345678),
                'role_id' => 2,
            ],
            [
                'name' => 'Satıcı 1',
                'last_name' => '',
                'email' => 'satici1@gmail.com',
                'password' => bcrypt(12345678),
                'role_id' => 3,
            ],
        ];

        foreach ($users as $user)
        {
            User::create([
                'name' => $user['name'],
                'last_name' => $user['last_name'],
                'email' => $user['email'],
                'password' => $user['password'],
                'role_id' => $user['role_id'],
            ]);

        }
    }
}
