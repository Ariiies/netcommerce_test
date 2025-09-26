<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use \Illuminate\Http\JsonResponse;

class TestController extends Controller
{
    // primera funcion de prueba, solo para confirmar el funcionamiento basico de laravel
    public function test(): JsonResponse
    {
        return response()->json(data: ['message' => 'Hello World!'], status: 200);
    }
}
