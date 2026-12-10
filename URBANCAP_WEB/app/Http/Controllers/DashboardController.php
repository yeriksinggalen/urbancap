<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use App\Models\CctvCamera;
use App\Models\CrowdLog;
use App\Models\Destination;
use App\Models\User;
use App\Services\GeminiCctvAnalyzer;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $cameras = collect();
        $recentLogs = collect();
        if ($user->canMonitorCctv()) {
            $cameras = CctvCamera::with(['area', 'destination'])
                ->when($user->assigned_area_slug, function ($q, $slug) {
                    $q->whereHas('area', fn ($aq) => $aq->where('slug', $slug));
                })
                ->orderBy('id')
                ->get();

            $recentLogs = CrowdLog::with(['cctvCamera', 'verifier'])
                ->when($cameras->isNotEmpty(), fn ($q) => $q->whereIn('cctv_camera_id', $cameras->pluck('id')))
                ->orderByDesc('recorded_at')
                ->limit(10)
                ->get();
        }

        $destinations = collect();
        $accommodations = collect();
        if ($user->canUpdatePartnerInfo()) {
            $destinations = Destination::with(['area', 'accessibilityProfile'])
                ->when($user->assigned_area_slug, function ($q, $slug) {
                    $q->whereHas('area', fn ($aq) => $aq->where('slug', $slug));
                })
                ->orderBy('name')
                ->get();

            $accommodations = Accommodation::with(['area', 'otaLinks'])
                ->when($user->assigned_area_slug, function ($q, $slug) {
                    $q->whereHas('area', fn ($aq) => $aq->where('slug', $slug));
                })
                ->orderBy('name')
                ->get();
        }

        $users = $user->canManageMasterData()
            ? User::orderBy('id')->get()
            : collect();

        return view('dashboard.index', [
            'user' => $user,
            'cameras' => $cameras,
            'recentLogs' => $recentLogs,
            'destinations' => $destinations,
            'accommodations' => $accommodations,
            'users' => $users,
            'geminiConfigured' => app(GeminiCctvAnalyzer::class)->isConfigured(),
        ]);
    }

    public function updateCctvStatus(Request $request, CctvCamera $camera): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->canMonitorCctv(), 403);

        if ($user->assigned_area_slug && $camera->area?->slug !== $user->assigned_area_slug) {
            abort(403, 'Anda hanya dapat memantau CCTV pada kawasan tugas Anda.');
        }

        $validated = $request->validate([
            'current_crowd_level' => ['required', Rule::in(['sepi', 'sedang', 'padat', 'sangat_padat'])],
            'current_traffic_status' => ['required', Rule::in(['lancar', 'padat', 'macet'])],
            'estimated_density' => ['nullable', 'integer', 'min:0', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
            'decision_recommendation' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($camera, $user, $validated): void {
            $camera->update([
                'current_crowd_level' => $validated['current_crowd_level'],
                'current_traffic_status' => $validated['current_traffic_status'],
                'decision_recommendation' => $validated['decision_recommendation'] ?? $camera->decision_recommendation,
                'last_verified_at' => now(),
            ]);

            CrowdLog::create([
                'cctv_camera_id' => $camera->id,
                'verified_by' => $user->id,
                'crowd_level' => $validated['current_crowd_level'],
                'traffic_status' => $validated['current_traffic_status'],
                'estimated_density' => $validated['estimated_density'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'decision_recommendation' => $validated['decision_recommendation'] ?? null,
                'recorded_at' => now(),
            ]);
        });

        return back()->with('status', "Status {$camera->name} berhasil diperbarui & dicatat ke log keputusan.");
    }

    public function analyzeCctvWithGemini(
        Request $request,
        CctvCamera $camera,
        GeminiCctvAnalyzer $analyzer,
    ): RedirectResponse {
        $user = $request->user();
        abort_unless($user->canMonitorCctv(), 403);

        if ($user->assigned_area_slug && $camera->area?->slug !== $user->assigned_area_slug) {
            abort(403, 'Anda hanya dapat memantau CCTV pada kawasan tugas Anda.');
        }

        $validated = $request->validate([
            'frame_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'snapshot_url' => ['nullable', 'url:http,https', 'max:500'],
        ]);

        if (! $request->hasFile('frame_image') && empty($validated['snapshot_url']) && $camera->stream_type !== 'snapshot') {
            return back()->withErrors([
                'frame_image' => 'Unggah tangkapan frame/foto CCTV atau masukkan URL snapshot gambar untuk dianalisis oleh Gemini AI.',
            ]);
        }

        try {
            $file = $request->file('frame_image');
            if ($file) {
                $binary = file_get_contents($file->getRealPath());
                if ($binary === false) {
                    return back()->withErrors(['frame_image' => 'Tangkapan layar tidak dapat dibaca. Unggah kembali gambar CCTV.']);
                }
            } else {
                $url = $validated['snapshot_url'] ?? $camera->stream_url;
                $imgResponse = Http::connectTimeout(5)->timeout(15)->get($url);
                if (! $imgResponse->successful()) {
                    return back()->withErrors([
                        'frame_image' => "Gagal mengambil gambar dari URL snapshot (HTTP {$imgResponse->status()}).",
                    ]);
                }
                $binary = $imgResponse->body();
            }

            $result = $analyzer->analyzeAndUpdateCamera(
                $camera,
                $binary,
                verifierId: $user->id,
                source: $file ? 'ai_upload' : 'ai_snapshot',
            );

            return back()
                ->with(
                    'status',
                    "Analisis Gemini AI selesai untuk {$camera->name}: Keramaian {$result['crowd_level']}, Lalin {$result['traffic_status']} ({$result['estimated_density']}% • ~{$result['human_count_estimate']} orang, ~{$result['vehicle_count_estimate']} kendaraan)."
                )
                ->with('ai_result', [
                    ...$result,
                    'recommendation' => $result['decision_recommendation'] ?? null,
                ]);
        } catch (ConnectionException) {
            return back()->withErrors(['frame_image' => 'Tidak dapat terhubung ke sumber gambar atau Gemini. Coba ulangi analisis.']);
        } catch (Throwable $e) {
            return back()->withErrors(['frame_image' => $e->getMessage()]);
        }
    }

    public function updateAccessibility(Request $request, Destination $destination): RedirectResponse
    {
        abort_unless($request->user()->canUpdatePartnerInfo(), 403);

        $validated = $request->validate([
            'accessibility_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $destination->accessibilityProfile()->updateOrCreate(
            ['destination_id' => $destination->id],
            [
                'wheelchair_ramp' => $request->boolean('wheelchair_ramp'),
                'accessible_toilet' => $request->boolean('accessible_toilet'),
                'tactile_paving' => $request->boolean('tactile_paving'),
                'elevator_access' => $request->boolean('elevator_access'),
                'audio_guide' => $request->boolean('audio_guide'),
                'braille_info' => $request->boolean('braille_info'),
                'accessibility_notes' => $validated['accessibility_notes'] ?? null,
            ]
        );

        return back()->with('status', "Profil aksesibilitas {$destination->name} berhasil diperbarui.");
    }

    public function storeOtaLink(Request $request, Accommodation $accommodation): RedirectResponse
    {
        abort_unless($request->user()->canUpdatePartnerInfo(), 403);

        $validated = $request->validate([
            'platform_name' => ['required', Rule::in(['Agoda', 'Traveloka', 'TripAdvisor'])],
            'deeplink_url' => ['required', 'url', 'max:500'],
            'rating_score' => ['nullable', 'numeric', 'min:0', 'max:10'],
        ]);

        $accommodation->otaLinks()->updateOrCreate(
            ['platform_name' => $validated['platform_name']],
            [
                'deeplink_url' => $validated['deeplink_url'],
                'rating_score' => $validated['rating_score'] ?? null,
            ]
        );

        return back()->with('status', "Deeplink {$validated['platform_name']} untuk {$accommodation->name} disimpan.");
    }

    public function updateUserRole(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()->canManageMasterData(), 403);

        $validated = $request->validate([
            'role' => ['required', Rule::in([
                User::ROLE_SUPER_ADMIN,
                User::ROLE_OPERATOR_CCTV,
                User::ROLE_CONTRIBUTOR_MITRA,
                User::ROLE_WISATAWAN,
            ])],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $user->update([
            'role' => $validated['role'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('status', "Role user {$user->email} diperbarui menjadi {$validated['role']}.");
    }
}
