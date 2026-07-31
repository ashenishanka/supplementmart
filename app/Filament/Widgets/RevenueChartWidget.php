<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class RevenueChartWidget extends ChartWidget
{
    protected static ?int $sort = 2;

    protected string $color = 'success';

    protected ?string $heading = 'Revenue — Last 30 Days';

    protected ?string $maxHeight = '260px';

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $days   = collect();
        $labels = [];
        $values = [];

        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $days->put($date, 0);
            $labels[] = now()->subDays($i)->format('d M');
        }

        Order::whereIn('payment_status', ['paid', 'completed'])
            ->where('created_at', '>=', now()->subDays(29)->startOfDay())
            ->selectRaw('DATE(created_at) as date, SUM(total) as revenue')
            ->groupBy('date')
            ->each(function ($row) use (&$days) {
                $days->put($row->date, (float) $row->revenue);
            });

        return [
            'datasets' => [
                [
                    'label'           => 'Revenue (Rs.)',
                    'data'            => $days->values()->all(),
                    'borderColor'     => 'rgb(16,185,129)',
                    'backgroundColor' => 'rgba(16,185,129,0.1)',
                    'fill'            => true,
                    'tension'         => 0.4,
                ],
            ],
            'labels' => $labels,
        ];
    }
}
