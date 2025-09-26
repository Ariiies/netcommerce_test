<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Company;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->sentence(rand(1, 3)), // nombre de la tarea con un rango de 1 a 3 palabras, no lo hive unique porque no creo que pegue con la idea
            'description' => substr($this->faker->paragraph(), 0, 255), // descripcion de la tare con un maximo de 255 caracteres
            'user_id' => User::inRandomOrder()->value('id'), // que tome un usuario existente aleatorio
            'company_id' => Company::inRandomOrder()->value('id'), // que tome una compañia existente aleatoria
            'is_completed' => $this->faker->boolean(50), // que haya un 50 % de probabilidad de que la tarea esté completada o no
            'start_at' => $this->faker->dateTimeBetween('-1 month', 'now'), // fecha de inicio entre hace un mes y ahora
            'expired_at' => $this->faker->dateTimeBetween('now', '+1 month'), // fecha de expiracion entre ahora y dentro de un mes
        ];
    }
}
