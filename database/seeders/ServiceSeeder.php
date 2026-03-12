<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Híbridos e elétricos',
                'slug' => 'hibridos-e-eletricos',
                'description' => 'Diagnóstico e manutenção especializada para veículos híbridos e elétricos',
                'items' => [
                    'Diagnóstico e manutenção de baterias de alta voltagem',
                    'Reparo de sistemas híbridos e elétricos',
                    'Atualização de software e módulos eletrônicos'
                ],
                'icon' => 'electrical',
                'order' => 1,
                'is_active' => true
            ],
            [
                'name' => 'Revisão periódica',
                'slug' => 'revisao-periodica',
                'description' => 'Manutenção preventiva completa para seu veículo',
                'items' => [
                    'Troca de óleo e filtros',
                    'Verificação de fluidos e sistemas',
                    'Checklist de segurança'
                ],
                'icon' => 'maintenance',
                'order' => 2,
                'is_active' => true
            ],
            [
                'name' => 'Diagnóstico com scanner avançado',
                'slug' => 'diagnostico-scanner-avancado',
                'description' => 'Diagnóstico eletrônico completo com equipamentos de última geração',
                'items' => [
                    'Leitura de códigos de falha',
                    'Análise de sensores e atuadores',
                    'Reset de módulos eletrônicos'
                ],
                'icon' => 'diagnostic',
                'order' => 3,
                'is_active' => true
            ],
            [
                'name' => 'Motor',
                'slug' => 'motor',
                'description' => 'Reparos e manutenção em motores a combustão',
                'items' => [
                    'Reparo de cabeçote e bloco',
                    'Troca de correias e tensionadores',
                    'Diagnóstico de ruídos e falhas'
                ],
                'icon' => 'engine',
                'order' => 4,
                'is_active' => true
            ],
            [
                'name' => 'Freios',
                'slug' => 'freios',
                'description' => 'Sistema de frenagem completo',
                'items' => [
                    'Troca de pastilhas e discos',
                    'Reparo de cilindro mestre',
                    'Diagnóstico de ABS'
                ],
                'icon' => 'brakes',
                'order' => 5,
                'is_active' => true
            ],
            [
                'name' => 'Suspensão',
                'slug' => 'suspensao',
                'description' => 'Sistema de suspensão e amortecimento',
                'items' => [
                    'Troca de amortecedores',
                    'Reparo de bandejas e buchas',
                    'Alinhamento e balanceamento'
                ],
                'icon' => 'suspension',
                'order' => 6,
                'is_active' => true
            ],
            [
                'name' => 'Manutenção preventiva',
                'slug' => 'manutencao-preventiva',
                'description' => 'Inspeção e prevenção de falhas',
                'items' => [
                    'Inspeção de itens críticos',
                    'Lubrificação de componentes',
                    'Verificação de filtros e fluidos'
                ],
                'icon' => 'preventive',
                'order' => 7,
                'is_active' => true
            ],
            [
                'name' => 'Remap',
                'slug' => 'remap',
                'description' => 'Otimização de centralina eletrônica',
                'items' => [
                    'Otimização de mapas de injeção',
                    'Melhoria de desempenho',
                    'Remoção de limitadores eletrônicos'
                ],
                'icon' => 'remap',
                'order' => 8,
                'is_active' => true
            ],
            [
                'name' => 'Reparo de transmissão automática',
                'slug' => 'reparo-transmissao-automatica',
                'description' => 'Manutenção e reparo de câmbios automáticos',
                'items' => [
                    'Troca de óleo de câmbio',
                    'Reparo de válvulas e solenoides',
                    'Diagnóstico de trancos e ruídos'
                ],
                'icon' => 'transmission',
                'order' => 9,
                'is_active' => true
            ]
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['slug' => $service['slug']],
                $service
            );
        }
    }
}