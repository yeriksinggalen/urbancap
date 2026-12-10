<?php

namespace App\Services;

use App\Models\CctvCamera;
use App\Models\CrowdLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use RuntimeException;

class GeminiCctvAnalyzer
{
    public function isConfigured(): bool
    {
        return filled(config('services.gemini.api_key'));
    }

    /**
     * Analyze a CCTV frame (base64) or snapshot URL using Gemini Vision API
     * and update the camera status + crowd_logs.
     *
     * @return array{
     *     crowd_level: string,
     *     traffic_status: string,
     *     estimated_density: int,
     *     human_count_estimate: int,
     *     vehicle_count_estimate: int,
     *     notes: string,
     *     decision_recommendation: string
     * }
     */
    public function analyzeAndUpdateCamera(
        CctvCamera $camera,
        string $imageBinary,
        ?int $verifierId = null,
        string $source = 'ai_snapshot',
    ): array {
        $apiKey = config('services.gemini.api_key');
        if (! filled($apiKey)) {
            throw new RuntimeException('GEMINI_API_KEY belum dikonfigurasi pada file .env.');
        }

        $imageInfo = strlen($imageBinary) > 5 * 1024 * 1024 ? false : @getimagesizefromstring($imageBinary);
        $mimeType = $imageInfo['mime'] ?? null;
        if (! in_array($mimeType, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            throw new RuntimeException('Analisis memerlukan gambar JPG, PNG, atau WebP berukuran maksimal 5 MB. Tautan pemutar video tidak dapat digunakan sebagai snapshot.');
        }

        $model = config('services.gemini.model', 'gemini-3.8-flash');
        $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

        $prompt = <<<PROMPT
Anda adalah sistem analisis CCTV Smart Tourism untuk lokasi "{$camera->name}" di DKI Jakarta.
Amati gambar frame kamera CCTV ini dan hitung estimasi kepadatan manusia (pejalan kaki/wisatawan) serta kendaraan (mobil, motor, bus).
Jika kondisi tidak dapat dinilai karena frame kosong, buram, atau menampilkan pesan kesalahan, kembalikan {"unusable_frame": true}.

Klasifikasikan hasilnya ke dalam JSON dengan skema persis berikut:
- crowd_level: salah satu dari "sepi", "sedang", "padat", "sangat_padat"
- traffic_status: salah satu dari "lancar", "padat", "macet"
- estimated_density: angka persentase 0 sampai 100
- human_count_estimate: perkiraan jumlah orang terlihat (integer >= 0)
- vehicle_count_estimate: perkiraan jumlah kendaraan terlihat (integer >= 0)
- notes: ringkasan singkat kondisi keramaian dan lalu lintas dalam Bahasa Indonesia (maksimal 2 kalimat)
- decision_recommendation: saran praktis untuk wisatawan dalam Bahasa Indonesia, misalnya jam kunjung alternatif atau saran memakai KRL/TransJakarta (maksimal 2 kalimat)
PROMPT;

        $payload = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt],
                        [
                            'inline_data' => [
                                'mime_type' => $mimeType,
                                'data' => base64_encode($imageBinary),
                            ],
                        ],
                    ],
                ],
            ],
            'generationConfig' => [
                'temperature' => 0.2,
                'responseMimeType' => 'application/json',
            ],
        ];

        $response = null;
        for ($attempt = 0; $attempt < 2; $attempt++) {
            $response = Http::withHeaders(['x-goog-api-key' => $apiKey])
                ->connectTimeout(5)
                ->timeout(30)
                ->post($endpoint, $payload);

            if (! in_array($response->status(), [500, 502, 503, 504], true) || $attempt === 1) {
                break;
            }

            usleep(800_000);
        }

        if (! $response->successful()) {
            $reason = match ($response->status()) {
                401, 403 => 'Periksa konfigurasi dan izin akses Gemini.',
                404 => 'Model Gemini yang dikonfigurasi tidak dapat diakses.',
                429 => 'Kuota atau batas permintaan Gemini tercapai.',
                default => 'Coba ulangi analisis setelah layanan tersedia.',
            };
            $providerMessage = data_get($response->json(), 'error.message');
            $providerDetail = is_string($providerMessage) ? ' Detail: '.mb_substr($providerMessage, 0, 300) : '';

            throw new RuntimeException("Analisis Gemini gagal (HTTP {$response->status()}). {$reason}{$providerDetail}", $response->status());
        }

        $rawText = data_get($response->json(), 'candidates.0.content.parts.0.text');
        $decoded = json_decode((string) $rawText, true);

        if (! is_array($decoded)) {
            throw new RuntimeException('Respons Gemini API tidak berbentuk JSON yang valid.');
        }

        if (($decoded['unusable_frame'] ?? false) === true) {
            throw new RuntimeException('Kondisi CCTV tidak dapat dinilai dari gambar ini. Gunakan tangkapan layar yang jelas.');
        }

        $validator = Validator::make($decoded, [
            'crowd_level' => ['required', 'string', Rule::in(['sepi', 'sedang', 'padat', 'sangat_padat'])],
            'traffic_status' => ['required', 'string', Rule::in(['lancar', 'padat', 'macet'])],
            'estimated_density' => ['required', 'numeric', 'between:0,100'],
            'human_count_estimate' => ['required', 'int', 'min:0'],
            'vehicle_count_estimate' => ['required', 'int', 'min:0'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'decision_recommendation' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($validator->fails()) {
            throw new RuntimeException('Gemini belum menghasilkan analisis yang lengkap. Status kamera belum diperbarui.');
        }

        $result = [
            'crowd_level' => $decoded['crowd_level'],
            'traffic_status' => $decoded['traffic_status'],
            'estimated_density' => (int) round((float) $decoded['estimated_density']),
            'human_count_estimate' => (int) $decoded['human_count_estimate'],
            'vehicle_count_estimate' => (int) $decoded['vehicle_count_estimate'],
            'notes' => (string) ($decoded['notes'] ?? 'Analisis otomatis frame CCTV oleh Gemini AI.'),
            'decision_recommendation' => (string) ($decoded['decision_recommendation'] ?? ''),
        ];

        $logNotes = sprintf(
            '[AI Gemini] Orang: ~%d, Kendaraan: ~%d. %s',
            $result['human_count_estimate'],
            $result['vehicle_count_estimate'],
            $result['notes']
        );

        $analysisTime = now();
        DB::transaction(function () use ($camera, $result, $logNotes, $verifierId, $source, $model, $analysisTime): void {
            $camera->update([
                'current_crowd_level' => $result['crowd_level'],
                'current_traffic_status' => $result['traffic_status'],
                'decision_recommendation' => $result['decision_recommendation'],
                'last_verified_at' => $analysisTime,
            ]);

            CrowdLog::create([
                'cctv_camera_id' => $camera->id,
                'verified_by' => $verifierId,
                'crowd_level' => $result['crowd_level'],
                'traffic_status' => $result['traffic_status'],
                'estimated_density' => $result['estimated_density'],
                'human_count_estimate' => $result['human_count_estimate'],
                'vehicle_count_estimate' => $result['vehicle_count_estimate'],
                'ai_model_used' => $model,
                'analysis_source' => $source,
                'notes' => $logNotes,
                'decision_recommendation' => $result['decision_recommendation'],
                'recorded_at' => $analysisTime,
            ]);
        });

        return $result;
    }
}
