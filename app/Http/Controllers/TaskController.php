<?php

namespace App\Http\Controllers;

use App\Http\Requests\FormTaskRequest;
use App\Services\TaskService;
use Illuminate\Http\JsonResponse;

class TaskController extends Controller
{
    protected $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    // como parametro se recibe el FormTaskRequest que valida los datos
    public function store(FormTaskRequest $request): JsonResponse
    {
        // aqui se obtienen los datos validados
        $validated = $request->validated();

        return $this->taskService->CreateTask($validated);
    }

    // funcion para listar las tareas
    public function index(): JsonResponse
    {
        return $this->taskService->GetTasks();
    }
}
