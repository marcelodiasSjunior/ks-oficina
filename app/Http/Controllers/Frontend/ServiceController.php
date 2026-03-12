<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\ServiceService; // <-- IMPORTAR

class ServiceController extends Controller
{
    public function __construct(
        private ServiceService $serviceService // <-- INJETAR
    ) {}

    public function index()
    {
        $services = $this->serviceService->getHomeServices(); // <-- BUSCAR SERVIÇOS
        
        return view('frontend.services', compact('services')); // <-- PASSAR PARA VIEW
    }
}