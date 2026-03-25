<?php

namespace App\Filament\Widgets;

use App\Models\JobRequest;
use Filament\Widgets\ChartWidget;
use Carbon\Carbon;

class JobRequestChart extends ChartWidget
{
    protected static ?int $sort = 3;
    protected int | string | array $columnSpan = 'full';
    protected ?string $maxHeight = '280px';
    protected ?string $heading = 'Grafik Kebutuhan Tenaga Kerja (6 Bulan Terakhir)';

    protected function getData(): array
    {
        $data = [];
        $labels = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $labels[] = $month->format('M Y');
            
            $sum = JobRequest::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('quantity');
                
            $data[] = $sum;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Total Kebutuhan (Orang)',
                    'data' => $data,
                    'backgroundColor' => '#3b82f6', // Tailwind Blue 500
                    'borderColor' => '#2563eb', // Tailwind Blue 600
                    'borderWidth' => 2,
                    'borderRadius' => 6,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
