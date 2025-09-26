<?php

namespace App\Services;

use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Exception;

class TaskService
{
    // en esta funcion se recibe el array validado desde el controlador
    // y se crea la tarea, devolviendo un JsonResponse
    public function CreateTask(array $validated): JsonResponse
    {
        // aqui se crea la tarea y se maneja cualquier posible error
        try {
            $task = Task::create($validated);
        } catch (Exception $e) {
            return response()->json([
                "Error" => "Error al crear la tarea",
                "Message" => $e->getMessage()
            ], 500);
        }
        // aqui se carga la relacion con el user y la company para devolver el nombre de usuario 
        // y datos de la compañia para que la respuesta sea similar a la de la prueba tecnica
        $task->load('user:id,name', 'company:id,name');

        $result = [
            'id' => $task->id,
            'name' => $task->name,
            'description' => $task->description,
            'user' => $task->user ? $task->user->name : null,
            'company' => $task->company ? [
                'id' => $task->company->id,
                'name' => $task->company->name,
            ] : null,
        ];

        return response()->json($result, 201);
    }

    // funcion para listar las tareas
    public function GetTasks(): JsonResponse
    {
        $tasks = Task::with('user:id,name', 'company:id,name')->get();
        // formateo de la respuesta para que sea parecida las demas de la prueba tecnica
        $result = $tasks->map(function ($task) {
            return [
                'id' => $task->id,
                'name' => $task->name,
                'description' => $task->description,
                'user' => $task->user ? $task->user->name : null,
                'company' => $task->company ? $task->company->name : null,
            ];
        });

        return response()->json($result, 200);
    }
}
