<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // solo quiero que haya 5 usuarios de prueba, 2 fijos y 3 aleatorios
        User::create([
            'name' => 'Akira',
            'email' => 'akira@test.com',
            'password' => bcrypt('NeTc0m3rc3!'),
        ]);
        User::create([
            'name' => 'Aries',
            'email' => 'aries@test.com',
            'password' => bcrypt('TeSt1234!'),
        ]);
        User::factory(3)->create();
    }
}
