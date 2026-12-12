<?php

namespace Tests\Feature;

use App\Models\Dokter;
use App\Models\JadwalDokter;
use App\Models\JanjiTemu;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\RekamMedis;
use App\Models\Resep;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase4PemeriksaanDokterTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_pemeriksaan_hanya_dapat_diakses_oleh_dokter(): void
    {
        $pasien = User::factory()->create(['role' => User::ROLE_PASIEN]);
        $resepsionis = User::factory()->create(['role' => User::ROLE_RESEPSIONIS]);
        $dokterUser = User::factory()->create(['role' => User::ROLE_DOKTER]);
        Dokter::create([
            'user_id' => $dokterUser->id,
            'spesialis' => 'Umum',
            'no_sip' => 'SIP-001',
        ]);

        $this->actingAs($pasien)->get('/dokter/pemeriksaan')->assertStatus(403);
        $this->actingAs($resepsionis)->get('/dokter/pemeriksaan')->assertStatus(403);
        $this->actingAs($dokterUser)->get('/dokter/pemeriksaan')->assertStatus(200);
    }

    public function test_dokter_dapat_melihat_jadwal_dan_antrean_janji_temu_miliknya(): void
    {
        [$dokterUser, $dokter] = $this->createDokter('dr. Andi', 'Umum', 'SIP-101');
        [, $pasien] = $this->createPasien('Budi', 'RM-1001');

        JadwalDokter::create([
            'dokter_id' => $dokter->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '12:00:00',
        ]);

        JanjiTemu::create([
            'pasien_id' => $pasien->id,
            'dokter_id' => $dokter->id,
            'tanggal' => now()->addDay()->toDateString(),
            'jam' => '09:00:00',
            'keluhan' => 'Demam tinggi',
            'status' => JanjiTemu::STATUS_DIKONFIRMASI,
        ]);

        $this->actingAs($dokterUser)
            ->get('/dokter/pemeriksaan')
            ->assertStatus(200)
            ->assertSee('Senin')
            ->assertSee('Budi')
            ->assertSee('Demam tinggi');
    }

    public function test_dokter_dapat_menyimpan_rekam_medis_dan_resep_obat_serta_mengurangi_stok(): void
    {
        [$dokterUser, $dokter] = $this->createDokter('dr. Clara', 'Anak', 'SIP-102');
        [, $pasien] = $this->createPasien('Citra', 'RM-1002');

        $janji = JanjiTemu::create([
            'pasien_id' => $pasien->id,
            'dokter_id' => $dokter->id,
            'tanggal' => now()->addDay()->toDateString(),
            'jam' => '10:00:00',
            'keluhan' => 'Batuk berdahak',
            'status' => JanjiTemu::STATUS_DIKONFIRMASI,
        ]);

        $obat = Obat::create([
            'nama' => 'Ambroxol',
            'satuan' => 'Tablet',
            'stok' => 30,
            'harga' => 4500,
        ]);

        $response = $this->actingAs($dokterUser)->post("/dokter/pemeriksaan/{$janji->id}", [
            'diagnosa' => 'Bronkitis ringan',
            'tindakan' => 'Pemeriksaan paru dan terapi mukolitik',
            'catatan' => 'Perbanyak minum air hangat',
            'obat_items' => [
                [
                    'obat_id' => $obat->id,
                    'dosis' => '30mg',
                    'jumlah' => 10,
                    'aturan_pakai' => '3x1 sesudah makan',
                ],
            ],
        ]);

        $response->assertRedirect("/dokter/pemeriksaan/{$janji->id}");

        $this->assertSame(JanjiTemu::STATUS_SELESAI, $janji->fresh()->status);
        $this->assertSame(20, $obat->fresh()->stok);

        $rekamMedis = RekamMedis::where('janji_temu_id', $janji->id)->first();
        $this->assertNotNull($rekamMedis);
        $this->assertSame('Bronkitis ringan', $rekamMedis->diagnosa);

        $resep = Resep::where('rekam_medis_id', $rekamMedis->id)->first();
        $this->assertNotNull($resep);
        $this->assertCount(1, $resep->detailResep);

        $this->actingAs($dokterUser)
            ->get("/dokter/pemeriksaan/{$janji->id}")
            ->assertStatus(200)
            ->assertSee('Bronkitis ringan')
            ->assertSee('Ambroxol');
    }

    public function test_penyimpanan_gagal_dan_rollback_ketika_stok_obat_tidak_mencukupi(): void
    {
        [$dokterUser, $dokter] = $this->createDokter('dr. Dedi', 'Umum', 'SIP-103');
        [, $pasien] = $this->createPasien('Doni', 'RM-1003');

        $janji = JanjiTemu::create([
            'pasien_id' => $pasien->id,
            'dokter_id' => $dokter->id,
            'tanggal' => now()->addDay()->toDateString(),
            'jam' => '11:00:00',
            'keluhan' => 'Radang tenggorokan',
            'status' => JanjiTemu::STATUS_DIKONFIRMASI,
        ]);

        $obat = Obat::create([
            'nama' => 'Cefadroxil',
            'satuan' => 'Kapsul',
            'stok' => 3,
            'harga' => 12000,
        ]);

        $response = $this->actingAs($dokterUser)
            ->from("/dokter/pemeriksaan/{$janji->id}/periksa")
            ->post("/dokter/pemeriksaan/{$janji->id}", [
                'diagnosa' => 'Faringitis',
                'tindakan' => 'Pemberian antibiotik',
                'obat_items' => [
                    [
                        'obat_id' => $obat->id,
                        'dosis' => '500mg',
                        'jumlah' => 10,
                        'aturan_pakai' => '2x1 sesudah makan',
                    ],
                ],
            ]);

        $response->assertRedirect("/dokter/pemeriksaan/{$janji->id}/periksa");
        $response->assertSessionHas('error');

        $this->assertSame(JanjiTemu::STATUS_DIKONFIRMASI, $janji->fresh()->status);
        $this->assertSame(3, $obat->fresh()->stok);
        $this->assertDatabaseCount('rekam_medis', 0);
        $this->assertDatabaseCount('resep', 0);
    }

    public function test_dokter_tidak_dapat_memeriksa_janji_temu_milik_dokter_lain_atau_belum_dikonfirmasi(): void
    {
        [$dokterUserA, $dokterA] = $this->createDokter('dr. A', 'Umum', 'SIP-104');
        [, $dokterB] = $this->createDokter('dr. B', 'Gigi', 'SIP-105');
        [, $pasien] = $this->createPasien('Eka', 'RM-1004');

        $janjiDokterB = JanjiTemu::create([
            'pasien_id' => $pasien->id,
            'dokter_id' => $dokterB->id,
            'tanggal' => now()->addDay()->toDateString(),
            'jam' => '09:00:00',
            'keluhan' => 'Sakit gigi',
            'status' => JanjiTemu::STATUS_DIKONFIRMASI,
        ]);

        $janjiMenunggu = JanjiTemu::create([
            'pasien_id' => $pasien->id,
            'dokter_id' => $dokterA->id,
            'tanggal' => now()->addDay()->toDateString(),
            'jam' => '10:00:00',
            'keluhan' => 'Pusing',
            'status' => JanjiTemu::STATUS_MENUNGGU,
        ]);

        $this->actingAs($dokterUserA)->get("/dokter/pemeriksaan/{$janjiDokterB->id}/periksa")->assertStatus(403);
        $this->actingAs($dokterUserA)
            ->get("/dokter/pemeriksaan/{$janjiMenunggu->id}/periksa")
            ->assertRedirect('/dokter/pemeriksaan')
            ->assertSessionHas('error');
    }

    public function test_dokter_dapat_melihat_riwayat_berobat_pasien(): void
    {
        [$dokterUser, $dokter] = $this->createDokter('dr. Fajar', 'Umum', 'SIP-106');
        [, $pasien] = $this->createPasien('Gita', 'RM-1005');

        $janji = JanjiTemu::create([
            'pasien_id' => $pasien->id,
            'dokter_id' => $dokter->id,
            'tanggal' => now()->toDateString(),
            'jam' => '08:30:00',
            'keluhan' => 'Kontrol tekanan darah',
            'status' => JanjiTemu::STATUS_SELESAI,
        ]);

        RekamMedis::create([
            'janji_temu_id' => $janji->id,
            'diagnosa' => 'Hipertensi terkontrol',
            'tindakan' => 'Edukasi diet rendah garam',
        ]);

        $this->actingAs($dokterUser)
            ->get("/dokter/pasien/{$pasien->id}/riwayat")
            ->assertStatus(200)
            ->assertSee('Gita')
            ->assertSee('Hipertensi terkontrol');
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
            'alamat' => 'Jl. Sehat No. 1',
            'no_hp' => '081234567890',
            'tgl_lahir' => '1999-02-10',
        ]);

        return [$user, $pasien];
    }
}
