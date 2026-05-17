<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            ['name' => 'Angelymar Colmenares', 'email' => 'angelymar@mppre.gob.ve', 'role' => 'analista', 'password' => bcrypt('password')],
            ['name' => 'Hector Pernia', 'email' => 'hector@mppre.gob.ve', 'role' => 'analista', 'password' => bcrypt('password')],
            ['name' => 'Osmel', 'email' => 'osmel@mppre.gob.ve', 'role' => 'analista', 'password' => bcrypt('password')],
            ['name' => 'Diana Luciotti', 'email' => 'diana@mppre.gob.ve', 'role' => 'coordinador', 'password' => bcrypt('password')],
        ];

        foreach ($users as $user) {
            \App\Models\User::firstOrCreate(['email' => $user['email']], $user);
        }
    }
}
