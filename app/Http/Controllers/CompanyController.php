<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use App\Services\CompanyService;

class CompanyController extends Controller
{

    protected $companyService;

    public function __construct(CompanyService $companyService)
    {
        $this->companyService = $companyService;
    }

    // funcion para listar las companies
    public function index(): JsonResponse
    {
        return $this->companyService->GetCompanies();;
    }

    // funcion para buscar companies por id o nombre (si el nombre es parcial retorna todas las coincidencias)
    public function search($search): JsonResponse
    {
        return $this->companyService->SearchCompany($search);;
    }
}
