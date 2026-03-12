<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Filtro de Óleo',
                'category_id' => 1,
                'supplier_id' => 1,
                'description' => 'Filtro de óleo original de alta qualidade',
                'sku' => 'FO-001',
                'cost_price' => 25.00,
                'sale_price' => 45.90,
                'stock_quantity' => 50,
                'min_stock' => 10,
                'is_featured' => true,
            ],
            [
                'name' => 'Pastilha de Freio Dianteira',
                'category_id' => 5,
                'supplier_id' => 2,
                'description' => 'Pastilha de freio dianteira com tecnologia cerâmica',
                'sku' => 'PF-D-001',
                'cost_price' => 80.00,
                'sale_price' => 149.90,
                'promotional_price' => 129.90,
                'stock_quantity' => 30,
                'min_stock' => 5,
                'is_featured' => true,
            ],
            [
                'name' => 'Amortecedor Traseiro',
                'category_id' => 6,
                'supplier_id' => 3,
                'description' => 'Amortecedor traseiro original com garantia',
                'sku' => 'AM-T-001',
                'cost_price' => 180.00,
                'sale_price' => 329.90,
                'stock_quantity' => 20,
                'min_stock' => 4,
            ],
            [
                'name' => 'Óleo Motor Sintético 5W30',
                'category_id' => 4,
                'supplier_id' => 1,
                'description' => 'Óleo sintético premium para motores modernos',
                'sku' => 'OL-5W30',
                'cost_price' => 45.00,
                'sale_price' => 89.90,
                'stock_quantity' => 100,
                'min_stock' => 20,
                'is_featured' => true,
            ],
            [
                'name' => 'Kit Ferramentas 120 Peças',
                'category_id' => 3,
                'supplier_id' => 2,
                'description' => 'Kit completo de ferramentas profissionais',
                'sku' => 'FER-120',
                'cost_price' => 200.00,
                'sale_price' => 399.90,
                'promotional_price' => 349.90,
                'stock_quantity' => 15,
                'min_stock' => 3,
            ],
            [
                'name' => 'Lâmpada LED H7',
                'category_id' => 2,
                'supplier_id' => 3,
                'description' => 'Lâmpada LED super branca 6000K',
                'sku' => 'LED-H7',
                'cost_price' => 35.00,
                'sale_price' => 79.90,
                'stock_quantity' => 60,
                'min_stock' => 15,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['slug' => Str::slug($product['name'])],
                [
                    'name' => $product['name'],
                    'category_id' => $product['category_id'],
                    'supplier_id' => $product['supplier_id'],
                    'description' => $product['description'],
                    'sku' => $product['sku'],
                    'cost_price' => $product['cost_price'],
                    'sale_price' => $product['sale_price'],
                    'promotional_price' => $product['promotional_price'] ?? null,
                    'stock_quantity' => $product['stock_quantity'],
                    'min_stock' => $product['min_stock'],
                    'is_featured' => $product['is_featured'] ?? false,
                    'is_active' => true,
                ]
            );
        }
    }
}
