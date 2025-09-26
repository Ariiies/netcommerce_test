<?php

namespace api\tasks;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

// api publica para la creacion de una tarea segun requiere la screenshots de la prueba tecnica
Route::post('/tasks/create', [TaskController::class, 'store'])->name('tasks.store');

// endpoint adicional para listar las tareas, no me quede claro si era necesario segun
// la prueba tecnica pero lo incluyo por que es util para pruebas y la parte del objetivo que dice
// "se requiere consumir listados de tareas relacionados a usuarios y empresas.", me hace pensar que quizas si
Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');

