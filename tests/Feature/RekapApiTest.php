<?php

namespace Tests\Feature;

use App\Models\SuratRekap;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RekapApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.rekap_api.token' => 'test-rekap-token']);
        Storage::fake('local');
    }

    public function test_rekap_upload_requires_a_valid_bearer_token(): void
    {
        $response = $this->post('/api/rekap');

        $response->assertUnauthorized();
        $this->assertDatabaseCount('surat_rekap', 0);
    }

    public function test_rekap_upload_reports_when_the_api_token_is_not_configured(): void
    {
        config(['services.rekap_api.token' => null]);

        $this->withToken('test-rekap-token')
            ->post('/api/rekap')
            ->assertServiceUnavailable();
    }

    public function test_rekap_upload_saves_data_and_excel_with_optional_letter(): void
    {
        $response = $this->withToken('test-rekap-token')->post('/api/rekap', [
            'tanggal_surat' => '2026-12-06',
            'no_surat' => '001/ABC/XII/2026',
            'perihal' => 'Undangan kegiatan',
            'tempat' => 'Jakarta',
            'nama_kegiatan' => 'Rapat koordinasi',
            'tanggal_kegiatan' => '2026-12-10',
            'asal_surat' => 'Instansi pengirim',
            'file_excel' => UploadedFile::fake()->create(
                'rekap.xlsx',
                10,
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ),
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.tanggal_surat', '2026-12-06')
            ->assertJsonPath('data.no_surat', '001/ABC/XII/2026')
            ->assertJsonPath('data.perihal', 'Undangan kegiatan')
            ->assertJsonPath('data.tempat', 'Jakarta')
            ->assertJsonPath('data.nama_kegiatan', 'Rapat koordinasi')
            ->assertJsonPath('data.tanggal_kegiatan', '2026-12-10')
            ->assertJsonPath('data.asal_surat', 'Instansi pengirim')
            ->assertJsonPath('data.file_excel_name', 'rekap.xlsx')
            ->assertJsonPath('data.file_surat_name', null);

        $rekap = SuratRekap::firstOrFail();

        $this->assertSame('2026-12-06', $rekap->tanggal_surat);
        $this->assertNull($rekap->file_surat_path);
        $this->assertTrue(Storage::disk('local')->exists($rekap->file_excel_path));
    }

    public function test_rekap_upload_stores_the_optional_original_letter(): void
    {
        $response = $this->withToken('test-rekap-token')->post('/api/rekap', [
            'tanggal_surat' => '2026-12-06',
            'no_surat' => '001/ABC/XII/2026',
            'perihal' => 'Undangan kegiatan',
            'tempat' => 'Jakarta',
            'nama_kegiatan' => 'Rapat koordinasi',
            'tanggal_kegiatan' => '2026-12-10',
            'asal_surat' => 'Instansi pengirim',
            'file_excel' => UploadedFile::fake()->create(
                'rekap.xlsx',
                10,
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ),
            'file_surat' => UploadedFile::fake()->create('surat.pdf', 5, 'application/pdf'),
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.file_surat_name', 'surat.pdf');

        $rekap = SuratRekap::firstOrFail();

        $this->assertNotNull($rekap->file_surat_path);
        $disk = Storage::disk('local');

        $this->assertTrue($disk->exists($rekap->file_excel_path));
        $this->assertTrue($disk->exists($rekap->file_surat_path));
    }
}
