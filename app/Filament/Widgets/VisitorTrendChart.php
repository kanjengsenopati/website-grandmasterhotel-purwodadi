<?php

namespace App\Filament\Widgets;

use App\Models\WebVisit;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Schema;

class VisitorTrendChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected ?string $heading = 'Trend Pengunjung Website';

    protected ?string $maxHeight = '260px';

    protected ?string $pollingInterval = '30s';

    public ?string $filter = '7d';

    public function getDescription(): ?string
    {
        $days = $this->resolveDays();
        $tz = 'Asia/Jakarta';
        $startUtc = Carbon::now($tz)->subDays($days - 1)->startOfDay()->utc();

        if (! Schema::hasTable('web_visits')) {
            return 'Data kunjungan real-time halaman publik';
        }

        $totalVisits = WebVisit::query()->where('visited_at', '>=', $startUtc)->count();
        $uniqueIps = WebVisit::query()->where('visited_at', '>=', $startUtc)->distinct('ip_address')->count('ip_address');
        $rangeLabel = $this->getFilters()[$this->filter ?? '7d'] ?? '1 Minggu';

        return "Total {$totalVisits} kunjungan real ({$uniqueIps} IP unik) • {$rangeLabel} terakhir";
    }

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
        $days = $this->resolveDays();
        $tz = 'Asia/Jakarta';
        $todayLocal = Carbon::now($tz)->startOfDay();
        $startUtc = $todayLocal->copy()->subDays($days - 1)->utc();

        $countsByDate = [];
        if (Schema::hasTable('web_visits')) {
            $visits = WebVisit::query()
                ->where('visited_at', '>=', $startUtc)
                ->get(['visited_at']);

            foreach ($visits as $visit) {
                if (! $visit->visited_at) {
                    continue;
                }
                $dayKey = $visit->visited_at->copy()->timezone($tz)->format('Y-m-d');
                $countsByDate[$dayKey] = ($countsByDate[$dayKey] ?? 0) + 1;
            }
        }

        $labels = [];
        $values = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = $todayLocal->copy()->subDays($i);
            $key = $date->format('Y-m-d');
            $labels[] = $days <= 7 ? $date->translatedFormat('D, d M') : $date->translatedFormat('d M');
            $values[] = (int) ($countsByDate[$key] ?? 0);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Kunjungan Real',
                    'data' => $values,
                    'borderColor' => '#3B82F6',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.14)',
                    'fill' => true,
                    'tension' => 0.35,
                    'pointRadius' => $days <= 14 ? 4 : 2,
                    'pointBackgroundColor' => '#1E3A8A',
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

    private function resolveDays(): int
    {
        return match ($this->filter) {
            '30d' => 30,
            '90d' => 90,
            default => 7,
        };
    }
}
