<?php

namespace App\Console\Commands;

use App\Models\CctvCamera;
use App\Services\CctvFrameCapture;
use App\Services\GeminiCctvAnalyzer;
use Illuminate\Console\Command;
use Throwable;

class AnalyzeCctvCommand extends Command
{
    protected $signature = 'cctv:analyze {--camera= : ID kamera tertentu}';

    protected $description = 'Analisis otomatis snapshot CCTV aktif menggunakan Gemini Vision API dan perbarui status kepadatan.';

    public function handle(CctvFrameCapture $frameCapture, GeminiCctvAnalyzer $analyzer): int
    {
        if (! $analyzer->isConfigured()) {
            $this->error('GEMINI_API_KEY belum diisi di .env.');

            return self::FAILURE;
        }

        $selectedCameras = CctvCamera::where('is_active', true)
            ->when($this->option('camera'), fn ($q, $id) => $q->where('id', $id))
            ->get();

        if ($selectedCameras->isEmpty()) {
            $this->error('Kamera aktif tidak ditemukan.');

            return self::FAILURE;
        }

        $cameras = $selectedCameras->filter(fn (CctvCamera $camera): bool => $frameCapture->supports($camera));
        $unavailable = $selectedCameras->count() - $cameras->count();
        if ($unavailable > 0) {
            $this->warn("{$unavailable} kamera dilewati: sumber tidak didukung untuk analisis otomatis.");
        }

        if ($cameras->isEmpty()) {
            $this->error('Analisis dilewati: tidak ada sumber kamera yang dapat diambil otomatis.');

            return self::FAILURE;
        }

        $analyzed = 0;
        $failed = 0;
        $attempted = 0;
        $consecutiveFailures = 0;
        foreach ($cameras as $camera) {
            $attempted++;
            try {
                $frame = $frameCapture->capture($camera);
                $result = $analyzer->analyzeAndUpdateCamera($camera, $frame['image'], null, $frame['log_source']);
                $analyzed++;
                $consecutiveFailures = 0;

                $this->info("{$camera->name} => Keramaian: {$result['crowd_level']}, Lalin: {$result['traffic_status']} ({$result['estimated_density']}%)");
            } catch (Throwable $e) {
                $failed++;
                $consecutiveFailures++;
                $this->error("Gagal menganalisis {$camera->name}: {$e->getMessage()}");

                $statusCode = (int) $e->getCode();
                if (in_array($statusCode, [401, 403, 404, 429, 500, 502, 503, 504], true) || $consecutiveFailures >= 3) {
                    $this->warn('Batch dihentikan agar tidak mengulang permintaan saat layanan atau kuota Gemini bermasalah.');

                    break;
                }
            }
        }

        $pending = $cameras->count() - $attempted;
        if ($pending > 0) {
            $this->warn("{$pending} kamera belum diproses pada siklus ini.");
        }

        $this->info("Analisis selesai: {$analyzed} berhasil, {$failed} gagal, {$unavailable} tidak didukung dari {$selectedCameras->count()} kamera aktif.");

        return $analyzed > 0 && $failed === 0 && $unavailable === 0 && $pending === 0 ? self::SUCCESS : self::FAILURE;
    }
}
