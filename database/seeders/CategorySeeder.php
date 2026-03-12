<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Peças Automotivas',
                'description' => 'Peças originais e genuínas para seu veículo',
            ],
            [
                'name' => 'Acessórios',
                'description' => 'Acessórios para personalização e conforto',
            ],
            [
                'name' => 'Ferramentas',
                'description' => 'Ferramentas profissionais para manutenção',
            ],
            [
                'name' => 'Lubrificantes',
                'description' => 'Óleos e lubrificantes de alta qualidade',
            ],
            [
                'name' => 'Freios',
                'description' => 'Sistemas de freios e componentes',
            ],
            [
                'name' => 'SuPRensão',
                'description' => 'Peças para sistema de suPRensão',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => Str::slug($category['name'])],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'is_active' => true,
                ]
            );
        }
    }
}
