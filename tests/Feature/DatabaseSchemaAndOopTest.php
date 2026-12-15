<?php

namespace Tests\Feature;

use App\Models\BaseKlinikModel;
use App\Models\Dokter;
use App\Models\JadwalDokter;
use App\Models\JanjiTemu;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\Pembayaran;
use App\Models\RekamMedis;
use App\Models\Resep;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;
use Tests\TestCase;

class DatabaseSchemaAndOopTest extends TestCase
{
    use RefreshDatabase;

    public function test_semua_tabel_erd_dan_kolomnya_tersedia(): void
    {
        $expectedTables = [
            'users' => ['id', 'nama', 'email', 'password', 'role'],
            'pasien' => ['id', 'user_id', 'no_rekam_medis', 'alamat', 'no_hp', 'tgl_lahir'],
            'dokter' => ['id', 'user_id', 'spesialis', 'no_sip'],
            'jadwal_dokter' => ['id', 'dokter_id', 'hari', 'jam_mulai', 'jam_selesai'],
            'janji_temu' => ['id', 'pasien_id', 'dokter_id', 'tanggal', 'jam', 'keluhan', 'status'],
            'pembayaran' => ['id', 'janji_temu_id', 'total', 'metode', 'status', 'tgl_bayar'],
            'rekam_medis' => ['id', 'janji_temu_id', 'diagnosa', 'tindakan', 'catatan'],
            'resep' => ['id', 'rekam_medis_id', 'tanggal'],
            'detail_resep' => ['id', 'resep_id', 'obat_id', 'dosis', 'jumlah', 'aturan_pakai'],
            'obat' => ['id', 'nama', 'satuan', 'stok', 'harga'],
        ];

        foreach ($expectedTables as $table => $columns) {
            $this->assertTrue(Schema::hasTable($table), "Tabel {$table} harus ada.");
            $this->assertTrue(Schema::hasColumns($table, $columns), "Kolom tabel {$table} harus lengkap.");
        }
    }

    public function test_alur_oop_dan_crud_klinik_berjalan_sesuai_diagram(): void
    {
        $userPasien = User::factory()->create([
            'nama' => 'Budi Santoso',
            'role' => User::ROLE_PASIEN,
        ]);

        $pasien = Pasien::create([
            'user_id' => $userPasien->id,
            'no_rekam_medis' => 'RM-0001',
            'alamat' => 'Jl. Merdeka No. 10',
            'no_hp' => '081234567890',
            'tgl_lahir' => '1998-05-12',
        ]);

        $userDokter = User::factory()->create([
            'nama' => 'dr. Siti Rahma',
            'role' => User::ROLE_DOKTER,
        ]);

        $dokter = Dokter::create([
            'user_id' => $userDokter->id,
            'spesialis' => 'Umum',
            'no_sip' => 'SIP-123/2026',
        ]);

        $jadwal = JadwalDokter::create([
            'dokter_id' => $dokter->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '12:00:00',
        ]);

        $this->assertTrue($jadwal->cekKetersediaan('09:30:00'));
        $this->assertFalse($jadwal->cekKetersediaan('14:00:00'));

        $janji = $pasien->daftarJanji($dokter->id,now()->next(\Carbon\CarbonInterface::MONDAY)->toDateString(), '09:30:00', 'Demam dan batuk');
        $this->assertSame(JanjiTemu::STATUS_MENUNGGU, $janji->status);

        $janji->konfirmasi();
        $this->assertSame(JanjiTemu::STATUS_DIKONFIRMASI, $janji->fresh()->status);

        $rekamMedis = RekamMedis::create([
            'janji_temu_id' => $janji->id,
            'diagnosa' => 'ISPA Ringan',
            'tindakan' => 'Pemeriksaan fisik dan pemberian obat',
            'catatan' => 'Istirahat cukup',
        ]);

        $obat = Obat::create([
            'nama' => 'Paracetamol 500mg',
            'satuan' => 'Tablet',
            'stok' => 50,
            'harga' => 5000,
        ]);

        $resep = Resep::create([
            'rekam_medis_id' => $rekamMedis->id,
            'tanggal' => '2026-12-07',
        ]);

        $resep->tambahObat($obat, '500mg', 10, '3x1 sesudah makan');
        $this->assertSame(40, $obat->fresh()->stok);

        $janji->selesaikan();
        $this->assertSame(JanjiTemu::STATUS_SELESAI, $janji->fresh()->status);

        $pembayaran = Pembayaran::create([
            'janji_temu_id' => $janji->id,
            'total' => 0,
            'status' => Pembayaran::STATUS_BELUM_BAYAR,
        ]);

        $totalTagihan = $pembayaran->hitungTotal(50000);
        $this->assertSame(100000.0, $totalTagihan);

        $pembayaran->update(['total' => $totalTagihan]);
        $pembayaran->bayar('QRIS', '2026-12-07');

        $this->assertSame(Pembayaran::STATUS_LUNAS, $pembayaran->fresh()->status);
        $this->assertSame('QRIS', $pembayaran->fresh()->metode);
        $this->assertCount(1, $pasien->lihatRiwayat());
        $this->assertInstanceOf(BaseKlinikModel::class, $pasien);
        $this->assertStringContainsString('RM-0001', $pasien->ringkasanLabel());
    }

    public function test_pengurangan_stok_obat_melebihi_stok_melempar_eksepsi(): void
    {
        $obat = Obat::create([
            'nama' => 'Amoxicillin',
            'satuan' => 'Kapsul',
            'stok' => 5,
            'harga' => 8000,
        ]);

        $this->expectException(InvalidArgumentException::class);
        $obat->kurangiStok(10);
    }
}
