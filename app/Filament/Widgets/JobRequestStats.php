<?php

namespace App\Filament\Widgets;

use App\Models\JobRequest;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Carbon\Carbon;

class JobRequestStats extends StatsOverviewWidget
{
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 'full';
    protected function getStats(): array
    {
        $thisMonth = Carbon::now()->startOfMonth();
        
        $totalKebutuhanThisMonth = JobRequest::where('created_at', '>=', $thisMonth)->sum('quantity');
        $totalTerpenuhi = JobRequest::where('status', 'terpenuhi')->sum('quantity');
        $totalAktif = JobRequest::whereIn('status', ['baru', 'proses'])->sum('quantity');

        return [
            Stat::make('Kebutuhan Bulan Ini', $totalKebutuhanThisMonth)
                ->description('Total orang yang dibutuhkan bulan ini')
                ->descriptionIcon('heroicon-m-users')
                ->chart([3, 10, 5, 14, 8, $totalKebutuhanThisMonth])
                ->color('primary'),
            Stat::make('Sedang Diproses', $totalAktif)
                ->description('Total kebutuhan yang sedang aktif/proses')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->chart([7, 3, 12, 5, 20, $totalAktif])
                ->color('warning'),
            Stat::make('Terpenuhi', $totalTerpenuhi)
                ->description('Total kebutuhan yang sudah terpenuhi')
                ->descriptionIcon('heroicon-m-check-badge')
                ->chart([1, 4, 2, 7, 5, $totalTerpenuhi])
                ->color('success'),
        ];
    }
}
