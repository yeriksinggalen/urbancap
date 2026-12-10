<?php

namespace Tests\Feature;

use App\Models\CctvCamera;
use App\Models\CrowdLog;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\JakCctvPublicSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CctvAlertFlowTest extends TestCase
{
    use LazilyRefreshDatabase;

    private const GEMINI_URL = 'https://generativelanguage.googleapis.com/v1beta/models/test-model:generateContent';

    public function test_analyzed_cctv_triggers_an_alert_that_survives_import(): void
    {
        $this->seed(DatabaseSeeder::class);
        $camera = CctvCamera::query()->where('is_active', true)->firstOrFail();
        $this->assertNull($camera->last_verified_at);
        $operator = User::factory()->create(['role' => User::ROLE_OPERATOR_CCTV, 'is_active' => true]);
        config(['services.gemini.api_key' => 'test-key', 'services.gemini.model' => 'test-model']);
        Http::preventStrayRequests();
        Http::fake([
            self::GEMINI_URL => Http::response([
                'candidates' => [['content' => ['parts' => [['text' => json_encode([
                    'crowd_level' => 'sangat_padat',
                    'traffic_status' => 'macet',
                    'estimated_density' => 91,
                    'human_count_estimate' => 35,
                    'vehicle_count_estimate' => 17,
                ])]]]]],
            ]),
        ]);

        $this->actingAs($operator)
            ->from(route('dashboard.index'))
            ->post(route('dashboard.cctv.analyze', $camera), ['frame_image' => $this->frame()])
            ->assertRedirect(route('dashboard.index'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('ai_result.estimated_density', 91);

        Http::assertSentCount(1);
        $verifiedAt = $camera->refresh()->last_verified_at;
        $this->assertNotNull($verifiedAt);
        $this->assertDatabaseHas('crowd_logs', [
            'cctv_camera_id' => $camera->id,
            'estimated_density' => 91,
            'analysis_source' => 'ai_upload',
        ]);

        $this->seed(JakCctvPublicSeeder::class);

        $this->assertSame(52, CctvCamera::query()->where('is_active', true)->count());
        $this->assertEquals($verifiedAt, $camera->refresh()->last_verified_at);
        $this->getJson(route('jack.alerts'))
            ->assertOk()
            ->assertJsonFragment(['camera_id' => $camera->id, 'severity' => 'high']);
    }

    public function test_invalid_analysis_does_not_mark_a_camera_as_analyzed(): void
    {
        $this->seed(DatabaseSeeder::class);
        $camera = CctvCamera::query()->where('is_active', true)->firstOrFail();
        $operator = User::factory()->create(['role' => User::ROLE_OPERATOR_CCTV, 'is_active' => true]);
        config(['services.gemini.api_key' => 'test-key', 'services.gemini.model' => 'test-model']);
        Http::preventStrayRequests();
        Http::fake([
            self::GEMINI_URL => Http::response([
                'candidates' => [['content' => ['parts' => [['text' => '{}']]]]],
            ]),
        ]);

        $this->actingAs($operator)
            ->from(route('dashboard.index'))
            ->post(route('dashboard.cctv.analyze', $camera), ['frame_image' => $this->frame()])
            ->assertRedirect(route('dashboard.index'))
            ->assertSessionHasErrors('frame_image');

        $this->assertSame('belum_dianalisis', $camera->refresh()->current_crowd_level);
        $this->assertNull($camera->last_verified_at);
        $this->getJson(route('jack.alerts'))->assertOk()->assertJsonCount(0, 'alerts');
    }

    public function test_automatic_analysis_captures_a_public_embed_camera_and_updates_its_status(): void
    {
        $this->seed(DatabaseSeeder::class);
        $camera = CctvCamera::query()->where('is_active', true)->firstOrFail();
        config(['services.gemini.api_key' => 'test-key', 'services.gemini.model' => 'test-model']);
        Http::preventStrayRequests();
        Http::fake([
            str_replace('/embed.html', '/preview.jpg', $camera->stream_url) => Http::response($this->frameBytes(), 200, ['Content-Type' => 'image/png']),
            self::GEMINI_URL => Http::response([
                'candidates' => [['content' => ['parts' => [['text' => json_encode([
                    'crowd_level' => 'sedang',
                    'traffic_status' => 'lancar',
                    'estimated_density' => 38,
                    'human_count_estimate' => 8,
                    'vehicle_count_estimate' => 12,
                    'notes' => 'Arus kendaraan terlihat lancar.',
                    'decision_recommendation' => 'Periksa kembali sebelum berangkat.',
                ])]]]]],
            ]),
        ]);

        $this->artisan('cctv:analyze', ['--camera' => $camera->id])
            ->assertExitCode(0)
            ->expectsOutputToContain('Analisis selesai: 1 berhasil');

        Http::assertSentCount(2);
        $this->assertSame('sedang', $camera->refresh()->current_crowd_level);
        $this->assertSame('lancar', $camera->current_traffic_status);
        $this->assertNotNull($camera->last_verified_at);
        $this->assertDatabaseHas('crowd_logs', [
            'cctv_camera_id' => $camera->id,
            'analysis_source' => 'ai_snapshot',
            'estimated_density' => 38,
        ]);
    }

    public function test_automatic_analysis_stops_the_batch_when_gemini_quota_is_exhausted(): void
    {
        $this->seed(DatabaseSeeder::class);
        $camera = CctvCamera::query()->where('is_active', true)->firstOrFail();
        $existingCameraLogCount = CrowdLog::query()->where('cctv_camera_id', $camera->id)->count();
        config(['services.gemini.api_key' => 'test-key', 'services.gemini.model' => 'test-model']);
        Http::preventStrayRequests();
        Http::fake([
            str_replace('/embed.html', '/preview.jpg', $camera->stream_url) => Http::response($this->frameBytes(), 200, ['Content-Type' => 'image/png']),
            self::GEMINI_URL => Http::response(['error' => ['message' => 'Quota exceeded']], 429),
        ]);

        $this->artisan('cctv:analyze')
            ->assertExitCode(1)
            ->expectsOutputToContain('Batch dihentikan');

        Http::assertSentCount(2);
        $this->assertSame('belum_dianalisis', $camera->refresh()->current_crowd_level);
        $this->assertNull($camera->last_verified_at);
        $this->assertSame($existingCameraLogCount, CrowdLog::query()->where('cctv_camera_id', $camera->id)->count());
    }

    private function frame(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            'frame.png',
            $this->frameBytes(),
        );
    }

    private function frameBytes(): string
    {
        return base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+j6qkAAAAASUVORK5CYII=', true);
    }
}
