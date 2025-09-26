<?php
namespace api\companies;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyController;

// endpoints publicos para las consultas de las companies segun la prueba tecnica
//primer endpoint que devuelve todas las companies segun requiere la screenshot de la prueba tecnica
Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');
// segundo endoint opcional recibiedno un parametro de busqueda
Route::get('/companies/{search}', [CompanyController::class, 'search'])->name('companies.search');