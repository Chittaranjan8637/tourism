<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $totalBookings = Booking::count();
        $totalRevenue = Booking::where('status', 'confirmed')->sum('total_amount');
        $activeUsers = User::count();

        $monthlyBookings = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);

            $monthlyBookings[] = Booking::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
        }

        return [
            Stat::make('Total Bookings', $totalBookings)
                ->description('All booking records')
                ->chart($monthlyBookings)
                ->color('primary'),

            Stat::make('Total Revenue', '₹ ' . number_format($totalRevenue, 2))
                ->description('Confirmed bookings only')
                ->color('success'),

            Stat::make('Active Users', $activeUsers)
                ->description('Registered users')
                ->color('warning'),
        ];
    }
}