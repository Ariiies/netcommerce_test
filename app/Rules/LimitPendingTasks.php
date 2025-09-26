<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use App\Models\Task;

class LimitPendingTasks implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // aqui se cuentan las tareas pendientes del usuario
        $pendingTasks = Task::where('user_id', $value)
            ->where('is_completed', false)
            ->count();
        // si el usuario tiene 5 o mas tareas pendientes, se falla la validacion
        if ($pendingTasks >= 5) {
            $fail("El usuario ya tiene 5 tareas inconclusas asignadas.");
        }
    }
}
