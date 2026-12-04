<?php

namespace Tests\Feature;

use App\Models\Dokter;
use App\Models\JadwalDokter;
use App\Models\JanjiTemu;
use App\Models\Pasien;
use App\Models\User;
use Carbon\Carbon;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class Phase3JanjiTemuTest extends TestCase
{
    use RefreshDatabase;

    private function createPasien(string $nama = 'Budi Santoso', string $noRm = 'RM-0001'): Pasien
    {
        $user = User::factory()->create([
            'nama' => $nama,
            'role' => User::ROLE_PASIEN,
        ]);

        return Pasien::create([
            'user_id' => $user->id,
            'no_rekam_medis' => $noRm,
            'alamat' => 'Jl. Merdeka No. 1',
            'no_hp' => '081234567890',
            'tgl_lahir' => '1998-05-12',
        ]);
    }

    private function createDokterDenganJadwal(string $hari = 'Senin', string $jamMulai = '08:00:00', string $jamSelesai = '12:00:00'): Dokter
    {
        $user = User::factory()->create([
            'nama' => 'dr. Siti Rahma',
            'role' => User::ROLE_DOKTER,
        ]);

        $dokter = Dokter::create([
            'user_id' => $user->id,
            'spesialis' => 'Poli Umum',
            'no_sip' => 'SIP-123/2026',
        ]);

        JadwalDokter::create([
            'dokter_id' => $dokter->id,
            'hari' => $hari,
            'jam_mulai' => $jamMulai,
            'jam_selesai' => $jamSelesai,
        ]);

        return $dokter;
    }

    private function createResepsionis(): User
    {
        return User::factory()->create([
            'nama' => 'Rina Resepsionis',
            'role' => User::ROLE_RESEPSIONIS,
        ]);
    }

    private function tanggalMendatangUntukHari(int $isoDay): string
    {
        $today = Carbon::today();

        if ($today->dayOfWeekIso === $isoDay) {
            return $today->toDateString();
        }

        $diff = ($isoDay - $today->dayOfWeekIso + 7) % 7;

        return $today->copy()->addDays($diff)->toDateString();
    }

    public function test_pasien_berhasil_melihat_jadwal_dan_mendaftar_janji_temu(): void
    {
        $pasien = $this->createPasien();
        $dokter = $this->createDokterDenganJadwal('Senin', '08:00:00', '12:00:00');
        $tanggalSenin = $this->tanggalMendatangUntukHari(Carbon::MONDAY);

        $this->actingAs($pasien->user)
            ->get(route('pasien.jadwal'))
            ->assertStatus(200)
            ->assertSee('dr. Siti Rahma')
            ->assertSee('Senin');

        $this->actingAs($pasien->user)
            ->get(route('pasien.janji-temu.create'))
            ->assertStatus(200)
            ->assertSee('Form Pendaftaran Janji Temu');

        $this->actingAs($pasien->user)
            ->post(route('pasien.janji-temu.store'), [
                'dokter_id' => $dokter->id,
                'tanggal' => $tanggalSenin,
                'jam' => '09:30',
                'keluhan' => 'Demam sejak kemarin malam',
            ])
            ->assertRedirect(route('pasien.janji-temu.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('janji_temu', [
            'pasien_id' => $pasien->id,
            'dokter_id' => $dokter->id,
            'tanggal' => $tanggalSenin.' 00:00:00',
            'jam' => '09:30:00',
            'keluhan' => 'Demam sejak kemarin malam',
            'status' => JanjiTemu::STATUS_MENUNGGU,
        ]);

        $this->actingAs($pasien->user)
            ->get(route('pasien.janji-temu.index'))
            ->assertStatus(200)
            ->assertSee('Menunggu')
            ->assertSee('Demam sejak kemarin malam');
    }

    public function test_pendaftaran_ditolak_jika_di_luar_jadwal_slot_terisi_atau_tanggal_lewat(): void
    {
        $pasien1 = $this->createPasien('Pasien Satu', 'RM-0001');
        $pasien2 = $this->createPasien('Pasien Dua', 'RM-0002');
        $dokter = $this->createDokterDenganJadwal('Senin', '08:00:00', '12:00:00');

        $tanggalSenin = $this->tanggalMendatangUntukHari(Carbon::MONDAY);
        $tanggalSelasa = $this->tanggalMendatangUntukHari(Carbon::TUESDAY);
        $tanggalKemarin = Carbon::yesterday()->toDateString();

        // 1. Tanggal sudah lewat ditolak validasi
        $this->actingAs($pasien1->user)
            ->post(route('pasien.janji-temu.store'), [
                'dokter_id' => $dokter->id,
                'tanggal' => $tanggalKemarin,
                'jam' => '09:00',
                'keluhan' => 'Batuk',
            ])
            ->assertSessionHasErrors('tanggal');

        // 2. Hari di luar jadwal dokter (Selasa) ditolak
        $this->actingAs($pasien1->user)
            ->post(route('pasien.janji-temu.store'), [
                'dokter_id' => $dokter->id,
                'tanggal' => $tanggalSelasa,
                'jam' => '09:00',
                'keluhan' => 'Batuk',
            ])
            ->assertSessionHas('error');

        // 3. Jam di luar jadwal dokter (14:00) ditolak
        $this->actingAs($pasien1->user)
            ->post(route('pasien.janji-temu.store'), [
                'dokter_id' => $dokter->id,
                'tanggal' => $tanggalSenin,
                'jam' => '14:00',
                'keluhan' => 'Batuk',
            ])
            ->assertSessionHas('error');

        // 4. Slot terisi oleh pasien lain ditolak
        $pasien1->daftarJanji($dokter->id, $tanggalSenin, '09:30', 'Flu berat');

        $this->actingAs($pasien2->user)
            ->post(route('pasien.janji-temu.store'), [
                'dokter_id' => $dokter->id,
                'tanggal' => $tanggalSenin,
                'jam' => '09:30',
                'keluhan' => 'Pusing',
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseCount('janji_temu', 1);
    }

    public function test_slot_yang_sudah_dibatalkan_dapat_didaftar_kembali(): void
    {
        $pasien1 = $this->createPasien('Pasien Satu', 'RM-0001');
        $pasien2 = $this->createPasien('Pasien Dua', 'RM-0002');
        $dokter = $this->createDokterDenganJadwal('Senin', '08:00:00', '12:00:00');
        $tanggalSenin = $this->tanggalMendatangUntukHari(Carbon::MONDAY);

        $janji = $pasien1->daftarJanji($dokter->id, $tanggalSenin, '10:00', 'Kontrol');
        $janji->batalkan();

        $this->actingAs($pasien2->user)
            ->post(route('pasien.janji-temu.store'), [
                'dokter_id' => $dokter->id,
                'tanggal' => $tanggalSenin,
                'jam' => '10:00',
                'keluhan' => 'Konsultasi ulang',
            ])
            ->assertRedirect(route('pasien.janji-temu.index'))
            ->assertSessionHas('status');

        $this->assertSame(2, JanjiTemu::count());
    }

    public function test_resepsionis_dapat_mengonfirmasi_dan_membatalkan_janji_temu(): void
    {
        $resepsionis = $this->createResepsionis();
        $pasien = $this->createPasien();
        $dokter = $this->createDokterDenganJadwal('Senin', '08:00:00', '12:00:00');
        $tanggalSenin = $this->tanggalMendatangUntukHari(Carbon::MONDAY);

        $janji1 = $pasien->daftarJanji($dokter->id, $tanggalSenin, '08:30', 'Sakit kepala');
        $janji2 = $pasien->daftarJanji($dokter->id, $tanggalSenin, '09:30', 'Demam');

        $this->actingAs($resepsionis)
            ->get(route('resepsionis.janji-temu.index'))
            ->assertStatus(200)
            ->assertSee('Sakit kepala')
            ->assertSee('Demam');

        // Konfirmasi janji menunggu -> dikonfirmasi
        $this->actingAs($resepsionis)
            ->patch(route('resepsionis.janji-temu.konfirmasi', $janji1))
            ->assertRedirect(route('resepsionis.janji-temu.index'))
            ->assertSessionHas('status');

        $this->assertSame(JanjiTemu::STATUS_DIKONFIRMASI, $janji1->fresh()->status);

        // Mengonfirmasi ulang yang sudah dikonfirmasi ditolak
        $this->actingAs($resepsionis)
            ->patch(route('resepsionis.janji-temu.konfirmasi', $janji1))
            ->assertRedirect(route('resepsionis.janji-temu.index'))
            ->assertSessionHas('error');

        // Batalkan janji -> batal
        $this->actingAs($resepsionis)
            ->patch(route('resepsionis.janji-temu.batal', $janji2))
            ->assertRedirect(route('resepsionis.janji-temu.index'))
            ->assertSessionHas('status');

        $this->assertSame(JanjiTemu::STATUS_BATAL, $janji2->fresh()->status);

        // Filter status di halaman resepsionis
        $this->actingAs($resepsionis)
            ->get(route('resepsionis.janji-temu.index', ['status' => JanjiTemu::STATUS_DIKONFIRMASI]))
            ->assertStatus(200)
            ->assertSee('Sakit kepala')
            ->assertDontSee('Demam');
    }

    public function test_pasien_hanya_dapat_membatalkan_janji_temunya_sendiri(): void
    {
        $pasien1 = $this->createPasien('Pasien Satu', 'RM-0001');
        $pasien2 = $this->createPasien('Pasien Dua', 'RM-0002');
        $dokter = $this->createDokterDenganJadwal('Senin', '08:00:00', '12:00:00');
        $tanggalSenin = $this->tanggalMendatangUntukHari(Carbon::MONDAY);

        $janjiPasien1 = $pasien1->daftarJanji($dokter->id, $tanggalSenin, '10:00', 'Nyeri lambung');

        // Pasien lain mencoba membatalkan -> 403
        $this->actingAs($pasien2->user)
            ->patch(route('pasien.janji-temu.batal', $janjiPasien1))
            ->assertStatus(403);

        $this->assertSame(JanjiTemu::STATUS_MENUNGGU, $janjiPasien1->fresh()->status);

        // Pasien pemilik membatalkan -> batal
        $this->actingAs($pasien1->user)
            ->patch(route('pasien.janji-temu.batal', $janjiPasien1))
            ->assertRedirect(route('pasien.janji-temu.index'))
            ->assertSessionHas('status');

        $this->assertSame(JanjiTemu::STATUS_BATAL, $janjiPasien1->fresh()->status);
    }

    public function test_role_yang_salah_tidak_bisa_mengakses_modul_phase_3(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $dokter = $this->createDokterDenganJadwal();
        $pasien = $this->createPasien();
        $resepsionis = $this->createResepsionis();
        $tanggalSenin = $this->tanggalMendatangUntukHari(Carbon::MONDAY);
        $janji = $pasien->daftarJanji($dokter->id, $tanggalSenin, '09:00', 'Cek darah');

        // Tamu diarahkan ke login
        $this->get(route('pasien.jadwal'))->assertRedirect(route('login'));
        $this->get(route('resepsionis.janji-temu.index'))->assertRedirect(route('login'));

        // Non-pasien tidak bisa akses rute pasien
        foreach ([$admin, $dokter->user, $resepsionis] as $nonPasien) {
            $this->actingAs($nonPasien)->get(route('pasien.jadwal'))->assertStatus(403);
            $this->actingAs($nonPasien)->get(route('pasien.janji-temu.index'))->assertStatus(403);
            $this->actingAs($nonPasien)->get(route('pasien.janji-temu.create'))->assertStatus(403);
            $this->actingAs($nonPasien)->post(route('pasien.janji-temu.store'), [])->assertStatus(403);
            $this->actingAs($nonPasien)->patch(route('pasien.janji-temu.batal', $janji))->assertStatus(403);
        }

        // Non-resepsionis tidak bisa akses rute resepsionis
        foreach ([$admin, $dokter->user, $pasien->user] as $nonResepsionis) {
            $this->actingAs($nonResepsionis)->get(route('resepsionis.janji-temu.index'))->assertStatus(403);
            $this->actingAs($nonResepsionis)->patch(route('resepsionis.janji-temu.konfirmasi', $janji))->assertStatus(403);
            $this->actingAs($nonResepsionis)->patch(route('resepsionis.janji-temu.batal', $janji))->assertStatus(403);
        }
    }

    public function test_method_domain_model_melempar_eksepsi_pada_state_tidak_valid(): void
    {
        $pasien = $this->createPasien();
        $dokter = $this->createDokterDenganJadwal('Senin', '08:00:00', '12:00:00');
        $tanggalSenin = $this->tanggalMendatangUntukHari(Carbon::MONDAY);

        $janji = $pasien->daftarJanji($dokter->id, $tanggalSenin, '09:00', 'Sakit gigi');
        $janji->konfirmasi();

        // Konfirmasi dua kali ditolak
        $this->expectException(DomainException::class);
        $janji->konfirmasi();
    }

    public function test_method_domain_batalkan_menolak_jika_sudah_batal(): void
    {
        $pasien = $this->createPasien();
        $dokter = $this->createDokterDenganJadwal('Senin', '08:00:00', '12:00:00');
        $tanggalSenin = $this->tanggalMendatangUntukHari(Carbon::MONDAY);

        $janji = $pasien->daftarJanji($dokter->id, $tanggalSenin, '09:00', 'Sakit gigi');
        $janji->batalkan();

        $this->expectException(DomainException::class);
        $janji->batalkan();
    }

    public function test_method_domain_daftar_janji_menolak_tanggal_masa_lalu(): void
    {
        $pasien = $this->createPasien();
        $dokter = $this->createDokterDenganJadwal('Senin', '08:00:00', '12:00:00');

        $this->expectException(InvalidArgumentException::class);
        $pasien->daftarJanji($dokter->id, Carbon::yesterday()->toDateString(), '09:00', 'Sakit gigi');
    }
}
