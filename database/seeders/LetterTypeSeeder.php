<?php

namespace Database\Seeders;

use App\Models\LetterTemplate;
use App\Models\LetterType;
use App\Support\HtmlSanitizer;
use Illuminate\Database\Seeder;

class LetterTypeSeeder extends Seeder
{
    public function run(): void
    {
        $cutiBody = <<<'HTML'
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="width: 50%; vertical-align: top; text-align: left; font-size: 11px; line-height: 1.4;">ANAK LAMPIRAN 1. b<br>PERATURAN BADAN KEPEGAWAIAN NEGARA<br>REPUBLIK INDONESIA<br>NOMOR 24 TAHUN 2017<br>TENTANG<br>TATA CARA PEMBERIAN CUTI PEGAWAI NEGERI SIPIL</td>
                <td style="width: 50%; vertical-align: top; text-align: left; font-size: 11px; line-height: 1.4;">[kabupaten], [tanggal_surat]<br><br>Kepada<br><br>Yth. Kepala Kantor Kementerian Agama<br>Kabupaten [kabupaten]<br>di<br>[kabupaten]</td>
            </tr>
        </table>
        <table style="width: 100%; border-collapse: collapse; font-size: 11px; text-align: left;">
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; width: 34px; vertical-align: top;">I.</td>
                <td colspan="5" style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">DATA PEGAWAI</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td style="border: 1px solid #000; padding: 3px 6px; width: 90px; vertical-align: top;">Nama</td>
                <td style="border: 1px solid #000; padding: 3px 6px; width: 170px; vertical-align: top;">[nama]</td>
                <td style="border: 1px solid #000; padding: 3px 6px; width: 80px; vertical-align: top;">NIP</td>
                <td colspan="2" style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">[nip]</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">Jabatan</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">[jabatan]</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">Masa Kerja</td>
                <td colspan="2" style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">[masa_kerja]</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">Unit Kerja</td>
                <td colspan="4" style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">[unit_kerja]</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">II.</td>
                <td colspan="5" style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">JENIS CUTI YANG DIAMBIL**</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td colspan="2" style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">1. Cuti Tahunan</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">2. Cuti Besar</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td colspan="2" style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">3. Cuti Sakit</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">4. Cuti Melahirkan</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td colspan="2" style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">5. Cuti Karena Alasan Penting</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">6. Cuti di Luar Tanggungan Negara</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td colspan="5" style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">Jenis cuti yang diambil: [jenis_cuti]</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">III.</td>
                <td colspan="5" style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">ALASAN CUTI</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">Alasan</td>
                <td colspan="4" style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">[alasan_cuti]</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">IV.</td>
                <td colspan="5" style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">LAMANYA CUTI</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">Selama</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">[lamanya]</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">(hari/bulan/tahun)*</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">mulai tanggal</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">[mulai_tanggal]</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td colspan="3" style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">s/d</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">[sampai_tanggal]</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">V.</td>
                <td colspan="5" style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">CATATAN CUTI***</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td colspan="3" style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">1. CUTI TAHUNAN</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">2. CUTI BESAR</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">Tahun</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">Sisa</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">Keterangan</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">3. CUTI SAKIT</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">N-2</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">[sisa_cuti_n2]</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">4. CUTI MELAHIRKAN</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">N-1</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">[sisa_cuti_n1]</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">5. CUTI KARENA ALASAN PENTING</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">N</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">[sisa_cuti_n]</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">6. CUTI DI LUAR TANGGUNGAN NEGARA</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">VI.</td>
                <td colspan="5" style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">ALAMAT SELAMA MENJALANKAN CUTI</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td colspan="3" rowspan="4" style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">[alamat_cuti]</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">Telp</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">[telp]</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td colspan="2" style="border: 1px solid #000; padding: 3px 6px; vertical-align: top; text-align: right;">Hormat saya,</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td colspan="2" style="border: 1px solid #000; padding: 3px 6px; vertical-align: top; text-align: center;">PEGAWAI</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td colspan="2" style="border: 1px solid #000; padding: 3px 6px; vertical-align: top; text-align: center;">NIP. [nip]</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">VII.</td>
                <td colspan="5" style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">PERTIMBANGAN ATASAN LANGSUNG**</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">DISETUJUI</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">PERUBAHAN****</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">DITANGGUHKAN****</td>
                <td colspan="2" style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">TIDAK DISETUJUI****</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td colspan="2" style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td colspan="3" style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td colspan="2" style="border: 1px solid #000; padding: 3px 6px; text-align: center; vertical-align: middle; height: 60px;">ATASAN LANGSUNG +STEMPEL<br>NIP.</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">VIII.</td>
                <td colspan="5" style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">KEPUTUSAN PEJABAT YANG BERWENANG MEMBERIKAN CUTI**</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">DISETUJUI</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">PERUBAHAN****</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">DITANGGUHKAN**</td>
                <td colspan="2" style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">TIDAK DISETUJUI****</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td colspan="2" style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
            </tr>
            <tr>
                <td style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td colspan="3" style="border: 1px solid #000; padding: 3px 6px; vertical-align: top;">&nbsp;</td>
                <td colspan="2" style="border: 1px solid #000; padding: 3px 6px; text-align: center; vertical-align: middle; height: 80px;">Kepala<br><br>[kepala_nama]<br>NIP. [kepala_nip]</td>
            </tr>
        </table>
        <p style="margin: 8px 0 0 0;">Catatan :</p>
        <p style="margin: 0;">*&nbsp;&nbsp;&nbsp;&nbsp;Coret yang tidak perlu</p>
        <p style="margin: 0;">**&nbsp;&nbsp;&nbsp;&nbsp;pilih salah satu dengan memberi tanda centang (√)</p>
        <p style="margin: 0;">***&nbsp;&nbsp;&nbsp;&nbsp;diisi oleh pejabat yang menangani bidang kepegawaian sebelum PNS mengajukan cuti</p>
        <p style="margin: 0;">****&nbsp;&nbsp;&nbsp;&nbsp;diberi tanda centang dan alasannya</p>
        <p style="margin: 0;">N&nbsp;&nbsp;&nbsp;&nbsp;= Cuti tahun berjalan</p>
        <p style="margin: 0;">N-1&nbsp;&nbsp;&nbsp;&nbsp;= Sisa cuti 1 tahun sebelumnya</p>
        <p style="margin: 0;">N-2&nbsp;&nbsp;&nbsp;&nbsp;= Sisa cuti 2 tahun sebelumnya</p>
        HTML;

        $types = [
            [
                'code' => 'SPN',
                'name' => 'Surat Pengantar Nikah',
                'description' => 'Pengantar untuk pencatatan perkawinan di KUA.',
                'permohonan_body' => "Memohon agar diterbitkan Surat Pengantar Nikah untuk pelaksanaan akad nikah atas nama [nama_suami] dan [nama_istri] yang rencananya dilaksanakan pada tanggal [tanggal_nikah] bertempat di [tempat_nikah].\n\nDemikian Surat Permohonan ini kami buat dengan sebenar-benarnya agar dapat menjadi maklum.",
                'publik' => false,
                'fields' => [
                    ['name' => 'nama_suami', 'label' => 'Nama Calon Suami', 'type' => 'text', 'required' => true],
                    ['name' => 'ttl_suami', 'label' => 'Tempat, Tgl Lahir Suami', 'type' => 'text', 'required' => true],
                    ['name' => 'nama_istri', 'label' => 'Nama Calon Istri', 'type' => 'text', 'required' => true],
                    ['name' => 'ttl_istri', 'label' => 'Tempat, Tgl Lahir Istri', 'type' => 'text', 'required' => true],
                    ['name' => 'alamat', 'label' => 'Alamat', 'type' => 'textarea', 'required' => true],
                    ['name' => 'tempat_nikah', 'label' => 'Tempat Akad Nikah', 'type' => 'text', 'required' => false],
                    ['name' => 'tanggal_nikah', 'label' => 'Tanggal Akad Nikah', 'type' => 'date', 'required' => false],
                ],
                'templates' => [
                    [
                        'name' => 'Template Surat Pengantar Nikah',
                        'body' => "Yang bertanda tangan di bawah ini, Kepala Kantor Urusan Agama Kecamatan [kecamatan] Kabupaten [kabupaten], menerangkan bahwa:\n\nNama Calon Suami : [nama_suami]\nTempat, Tgl Lahir : [ttl_suami]\n\nNama Calon Istri : [nama_istri]\nTempat, Tgl Lahir : [ttl_istri]\n\nAlamat : [alamat]\n\nKedua orang tersebut di atas bermaksud melangsungkan akad nikah yang insya Allah dilaksanakan pada tanggal [tanggal_nikah] bertempat di [tempat_nikah].\n\nSehubungan dengan hal tersebut, kami memberikan pengantar agar kedua calon mempelai dapat melaksanakan proses pencatatan perkawinan sesuai ketentuan yang berlaku.",
                    ],
                ],
            ],
            [
                'code' => 'SKU',
                'name' => 'Surat Keterangan (Umum)',
                'description' => 'Surat keterangan untuk keperluan umum (belum menikah, domisili, dll).',
                'permohonan_body' => "Memohon agar diterbitkan Surat Keterangan atas nama [nama] yang diperlukan untuk keperluan [keperluan].\n\nDemikian Surat Permohonan ini kami buat dengan sebenar-benarnya agar dapat menjadi maklum.",
                'publik' => false,
                'fields' => [
                    ['name' => 'nama', 'label' => 'Nama Lengkap', 'type' => 'text', 'required' => true],
                    ['name' => 'ttl', 'label' => 'Tempat, Tgl Lahir', 'type' => 'text', 'required' => true],
                    ['name' => 'nik', 'label' => 'NIK', 'type' => 'text', 'required' => false],
                    ['name' => 'alamat', 'label' => 'Alamat', 'type' => 'textarea', 'required' => true],
                    ['name' => 'keperluan', 'label' => 'Keperluan', 'type' => 'select', 'required' => true, 'options' => ['Keterangan Belum Menikah', 'Keterangan Domisili', 'Keterangan untuk Beasiswa', 'Keterangan untuk Melamar Kerja', 'Keterangan lainnya']],
                ],
                'templates' => [
                    [
                        'name' => 'Template Surat Keterangan Umum',
                        'body' => "Yang bertanda tangan di bawah ini, Kepala Kantor Urusan Agama Kecamatan [kecamatan] Kabupaten [kabupaten], dengan ini menerangkan bahwa:\n\nNama : [nama]\nTempat, Tgl Lahir : [ttl]\nNIK : [nik]\nAlamat : [alamat]\n\nAdalah benar yang bersangkutan merupakan warga di wilayah Kecamatan [kecamatan] dan beragama Islam. Surat keterangan ini dibuat untuk keperluan [keperluan].\n\nDemikian surat keterangan ini dibuat untuk dipergunakan sebagaimana mestinya.",
                    ],
                ],
            ],
            [
                'code' => 'SPC',
                'name' => 'Surat Pengantar Cerai/Talak',
                'description' => 'Pengantar permohonan cerai/talak ke Pengadilan Agama.',
                'permohonan_body' => "Memohon agar diterbitkan Surat Pengantar Cerai/Talak atas nama [nama_suami] dan [nama_istri] yang telah menikah pada tanggal [tanggal_nikah] di [tempat_nikah], dengan alasan [alasan].\n\nDemikian Surat Permohonan ini kami buat dengan sebenar-benarnya agar dapat menjadi maklum.",
                'publik' => false,
                'fields' => [
                    ['name' => 'nama_suami', 'label' => 'Nama Suami', 'type' => 'text', 'required' => true],
                    ['name' => 'nama_istri', 'label' => 'Nama Istri', 'type' => 'text', 'required' => true],
                    ['name' => 'tempat_nikah', 'label' => 'Tempat Nikah', 'type' => 'text', 'required' => true],
                    ['name' => 'tanggal_nikah', 'label' => 'Tanggal Nikah', 'type' => 'date', 'required' => true],
                    ['name' => 'alasan', 'label' => 'Alasan Permohonan', 'type' => 'select', 'required' => true, 'options' => ['Perselisihan terus-menerus', 'Ekonomi', 'Kekerasan dalam rumah tangga', 'Alasan lainnya']],
                ],
                'templates' => [
                    [
                        'name' => 'Template Surat Pengantar Cerai/Talak',
                        'body' => "Yang bertanda tangan di bawah ini, Kepala Kantor Urusan Agama Kecamatan [kecamatan] Kabupaten [kabupaten], menerangkan bahwa:\n\nNama Suami : [nama_suami]\nNama Istri : [nama_istri]\n\nKedua orang tersebut telah menikah pada tanggal [tanggal_nikah] di [tempat_nikah] dan telah tercatat di KUA Kecamatan [kecamatan].\n\nSaat ini pasangan tersebut bermaksud mengajukan permohonan cerai/talak dengan alasan [alasan]. Surat pengantar ini dibuat sebagai kelengkapan permohonan ke Pengadilan Agama.",
                    ],
                ],
            ],
            [
                'code' => 'SUP',
                'name' => 'Surat Undangan/Pemberitahuan',
                'description' => 'Undangan kegiatan atau pemberitahuan resmi.',
                'permohonan_body' => "Memohon agar diterbitkan Surat Undangan/Pemberitahuan untuk acara [acara] yang akan dilaksanakan pada tanggal [tanggal_acara] pukul [waktu_acara] bertempat di [tempat_acara].\n\nDemikian Surat Permohonan ini kami buat dengan sebenar-benarnya agar dapat menjadi maklum.",
                'publik' => false,
                'fields' => [
                    ['name' => 'nama_undangan', 'label' => 'Nama Undangan', 'type' => 'text', 'required' => true],
                    ['name' => 'tanggal_acara', 'label' => 'Tanggal Acara', 'type' => 'date', 'required' => true],
                    ['name' => 'waktu_acara', 'label' => 'Waktu Acara', 'type' => 'text', 'required' => true],
                    ['name' => 'tempat_acara', 'label' => 'Tempat Acara', 'type' => 'text', 'required' => true],
                    ['name' => 'acara', 'label' => 'Nama Acara', 'type' => 'text', 'required' => true],
                ],
                'templates' => [
                    [
                        'name' => 'Template Surat Undangan',
                        'body' => "Dalam rangka acara [acara], kami mengundang Saudara untuk hadir pada:\n\nHari, Tanggal : [tanggal_acara]\nWaktu : [waktu_acara]\nTempat : [tempat_acara]\n\nDemikian undangan ini disampaikan. Atas perhatian dan kehadiran Saudara, kami ucapkan terima kasih.",
                    ],
                ],
            ],
            [
                'code' => 'SIN',
                'name' => 'Surat Internal/Administrasi',
                'description' => 'Nota dinas, surat tugas, dan surat administrasi internal KUA.',
                'permohonan_body' => "Memohon agar diterbitkan [jenis_internal] atas nama [nama_pegawai] untuk melaksanakan tugas sebagai berikut:\n[uraian]\n\nDemikian Surat Permohonan ini kami buat dengan sebenar-benarnya agar dapat menjadi maklum.",
                'publik' => false,
                'fields' => [
                    ['name' => 'nama_pegawai', 'label' => 'Nama Pegawai', 'type' => 'text', 'required' => true],
                    ['name' => 'nip', 'label' => 'NIP', 'type' => 'text', 'required' => false],
                    ['name' => 'jenis_internal', 'label' => 'Jenis Surat', 'type' => 'select', 'required' => true, 'options' => ['Nota Dinas', 'Surat Tugas', 'Surat Perintah']],
                    ['name' => 'uraian', 'label' => 'Uraian Tugas', 'type' => 'textarea', 'required' => true],
                ],
                'templates' => [
                    [
                        'name' => 'Template Surat Internal',
                        'body' => "Berdasarkan surat perintah dari Kepala Kantor Urusan Agama Kecamatan [kecamatan], kami menugaskan:\n\nNama : [nama_pegawai]\nNIP : [nip]\n\nUntuk melaksanakan tugas sebagai berikut:\n[uraian]\n\nDemikian surat ini dibuat untuk dilaksanakan dengan penuh tanggung jawab.",
                    ],
                ],
            ],
            [
                'code' => 'SP',
                'name' => 'Surat Pengantar',
                'description' => 'Pengantar untuk keperluan SKCK, domisili, beasiswa, dan lainnya.',
                'permohonan_body' => "Memohon agar diterbitkan Surat Pengantar atas nama [nama] yang diperlukan untuk keperluan [keperluan].\n\nDemikian Surat Permohonan ini kami buat dengan sebenar-benarnya agar dapat menjadi maklum.",
                'publik' => false,
                'fields' => [
                    ['name' => 'nama', 'label' => 'Nama Lengkap', 'type' => 'text', 'required' => true],
                    ['name' => 'ttl', 'label' => 'Tempat, Tgl Lahir', 'type' => 'text', 'required' => true],
                    ['name' => 'nik', 'label' => 'NIK', 'type' => 'text', 'required' => false],
                    ['name' => 'alamat', 'label' => 'Alamat', 'type' => 'textarea', 'required' => true],
                    ['name' => 'keperluan', 'label' => 'Keperluan', 'type' => 'select', 'required' => true, 'options' => ['Pengantar SKCK', 'Pengantar Domisili', 'Pengantar Beasiswa', 'Pengantar Melamar Kerja', 'Pengantar lainnya']],
                ],
                'templates' => [
                    [
                        'name' => 'Template Surat Pengantar',
                        'body' => "Yang bertanda tangan di bawah ini, Kepala Kantor Urusan Agama Kecamatan [kecamatan] Kabupaten [kabupaten], menerangkan bahwa:\n\nNama : [nama]\nTempat, Tgl Lahir : [ttl]\nNIK : [nik]\nAlamat : [alamat]\n\nYang bersangkutan adalah warga di wilayah Kecamatan [kecamatan] dan beragama Islam. Surat pengantar ini dibuat untuk keperluan [keperluan].\n\nDemikian surat pengantar ini dibuat untuk dipergunakan sebagaimana mestinya.",
                    ],
                ],
            ],
            [
                'code' => 'SPD',
                'name' => 'Surat Permohonan Duplikat Akta Nikah',
                'description' => 'Permohonan penggantian akta nikah yang hilang atau rusak.',
                'permohonan_body' => "Memohon agar diterbitkan Duplikat Akta Nikah atas nama [nama] dengan Nomor Akta Nikah: [no_akta] tanggal: [tanggal_akta]. Duplikat Akta Nikah tersebut diperlukan karena [alasan].\n\nDemikian Surat Permohonan ini kami buat dengan sebenar-benarnya agar dapat menjadi maklum.",
                'publik' => true,
                'fields' => [
                    ['name' => 'nama', 'label' => 'Nama Lengkap', 'type' => 'text', 'required' => true],
                    ['name' => 'no_akta', 'label' => 'Nomor Akta Nikah', 'type' => 'text', 'required' => true],
                    ['name' => 'tanggal_akta', 'label' => 'Tanggal Akta Nikah', 'type' => 'date', 'required' => true],
                    ['name' => 'tempat_akad', 'label' => 'Tempat Akad Nikah', 'type' => 'text', 'required' => true],
                    ['name' => 'alasan', 'label' => 'Alasan Permohonan', 'type' => 'select', 'required' => true, 'options' => ['Akta hilang', 'Akta rusak', 'Keperluan lainnya']],
                ],
                'templates' => [
                    [
                        'name' => 'Template Surat Permohonan Duplikat Akta Nikah',
                        'body' => "Yang bertanda tangan di bawah ini:\n\nNama : [nama]\nNomor Akta : [no_akta]\nTanggal Akta : [tanggal_akta]\nTempat Akad : [tempat_akad]\n\nDengan ini mengajukan permohonan duplikat Akta Nikah karena [alasan].\n\nDemikian permohonan ini kami sampaikan untuk dapat diproses sebagaimana mestinya.",
                    ],
                ],
            ],
            [
                'code' => 'SPA',
                'name' => 'Surat Permohonan Perubahan Akta',
                'description' => 'Permohonan perbaikan/perubahan data pada akta nikah.',
                'permohonan_body' => "Memohon agar diterbitkan Perubahan Data Akta Nikah atas nama [nama] dengan Nomor Akta Nikah: [no_akta] tanggal: [tanggal_akta]. Perubahan yang dimohon adalah [jenis_perubahan], dengan uraian sebagai berikut:\n[uraian]\n\nDemikian Surat Permohonan ini kami buat dengan sebenar-benarnya agar dapat menjadi maklum.",
                'publik' => true,
                'fields' => [
                    ['name' => 'nama', 'label' => 'Nama Lengkap', 'type' => 'text', 'required' => true],
                    ['name' => 'no_akta', 'label' => 'Nomor Akta Nikah', 'type' => 'text', 'required' => true],
                    ['name' => 'tanggal_akta', 'label' => 'Tanggal Akta Nikah', 'type' => 'date', 'required' => true],
                    ['name' => 'jenis_perubahan', 'label' => 'Jenis Perubahan', 'type' => 'select', 'required' => true, 'options' => ['Perubahan nama', 'Perubahan tanggal/tempat lahir', 'Perbaikan penulisan data', 'Perubahan data lainnya']],
                    ['name' => 'uraian', 'label' => 'Uraian Perubahan', 'type' => 'textarea', 'required' => true],
                ],
                'templates' => [
                    [
                        'name' => 'Template Surat Permohonan Perubahan Akta',
                        'body' => "Yang bertanda tangan di bawah ini:\n\nNama : [nama]\nNomor Akta : [no_akta]\nTanggal Akta : [tanggal_akta]\n\nDengan ini mengajukan permohonan perubahan data pada Akta Nikah, yaitu [jenis_perubahan], dengan uraian sebagai berikut:\n[uraian]\n\nDemikian permohonan ini kami sampaikan untuk dapat diproses sebagaimana mestinya.",
                    ],
                ],
            ],
            [
                'code' => 'SPM',
                'name' => 'Surat Permohonan (Umum)',
                'description' => 'Permohonan keterangan atau layanan lain secara umum.',
                'permohonan_body' => "Memohon agar diterbitkan surat sesuai perihal berikut:\n[perihal]\n\nDemikian Surat Permohonan ini kami buat dengan sebenar-benarnya agar dapat menjadi maklum.",
                'publik' => false,
                'fields' => [
                    ['name' => 'nama', 'label' => 'Nama Lengkap', 'type' => 'text', 'required' => true],
                    ['name' => 'ttl', 'label' => 'Tempat, Tgl Lahir', 'type' => 'text', 'required' => true],
                    ['name' => 'nik', 'label' => 'NIK', 'type' => 'text', 'required' => false],
                    ['name' => 'alamat', 'label' => 'Alamat', 'type' => 'textarea', 'required' => true],
                    ['name' => 'perihal', 'label' => 'Perihal Permohonan', 'type' => 'textarea', 'required' => true],
                ],
                'templates' => [
                    [
                        'name' => 'Template Surat Permohonan Umum',
                        'body' => "Yang bertanda tangan di bawah ini:\n\nNama : [nama]\nTempat, Tgl Lahir : [ttl]\nNIK : [nik]\nAlamat : [alamat]\n\nDengan ini mengajukan permohonan sebagai berikut:\n[perihal]\n\nDemikian permohonan ini kami sampaikan untuk dapat diproses sebagaimana mestinya.",
                    ],
                ],
            ],
            [
                'code' => 'SKN',
                'name' => 'Surat Keterangan Nikah',
                'description' => 'Keterangan telah menikah untuk keperluan tunjangan, asuransi, BPJS, dan lainnya.',
                'permohonan_body' => "Memohon agar diterbitkan Surat Keterangan Nikah atas nama [nama] yang telah menikah dengan [nama_pasangan] pada tanggal [tanggal_nikah] di [tempat_nikah], untuk keperluan [keperluan].\n\nDemikian Surat Permohonan ini kami buat dengan sebenar-benarnya agar dapat menjadi maklum.",
                'publik' => true,
                'fields' => [
                    ['name' => 'nama', 'label' => 'Nama Lengkap', 'type' => 'text', 'required' => true],
                    ['name' => 'ttl', 'label' => 'Tempat, Tgl Lahir', 'type' => 'text', 'required' => true],
                    ['name' => 'nik', 'label' => 'NIK', 'type' => 'text', 'required' => false],
                    ['name' => 'alamat', 'label' => 'Alamat', 'type' => 'textarea', 'required' => true],
                    ['name' => 'nama_pasangan', 'label' => 'Nama Suami/Istri', 'type' => 'text', 'required' => true],
                    ['name' => 'tempat_nikah', 'label' => 'Tempat Nikah', 'type' => 'text', 'required' => true],
                    ['name' => 'tanggal_nikah', 'label' => 'Tanggal Nikah', 'type' => 'date', 'required' => true],
                    ['name' => 'keperluan', 'label' => 'Keperluan', 'type' => 'select', 'required' => true, 'options' => ['Tunjangan keluarga', 'Asuransi', 'BPJS Kesehatan', 'Keperluan lainnya']],
                ],
                'templates' => [
                    [
                        'name' => 'Template Surat Keterangan Nikah',
                        'body' => "Yang bertanda tangan di bawah ini, Kepala Kantor Urusan Agama Kecamatan [kecamatan] Kabupaten [kabupaten], dengan ini menerangkan bahwa:\n\nNama : [nama]\nTempat, Tgl Lahir : [ttl]\nNIK : [nik]\nAlamat : [alamat]\n\nBenar yang bersangkutan telah melangsungkan pernikahan dengan [nama_pasangan] pada tanggal [tanggal_nikah] di [tempat_nikah] dan telah tercatat di Kantor Urusan Agama.\n\nSurat keterangan ini dibuat untuk keperluan [keperluan].\n\nDemikian surat keterangan ini dibuat untuk dipergunakan sebagaimana mestinya.",
                    ],
                ],
            ],
            [
                'code' => 'PNL',
                'name' => 'Surat Permohonan Pencatatan Nikah Luar Negeri',
                'description' => 'Permohonan pencatatan perkawinan Warga Negara Indonesia yang dilangsungkan di luar negeri.',
                'permohonan_body' => "Memohon agar dicatatkan perkawinan yang telah dilangsungkan pada tanggal [tanggal_nikah] di [tempat_nikah], [negara], atas nama [nama_suami] dan [nama_istri].\n\nDemikian Surat Permohonan ini kami buat dengan sebenar-benarnya agar dapat menjadi maklum.",
                'publik' => true,
                'fields' => [
                    ['name' => 'nama_suami', 'label' => 'Nama Suami', 'type' => 'text', 'required' => true],
                    ['name' => 'ttl_suami', 'label' => 'Tempat, Tgl Lahir Suami', 'type' => 'text', 'required' => true],
                    ['name' => 'nama_istri', 'label' => 'Nama Istri', 'type' => 'text', 'required' => true],
                    ['name' => 'ttl_istri', 'label' => 'Tempat, Tgl Lahir Istri', 'type' => 'text', 'required' => true],
                    ['name' => 'tempat_nikah', 'label' => 'Tempat Akad Nikah', 'type' => 'text', 'required' => true],
                    ['name' => 'tanggal_nikah', 'label' => 'Tanggal Akad Nikah', 'type' => 'date', 'required' => true],
                    ['name' => 'negara', 'label' => 'Negara Tempat Nikah', 'type' => 'text', 'required' => true],
                    ['name' => 'alamat', 'label' => 'Alamat', 'type' => 'textarea', 'required' => true],
                ],
                'templates' => [
                    [
                        'name' => 'Template Surat Permohonan Pencatatan Nikah Luar Negeri',
                        'body' => "Yang bertanda tangan di bawah ini:\n\nNama Suami : [nama_suami]\nTempat, Tgl Lahir : [ttl_suami]\n\nNama Istri : [nama_istri]\nTempat, Tgl Lahir : [ttl_istri]\n\nAlamat : [alamat]\n\nDengan ini mengajukan permohonan pencatatan perkawinan yang telah dilangsungkan pada tanggal [tanggal_nikah] di [tempat_nikah], [negara], sesuai ketentuan pencatatan perkawinan bagi Warga Negara Indonesia di luar negeri.\n\nDemikian permohonan ini kami sampaikan untuk dapat diproses sebagaimana mestinya.",
                    ],
                ],
            ],
            [
                'code' => 'CUTI',
                'name' => 'Formulir Permintaan dan Pemberian Cuti',
                'permohonan_judul' => 'Permohonan Cuti',
                'description' => 'Formulir permintaan dan pemberian cuti pegawai (Anak Lampiran 1.b Peraturan BKPN No. 24 Tahun 2017).',
                'permohonan_body' => "Memohon penerbitan Formulir Permintaan dan Pemberian Cuti atas nama [nama] untuk menjalankan [jenis_cuti] selama [lamanya] mulai tanggal [mulai_tanggal] sampai [sampai_tanggal].\n\nDemikian permohonan ini kami sampaikan untuk dapat diproses sebagaimana mestinya.",
                'publik' => false,
                'kop_enabled' => false,
                'kop_footer_enabled' => false,
                'tampilkan_ttd' => false,
                'fields' => [
                    ['name' => 'nama', 'label' => 'Nama', 'type' => 'text', 'required' => true],
                    ['name' => 'nip', 'label' => 'NIP', 'type' => 'text', 'required' => true],
                    ['name' => 'jabatan', 'label' => 'Jabatan', 'type' => 'text', 'required' => true],
                    ['name' => 'masa_kerja', 'label' => 'Masa Kerja', 'type' => 'text', 'required' => false],
                    ['name' => 'unit_kerja', 'label' => 'Unit Kerja', 'type' => 'text', 'required' => false],
                    ['name' => 'jenis_cuti', 'label' => 'Jenis Cuti', 'type' => 'select', 'required' => true, 'options' => ['Cuti Tahunan', 'Cuti Besar', 'Cuti Sakit', 'Cuti Melahirkan', 'Cuti Karena Alasan Penting', 'Cuti di Luar Tanggungan Negara']],
                    ['name' => 'alasan_cuti', 'label' => 'Alasan Cuti', 'type' => 'textarea', 'required' => true],
                    ['name' => 'lamanya', 'label' => 'Lamanya Cuti', 'type' => 'text', 'required' => true],
                    ['name' => 'mulai_tanggal', 'label' => 'Mulai Tanggal', 'type' => 'date', 'required' => true],
                    ['name' => 'sampai_tanggal', 'label' => 'Sampai Tanggal', 'type' => 'date', 'required' => true],
                    ['name' => 'alamat_cuti', 'label' => 'Alamat Selama Cuti', 'type' => 'textarea', 'required' => false],
                    ['name' => 'telp', 'label' => 'Telepon', 'type' => 'text', 'required' => false],
                    ['name' => 'sisa_cuti_n2', 'label' => 'Sisa Cuti 2 Tahun Sebelumnya (N-2)', 'type' => 'text', 'required' => false],
                    ['name' => 'sisa_cuti_n1', 'label' => 'Sisa Cuti 1 Tahun Sebelumnya (N-1)', 'type' => 'text', 'required' => false],
                    ['name' => 'sisa_cuti_n', 'label' => 'Sisa Cuti Tahun Berjalan (N)', 'type' => 'text', 'required' => false],
                ],
                'templates' => [
                    [
                        'name' => 'Formulir Permintaan dan Pemberian Cuti',
                        'body' => HtmlSanitizer::normalize($cutiBody),
                    ],
                ],
            ],
        ];

        foreach ($types as $typeData) {
            $templates = $typeData['templates'];
            unset($typeData['templates']);

            $type = LetterType::updateOrCreate(
                ['code' => $typeData['code']],
                $typeData
            );

            foreach ($templates as $template) {
                LetterTemplate::updateOrCreate(
                    ['letter_type_id' => $type->id, 'name' => $template['name']],
                    $template
                );
            }
        }
    }
}
