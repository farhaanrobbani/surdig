<?php

namespace Tests\Feature;

use App\Models\LetterTemplate;
use App\Models\LetterType;
use Database\Seeders\LetterTypeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LetterTypeSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeds_cuti_form_type_with_bordered_template(): void
    {
        $this->seed(LetterTypeSeeder::class);

        $type = LetterType::where('code', 'CUTI')->firstOrFail();

        $this->assertSame('Formulir Permintaan dan Pemberian Cuti', $type->name);
        $this->assertFalse($type->kop_enabled);
        $this->assertFalse($type->kop_footer_enabled);
        $this->assertFalse($type->tampilkan_ttd);
        $this->assertFalse($type->publik);

        $fieldNames = collect($type->fields)->pluck('name')->all();
        $expectedFields = ['nama', 'nip', 'jabatan', 'masa_kerja', 'unit_kerja', 'jenis_cuti',
            'alasan_cuti', 'lamanya', 'mulai_tanggal', 'sampai_tanggal', 'alamat_cuti', 'telp',
            'sisa_cuti_n2', 'sisa_cuti_n1', 'sisa_cuti_n'];
        foreach ($expectedFields as $name) {
            $this->assertContains($name, $fieldNames, "Field [{$name}] tidak ditemukan.");
        }

        $jenisCuti = collect($type->fields)->firstWhere('name', 'jenis_cuti');
        $this->assertCount(6, $jenisCuti['options'] ?? []);

        $template = LetterTemplate::where('letter_type_id', $type->id)->firstOrFail();
        $body = $template->body;

        $this->assertStringContainsString('border: 1px solid #000', $body);
        $this->assertStringContainsString('DATA PEGAWAI', $body);
        $this->assertStringContainsString('KEPUTUSAN PEJABAT', $body);
        $this->assertStringContainsString('[nama]', $body);
        $this->assertStringContainsString('[jenis_cuti]', $body);
        $this->assertStringContainsString('[kepala_nip]', $body);
    }

    public function test_seeder_can_run_repeatedly(): void
    {
        $this->seed(LetterTypeSeeder::class);
        $this->seed(LetterTypeSeeder::class);

        $this->assertSame(1, LetterType::where('code', 'CUTI')->count());
        $this->assertSame(1, LetterTemplate::where('name', 'Formulir Permintaan dan Pemberian Cuti')->count());
    }
}
