@extends('layouts.admin')

@section('title', 'Dashboard - Admin')

@section('content')
<style>
    .dashboard-hero {
        background: linear-gradient(135deg, rgba(46, 107, 73, 0.12), rgba(46, 107, 73, 0.03));
        border: 1px solid rgba(46, 107, 73, 0.12);
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 24px;
    }

    .dashboard-hero h1 {
        margin: 0 0 6px;
        color: var(--verde-escuro);
        font-size: 30px;
        line-height: 1.15;
    }

    .dashboard-hero p {
        margin: 0;
        color: var(--cinza);
        font-size: 15px;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .dashboard-stat {
        border: 1px solid rgba(46, 107, 73, 0.12);
        border-radius: 12px;
        padding: 20px;
        background: var(--branco);
        box-shadow: 0 10px 22px rgba(46, 107, 73, 0.08);
    }

    .dashboard-stat .icon {
        font-size: 24px;
        line-height: 1;
        margin-bottom: 8px;
    }

    .dashboard-stat .label {
        color: var(--cinza);
        font-size: 13px;
        font-weight: 500;
        margin-bottom: 4px;
    }

    .dashboard-stat .value {
        color: var(--verde-escuro);
        font-size: 30px;
        font-weight: 700;
        line-height: 1;
        margin-bottom: 12px;
    }

    .dashboard-sections {
        display: grid;
        grid-template-columns: 1.4fr 1fr;
        gap: 16px;
        align-items: start;
    }

    .dashboard-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .dashboard-list li {
        padding: 10px 0;
        border-bottom: 1px solid var(--cinza-claro);
        color: #333;
    }

    .dashboard-list li:last-child {
        border-bottom: none;
    }

    .kpi-inline {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 8px;
        font-size: 13px;
        color: var(--cinza);
    }

    .badge-soft {
        display: inline-flex;
        align-items: center;
        padding: 4px 8px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        background: rgba(46, 107, 73, 0.12);
        color: var(--verde-escuro);
    }

    @media (max-width: 991px) {
        .dashboard-sections {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="dashboard-hero">
    <h1>Dashboard Administrativo</h1>
    <p>Visão geral da operação da KS Oficina com foco em produtos, serviços e controle de estoque.</p>
</div>

<div class="dashboard-grid">
    <div class="dashboard-stat">
        <div class="icon">📦</div>
        <div class="label">Produtos</div>
        <div class="value">{{ $stats['products_total'] }}</div>
        <a href="{{ route('admin.products.index') }}" class="btn btn-primary btn-sm">Gerenciar</a>
    </div>

    <div class="dashboard-stat">
        <div class="icon">🔧</div>
        <div class="label">Serviços</div>
        <div class="value">{{ $stats['services_total'] }}</div>
        <a href="{{ route('admin.services.index') }}" class="btn btn-primary btn-sm">Gerenciar</a>
        <div class="kpi-inline">
            <span>Ativos</span>
            <span class="badge-soft">{{ $stats['services_active'] }}</span>
        </div>
    </div>

    <div class="dashboard-stat">
        <div class="icon">🏷️</div>
        <div class="label">Categorias</div>
        <div class="value">{{ $stats['categories_total'] }}</div>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-primary btn-sm">Gerenciar</a>
    </div>

    <div class="dashboard-stat">
        <div class="icon">🏢</div>
        <div class="label">Fornecedores</div>
        <div class="value">{{ $stats['suppliers_total'] }}</div>
        <a href="{{ route('admin.suppliers.index') }}" class="btn btn-primary btn-sm">Gerenciar</a>
    </div>

    <div class="dashboard-stat">
        <div class="icon">⚠️</div>
        <div class="label">Estoque Baixo</div>
        <div class="value">{{ $stats['low_stock_total'] }}</div>
        <a href="{{ route('admin.products.index') }}" class="btn btn-warning btn-sm">Ver Produtos</a>
    </div>
</div>

<div class="dashboard-sections">
    <div class="card">
        <div class="card-header">
            <h2>Bem-vindo ao Painel Administrativo</h2>
        </div>
        <p style="margin-bottom: 16px; color: var(--cinza);">
            Use o menu lateral para navegar rapidamente pelas áreas de gestão.
        </p>
        <ul class="dashboard-list">
            <li>📦 <strong>Produtos:</strong> Cadastro, preços e estoque.</li>
            <li>🔧 <strong>Serviços:</strong> Catálogo de serviços oferecidos na oficina.</li>
            <li>🏷️ <strong>Categorias:</strong> Organização dos produtos.</li>
            <li>🏢 <strong>Fornecedores:</strong> Gestão de parceiros e abastecimento.</li>
            <li>🌐 <strong>Ver Site:</strong> Experiência pública do cliente final.</li>
        </ul>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Indicadores de Serviços</h2>
        </div>
        <div class="kpi-inline" style="margin-top: 0;">
            <span>Total de serviços cadastrados</span>
            <span class="badge-soft">{{ $stats['services_total'] }}</span>
        </div>
        <div class="kpi-inline">
            <span>Serviços ativos no site</span>
            <span class="badge-soft">{{ $stats['services_active'] }}</span>
        </div>
        <div class="kpi-inline">
            <span>Serviços inativos</span>
            <span class="badge-soft">{{ $stats['services_total'] - $stats['services_active'] }}</span>
        </div>

        <a href="{{ route('admin.services.index') }}" class="btn btn-primary" style="margin-top: 16px; width: 100%; text-align: center;">
            Ir para gestão de serviços
        </a>
    </div>
</div>

@if($stats['low_stock_total'] > 0)
    <div class="card" style="margin-top: 18px; border-left: 4px solid #ffc107;">
        <div class="card-header">
            <h2>⚠️ Produtos com Estoque Baixo</h2>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>Produto</th>
                    <th>Categoria</th>
                    <th>Estoque Atual</th>
                    <th>Estoque Mínimo</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lowStockProducts as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category?->name ?? 'Sem categoria' }}</td>
                        <td><span class="badge-soft">{{ $product->stock_quantity }}</span></td>
                        <td>{{ $product->min_stock }}</td>
                        <td>
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-warning btn-sm">Editar</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
