<?php

namespace App\Services;

use App\Models\Company;
use Illuminate\Http\JsonResponse;

class CompanyService
{
     public function GetCompanies(): JsonResponse
    {
        // aqui se cargan las comañias, y uso la funcion map para transformar los resultados
        // y que se parezca mas a lo que pide la prueba
        $companies = Company::with('tasks.user')->get()->map(function ($company) {
            return [
                'id' => $company->id,
                'name' => $company->name,
                // en esta otra funcion map transformo las tasks de cada compañia
                // omitiendo el campo de company_id que no se usa en esta consulta debido
                // a obvias razones, y convirtiendo user_id en name del usuario asignado a la task
                'tasks' => $company->tasks->map(function ($task) {
                    return [
                        'id' => $task->id,
                        'name' => $task->name,
                        'description' => $task->description,
                        'user' => $task->user ? $task->user->name : null,
                        'is_completed' => $task->is_completed ? 1 : 0, 
                        'start_at' => $task->start_at ? $task->start_at : null,
                        'expired_at' => $task->expired_at ? $task->expired_at : null,
                        
                    ];
                })->values(),
            ];
        })->values();

        return response()->json(data: $companies, status: 200);
    }

    // en esta funcion me base en la funcion index pero le agregue el filtro de busqueda
    // que puede ser por id o por nombre, usando el operador orWhere
    public function SearchCompany(string $search): JsonResponse
    {
        $result = Company::with('tasks.user')
            ->where('id', $search)
            ->orWhere('name', 'like', '%' . $search . '%')
            ->get();

        if ($result->isEmpty()) {
            return response()->json(['message' => 'no results found for "' . $search . '"'], 404);
        }

        $result = $result->map(function ($company) {
            return [
                'id' => $company->id,
                'name' => $company->name,
                'tasks' => $company->tasks->map(function ($task) {
                    return [
                        'id' => $task->id,
                        'name' => $task->name,
                        'description' => $task->description,
                        'user' => $task->user ? $task->user->name : null,
                        'is_completed' => $task->is_completed ? 1 : 0, 
                        'start_at' => $task->start_at ? $task->start_at : null,
                        'expired_at' => $task->expired_at ? $task->expired_at : null,
                    ];
                })->values(),
            ];
        })->values();

        return response()->json(data: $result, status: 200);
    }
    
}
