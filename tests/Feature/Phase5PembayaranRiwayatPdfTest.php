<?php

namespace Tests\Feature;

use App\Models\DetailResep;
use App\Models\Dokter;
use App\Models\JanjiTemu;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\Pembayaran;
use App\Models\RekamMedis;
use App\Models\Resep;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase5PembayaranRiwayatPdfTest extends TestCase
{
    use RefreshDatabase;

    public function test_proteksi_role_untuk_rute_phase_5(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $resepsionis = User::factory()->create(['role' => User::ROLE_RESEPSIONIS]);
        [$dokterUser] = $this->createDokter('dr. Nina', 'Umum', 'SIP-501');
        [$pasienUser] = $this->createPasien('Sari', 'RM-5001');

        $this->get('/resepsionis/pembayaran')->assertRedirect('/login');
        $this->get('/pasien/riwayat')->assertRedirect('/login');
        $this->get('/admin/laporan')->assertRedirect('/login');

        $this->actingAs($admin)->get('/resepsionis/pembayaran')->assertStatus(403);
        $this->actingAs($pasienUser)->get('/resepsionis/pembayaran')->assertStatus(403);
        $this->actingAs($dokterUser)->get('/resepsionis/pembayaran')->assertStatus(403);
        $this->actingAs($resepsionis)->get('/resepsionis/pembayaran')->assertStatus(200);

        $this->actingAs($admin)->get('/pasien/riwayat')->assertStatus(403);
        $this->actingAs($resepsionis)->get('/pasien/riwayat')->assertStatus(403);
        $this->actingAs($pasienUser)->get('/pasien/riwayat')->assertStatus(200);

        $this->actingAs($resepsionis)->get('/admin/laporan')->assertStatus(403);
        $this->actingAs($pasienUser)->get('/admin/laporan')->assertStatus(403);
        $this->actingAs($admin)->get('/admin/laporan')->assertStatus(200);
    }

    public function test_resepsionis_dapat_membuat_tagihan_otomatis_dan_melunasi_pembayaran(): void
    {
        $resepsionis = User::factory()->create(['role' => User::ROLE_RESEPSIONIS]);
        [, $dokter] = $this->createDokter('dr. Budi', 'Umum', 'SIP-502');
        [, $pasien] = $this->createPasien('Andi', 'RM-5002');

        $janji = JanjiTemu::create([
            'pasien_id' => $pasien->id,
            'dokter_id' => $dokter->id,
            'tanggal' => now()->toDateString(),
            'jam' => '09:00:00',
            'keluhan' => 'Demam',
            'status' => JanjiTemu::STATUS_SELESAI,
        ]);

        $rekamMedis = RekamMedis::create([
            'janji_temu_id' => $janji->id,
            'diagnosa' => 'Demam Akut',
            'tindakan' => 'Pemeriksaan fisik & resep',
        ]);

        $obat = Obat::create([
            'nama' => 'Paracetamol 500mg',
            'satuan' => 'Tablet',
            'stok' => 50,
            'harga' => 5000,
        ]);

        $resep = Resep::create([
            'rekam_medis_id' => $rekamMedis->id,
            'tanggal' => now()->toDateString(),
        ]);

        DetailResep::create([
            'resep_id' => $resep->id,
            'obat_id' => $obat->id,
            'dosis' => '500mg',
            'jumlah' => 6,
            'aturan_pakai' => '3x1 sesudah makan',
        ]);

        // 50.000 (konsultasi) + (6 x 5.000) = 80.000
        $this->actingAs($resepsionis)->post('/resepsionis/pembayaran', [
            'janji_temu_id' => $janji->id,
            'biaya_konsultasi' => 50000,
        ])->assertRedirect('/resepsionis/pembayaran');

        $pembayaran = Pembayaran::where('janji_temu_id', $janji->id)->firstOrFail();
        $this->assertSame(80000.0, (float) $pembayaran->total);
        $this->assertSame(Pembayaran::STATUS_BELUM_BAYAR, $pembayaran->status);

        $this->actingAs($resepsionis)->patch("/resepsionis/pembayaran/{$pembayaran->id}/bayar", [
            'metode' => 'QRIS',
            'tgl_bayar' => now()->toDateString(),
        ])->assertRedirect('/resepsionis/pembayaran');

        $pembayaran->refresh();
        $this->assertSame(Pembayaran::STATUS_LUNAS, $pembayaran->status);
        $this->assertSame('QRIS', $pembayaran->metode);

        // Pembayaran yang sudah lunas tidak bisa dibayar ulang
        $this->actingAs($resepsionis)->patch("/resepsionis/pembayaran/{$pembayaran->id}/bayar", [
            'metode' => 'Tunai',
        ])->assertSessionHas('error');
    }

    public function test_resepsionis_tidak_dapat_membuat_tagihan_untuk_janji_yang_belum_selesai(): void
    {
        $resepsionis = User::factory()->create(['role' => User::ROLE_RESEPSIONIS]);
        [, $dokter] = $this->createDokter('dr. Cici', 'Gigi', 'SIP-503');
        [, $pasien] = $this->createPasien('Bela', 'RM-5003');

        $janji = JanjiTemu::create([
            'pasien_id' => $pasien->id,
            'dokter_id' => $dokter->id,
            'tanggal' => now()->toDateString(),
            'jam' => '10:00:00',
            'keluhan' => 'Sakit gigi',
            'status' => JanjiTemu::STATUS_DIKONFIRMASI,
        ]);

        $this->actingAs($resepsionis)->post('/resepsionis/pembayaran', [
            'janji_temu_id' => $janji->id,
            'biaya_konsultasi' => 50000,
        ])->assertSessionHas('error');

        $this->assertDatabaseCount('pembayaran', 0);
    }

    public function test_pasien_dapat_melihat_riwayat_tagihan_dan_mengunduh_resep_pdf(): void
    {
        [$pasienUserA, $pasienA] = $this->createPasien('Citra', 'RM-5004');
        [$pasienUserB] = $this->createPasien('Dina', 'RM-5005');
        [, $dokter] = $this->createDokter('dr. Eko', 'Anak', 'SIP-504');

        $janji = JanjiTemu::create([
            'pasien_id' => $pasienA->id,
            'dokter_id' => $dokter->id,
            'tanggal' => now()->toDateString(),
            'jam' => '11:00:00',
            'keluhan' => 'Batuk pilek',
            'status' => JanjiTemu::STATUS_SELESAI,
        ]);

        $rekamMedis = RekamMedis::create([
            'janji_temu_id' => $janji->id,
            'diagnosa' => 'ISPA Ringan',
            'tindakan' => 'Terapi simtomatik',
        ]);

        $obat = Obat::create([
            'nama' => 'Ambroxol Sirup',
            'satuan' => 'Botol',
            'stok' => 15,
            'harga' => 25000,
        ]);

        $resep = Resep::create([
            'rekam_medis_id' => $rekamMedis->id,
            'tanggal' => now()->toDateString(),
        ]);

        DetailResep::create([
            'resep_id' => $resep->id,
            'obat_id' => $obat->id,
            'dosis' => '5ml',
            'jumlah' => 1,
            'aturan_pakai' => '3x1 sendok takar',
        ]);

        Pembayaran::create([
            'janji_temu_id' => $janji->id,
            'total' => 75000,
            'metode' => 'Tunai',
            'status' => Pembayaran::STATUS_LUNAS,
            'tgl_bayar' => now()->toDateString(),
        ]);

        $this->actingAs($pasienUserA)
            ->get('/pasien/riwayat')
            ->assertStatus(200)
            ->assertSee('ISPA Ringan')
            ->assertSee('75.000');

        $this->actingAs($pasienUserA)
            ->get("/pasien/riwayat/{$janji->id}")
            ->assertStatus(200)
            ->assertSee('Ambroxol Sirup')
            ->assertSee('50.000');

        // Pasien lain tidak boleh mengakses detail atau resep pasien A
        $this->actingAs($pasienUserB)->get("/pasien/riwayat/{$janji->id}")->assertStatus(403);
        $this->actingAs($pasienUserB)->get("/pasien/riwayat/{$janji->id}/resep-pdf")->assertStatus(403);

        $pdfResponse = $this->actingAs($pasienUserA)->get("/pasien/riwayat/{$janji->id}/resep-pdf");
        $pdfResponse->assertStatus(200);
        $pdfResponse->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $pdfResponse->getContent());
    }

    public function test_admin_dapat_melihat_laporan_klinik_dan_mengunduh_pdf(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        [, $dokter] = $this->createDokter('dr. Farah', 'Umum', 'SIP-505');
        [, $pasien] = $this->createPasien('Gilang', 'RM-5006');

        $today = now()->toDateString();

        $janji = JanjiTemu::create([
            'pasien_id' => $pasien->id,
            'dokter_id' => $dokter->id,
            'tanggal' => $today,
            'jam' => '08:30:00',
            'keluhan' => 'Cek kesehatan',
            'status' => JanjiTemu::STATUS_SELESAI,
        ]);

        Pembayaran::create([
            'janji_temu_id' => $janji->id,
            'total' => 120000,
            'metode' => 'Transfer Bank',
            'status' => Pembayaran::STATUS_LUNAS,
            'tgl_bayar' => $today,
        ]);

        Obat::create([
            'nama' => 'Vitamin C',
            'satuan' => 'Tablet',
            'stok' => 5,
            'harga' => 2000,
        ]);

        $this->actingAs($admin)
            ->get("/admin/laporan?tanggal_mulai={$today}&tanggal_selesai={$today}")
            ->assertStatus(200)
            ->assertSee('120.000')
            ->assertSee('Gilang')
            ->assertSee('Vitamin C');

        $pdfResponse = $this->actingAs($admin)
            ->get("/admin/laporan/pdf?tanggal_mulai={$today}&tanggal_selesai={$today}");
        $pdfResponse->assertStatus(200);
        $pdfResponse->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $pdfResponse->getContent());
    }

    /**
     * @return array{0: User, 1: Dokter}
     */
    private function createDokter(string $nama, string $spesialis, string $noSip): array
    {
        $user = User::factory()->create([
            'nama' => $nama,
            'role' => User::ROLE_DOKTER,
        ]);

        $dokter = Dokter::create([
            'user_id' => $user->id,
            'spesialis' => $spesialis,
            'no_sip' => $noSip,
        ]);

        return [$user, $dokter];
    }

    /**
     * @return array{0: User, 1: Pasien}
     */
    private function createPasien(string $nama, string $noRm): array
    {
        $user = User::factory()->create([
            'nama' => $nama,
            'role' => User::ROLE_PASIEN,
        ]);

        $pasien = Pasien::create([
            'user_id' => $user->id,
            'no_rekam_medis' => $noRm,
            'alamat' => 'Jl. Kesehatan No. 9',
            'no_hp' => '081234567890',
            'tgl_lahir' => '1997-08-17',
        ]);

        return [$user, $pasien];
    }
}
