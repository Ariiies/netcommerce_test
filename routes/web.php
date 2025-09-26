<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\CompanyController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// ruta por defecto que viene con laravel al crear el proyecto
Route::get('/', function () {
    return view('welcome');
});

// ruta para el metodo de prueba en TestController
Route::get('/test', [TestController::class, 'test'])->name('test.test');
