<?php

namespace App\Services;

use App\Models\Accommodation;
use App\Models\Area;
use App\Models\CctvCamera;
use App\Models\Destination;
use App\Models\TransportHub;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class JackChatbotService
{
    /**
     * Get live congestion / high-crowd alerts from the database.
     */
    public function getCongestionAlerts(): Collection
    {
        return CctvCamera::with(['area', 'destination', 'transportHub'])
            ->where('is_active', true)
            ->where('last_verified_at', '>=', now()->subMinutes(CctvCamera::ANALYSIS_FRESHNESS_MINUTES))
            ->where(function ($q) {
                $q->whereIn('current_traffic_status', ['macet', 'padat'])
                    ->orWhereIn('current_crowd_level', ['padat', 'sangat_padat']);
            })
            ->orderByRaw("CASE WHEN current_traffic_status = 'macet' THEN 1 WHEN current_crowd_level = 'sangat_padat' THEN 2 WHEN current_crowd_level = 'padat' THEN 3 ELSE 4 END")
            ->get()
            ->map(function (CctvCamera $cam) {
                $isSevere = $cam->current_traffic_status === 'macet' || $cam->current_crowd_level === 'sangat_padat';

                return [
                    'camera_id' => $cam->id,
                    'code' => $cam->jakcctv_code,
                    'name' => $cam->name,
                    'area' => $cam->area?->name ?? 'Jakarta',
                    'crowd_level' => $cam->current_crowd_level,
                    'traffic_status' => $cam->current_traffic_status,
                    'severity' => $isSevere ? 'high' : 'medium',
                    'recommendation' => $cam->decision_recommendation,
                ];
            })
            ->values();
    }

    /**
     * Answer a user question using Gemini (if configured) or deterministic DB-backed intelligence.
     */
    public function answer(string $message, string $locale = 'id'): array
    {
        $context = $this->buildDatabaseContext();
        $apiKey = config('services.gemini.api_key');

        if (! empty($apiKey)) {
            $geminiReply = $this->askGemini($message, $context, $locale, $apiKey);
            if ($geminiReply !== null) {
                return [
                    'reply' => $geminiReply,
                    'source' => 'gemini',
                    'cameras' => $this->findRelevantCameras($message),
                ];
            }
        }

        return [
            'reply' => $this->fallbackAnswer($message, $context, $locale),
            'source' => 'database',
            'cameras' => $this->findRelevantCameras($message),
        ];
    }

    private function buildDatabaseContext(): array
    {
        $areas = Area::all(['id', 'name', 'slug', 'description', 'is_pilot']);
        $cameras = CctvCamera::with(['area', 'destination', 'transportHub', 'crowdLogs' => fn ($q) => $q->limit(1)])
            ->where('is_active', true)
            ->get();
        $analysisCutoff = now()->subMinutes(CctvCamera::ANALYSIS_FRESHNESS_MINUTES);
        $freshCameras = $cameras->filter(fn (CctvCamera $camera) => $camera->last_verified_at !== null && $camera->last_verified_at >= $analysisCutoff)
            ->keyBy('id');
        $destinations = Destination::with(['area', 'accessibilityProfile', 'transportHubs'])->get();
        $hubs = TransportHub::with(['cctvCameras'])->get();
        $accommodations = Accommodation::with(['area', 'otaLinks'])->get();

        return compact('areas', 'cameras', 'freshCameras', 'destinations', 'hubs', 'accommodations');
    }

    private function askGemini(string $message, array $context, string $locale, string $apiKey): ?string
    {
        $configuredModel = config('services.gemini.model', 'gemini-3.8-flash');
        $models = array_values(array_unique([$configuredModel, 'gemini-3.8-flash', 'gemini-3.7-flash', 'gemini-3.6-flash', 'gemini-3.5-flash-lite']));
        $langHint = $locale === 'en' ? 'Respond in English.' : 'Jawab dalam Bahasa Indonesia yang ramah dan ringkas.';

        $snapshot = [
            'areas' => $context['areas']->map(fn ($a) => [
                'name' => $a->name,
                'pilot' => $a->is_pilot,
                'description' => $a->description,
            ]),
            'cctv_cameras' => $context['freshCameras']->values()->map(fn ($c) => [
                'id' => $c->id,
                'code' => $c->jakcctv_code,
                'name' => $c->name,
                'area' => $c->area?->name,
                'crowd_level' => $c->current_crowd_level,
                'traffic_status' => $c->current_traffic_status,
                'recommendation' => $c->decision_recommendation,
                'latest_density' => $c->crowdLogs->first()?->estimated_density,
            ]),
            'destinations' => $context['destinations']->map(fn ($d) => [
                'name' => $d->name,
                'area' => $d->area?->name,
                'category' => $d->category,
                'address' => $d->address,
                'opening_hours' => $d->opening_hours,
                'ticket_info' => $d->ticket_info,
                'accessibility' => $d->accessibilityProfile ? [
                    'wheelchair_ramp' => $d->accessibilityProfile->wheelchair_ramp,
                    'accessible_toilet' => $d->accessibilityProfile->accessible_toilet,
                    'tactile_paving' => $d->accessibilityProfile->tactile_paving,
                    'elevator_access' => $d->accessibilityProfile->elevator_access,
                    'audio_guide' => $d->accessibilityProfile->audio_guide,
                    'braille_info' => $d->accessibilityProfile->braille_info,
                    'notes' => $d->accessibilityProfile->accessibility_notes,
                ] : null,
            ]),
            'transport_hubs' => $context['hubs']->map(fn ($h) => [
                'name' => $h->name,
                'mode' => $h->mode_type,
                'corridor' => $h->corridor_or_line,
                'address' => $h->address,
                'operating_hours' => $h->operating_hours,
                'step_free' => $h->is_wheelchair_accessible,
                'notes' => $h->accessibility_notes,
            ]),
            'accommodations' => $context['accommodations']->map(fn ($acc) => [
                'name' => $acc->name,
                'type' => $acc->type,
                'stars' => $acc->star_rating,
                'address' => $acc->address,
                'price_range' => $acc->price_range_label,
                'step_free' => $acc->is_wheelchair_accessible,
                'ota' => $acc->otaLinks->map(fn ($o) => "{$o->platform_name} ({$o->rating_score})"),
            ]),
        ];

        $systemPrompt = "Kamu adalah Jack, asisten virtual & avatar interaktif Jakarta Smart Tourism City. "
            . "Platform ini mencakup SELURUH kawasan wisata Jakarta: Kawasan Kota Tua, Kawasan Monas & MH Thamrin, Kawasan Senayan & GBK, Kawasan Blok M & Taman Literasi — bukan hanya Kota Tua. "
            . "Selain kawasan wisata, platform ini juga memantau koridor non-pariwisata aktif di DKI Jakarta: "
            . "Koridor Gatot Subroto & Semanggi, Jakarta Barat (S. Parman & Grogol), Jakarta Pusat (Cideng, Benhil & Mas Mansyur), dan Jakarta Selatan (Manggarai & Palmerah). "
            . "Jawab semua pertanyaan pengguna HANYA berdasarkan data di bawah ini. "
            . "Untuk kondisi keramaian dan lalu lintas saat ini, gunakan hasil CCTV yang tersedia pada cctv_cameras. "
            . "Jika daftar itu kosong, jelaskan bahwa data terkini belum tersedia. "
            . "Jangan mengarang data di luar konteks. Jangan pernah gunakan kata 'disabilitas' atau 'difabel' pada jawaban publik (gunakan 'ramah kursi roda & stroller' atau 'akses mudah'). "
            . "Untuk pertanyaan transportasi, berikan info hub yang relevan dengan destinasi/area yang ditanya "
            . "(Kota Tua → KRL+TransJakarta, Monas → TransJakarta+MRT Bundaran HI, GBK/Senayan → MRT Istora/TransJakarta Koridor 9, Blok M → MRT Blok M BCA, "
            . "Gatot Subroto/Semanggi → TransJakarta Koridor 6/9, S. Parman/Grogol → TransJakarta Koridor 3/8, Manggarai → KRL Manggarai). "
            . "{$langHint}\n\nDATA WEBSITE & DATABASE:\n" . json_encode($snapshot, JSON_UNESCAPED_UNICODE);

        foreach ($models as $model) {
            try {
                $response = Http::timeout(20)->post(
                    "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}",
                    [
                        'contents' => [
                            ['role' => 'user', 'parts' => [['text' => $systemPrompt . "\n\nPertanyaan User: " . $message]]],
                        ],
                        'generationConfig' => [
                            'temperature' => 0.3,
                            'maxOutputTokens' => 700,
                        ],
                    ]
                );

                if ($response->successful()) {
                    $text = $response->json('candidates.0.content.parts.0.text');
                    if (is_string($text) && trim($text) !== '') {
                        return trim($text);
                    }
                }
            } catch (\Throwable $e) {
                Log::warning("Jack Gemini ({$model}) fallback triggered: " . $e->getMessage());
            }
        }

        return null;
    }

    private function fallbackAnswer(string $message, array $context, string $locale): string
    {
        $q = Str::lower($message);
        $isEn = $locale === 'en';

        // 1. Traffic / Congestion / CCTV status
        if (Str::contains($q, ['macet', 'padat', 'ramai', 'sepi', 'lalu lintas', 'lalin', 'cctv', 'traffic', 'crowd', 'busy', 'alert', 'kondisi'])) {
            $alerts = $context['freshCameras']->filter(fn ($c) => in_array($c->current_traffic_status, ['macet', 'padat']) || in_array($c->current_crowd_level, ['padat', 'sangat_padat']));
            $clear = $context['freshCameras']->filter(fn ($c) => $c->current_traffic_status === 'lancar' && in_array($c->current_crowd_level, ['sepi', 'sedang']));

            $lines = [];
            if ($alerts->isNotEmpty()) {
                $lines[] = $isEn
                    ? "⚠️ **Active Traffic & Crowd Alerts ({$alerts->count()} points):**"
                    : "⚠️ **Peringatan Area Padat / Macet ({$alerts->count()} titik):**";
                foreach ($alerts as $cam) {
                    $lines[] = "• **{$cam->name}** — Keramaian: `" . strtoupper(str_replace('_', ' ', $cam->current_crowd_level)) . "` | Lalin: `{$cam->current_traffic_status}`. " . ($cam->decision_recommendation ? "_{$cam->decision_recommendation}_" : '');
                }
            }
            if ($clear->isNotEmpty()) {
                $lines[] = '';
                $lines[] = $isEn
                    ? "✅ **Smooth & Comfortable Areas ({$clear->count()} points):**"
                    : "✅ **Area Lancar & Nyaman ({$clear->count()} titik):**";
                foreach ($clear->take(4) as $cam) {
                    $lines[] = "• **{$cam->name}** ({$cam->current_crowd_level}, {$cam->current_traffic_status})";
                }
            }

            if ($lines === []) {
                return $isEn
                    ? 'Current CCTV data is unavailable for assessing traffic and crowd conditions.'
                    : 'Data CCTV terkini belum tersedia untuk menilai kondisi lalu lintas dan keramaian.';
            }

            return implode("\n", $lines);
        }

        // 2. Specific Destination / Ticket / Hours
        $matchedDest = $context['destinations']->filter(function ($d) use ($q) {
            $name = Str::lower($d->name);
            return Str::contains($q, explode(' ', str_replace(['(', ')'], '', $name)))
                || (Str::contains($q, 'monas') && Str::contains($name, 'monas'))
                || (Str::contains($q, 'fatahillah') && Str::contains($name, 'fatahillah'))
                || (Str::contains($q, 'bank indonesia') && Str::contains($name, 'bank indonesia'))
                || (Str::contains($q, 'kali besar') && Str::contains($name, 'kali besar'))
                || (Str::contains($q, 'bundaran hi') && Str::contains($name, 'bundaran hi'))
                || (Str::contains($q, 'gbk') && Str::contains($name, 'gbk'))
                || (Str::contains($q, 'senayan') && Str::contains($name, 'senayan'))
                || (Str::contains($q, 'literasi') && Str::contains($name, 'literasi'))
                || (Str::contains($q, 'blok m') && Str::contains($name, 'blok m'));
        });

        if ($matchedDest->isNotEmpty() || Str::contains($q, ['destinasi', 'wisata', 'museum', 'tiket', 'jam buka', 'destination', 'ticket', 'hours', 'visit'])) {
            $targets = $matchedDest->isNotEmpty() ? $matchedDest : $context['destinations'];
            $lines = [$isEn ? "🏛️ **Jakarta Destinations Information:**" : "🏛️ **Informasi Destinasi Wisata:**"];
            foreach ($targets as $d) {
                $lines[] = "• **{$d->name}** ({$d->area?->name})\n  📍 {$d->address} | 🕐 {$d->opening_hours} | 🎟️ {$d->ticket_info}";
            }
            return implode("\n", $lines);
        }

        // 3. Transport Hubs
        if (Str::contains($q, ['transport', 'krl', 'mrt', 'transjakarta', 'jaklingko', 'halte', 'stasiun', 'bus', 'kereta', 'rute', 'station', 'transit'])) {
            $lines = [$isEn ? "🚆 **Public Transport Hubs & Access:**" : "🚆 **Panduan Moda Transportasi Umum:**"];
            foreach ($context['hubs'] as $h) {
                $access = $h->is_wheelchair_accessible ? ($isEn ? 'Step-Free' : 'Akses Mudah') : ($isEn ? 'Standard' : 'Reguler');
                $lines[] = "• **{$h->name}** (`" . strtoupper($h->mode_type) . "`) — {$h->corridor_or_line}\n  🕐 " . ($h->operating_hours ?? '05:00 – 23:00') . " | ♿ {$access}";
            }
            return implode("\n", $lines);
        }

        // 4. Inclusive Facilities
        if (Str::contains($q, ['inklusif', 'fasilitas', 'kursi roda', 'stroller', 'toilet', 'lift', 'ramp', 'guiding', 'braille', 'audio', 'ramah', 'inclusive', 'wheelchair', 'elevator', 'facility'])) {
            $lines = [$isEn ? "♿ **Inclusive & Comfort Facilities:**" : "♿ **Fasilitas Inklusif & Kenyamanan Pengunjung:**"];
            foreach ($context['destinations'] as $d) {
                $a = $d->accessibilityProfile;
                if (! $a) continue;
                $badges = array_filter([
                    $a->wheelchair_ramp ? 'Jalur Landai' : null,
                    $a->accessible_toilet ? 'Toilet Nyaman' : null,
                    $a->tactile_paving ? 'Guiding Block' : null,
                    $a->elevator_access ? 'Lift' : null,
                    $a->audio_guide ? 'Panduan Audio' : null,
                    $a->braille_info ? 'Info Huruf Timbul' : null,
                ]);
                $lines[] = "• **{$d->name}**: " . implode(', ', $badges) . ($a->accessibility_notes ? "\n  _{$a->accessibility_notes}_" : '');
            }
            return implode("\n", $lines);
        }

        // 5. Accommodations / Hotels / OTA
        if (Str::contains($q, ['hotel', 'akomodasi', 'menginap', 'penginapan', 'hostel', 'harga', 'agoda', 'traveloka', 'tripadvisor', 'stay', 'accommodation', 'price'])) {
            $lines = [$isEn ? "🏨 **Recommended Accommodations & OTA:**" : "🏨 **Rekomendasi Akomodasi & Pemesanan:**"];
            foreach ($context['accommodations'] as $acc) {
                $otas = $acc->otaLinks->map(fn ($o) => "{$o->platform_name} ({$o->rating_score}★)")->implode(', ');
                $lines[] = "• **{$acc->name}** ({$acc->star_rating}★) — {$acc->price_range_label}\n  📍 {$acc->address}\n  🔗 {$otas}";
            }
            return implode("\n", $lines);
        }

        // 6. General Summary / Greeting
        $totalCams = $context['cameras']->count();
        $alertCount = $context['freshCameras']->filter(fn ($c) => in_array($c->current_traffic_status, ['macet', 'padat']) || in_array($c->current_crowd_level, ['padat', 'sangat_padat']))->count();
        $totalDest = $context['destinations']->count();
        $totalHubs = $context['hubs']->count();

        if ($isEn) {
            return "Hi! I'm **Jack**, your Jakarta Smart Tourism assistant. 👋\n"
                . "Currently monitoring **{$totalCams} live CCTVs** ({$alertCount} crowded/congested alerts), **{$totalDest} destinations**, **{$totalHubs} transit hubs**, and inclusive facilities.\n\n"
                . "Ask me about:\n• Which areas are congested or smooth\n• Monas, Kota Tua, GBK, or Blok M details\n• KRL, MRT, TransJakarta & JakLingko routes\n• Step-free & family-friendly facilities\n• Hotels & OTA links";
        }

        return "Halo! Saya **Jack**, asisten pintar Jakarta Smart Tourism. 👋\n"
            . "Saat ini saya memantau **{$totalCams} kamera CCTV** ({$alertCount} titik padat/macet), **{$totalDest} destinasi wisata**, **{$totalHubs} hub transportasi**, serta fasilitas inklusif & akomodasi.\n\n"
            . "Silakan tanyakan apa saja, misalnya:\n• \"Area mana yang sedang macet atau padat?\"\n• \"Info tiket dan jam buka Monas / Museum Fatahillah\"\n• \"Rute KRL, MRT, atau TransJakarta terdekat\"\n• \"Destinasi yang ramah kursi roda & stroller\"\n• \"Rekomendasi hotel di sekitar Kota Tua\"";
    }

    private function findRelevantCameras(string $message): array
    {
        $q = Str::lower($message);

        if (Str::contains($q, ['macet', 'padat', 'alert', 'ramai', 'traffic', 'crowd'])) {
            return $this->getCongestionAlerts()->take(4)->map(fn ($a) => [
                'id' => $a['camera_id'],
                'name' => $a['name'],
                'crowd_level' => $a['crowd_level'],
                'traffic_status' => $a['traffic_status'],
            ])->all();
        }

        $analysisCutoff = now()->subMinutes(CctvCamera::ANALYSIS_FRESHNESS_MINUTES);

        return CctvCamera::where('is_active', true)
            ->get()
            ->filter(function (CctvCamera $cam) use ($q) {
                foreach (explode(' ', Str::lower($cam->name)) as $word) {
                    if (strlen($word) >= 4 && Str::contains($q, $word)) {
                        return true;
                    }
                }
                return false;
            })
            ->take(3)
            ->map(function (CctvCamera $cam) use ($analysisCutoff) {
                $isFresh = $cam->last_verified_at !== null && $cam->last_verified_at >= $analysisCutoff;

                return [
                    'id' => $cam->id,
                    'name' => $cam->name,
                    'crowd_level' => $isFresh ? $cam->current_crowd_level : 'belum_ada_data_terkini',
                    'traffic_status' => $isFresh ? $cam->current_traffic_status : 'belum_ada_data_terkini',
                ];
            })
            ->values()
            ->all();
    }
}
