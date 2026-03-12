<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'AutoPeças Brasil Ltda',
                'cnpj' => '12.345.678/0001-90',
                'email' => 'contato@autopecasbrasil.com.br',
                'phone' => '(11) 3456-7890',
                'contact_person' => 'João Silva',
                'address' => 'Rua das Peças, 123',
                'city' => 'CURITIBA',
                'state' => 'PR',
                'zip_code' => '01234-567',
            ],
            [
                'name' => 'Distribuidora Prime Parts',
                'cnpj' => '98.765.432/0001-10',
                'email' => 'vendas@primeparts.com.br',
                'phone' => '(11) 9876-5432',
                'contact_person' => 'Maria Santos',
                'address' => 'Av. Industrial, 456',
                'city' => 'CURITIBA',
                'state' => 'PR',
                'zip_code' => '09876-543',
            ],
            [
                'name' => 'MegaAuto Importadora',
                'cnpj' => '11.222.333/0001-44',
                'email' => 'importacao@megaauto.com.br',
                'phone' => '(11) 2222-3333',
                'contact_person' => 'Carlos Oliveira',
                'address' => 'Rua Importação, 789',
                'city' => 'CURITIBA',
                'state' => 'PR',
                'zip_code' => '05432-109',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::updateOrCreate(
                ['cnpj' => $supplier['cnpj']],
                $supplier
            );
        }
    }
}
