<?php

namespace App\Filament\Widgets;

use App\Models\WebVisit;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class VisitorTrendChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected ?string $heading = 'Trend Pengunjung Website';

    protected ?string $description = 'Statistik kunjungan halaman publik Grand Master Hotel Purwodadi';

    protected ?string $maxHeight = '260px';

    public ?string $filter = '7d';

    protected function getFilters(): ?array
    {
        return [
            '7d' => '1 Minggu',
            '30d' => '1 Bulan',
            '90d' => '3 Bulan',
        ];
    }

    protected function getData(): array
    {
        $days = match ($this->filter) {
            '30d' => 30,
            '90d' => 90,
            default => 7,
        };

        $startDate = now()->subDays($days - 1)->startOfDay();

        $countsByDate = collect();
        if (Schema::hasTable('web_visits')) {
            $countsByDate = WebVisit::query()
                ->select(DB::raw('DATE(visited_at) as visit_date'), DB::raw('COUNT(*) as total'))
                ->where('visited_at', '>=', $startDate)
                ->groupBy('visit_date')
                ->pluck('total', 'visit_date');
        }

        $labels = [];
        $values = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $key = $date->format('Y-m-d');
            $labels[] = $days <= 7 ? $date->translatedFormat('D, d M') : $date->translatedFormat('d M');
            $values[] = (int) ($countsByDate[$key] ?? 0);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Pengunjung',
                    'data' => $values,
                    'borderColor' => '#D95D24',
                    'backgroundColor' => 'rgba(217, 93, 36, 0.14)',
                    'fill' => true,
                    'tension' => 0.35,
                    'pointRadius' => $days <= 14 ? 4 : 2,
                    'pointBackgroundColor' => '#D95D24',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'min' => 0,
                    'beginAtZero' => true,
                    'suggestedMax' => 10,
                    'ticks' => [
                        'precision' => 0,
                    ],
                ],
            ],
        ];
    }
}
