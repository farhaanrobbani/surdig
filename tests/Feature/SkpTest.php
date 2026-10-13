<?php

namespace Tests\Feature;

use App\Models\KuaActivityTheme;
use App\Models\KuaDailyData;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SkpTest extends TestCase
{
    use RefreshDatabase;

    private User $operator;

    private User $superadmin;

    private User $staff;

    private User $kepala;

    protected function setUp(): void
    {
        parent::setUp();

        $this->operator = User::factory()->create(['role' => User::ROLE_OPERATOR]);
        $this->superadmin = User::factory()->create(['role' => User::ROLE_SUPERADMIN]);
        $this->staff = User::factory()->create(['role' => User::ROLE_STAFF]);
        $this->kepala = User::factory()->create(['role' => User::ROLE_KEPALA]);
    }

    public function test_operator_and_superadmin_can_access_skp(): void
    {
        $this->actingAs($this->operator)
            ->get(route('skp.index'))
            ->assertOk();

        $this->actingAs($this->superadmin)
            ->get(route('skp.index'))
            ->assertOk();
    }

    public function test_staff_and_kepala_cannot_access_skp(): void
    {
        $this->actingAs($this->staff)
            ->get(route('skp.index'))
            ->assertForbidden();

        $this->actingAs($this->kepala)
            ->get(route('skp.index'))
            ->assertForbidden();
    }

    public function test_monthly_view_sums_daily_data_per_theme(): void
    {
        KuaDailyData::create([
            'tanggal' => '2026-01-05',
            'data' => ['pelaksanaan_bimwin' => 3, 'surat_keluar' => 2],
            'created_by' => $this->operator->id,
        ]);
        KuaDailyData::create([
            'tanggal' => '2026-01-20',
            'data' => ['pelaksanaan_bimwin' => 4],
            'created_by' => $this->operator->id,
        ]);
        KuaDailyData::create([
            'tanggal' => '2026-03-10',
            'data' => ['pelaksanaan_bimwin' => 5],
            'created_by' => $this->operator->id,
        ]);

        $response = $this->actingAs($this->operator)
            ->get(route('skp.index', ['periode' => 'bulan', 'tahun' => 2026]));

        $response->assertOk()
            ->assertSee('Januari')
            ->assertSee('Maret')
            ->assertSee('Pelaksanaan Bimbingan Perkawinan (Bimwin)');

        $rows = $response->viewData('tableRows');

        $this->assertSame(7, $rows[0]['cells']['pelaksanaan_bimwin']);
        $this->assertSame(2, $rows[0]['cells']['surat_keluar']);
        $this->assertSame(5, $rows[2]['cells']['pelaksanaan_bimwin']);
        $this->assertSame(14, $response->viewData('footerTotal'));
    }

    public function test_quarterly_view_groups_three_months(): void
    {
        KuaDailyData::create([
            'tanggal' => '2026-01-05',
            'data' => ['pelaksanaan_bimwin' => 1],
            'created_by' => $this->operator->id,
        ]);
        KuaDailyData::create([
            'tanggal' => '2026-02-10',
            'data' => ['pelaksanaan_bimwin' => 2],
            'created_by' => $this->operator->id,
        ]);
        KuaDailyData::create([
            'tanggal' => '2026-03-31',
            'data' => ['pelaksanaan_bimwin' => 3],
            'created_by' => $this->operator->id,
        ]);
        KuaDailyData::create([
            'tanggal' => '2026-05-01',
            'data' => ['pelaksanaan_bimwin' => 10],
            'created_by' => $this->operator->id,
        ]);

        $response = $this->actingAs($this->operator)
            ->get(route('skp.index', ['periode' => 'kuartal', 'tahun' => 2026]));

        $response->assertOk()
            ->assertSee('Januari – Maret')
            ->assertSee('April – Juni');

        $rows = $response->viewData('tableRows');

        $this->assertSame(6, $rows[0]['cells']['pelaksanaan_bimwin']);
        $this->assertSame(10, $rows[1]['cells']['pelaksanaan_bimwin']);
        $this->assertSame(0, $rows[2]['cells']['pelaksanaan_bimwin']);
        $this->assertSame(16, $response->viewData('footerTotal'));
    }

    public function test_inactive_theme_is_not_shown(): void
    {
        KuaActivityTheme::where('key', 'pelaksanaan_wakaf')->update(['active' => false]);

        $this->actingAs($this->operator)
            ->get(route('skp.index'))
            ->assertOk()
            ->assertSee('Pelaksanaan Bimbingan Perkawinan (Bimwin)')
            ->assertDontSee('Pelaksanaan &amp; Pelayanan Akta Wakaf');
    }

    public function test_year_without_data_shows_zero_totals(): void
    {
        $response = $this->actingAs($this->operator)
            ->get(route('skp.index', ['tahun' => 2025]));

        $response->assertOk();

        $this->assertSame(0, $response->viewData('footerTotal'));
    }
}
