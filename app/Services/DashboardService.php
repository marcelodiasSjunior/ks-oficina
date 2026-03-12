<?php

namespace App\Services;

use App\Repositories\DashboardRepository;

class DashboardService
{
    public function __construct(
        private DashboardRepository $dashboardRepository
    ) {}

    public function getDashboardData(): array
    {
        $stats = $this->dashboardRepository->getOverviewStats();
        $lowStockProducts = $this->dashboardRepository->getLowStockProducts();

        return [
            'stats' => $stats,
            'lowStockProducts' => $lowStockProducts,
        ];
    }
}