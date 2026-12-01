<?php

namespace Tests\Feature\Admin;

use App\Models\KuaSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KuaSettingKepalaTtdTest extends TestCase
{
    use RefreshDatabase;

    private User $superadmin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->superadmin = User::factory()->create(['role' => User::ROLE_SUPERADMIN]);
    }

    public function test_superadmin_can_upload_kepala_signature(): void
    {
        $this->actingAs($this->superadmin)
            ->put(route('kua-settings.update'), $this->basePayload([
                'kepala_ttd' => UploadedFile::fake()->image('ttd.png', 200, 80),
            ]))
            ->assertRedirect(route('kua-settings.edit'));

        $path = KuaSetting::get('kepala_ttd_path');

        $this->assertNotNull($path);
        Storage::disk('public')->assertExists($path);
    }

    public function test_kepala_signature_can_be_replaced_and_old_file_is_deleted(): void
    {
        $oldPath = UploadedFile::fake()->image('lama.png', 200, 80)->store('kepala/signatures', 'public');
        KuaSetting::set('kepala_ttd_path', $oldPath);

        $this->actingAs($this->superadmin)
            ->put(route('kua-settings.update'), $this->basePayload([
                'kepala_ttd' => UploadedFile::fake()->image('baru.png', 200, 80),
            ]))
            ->assertRedirect(route('kua-settings.edit'));

        $newPath = KuaSetting::get('kepala_ttd_path');

        $this->assertNotSame($oldPath, $newPath);
        Storage::disk('public')->assertExists($newPath);
        Storage::disk('public')->assertMissing($oldPath);
    }

    public function test_kepala_signature_can_be_deleted(): void
    {
        $path = UploadedFile::fake()->image('ttd.png', 200, 80)->store('kepala/signatures', 'public');
        KuaSetting::set('kepala_ttd_path', $path);

        $this->actingAs($this->superadmin)
            ->put(route('kua-settings.update'), $this->basePayload([
                'kepala_ttd_hapus' => '1',
            ]))
            ->assertRedirect(route('kua-settings.edit'));

        $this->assertSame('', KuaSetting::get('kepala_ttd_path'));
        Storage::disk('public')->assertMissing($path);
    }

    public function test_kepala_signature_mode_can_be_saved(): void
    {
        $this->actingAs($this->superadmin)
            ->put(route('kua-settings.update'), $this->basePayload([
                'kepala_ttd_mode' => 'image',
            ]))
            ->assertRedirect(route('kua-settings.edit'));

        $this->assertSame('image', KuaSetting::get('kepala_ttd_mode'));
    }

    public function test_kepala_signature_mode_rejects_invalid_value(): void
    {
        $this->actingAs($this->superadmin)
            ->put(route('kua-settings.update'), $this->basePayload([
                'kepala_ttd_mode' => 'invalid',
            ]))
            ->assertSessionHasErrors('kepala_ttd_mode');
    }

    public function test_kepala_signature_path_is_only_returned_for_non_kepala_subject_in_image_mode(): void
    {
        $path = UploadedFile::fake()->image('ttd.png', 200, 80)->store('kepala/signatures', 'public');
        KuaSetting::set('kepala_ttd_path', $path);
        KuaSetting::set('kepala_ttd_mode', 'image');

        $staff = User::factory()->create(['role' => User::ROLE_STAFF]);
        $kepala = User::factory()->create(['role' => User::ROLE_KEPALA]);

        $this->assertSame(
            Storage::disk('public')->path($path),
            KuaSetting::kepalaTtdPathFor($staff)
        );
        $this->assertNull(KuaSetting::kepalaTtdPathFor($kepala));

        KuaSetting::set('kepala_ttd_mode', 'anchor');

        $this->assertNull(KuaSetting::kepalaTtdPathFor($staff));
    }

    public function test_laporan_kinerja_view_uses_kepala_signature_when_available(): void
    {
        $html = view('pdf.laporan-kinerja', $this->laporanData('/tmp/kepala-ttd.png'))->render();

        $this->assertStringContainsString('<img src="/tmp/kepala-ttd.png"', $html);
        $this->assertStringNotContainsString('class="anchor">^', $html);
    }

    public function test_laporan_kinerja_view_falls_back_to_anchor_without_kepala_signature(): void
    {
        $html = view('pdf.laporan-kinerja', $this->laporanData(null))->render();

        $this->assertStringNotContainsString('<img src="/tmp/kepala-ttd.png"', $html);
        $this->assertStringContainsString('class="anchor">^', $html);
    }

    public function test_rekap_view_uses_kepala_signature_when_available(): void
    {
        $html = view('pdf.rekap-laporan-kinerja', $this->rekapData('/tmp/kepala-ttd.png'))->render();

        $this->assertStringContainsString('<img src="/tmp/kepala-ttd.png"', $html);
        $this->assertStringNotContainsString('class="anchor">^', $html);
    }

    public function test_rekap_view_falls_back_to_anchor_without_kepala_signature(): void
    {
        $html = view('pdf.rekap-laporan-kinerja', $this->rekapData(null))->render();

        $this->assertStringNotContainsString('<img src="/tmp/kepala-ttd.png"', $html);
        $this->assertStringContainsString('class="anchor">^', $html);
    }

    public function test_kepala_signature_mode_argument_overrides_global_setting(): void
    {
        $path = UploadedFile::fake()->image('ttd.png', 200, 80)->store('kepala/signatures', 'public');
        KuaSetting::set('kepala_ttd_path', $path);

        $staff = User::factory()->create(['role' => User::ROLE_STAFF]);
        $kepala = User::factory()->create(['role' => User::ROLE_KEPALA]);

        KuaSetting::set('kepala_ttd_mode', 'anchor');
        $this->assertSame(
            Storage::disk('public')->path($path),
            KuaSetting::kepalaTtdPathFor($staff, 'image')
        );

        KuaSetting::set('kepala_ttd_mode', 'image');
        $this->assertNull(KuaSetting::kepalaTtdPathFor($staff, 'anchor'));
        $this->assertNull(KuaSetting::kepalaTtdPathFor($kepala, 'image'));
    }

    public function test_export_page_shows_ttd_mode_selector(): void
    {
        $staff = User::factory()->create(['role' => User::ROLE_STAFF]);

        $this->actingAs($staff)
            ->get(route('kegiatan.export.index'))
            ->assertOk()
            ->assertSee('Tanda Tangan Pejabat Penilai')
            ->assertSee('name="ttd_mode"', false);
    }

    public function test_export_routes_accept_ttd_mode_override(): void
    {
        $staff = User::factory()->create(['role' => User::ROLE_STAFF]);

        $this->actingAs($staff)
            ->get(route('kegiatan.export.laporan', [
                'bulan' => 8,
                'tahun' => 2026,
                'ttd_mode' => 'image',
            ]))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->actingAs($staff)
            ->get(route('kegiatan.export.rekap', [
                'bulan' => 8,
                'tahun' => 2026,
                'ttd_mode' => 'anchor',
            ]))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    private function basePayload(array $extra = []): array
    {
        return array_merge([
            'instansi' => 'KUA Contoh',
            'alamat' => 'Jl. Contoh No. 1',
            'kepala_nama' => 'H. Contoh',
        ], $extra);
    }

    private function laporanData(?string $kepalaTtdPath): array
    {
        $user = User::factory()->create([
            'role' => User::ROLE_STAFF,
            'name' => 'Budi Santoso',
            'nip' => '198501012010011001',
        ]);

        return [
            'user' => $user,
            'activities' => collect(),
            'monthName' => 'Agustus',
            'printDate' => '31 Agustus 2026',
            'pejabatPenilai' => ['nama' => 'H. Kepala KUA', 'nip' => '197001011990011001'],
            'userTtdPath' => null,
            'kepalaTtdPath' => $kepalaTtdPath,
            'kop_anchor' => '1',
        ];
    }

    private function rekapData(?string $kepalaTtdPath): array
    {
        $user = User::factory()->create([
            'role' => User::ROLE_STAFF,
            'name' => 'Budi Santoso',
            'nip' => '198501012010011001',
        ]);

        return [
            'user' => $user,
            'monthName' => 'Agustus',
            'year' => 2026,
            'instansi' => 'KUA Contoh',
            'totalHariKerja' => 22,
            'signatureDate' => 'Ampelgading, 31 Agustus 2026',
            'pejabatPenilai' => ['nama' => 'H. Kepala KUA', 'nip' => '197001011990011001'],
            'userTtdPath' => null,
            'kepalaTtdPath' => $kepalaTtdPath,
            'kop_anchor' => '1',
            'kepalaJabatan' => 'Kepala KUA Ampelgading',
        ];
    }
}
