<?php

namespace App\Console\Commands;

use App\Models\WebVisit;
use App\Services\VisitorTrackingService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;

class PruneBotVisits extends Command
{
    protected $signature = 'visits:prune-bots
                            {--dry-run : Tampilkan daftar kunjungan bot yang terdeteksi tanpa menghapus data}
                            {--force : Hapus langsung tanpa konfirmasi interaktif}';

    protected $description = 'Audit dan bersihkan record kunjungan bot, scanner, dan IP datacenter/proxy lama dari tabel web_visits';

    public function handle(VisitorTrackingService $trackingService): int
    {
        if (! Schema::hasTable('web_visits')) {
            $this->error('Tabel web_visits tidak ditemukan.');

            return self::FAILURE;
        }

        $total = WebVisit::query()->count();
        if ($total === 0) {
            $this->info('Tabel web_visits masih kosong.');

            return self::SUCCESS;
        }

        $this->info("Memindai {$total} record kunjungan pada tabel web_visits...");

        $botIds = [];
        $rows = [];
        $hasIspColumn = Schema::hasColumn('web_visits', 'isp');
        $isDryRun = (bool) $this->option('dry-run');
        $enrichedCount = 0;

        WebVisit::query()->orderBy('id')->chunkById(200, function ($visits) use (
            $trackingService,
            &$botIds,
            &$rows,
            $hasIspColumn,
            $isDryRun,
            &$enrichedCount
        ): void {
            foreach ($visits as $visit) {
                $reason = $trackingService->detectBotReasonFromUserAgent((string) ($visit->user_agent ?? ''));

                if ($reason === null && is_string($visit->ip_address) && $visit->ip_address !== '') {
                    $geo = $trackingService->resolveGeoInfo($visit->ip_address);

                    if ($geo['is_datacenter']) {
                        $reason = $geo['reason'] ?? 'IP Datacenter/Proxy';
                    } elseif (! $isDryRun && $hasIspColumn && empty($visit->isp) && ! empty($geo['isp'])) {
                        $visit->update(['isp' => $geo['isp']]);
                        $enrichedCount++;
                    }
                }

                if ($reason !== null) {
                    $botIds[] = $visit->id;
                    $rows[] = [
                        $visit->id,
                        optional($visit->visited_at)->timezone('Asia/Jakarta')->format('d M Y H:i:s') ?? '-',
                        $visit->ip_address ?? '-',
                        $visit->location ?? '-',
                        $visit->browser ?? '-',
                        $reason,
                    ];
                }
            }
        });

        $botCount = count($botIds);
        $humanCount = $total - $botCount;

        if ($botCount === 0) {
            $this->info("Tidak ditemukan record bot/datacenter. Seluruh {$total} kunjungan valid.");

            return self::SUCCESS;
        }

        $this->table(
            ['ID', 'Waktu (WIB)', 'IP Address', 'Lokasi', 'Browser', 'Alasan Deteksi'],
            $rows
        );

        $this->warn("Terdeteksi {$botCount} kunjungan bot/datacenter (dan {$humanCount} kunjungan manusia asli).");

        if ($isDryRun) {
            $this->line('Mode --dry-run aktif: tidak ada data yang dihapus. Jalankan ulang tanpa --dry-run untuk membersihkan.');

            return self::SUCCESS;
        }

        if (! $this->option('force') && ! $this->confirm("Hapus {$botCount} record bot tersebut dari web_visits?", false)) {
            $this->info('Pembersihan dibatalkan.');

            return self::SUCCESS;
        }

        $deleted = WebVisit::query()->whereIn('id', $botIds)->delete();
        $this->info("Berhasil menghapus {$deleted} record bot/datacenter. Tersisa {$humanCount} kunjungan asli.");

        if ($enrichedCount > 0) {
            $this->info("Bonus: {$enrichedCount} kunjungan asli lama berhasil dilengkapi informasi ISP-nya.");
        }

        return self::SUCCESS;
    }
}
