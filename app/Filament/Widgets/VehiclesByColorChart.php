<?php

namespace App\Filament\Widgets;

use App\Models\Vehicle;
use Filament\Widgets\ChartWidget;

class VehiclesByColorChart extends ChartWidget
{
    protected static ?string $heading = 'Veículos por Cor do Adesivo';
    
    // Define a ordem de exibição no dashboard (opcional)
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        // Busca os dados agrupados por cor
        $data = Vehicle::query()
            ->selectRaw('count(*) as total, sticker_color')
            ->groupBy('sticker_color')
            ->pluck('total', 'sticker_color')
            ->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Veículos',
                    'data' => array_values($data),
                    'backgroundColor' => [
                        '#22c55e', // Verde (se a chave for 'verde')
                        '#eab308', // Amarelo (se a chave for 'amarelo')
                        '#a855f7', // Roxo (se a chave for 'roxo')
                    ],
                    'borderColor' => '#ffffff',
                ],
            ],
            'labels' => array_keys($data), // Ex: ['verde', 'amarelo', 'roxo']
        ];
    }

    protected function getType(): string
    {
        return 'doughnut'; // ou 'pie', 'bar'
    }
}