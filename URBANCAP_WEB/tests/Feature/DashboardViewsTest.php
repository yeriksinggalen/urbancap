<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class DashboardViewsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_internal_dashboards_render_for_their_assigned_roles(): void
    {
        $this->seed(DatabaseSeeder::class);

        $operator = User::factory()->create(['role' => User::ROLE_OPERATOR_CCTV, 'is_active' => true]);
        $response = $this->actingAs($operator)->get(route('dashboard.index'));

        $response->assertOk()
            ->assertSee('Ruang kerja operasional')
            ->assertSee('Kamera CCTV')
            ->assertSee('Belum dianalisis');

        $contributor = User::factory()->create(['role' => User::ROLE_CONTRIBUTOR_MITRA, 'is_active' => true]);
        $response = $this->actingAs($contributor)->get(route('dashboard.index'));

        $response->assertOk()
            ->assertSee('Aksesibilitas')
            ->assertSee('Akomodasi dan tautan pemesanan');

        $administrator = User::factory()->create(['role' => User::ROLE_SUPER_ADMIN, 'is_active' => true]);
        $response = $this->actingAs($administrator)->get(route('dashboard.index'));

        $response->assertOk()
            ->assertSee('Pengguna dan akses')
            ->assertSee('Kamera CCTV');
    }

    public function test_executive_dashboard_renders_the_refined_sections(): void
    {
        $this->seed(DatabaseSeeder::class);
        $policymaker = User::factory()->create(['role' => User::ROLE_PEMANGKU_KEBIJAKAN, 'is_active' => true]);

        $this->actingAs($policymaker)
            ->get(route('executive.dashboard'))
            ->assertOk()
            ->assertSee('Pemantauan Kota Jakarta')
            ->assertSee('Peta pemantauan')
            ->assertSee('Indikator SDGs')
            ->assertSee('Konsultasi kebijakan');
    }
}
