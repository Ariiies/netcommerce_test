<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Task;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Task::create([
            'name' => 'Task 1',
            'description' => 'task content',
            'user_id' => 1,
            'company_id' => 1,
            'is_completed' => 0,
            'start_at' => '2023-08-04 00:00:00',
            'expired_at' => '2023-08-07 00:00:00',
        ]);

        Task::create([
            'name' => 'task 2',
            'description' => 'task content',
            'user_id' => 1,
            'company_id' => 1,
            'is_completed' => 1,
            'start_at' => '2023-08-04 00:00:00',
            'expired_at' => null,
        ]);
        // aqui se crean 10 pruebas en base al factory, para otras pruebas
        //Task::factory(10)->create();
    }
}
