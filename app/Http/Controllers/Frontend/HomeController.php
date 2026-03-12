<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\ProductService;
use App\Services\ServiceService;

class HomeController extends Controller
{
    public function __construct(
        private ProductService $productService,
        private ServiceService $serviceService
    ) {}

    public function index()
    {
        $featuredProducts = $this->productService->getFeaturedProducts(6);
        $services = $this->serviceService->getHomeServices();

        return view('frontend.home', compact(
            'featuredProducts',
            'services'
        ));
    }
}