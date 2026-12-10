<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use App\Models\Area;
use App\Models\CctvCamera;
use App\Models\CrowdLog;
use App\Models\Destination;
use App\Models\TransportHub;
use App\Services\BmkgWeatherService;
use Carbon\CarbonInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class PolicyDashboardController extends Controller
{
    private const JAKARTA_SATU_URL = 'https://jakartasatu.jakarta.go.id/portal/apps/dashboards/d4432a1cc031400c8e8f610345022f81';

    private const KNOWN_CROWD_LEVELS = ['sepi', 'sedang', 'padat', 'sangat_padat'];

    private const KNOWN_TRAFFIC_STATUSES = ['lancar', 'padat', 'macet'];

    public function index(Request $request, BmkgWeatherService $weather): View
    {
        $user = $request->user();
        abort_unless($user && $user->canAccessExecutiveDashboard(), 403);

        $data = $this->buildExecutiveDataset();

        return view('dashboard.executive', array_merge($data, [
            'user' => $user,
            'jakartaSatuUrl' => self::JAKARTA_SATU_URL,
            'weatherData' => $weather->forTourismAreas(),
        ]));
    }

    public function alertsJson(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user && $user->canAccessExecutiveDashboard(), 403);

        $data = $this->buildExecutiveDataset();

        return response()->json([
            'updated_at' => now('Asia/Jakarta')->format('H:i:s').' WIB',
            'alerts' => $data['alerts']->values(),
            'summary' => $data['summary'],
            'camera_statuses' => $data['cameraStatuses']->values(),
        ])->header('Cache-Control', 'private, no-store');
    }

    public function askPolicyAdvisor(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user && $user->canAccessExecutiveDashboard(), 403);

        $validated = $request->validate([
            'question' => ['required', 'string', 'max:600'],
            'focus' => ['nullable', 'string', 'in:all,tourism,sdgs,security_traffic'],
        ]);

        $question = trim($validated['question']);
        $focus = $validated['focus'] ?? 'all';
        $data = $this->buildExecutiveDataset();

        $apiKey = (string) config('services.gemini.api_key', '');
        $reply = null;
        $source = 'analytics_engine';

        if ($apiKey !== '') {
            $reply = $this->queryGeminiAdvisor($question, $focus, $data, $apiKey);
            if ($reply !== null) {
                $source = 'gemini';
            }
        }

        if ($reply === null) {
            $reply = $this->deterministicAdvisor($question, $focus, $data);
        }

        return response()->json([
            'reply' => $reply,
            'source' => $source,
            'generated_at' => now()->format('H:i WIB'),
        ]);
    }

    private function buildExecutiveDataset(): array
    {
        $areas = Area::withCount([
            'destinations',
            'cctvCameras' => fn ($query) => $query->where('is_active', true),
            'accommodations',
            'transportHubs',
        ])
            ->orderByDesc('is_pilot')
            ->orderBy('name')
            ->get();

        $cameras = CctvCamera::with([
            'area',
            'destination',
            'transportHub',
            'crowdLogs' => fn ($q) => $q->latest('id')->limit(1),
        ])
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        $destinations = Destination::with(['area', 'accessibilityProfile', 'transportHubs'])
            ->orderBy('name')
            ->get();

        $transportHubs = TransportHub::with(['area', 'cctvCameras' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('mode_type')
            ->orderBy('name')
            ->get();

        $accommodations = Accommodation::with(['area', 'otaLinks'])->get();

        $recentLogs = CrowdLog::with(['cctvCamera.area', 'verifier'])
            ->orderByDesc('recorded_at')
            ->limit(15)
            ->get();

        $analysisCutoff = now()->subMinutes(CctvCamera::ANALYSIS_FRESHNESS_MINUTES);
        $cameraStatuses = $cameras->mapWithKeys(fn (CctvCamera $camera) => [$camera->id => $this->cameraStatus($camera, $analysisCutoff)]);
        $analyzedCameras = $cameraStatuses->where('has_status', true);
        $freshCameras = $analyzedCameras->where('is_fresh', true);
        $recordedDensities = $freshCameras->pluck('density')->reject(fn (?int $density) => $density === null);

        $alerts = $cameras->map(function (CctvCamera $cam) use ($cameraStatuses) {
            $status = $cameraStatuses[$cam->id];
            if (! $status['is_fresh']) {
                return null;
            }

            $density = $status['density'];
            $isTrafficAlert = in_array($cam->current_traffic_status, ['macet', 'padat'], true);
            $isSecurityCrowdAlert = in_array($cam->current_crowd_level, ['sangat_padat', 'padat'], true)
                || ($density !== null && $density >= 70);

            if (! $isTrafficAlert && ! $isSecurityCrowdAlert) {
                return null;
            }

            $category = match (true) {
                $isTrafficAlert && $isSecurityCrowdAlert => 'security_traffic',
                $isSecurityCrowdAlert => 'security_crowd',
                default => 'traffic',
            };

            $severity = ($cam->current_traffic_status === 'macet' || $cam->current_crowd_level === 'sangat_padat' || ($density !== null && $density >= 85))
                ? 'critical'
                : 'warning';

            return [
                'camera_id' => $cam->id,
                'code' => $cam->jakcctv_code,
                'name' => $cam->name,
                'area' => $cam->area?->name ?? 'DKI Jakarta',
                'area_slug' => $cam->area?->slug ?? '',
                'category' => $category,
                'severity' => $severity,
                'crowd_level' => $cam->current_crowd_level,
                'traffic_status' => $cam->current_traffic_status,
                'density' => $density,
                'latitude' => (float) $cam->latitude,
                'longitude' => (float) $cam->longitude,
                'recommendation' => $cam->decision_recommendation,
                'last_verified' => $status['last_verified'],
            ];
        })->filter()->sortByDesc(fn ($a) => ($a['severity'] === 'critical' ? 101 : 0) + ($a['density'] ?? 0))->values();

        // Compute SDG & Urban/Tourism KPIs
        $totalDest = max(1, $destinations->count());
        $stepFreeDest = $destinations->filter(fn ($d) => $d->accessibilityProfile?->wheelchair_ramp)->count();
        $tactileDest = $destinations->filter(fn ($d) => $d->accessibilityProfile?->tactile_paving)->count();
        $stepFreeHubs = $transportHubs->where('is_wheelchair_accessible', true)->count();
        $totalHubs = max(1, $transportHubs->count());
        $summary = [
            'total_cameras' => $cameras->count(),
            'analyzed_cameras' => $analyzedCameras->count(),
            'fresh_cameras' => $freshCameras->count(),
            'stale_cameras' => $analyzedCameras->count() - $freshCameras->count(),
            'analysis_freshness_minutes' => CctvCamera::ANALYSIS_FRESHNESS_MINUTES,
            'density_samples' => $recordedDensities->count(),
            'total_areas' => $cameras->pluck('area_id')->unique()->count(),
            'total_destinations' => $destinations->count(),
            'total_hubs' => $transportHubs->count(),
            'total_accommodations' => $accommodations->count(),
            'critical_alerts' => $alerts->where('severity', 'critical')->count(),
            'warning_alerts' => $alerts->where('severity', 'warning')->count(),
            'avg_density' => $recordedDensities->isEmpty() ? null : (int) round($recordedDensities->avg()),
            'step_free_dest_pct' => (int) round(($stepFreeDest / $totalDest) * 100),
            'tactile_dest_pct' => (int) round(($tactileDest / $totalDest) * 100),
            'step_free_hub_pct' => (int) round(($stepFreeHubs / $totalHubs) * 100),
        ];

        $sdgPillars = [
            [
                'sdg' => 'SDG 8',
                'title' => 'Pertumbuhan Ekonomi & Pariwisata Berkelanjutan',
                'score' => 84,
                'color' => 'rose',
                'metrics' => "{$areas->count()} Kawasan Wisata • {$accommodations->count()} Akomodasi Terintegrasi OTA",
                'policy_action' => 'Pemerataan promosi destinasi non-Kota Tua (Monas-Thamrin, Senayan-GBK, Blok M) saat kepadatan Kota Tua > 75% untuk mengoptimalkan distribusi ekonomi lokal.',
            ],
            [
                'sdg' => 'SDG 9',
                'title' => 'Infrastruktur Tangguh & Inovasi Digital',
                'score' => 88,
                'color' => 'orange',
                'metrics' => "{$cameras->count()} Titik CCTV JakCCTV Aktif • Integrasi Spasial Jakarta Satu",
                'policy_action' => 'Perluas integrasi sensor CCTV & layer spasial Jakarta Satu pada koridor transit baru guna mendukung manajemen kota berbasis data realtime.',
            ],
            [
                'sdg' => 'SDG 11',
                'title' => 'Kota & Permukiman Inklusif, Aman & Berkelanjutan',
                'score' => $summary['step_free_dest_pct'],
                'color' => 'amber',
                'metrics' => "{$summary['step_free_dest_pct']}% Destinasi Jalur Landai • {$summary['step_free_hub_pct']}% Hub Transit Akses Mudah",
                'policy_action' => 'Prioritaskan peningkatan fasilitas lift/ramp pada titik JakLingko dan lantai atas museum cagar budaya agar aksesibilitas mencapai 100%.',
            ],
            [
                'sdg' => 'SDG 13',
                'title' => 'Penanganan Perubahan Iklim (Emisi Transportasi)',
                'score' => 79,
                'color' => 'emerald',
                'metrics' => "{$transportHubs->whereIn('mode_type', ['mrt', 'krl', 'transjakarta'])->count()} Hub Mass Transit Rendah Emisi",
                'policy_action' => 'Terapkan rekayasa pengalihan kendaraan pribadi menuju MRT/KRL/TransJakarta pada koridor dengan status macet (Tanah Abang & Thamrin).',
            ],
            [
                'sdg' => 'SDG 16',
                'title' => 'Keamanan Publik, Ketertiban & Kelembagaan Tangguh',
                'score' => $alerts->where('severity', 'critical')->count() === 0 ? 92 : 76,
                'color' => 'sky',
                'metrics' => "{$alerts->count()} Titik Waspada Keamanan/Lalin Terpantau",
                'policy_action' => 'Siagakan patroli gabungan Satpol PP, Dishub & Polri pada simpul keramaian dengan estimasi kepadatan ≥ 70% untuk mitigasi risiko keamanan.',
            ],
        ];

        return compact(
            'areas',
            'cameras',
            'destinations',
            'transportHubs',
            'accommodations',
            'recentLogs',
            'alerts',
            'cameraStatuses',
            'summary',
            'sdgPillars'
        );
    }

    private function cameraStatus(CctvCamera $camera, CarbonInterface $analysisCutoff): array
    {
        $crowdIsKnown = in_array($camera->current_crowd_level, self::KNOWN_CROWD_LEVELS, true);
        $trafficIsKnown = in_array($camera->current_traffic_status, self::KNOWN_TRAFFIC_STATUSES, true);
        $hasStatus = $crowdIsKnown || $trafficIsKnown;
        $latestLog = $camera->crowdLogs->first();
        $matchesCurrentStatus = $latestLog
            && $latestLog->crowd_level === $camera->current_crowd_level
            && $latestLog->traffic_status === $camera->current_traffic_status
            && (! $camera->last_verified_at || $latestLog->recorded_at >= $camera->last_verified_at);
        $lastVerified = $hasStatus ? $camera->last_verified_at : null;

        return [
            'id' => $camera->id,
            'crowd' => $camera->current_crowd_level,
            'traffic' => $camera->current_traffic_status,
            'has_status' => $hasStatus,
            'is_fresh' => $lastVerified !== null && $lastVerified >= $analysisCutoff,
            'rec' => $camera->decision_recommendation,
            'density' => $crowdIsKnown && $matchesCurrentStatus ? $latestLog->estimated_density : null,
            'last_verified' => $lastVerified ? $lastVerified->copy()->setTimezone('Asia/Jakarta')->format('d/m/Y H:i').' WIB' : null,
        ];
    }

    private function queryGeminiAdvisor(string $question, string $focus, array $data, string $apiKey): ?string
    {
        $configured = (string) config('services.gemini.model', 'gemini-3.8-flash');
        $models = array_values(array_unique([
            $configured,
            'gemini-3.8-flash',
            'gemini-3.7-flash',
            'gemini-3.6-flash',
            'gemini-3.5-flash-lite',
        ]));

        $snapshot = [
            'focus' => $focus,
            'summary' => $data['summary'],
            'alerts' => $data['alerts']->take(8)->values(),
            'areas' => $data['areas']->map(fn ($a) => [
                'name' => $a->name,
                'destinations' => $a->destinations_count,
                'cctvs' => $a->cctv_cameras_count,
                'hubs' => $a->transport_hubs_count,
                'accommodations' => $a->accommodations_count,
            ]),
            'sdg_pillars' => $data['sdgPillars'],
        ];

        $prompt = "Kamu adalah Asisten Pengambilan Keputusan Eksekutif (Policy Decision Advisor) untuk Pemangku Kebijakan DKI Jakarta.\n"
            ."Tugasmu memberikan rekomendasi kebijakan strategis yang terukur untuk:\n"
            ."1. Pembangunan Pariwisata Jakarta (dispersal wisatawan, kualitas aksesibilitas inklusif, integrasi transit & akomodasi).\n"
            ."2. Pembangunan Perkotaan Keseluruhan yang mengacu pada target SDGs (SDG 8, SDG 9, SDG 11, SDG 13, SDG 16).\n"
            ."3. Mitigasi Keamanan & Lalu Lintas berdasarkan deteksi CCTV realtime.\n\n"
            ."Gunakan HANYA data aktual di bawah ini, jangan mengarang angka, dan hindari kata 'disabilitas'/'difabel' (gunakan 'akses mudah' atau 'ramah kursi roda & stroller'). "
            .'Jika fresh_cameras bernilai nol, nyatakan bahwa kondisi lalu lintas dan keramaian saat ini belum dapat dinilai. '
            ."Sajikan jawaban ringkas dalam poin-poin strategis dengan tag SDG yang relevan.\n\n"
            ."DATA AKTUAL:\n".json_encode($snapshot, JSON_UNESCAPED_UNICODE)
            ."\n\nPERTANYAAN PEMANGKU KEBIJAKAN:\n".$question;

        foreach ($models as $model) {
            try {
                $response = Http::timeout(20)->post(
                    "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}",
                    [
                        'contents' => [
                            ['role' => 'user', 'parts' => [['text' => $prompt]]],
                        ],
                        'generationConfig' => [
                            'temperature' => 0.3,
                            'maxOutputTokens' => 800,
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
                Log::warning("Policy Advisor Gemini ({$model}) fallback: ".$e->getMessage());
            }
        }

        return null;
    }

    private function deterministicAdvisor(string $question, string $focus, array $data): string
    {
        $s = $data['summary'];
        $topAlert = $data['alerts']->first();
        if ($topAlert) {
            $density = $topAlert['density'] !== null ? ", kepadatan {$topAlert['density']}%" : '';
            $alertText = "Prioritas pengawasan berada di **{$topAlert['name']}** ({$topAlert['area']}, keramaian {$topAlert['crowd_level']}, lalin {$topAlert['traffic_status']}{$density}).";
        } elseif ($s['fresh_cameras'] === 0) {
            $alertText = 'Belum ada analisis CCTV terkini untuk menilai kondisi.';
        } else {
            $alertText = "Belum ada peringatan dari {$s['fresh_cameras']} kamera dengan analisis terkini.";
        }

        return "📊 **Rekomendasi Pengambilan Keputusan (Data Aktual Jakarta):**\n\n"
            ."1. **Keamanan & Lalu Lintas (SDG 16 & SDG 11):** {$alertText}\n"
            ."2. **Pembangunan Pariwisata Inklusif (SDG 8 & SDG 11):** Saat ini {$s['step_free_dest_pct']}% destinasi sudah memiliki jalur landai dan {$s['step_free_hub_pct']}% hub transit ramah kursi roda & stroller. Fokus peningkatan berikutnya adalah integrasi aksesibilitas penuh pada titik JakLingko.\n"
            ."3. **Dekarbonisasi Mobilitas (SDG 13 & SDG 9):** Dengan {$s['total_cameras']} CCTV aktif dan {$s['total_hubs']} hub transportasi umum lintas {$s['total_areas']} kawasan wisata, kebijakan *park-and-ride* dan insentif transit dapat menekan kemacetan di koridor Thamrin & Kota Tua.";
    }
}
