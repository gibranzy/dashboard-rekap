<?php

namespace Tests\Feature;

use App\Models\SuratRekap;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_an_empty_state_when_no_rekaps_exist(): void
    {
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSeeText('Dashboard Kumpulin.com')
            ->assertSeeText('Belum ada data rekap')
            ->assertSeeText('POST /api/rekap');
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
}
