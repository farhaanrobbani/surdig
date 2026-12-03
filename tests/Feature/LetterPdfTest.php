<?php

namespace Tests\Feature;

use App\Models\KuaSetting;
use App\Models\Letter;
use App\Models\LetterTemplate;
use App\Models\LetterType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LetterPdfTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private LetterType $type;
    private Letter $letter;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create(['role' => User::ROLE_STAFF]);

        $this->type = LetterType::factory()->create([
            'code' => 'SKU',
            'fields' => [
                ['name' => 'nama', 'label' => 'Nama', 'type' => 'text', 'required' => true],
                ['name' => 'alamat', 'label' => 'Alamat', 'type' => 'text', 'required' => false],
            ],
        ]);

        LetterTemplate::factory()->create([
            'letter_type_id' => $this->type->id,
            'body' => "Menerangkan bahwa [nama] beralamat di [alamat], [kecamatan].\nNomor surat [nomor], tanggal [tanggal_surat].",
        ]);

        $this->letter = Letter::create([
            'letter_type_id' => $this->type->id,
            'nomor' => 'SKU.001/KUA.VIII/2026',
            'tanggal_surat' => now(),
            'perihal' => 'Keterangan Domisili',
            'data' => ['nama' => 'Budi <b>Santoso</b>', 'alamat' => 'Jl. Merdeka 1'],
            'status' => Letter::STATUS_TERBIT,
            'created_by' => $this->user->id,
        ]);

        KuaSetting::set('kecamatan', 'Bogor');
        KuaSetting::set('kabupaten', 'Bogor');
        KuaSetting::set('kepala_nama', 'H. Kepala KUA');
        KuaSetting::set('kepala_nip', '197001011990011001');
    }

    public function test_pdf_only_available_for_published_letters(): void
    {
        $draft = Letter::create([
            'letter_type_id' => $this->type->id,
            'perihal' => 'Draft',
            'data' => ['nama' => 'A', 'alamat' => 'B'],
            'status' => Letter::STATUS_DRAFT,
            'created_by' => $this->user->id,
        ]);

        $this->actingAs($this->user)->get(route('letters.pdf', $draft))->assertForbidden();
    }

    public function test_published_letter_downloads_pdf(): void
    {
        $this->actingAs($this->user)
            ->get(route('letters.pdf', $this->letter))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_pdf_includes_logo_when_uploaded(): void
    {
        Storage::fake('public');

        $path = UploadedFile::fake()->image('logo.png', 200, 200)->store('logos', 'public');
        KuaSetting::set('logo_path', $path);

        $response = $this->actingAs($this->user)->get(route('letters.pdf', $this->letter));

        $response->assertOk();
        ob_start();
        $response->sendContent();
        $content = ob_get_clean();
        $this->assertStringContainsString('/Subtype /Image', $content);
    }

    public function test_pdf_includes_second_logo_when_selected(): void
    {
        Storage::fake('public');

        $path = UploadedFile::fake()->image('logo2.png', 200, 200)->store('logos2', 'public');
        KuaSetting::set('logo2_path', $path);
        KuaSetting::set('kop_logo', 'logo2');

        $response = $this->actingAs($this->user)->get(route('letters.pdf', $this->letter));

        $response->assertOk();
        ob_start();
        $response->sendContent();
        $content = ob_get_clean();
        $this->assertStringContainsString('/Subtype /Image', $content);
    }

    public function test_pdf_falls_back_to_logo1_when_logo2_selected_but_missing(): void
    {
        Storage::fake('public');

        KuaSetting::set('kop_logo', 'logo2');

        $response = $this->actingAs($this->user)->get(route('letters.pdf', $this->letter));

        $response->assertOk();
        ob_start();
        $response->sendContent();
        $content = ob_get_clean();
        $this->assertStringNotContainsString('/Subtype /Image', $content);
    }

    public function test_pdf_downloads_with_anchor_hidden(): void
    {
        Storage::fake('public');

        KuaSetting::set('kop_anchor', '0');

        $this->actingAs($this->user)
            ->get(route('letters.pdf', $this->letter))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_pdf_downloads_with_custom_kop_text(): void
    {
        Storage::fake('public');

        KuaSetting::set('kop_teks', "#KUA KECAMATAN CONTOH\n##KECAMATAN CONTOH KABUPATEN CONTOH\n###KECAMATAN SEKSI\nJl. Contoh No. 1");
        KuaSetting::set('kop_ukuran_judul', '20');
        KuaSetting::set('kop_ukuran_sub', '14');
        KuaSetting::set('kop_ukuran_sub2', '12');
        KuaSetting::set('kop_ukuran_baris', '11');

        $this->actingAs($this->user)
            ->get(route('letters.pdf', $this->letter))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_pdf_downloads_with_custom_header_html(): void
    {
        $this->letter->update([
            'header_html' => '<p>Nomor : {nomor}</p><p>Lampiran : 2 lembar</p><p>Sifat : Penting</p><p>Perihal : {perihal}</p>',
        ]);

        $this->actingAs($this->user)
            ->get(route('letters.pdf', $this->letter))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->assertStringContainsString('Lampiran : 2 lembar', $this->letter->renderHeader());
        $this->assertStringContainsString('Sifat : Penting', $this->letter->renderHeader());
    }

    public function test_pdf_shows_top_date_by_default(): void
    {
        $this->letter->update(['tanggal_surat' => '2026-08-05', 'tampilkan_tanggal' => true]);

        $html = $this->renderPdfHtml();

        $this->assertStringContainsString('<table class="header-sejajar">', $html);
        $this->assertStringContainsString('<td class="tanggal-atas">05 Agustus 2026</td>', $html);
    }

    public function test_pdf_hides_top_date_when_disabled(): void
    {
        $this->letter->update(['tanggal_surat' => '2026-08-05', 'tampilkan_tanggal' => false]);

        $html = $this->renderPdfHtml();

        $this->assertStringNotContainsString('<table class="header-sejajar">', $html);
        $this->assertStringNotContainsString('<div style="text-align: right;">', $html);
        $this->assertStringContainsString('05 Agustus 2026', $html);
    }

    public function test_pdf_shows_signature_date_by_default(): void
    {
        $this->letter->update(['tanggal_surat' => '2026-08-05']);

        $html = $this->renderPdfHtml();

        $this->assertStringContainsString('<div class="kota">Bogor, 05 Agustus 2026</div>', $html);
    }

    public function test_pdf_hides_signature_date_when_disabled(): void
    {
        $this->letter->update(['tanggal_surat' => '2026-08-05', 'tampilkan_tanggal_ttd' => false]);

        $html = $this->renderPdfHtml();

        $this->assertStringNotContainsString('<div class="kota">', $html);
        $this->assertStringNotContainsString('Bogor, 05 Agustus 2026', $html);
    }

    public function test_preview_available_for_draft_letter(): void
    {
        $draft = Letter::create([
            'letter_type_id' => $this->type->id,
            'perihal' => 'Draft Preview',
            'data' => ['nama' => 'A', 'alamat' => 'B'],
            'status' => Letter::STATUS_DRAFT,
            'created_by' => $this->user->id,
        ]);

        $this->actingAs($this->user)
            ->get(route('letters.preview', $draft))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('content-disposition', 'inline; filename=surat.pdf');
    }

    public function test_preview_available_for_published_letter(): void
    {
        $this->actingAs($this->user)
            ->get(route('letters.preview', $this->letter))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_letter_show_page_embeds_preview_iframe(): void
    {
        $draft = Letter::create([
            'letter_type_id' => $this->type->id,
            'perihal' => 'Draft Preview',
            'data' => ['nama' => 'A', 'alamat' => 'B'],
            'status' => Letter::STATUS_DRAFT,
            'created_by' => $this->user->id,
        ]);

        $this->actingAs($this->user)
            ->get(route('letters.show', $draft))
            ->assertOk()
            ->assertSee(route('letters.preview', $draft), false);
    }

    public function test_pdf_omits_kop_when_disabled(): void
    {
        $html = $this->renderPdfHtml(['kopEnabled' => false]);

        $this->assertStringNotContainsString('<hr class="garis-tebal">', $html);
        $this->assertStringNotContainsString('<hr class="garis-tipis">', $html);
        $this->assertStringNotContainsString('<div class="kop">', $html);
        $this->assertStringNotContainsString('<table class="kop-dengan-logo">', $html);
    }

    public function test_pdf_includes_kop_by_default(): void
    {
        $html = $this->renderPdfHtml();

        $this->assertStringContainsString('<hr class="garis-tebal">', $html);
        $this->assertStringContainsString('<div class="kop">', $html);
    }

    public function test_pdf_download_succeeds_with_kop_disabled(): void
    {
        $this->type->update(['kop_enabled' => false]);

        $this->actingAs($this->user)
            ->get(route('letters.pdf', $this->letter))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_pdf_shows_template_title_when_kop_disabled(): void
    {
        $this->letter->activeTemplate()->update(['name' => 'Template Surat Keterangan Umum']);

        $html = $this->renderPdfHtml(['kopEnabled' => false]);

        $this->assertStringContainsString('<div class="judul-tanpa-kop">Surat Keterangan Umum</div>', $html);
    }

    public function test_pdf_hides_template_title_when_kop_enabled(): void
    {
        $this->letter->activeTemplate()->update(['name' => 'Template Surat Keterangan Umum']);

        $html = $this->renderPdfHtml();

        $this->assertStringNotContainsString('<div class="judul-tanpa-kop">', $html);
    }

    public function test_pdf_title_falls_back_to_letter_type_name_without_template(): void
    {
        $this->type->update(['name' => 'Surat Keterangan Domisili']);
        LetterTemplate::where('letter_type_id', $this->type->id)->update(['active' => false]);

        $html = $this->renderPdfHtml(['kopEnabled' => false]);

        $this->assertStringContainsString('<div class="judul-tanpa-kop">Surat Keterangan Domisili</div>', $html);
    }

    private function renderPdfHtml(array $extra = []): string
    {
        $settingKeys = ['instansi', 'alamat', 'kecamatan', 'kabupaten', 'kode_pos', 'telepon', 'email',
            'kepala_nama', 'kepala_nip', 'kepala_pangkat', 'sk_kepala', 'kop_anchor', 'logo_path',
            'logo2_path', 'kop_logo', 'kop_teks', 'kop_ukuran_judul', 'kop_ukuran_sub', 'kop_ukuran_sub2', 'kop_ukuran_baris'];
        $settings = [];
        foreach ($settingKeys as $key) {
            $settings[$key] = KuaSetting::get($key) ?? '';
        }

        return view('pdf.letter', array_merge([
            'letter' => $this->letter,
            'settings' => $settings,
            'body' => $this->letter->renderBody(),
            'kopLines' => [],
            'kopSizes' => [
                'judul' => 17,
                'sub' => 13,
                'sub2' => 11.5,
                'baris' => 10.5,
            ],
        ], $extra))->render();
    }

    public function test_render_body_replaces_placeholders_and_escapes_html(): void
    {
        $body = $this->letter->renderBody();

        $this->assertStringContainsString('Budi &lt;b&gt;Santoso&lt;/b&gt;', $body);
        $this->assertStringContainsString('Jl. Merdeka 1', $body);
        $this->assertStringContainsString('Bogor', $body);
        $this->assertStringContainsString('SKU.001/KUA.VIII/2026', $body);
        $this->assertStringNotContainsString('<b>', $body);
    }

    public function test_render_body_uses_indonesian_date(): void
    {
        $this->letter->update(['tanggal_surat' => '2026-08-05']);
        $this->assertStringContainsString('05 Agustus 2026', $this->letter->renderBody());
    }

    public function test_render_body_preserves_html_in_template_and_strips_script(): void
    {
        LetterTemplate::where('letter_type_id', $this->type->id)->update(['active' => false]);
        LetterTemplate::factory()->create([
            'letter_type_id' => $this->type->id,
            'name' => 'Template HTML',
            'active' => true,
            'body' => '<script></script><p>Dengan <strong>hormat</strong>, kami terangkan bahwa [nama].</p>',
        ]);

        $body = $this->letter->renderBody();

        $this->assertStringContainsString('<p>Dengan <strong>hormat</strong>, kami terangkan bahwa Budi &lt;b&gt;Santoso&lt;/b&gt;.</p>', $body);
        $this->assertStringNotContainsString('script', $body);
    }

    public function test_render_body_wraps_plain_text_in_paragraphs(): void
    {
        $this->letter->update(['tanggal_surat' => '2026-08-06']);
        $body = $this->letter->renderBody();

        $this->assertStringContainsString('<p>Menerangkan bahwa Budi &lt;b&gt;Santoso&lt;/b&gt; beralamat di Jl. Merdeka 1, Bogor.', $body);
        $this->assertStringContainsString('Nomor surat SKU.001/KUA.VIII/2026, tanggal 06 Agustus 2026.</p>', $body);
    }

    public function test_render_body_aligns_colon_rows_into_table(): void
    {
        LetterTemplate::where('letter_type_id', $this->type->id)->update(['active' => false]);
        LetterTemplate::factory()->create([
            'letter_type_id' => $this->type->id,
            'name' => 'Template Identitas',
            'active' => true,
            'body' => "Menerangkan bahwa:\n\nNama : [nama]\nAlamat : [alamat]",
        ]);

        $body = $this->letter->renderBody();

        $this->assertStringContainsString('<table', $body);
        $this->assertStringContainsString('Budi &lt;b&gt;Santoso&lt;/b&gt;', $body);
        $this->assertStringContainsString('<p>Menerangkan bahwa:</p>', $body);
    }

    public function test_render_footer_replaces_placeholders_and_escapes_html(): void
    {
        $this->type->update([
            'kop_footer' => "Footer untuk [nama] - [nomor] - [kecamatan].\nBaris kedua [perihal].",
        ]);
        $this->letter->refresh();

        $footer = $this->letter->renderFooter();

        $this->assertStringContainsString('Budi &lt;b&gt;Santoso&lt;/b&gt;', $footer);
        $this->assertStringContainsString('SKU.001/KUA.VIII/2026', $footer);
        $this->assertStringContainsString('Bogor', $footer);
        $this->assertStringContainsString('Keterangan Domisili', $footer);
        $this->assertStringContainsString('<br>', $footer);
        $this->assertStringNotContainsString('<b>', $footer);
    }

    public function test_footer_renders_with_placeholders_and_lower_position(): void
    {
        $this->type->update([
            'kop_footer' => 'Footer [nama] - [nomor]',
            'kop_footer_enabled' => true,
        ]);
        $this->letter->refresh();

        $html = $this->renderPdfHtml([
            'kopFooter' => $this->letter->renderFooter(),
            'kopFooterEnabled' => true,
        ]);

        $this->assertStringContainsString('bottom: -1.5cm', $html);
        $this->assertStringContainsString('left: 0', $html);
        $this->assertStringContainsString('padding-left: 0', $html);
        $this->assertStringContainsString('Footer Budi &lt;b&gt;Santoso&lt;/b&gt; - SKU.001/KUA.VIII/2026', $html);
        $this->assertStringNotContainsString('[nama]', $html);
    }

    public function test_render_body_keeps_inline_table_borders(): void
    {
        LetterTemplate::where('letter_type_id', $this->type->id)->update([
            'body' => '<table style="border-collapse: collapse;"><tbody><tr>'
                .'<td style="border: 1px solid #000; padding: 4px;">Halo [nama] di [kecamatan]</td>'
                .'</tr></tbody></table>',
        ]);
        $this->letter->refresh();

        $body = $this->letter->renderBody();

        $this->assertStringContainsString('border: 1px solid #000', $body);
        $this->assertStringContainsString('Halo Budi &lt;b&gt;Santoso&lt;/b&gt; di Bogor', $body);
        $this->assertStringNotContainsString('[nama]', $body);
    }

    public function test_ttd_block_shown_by_default(): void
    {
        $html = $this->renderPdfHtml();

        $this->assertStringContainsString('<div class="ttd">', $html);
    }

    public function test_ttd_block_hidden_when_letter_type_disables_it(): void
    {
        $this->type->update(['tampilkan_ttd' => false]);
        $this->letter->refresh();

        $html = $this->renderPdfHtml(['ttdEnabled' => false]);

        $this->assertStringNotContainsString('<div class="ttd">', $html);
    }
}
