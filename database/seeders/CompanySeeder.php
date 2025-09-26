<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Company;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // aqui cree 3 comañoas connel mismo nombre para imitar los resultados de la prueba
        Company::create([
            'name' => 'Netcommerce',
        ]);
        Company::create([
            'name' => 'Netcommerce',
        ]);
        Company::create([
            'name' => 'Netcommerce',
        ]);
        
        // para otras pruebas
        // Company::factory(10)->create();
    }
}
