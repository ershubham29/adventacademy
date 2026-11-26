<?php

namespace App\Filament\Widgets;

use App\Models\Enquiry;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class EnquiryStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $trend = collect(range(13, 0))->map(fn ($d) => Enquiry::whereDate('created_at', today()->subDays($d))->count())->all();

        return [
            Stat::make('New (not yet contacted)', Enquiry::where('status', 'new')->count())
                ->color('warning')->icon('heroicon-o-bell-alert'),
            Stat::make('Today', Enquiry::whereDate('created_at', today())->count())
                ->description('Last 14 days')->chart($trend)->color('primary'),
            Stat::make('This month', Enquiry::where('created_at', '>=', now()->startOfMonth())->count())
                ->icon('heroicon-o-calendar'),
            Stat::make('Admitted', Enquiry::where('status', 'admitted')->count())
                ->description('All time, from '.Enquiry::count().' enquiries')->color('success')->icon('heroicon-o-academic-cap'),
        ];
    }
}
