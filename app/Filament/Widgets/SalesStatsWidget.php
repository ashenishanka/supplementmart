<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\ProductReview;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Schema;

class SalesStatsWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalRevenue  = Order::whereIn('payment_status', ['paid', 'completed'])->sum('total');
        $thisMonth     = Order::whereIn('payment_status', ['paid', 'completed'])
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('total');
        $totalOrders   = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $avgOrder      = Order::whereIn('payment_status', ['paid', 'completed'])->avg('total') ?? 0;

        $pendingReviews = Schema::hasTable('product_reviews')
            ? ProductReview::where('is_approved', false)->count()
            : 0;

        return [
            Stat::make('Total Revenue', 'Rs. ' . number_format((float) $totalRevenue, 2))
                ->description('Rs. ' . number_format((float) $thisMonth, 2) . ' this month')
                ->descriptionColor('success')
                ->color('success'),

            Stat::make('Total Orders', number_format($totalOrders))
                ->description($pendingOrders . ' pending')
                ->descriptionColor($pendingOrders > 0 ? 'warning' : 'gray')
                ->color('info'),

            Stat::make('Avg. Order Value', 'Rs. ' . number_format((float) $avgOrder, 2))
                ->color('primary'),

            Stat::make('Pending Reviews', (string) $pendingReviews)
                ->description($pendingReviews > 0 ? 'Awaiting approval' : 'All caught up!')
                ->descriptionColor($pendingReviews > 0 ? 'warning' : 'success')
                ->color($pendingReviews > 0 ? 'warning' : 'success'),
        ];
    }
}
