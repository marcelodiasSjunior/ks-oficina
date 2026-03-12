<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\ProductService;
use App\Services\CategoryService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(
        protected ProductService $productService,
        protected CategoryService $categoryService
    ) {}

    public function index(Request $request)
    {
        $categoryId = $request->get('category');
        $search = $request->get('search');

        if ($search) {
            $products = $this->productService->searchProducts($search);
        } elseif ($categoryId) {
            $products = $this->productService->getProductsByCategory($categoryId);
        } else {
            $products = $this->productService->getActiveProducts();
        }

        $categories = $this->categoryService->getActiveCategories();

        return view('frontend.products.index', compact('products', 'categories'));
    }

    public function show(string $slug)
    {
        $product = $this->productService->getProductBySlug($slug);

        if (!$product || !$product->is_active) {
            abort(404);
        }

        return view('frontend.products.show', compact('product'));
    }
}
