<?php

namespace Tests\Feature;

use App\Models\SuratDokumen;
use App\Models\SuratRekap;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_an_empty_state_when_no_rekaps_exist(): void
    {
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSeeText('Dashboard Kegiatan')
            ->assertSeeText('Belum ada data pada filter ini')
            ->assertSeeText('Peninjauan manusia aktif');
    }

    public function test_dashboard_displays_saved_rekap_details_and_files(): void
    {
        SuratRekap::create([
            'tanggal_surat' => '2026-12-06',
            'no_surat' => '001/ABC/XII/2026',
            'perihal' => 'Undangan koordinasi',
            'tempat' => 'Jakarta',
            'nama_kegiatan' => 'Rapat koordinasi',
            'tanggal_kegiatan' => '2026-12-10',
            'asal_surat' => 'Instansi pengirim',
            'kategori' => 'surat_dinas',
            'tujuan' => 'Sekretaris',
            'perlakuan' => 'Diajukan ke kepala dinas',
            'ocr_text' => 'Teks dokumen',
            'status_review' => 'menunggu',
            'file_excel_path' => 'rekap/excel/rekap.xlsx',
            'file_surat_path' => 'rekap/surat/surat.pdf',
            'file_excel_name' => 'rekap.xlsx',
            'file_surat_name' => 'surat.pdf',
            'file_excel_size' => 100,
            'file_surat_size' => 50,
        ]);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSeeText('001/ABC/XII/2026')
            ->assertSeeText('Undangan koordinasi')
            ->assertSeeText('Rapat koordinasi')
            ->assertSeeText('Instansi pengirim')
            ->assertSeeText('rekap.xlsx')
            ->assertSeeText('surat.pdf');
    }

    public function test_dashboard_filters_by_schedule_and_displays_inline_details(): void
    {
        SuratRekap::create([
            'tanggal_surat' => '2026-12-09',
            'no_surat' => '010/XYZ/XII/2026',
            'perihal' => 'Undangan seminar',
            'kategori' => 'undangan',
            'tujuan' => 'Kepala Bidang',
            'tempat' => 'Gedung Utama',
            'nama_kegiatan' => 'Seminar koordinasi',
            'tanggal_kegiatan' => '2026-12-10',
            'asal_surat' => 'Instansi X',
            'status_review' => 'menunggu',
            'file_excel_path' => 'rekap/excel/rekap.xlsx',
            'file_excel_name' => 'rekap.xlsx',
        ]);

        $this->travelTo('2026-12-10 08:00:00');

        $this->get(route('dashboard', ['filter' => 'hari_ini']))
            ->assertOk()
            ->assertSeeText('Seminar koordinasi')
            ->assertSeeText('Kepala Bidang')
            ->assertSeeText('Gedung Utama')
            ->assertSeeText('Buka detail');
    }

    public function test_dashboard_review_updates_human_decision(): void
    {
        $rekap = SuratRekap::create([
            'tanggal_surat' => '2026-12-06',
            'no_surat' => '011/ABC/XII/2026',
            'perihal' => 'Surat tugas',
            'kategori' => 'surat_dinas',
            'tempat' => 'Jakarta',
            'nama_kegiatan' => 'Peninjauan lapangan',
            'tanggal_kegiatan' => '2026-12-12',
            'asal_surat' => 'Dinas',
            'status_review' => 'menunggu',
            'file_excel_path' => 'rekap/excel/rekap.xlsx',
            'file_excel_name' => 'rekap.xlsx',
        ]);

        $this->patch(route('surat.review', $rekap), [
            'status_review' => 'diterima',
            'perlakuan' => 'Siapkan surat perjalanan dinas',
        ])->assertRedirect();

        $rekap->refresh();
        $this->assertSame('diterima', $rekap->status_review);
        $this->assertSame('Siapkan surat perjalanan dinas', $rekap->perlakuan);
        $this->assertNotNull($rekap->reviewed_at);
    }

    public function test_dashboard_allows_downloading_excel_and_missing_files_return_not_found(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('rekap/excel/2026/12/rekap.xlsx', 'excel-content');

        $rekap = SuratRekap::create([
            'tanggal_surat' => '2026-12-06',
            'no_surat' => '012/ABC/XII/2026',
            'perihal' => 'Undangan rapat',
            'kategori' => 'undangan',
            'tempat' => 'Jakarta',
            'nama_kegiatan' => 'Rapat tahunan',
            'tanggal_kegiatan' => '2026-12-12',
            'asal_surat' => 'Dinas',
            'storage_disk' => 'local',
            'file_excel_path' => 'rekap/excel/2026/12/rekap.xlsx',
            'file_excel_name' => 'rekap.xlsx',
            'file_surat_path' => 'rekap/surat/2026/12/missing.pdf',
            'file_surat_name' => 'missing.pdf',
        ]);

        $this->get(route('surat.excel', $rekap))
            ->assertOk()
            ->assertDownload('rekap.xlsx');

        $this->get(route('surat.original', $rekap))
            ->assertNotFound();
    }

    public function test_dashboard_can_archive_download_and_delete_supporting_documents(): void
    {
        Storage::fake('local');

        $rekap = SuratRekap::create([
            'tanggal_surat' => '2026-12-06',
            'no_surat' => '013/ABC/XII/2026',
            'perihal' => 'Surat keputusan',
            'kategori' => 'surat_dinas',
            'tempat' => 'Bandung',
            'nama_kegiatan' => 'Rapat pimpinan',
            'tanggal_kegiatan' => '2026-12-12',
            'asal_surat' => 'Sekretariat',
            'storage_disk' => 'local',
            'file_excel_path' => 'rekap/excel/rekap.xlsx',
            'file_excel_name' => 'rekap.xlsx',
        ]);

        $this->post(route('surat.dokumen.store', $rekap), [
            'judul' => 'Notulensi Rapat Pimpinan',
            'jenis' => 'notulensi',
            'catatan' => 'Hasil final',
            'file' => UploadedFile::fake()->create('notulensi.pdf', 20, 'application/pdf'),
        ])->assertRedirect();

        $dokumen = SuratDokumen::firstOrFail();

        $this->assertSame('Notulensi Rapat Pimpinan', $dokumen->judul);
        $this->assertSame('notulensi', $dokumen->jenis);
        $this->assertSame('manusia', $dokumen->sumber);
        $this->assertTrue(Storage::disk('local')->exists($dokumen->file_path));

        $this->get(route('dokumen.download', $dokumen))
            ->assertOk()
            ->assertDownload('notulensi.pdf');

        $this->delete(route('dokumen.destroy', $dokumen))
            ->assertRedirect();

        $this->assertDatabaseCount('surat_dokumen', 0);
        $this->assertFalse(Storage::disk('local')->exists($dokumen->file_path));
    }
}
