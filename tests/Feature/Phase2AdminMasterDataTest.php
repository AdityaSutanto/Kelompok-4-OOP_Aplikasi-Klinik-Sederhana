<?php

namespace Tests\Feature;

use App\Models\DetailResep;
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

class Phase2AdminMasterDataTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'nama' => 'Admin Utama',
            'role' => User::ROLE_ADMIN,
        ]);
    }

    public function test_rute_admin_phase_2_hanya_dapat_diakses_oleh_admin(): void
    {
        $routes = [
            '/admin/users',
            '/admin/dokter',
            '/admin/jadwal-dokter',
            '/admin/obat',
        ];

        foreach ($routes as $uri) {
            $this->get($uri)->assertRedirect('/login');
        }

        foreach ([User::ROLE_DOKTER, User::ROLE_RESEPSIONIS, User::ROLE_PASIEN] as $role) {
            $user = User::factory()->create(['role' => $role]);

            foreach ($routes as $uri) {
                $this->actingAs($user)->get($uri)->assertStatus(403);
            }
        }

        $admin = $this->createAdmin();
        foreach ($routes as $uri) {
            $this->actingAs($admin)->get($uri)->assertStatus(200);
        }
    }

    public function test_admin_dapat_crud_kelola_pengguna_termasuk_profil_dokter_dan_pasien(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)->post('/admin/users', [
            'nama' => 'Rina Resepsionis',
            'email' => 'rina@klinik.test',
            'role' => User::ROLE_RESEPSIONIS,
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect('/admin/users');

        $this->assertDatabaseHas('users', [
            'email' => 'rina@klinik.test',
            'role' => User::ROLE_RESEPSIONIS,
        ]);

        $this->actingAs($admin)->post('/admin/users', [
            'nama' => 'dr. Andi Wijaya',
            'email' => 'andi@klinik.test',
            'role' => User::ROLE_DOKTER,
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'spesialis' => 'Poli Umum',
            'no_sip' => 'SIP-901/2026',
        ])->assertRedirect('/admin/users');

        $dokterUser = User::where('email', 'andi@klinik.test')->firstOrFail();
        $this->assertDatabaseHas('dokter', [
            'user_id' => $dokterUser->id,
            'spesialis' => 'Poli Umum',
            'no_sip' => 'SIP-901/2026',
        ]);

        $this->actingAs($admin)->post('/admin/users', [
            'nama' => 'Dewi Lestari',
            'email' => 'dewi@klinik.test',
            'role' => User::ROLE_PASIEN,
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'alamat' => 'Jl. Kenanga No. 8',
            'no_hp' => '081234567899',
            'tgl_lahir' => '1999-04-20',
        ])->assertRedirect('/admin/users');

        $pasienUser = User::where('email', 'dewi@klinik.test')->firstOrFail();
        $this->assertDatabaseHas('pasien', [
            'user_id' => $pasienUser->id,
            'no_hp' => '081234567899',
        ]);

        $resepsionis = User::where('email', 'rina@klinik.test')->firstOrFail();
        $this->actingAs($admin)->put("/admin/users/{$resepsionis->id}", [
            'nama' => 'Rina Front Office',
            'email' => 'rina@klinik.test',
            'role' => User::ROLE_RESEPSIONIS,
        ])->assertRedirect('/admin/users');

        $this->assertSame('Rina Front Office', $resepsionis->fresh()->nama);

        $this->actingAs($admin)->delete("/admin/users/{$resepsionis->id}")->assertRedirect('/admin/users');
        $this->assertDatabaseMissing('users', ['id' => $resepsionis->id]);

        $this->actingAs($admin)->delete("/admin/users/{$admin->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_admin_dapat_crud_kelola_dokter(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)->post('/admin/dokter', [
            'nama' => 'dr. Maya Putri',
            'email' => 'maya@klinik.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'spesialis' => 'Poli Gigi',
            'no_sip' => 'SIP-777/2026',
        ])->assertRedirect('/admin/dokter');

        $dokterUser = User::where('email', 'maya@klinik.test')->firstOrFail();
        $this->assertSame(User::ROLE_DOKTER, $dokterUser->role);

        $dokter = Dokter::where('user_id', $dokterUser->id)->firstOrFail();
        $this->assertSame('Poli Gigi', $dokter->spesialis);

        $this->actingAs($admin)->put("/admin/dokter/{$dokter->id}", [
            'nama' => 'dr. Maya Putri, Sp.KG',
            'email' => 'maya.putri@klinik.test',
            'spesialis' => 'Konservasi Gigi',
            'no_sip' => 'SIP-777/REV',
        ])->assertRedirect('/admin/dokter');

        $this->assertSame('Konservasi Gigi', $dokter->fresh()->spesialis);
        $this->assertSame('maya.putri@klinik.test', $dokterUser->fresh()->email);

        $this->actingAs($admin)->delete("/admin/dokter/{$dokter->id}")->assertRedirect('/admin/dokter');
        $this->assertDatabaseMissing('dokter', ['id' => $dokter->id]);
    }

    public function test_admin_dapat_crud_jadwal_dokter_dan_mencegah_bentrok(): void
    {
        $admin = $this->createAdmin();
        $userDokter = User::factory()->create(['nama' => 'dr. Hendra', 'role' => User::ROLE_DOKTER]);
        $dokter = Dokter::create([
            'user_id' => $userDokter->id,
            'spesialis' => 'Umum',
            'no_sip' => 'SIP-100/2026',
        ]);

        $this->actingAs($admin)->post('/admin/jadwal-dokter', [
            'dokter_id' => $dokter->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '12:00',
        ])->assertRedirect('/admin/jadwal-dokter');

        $jadwal = JadwalDokter::where('dokter_id', $dokter->id)->firstOrFail();
        $this->assertSame('08:00:00', $jadwal->jam_mulai);

        // Bentrok jadwal pada hari yang sama ditolak
        $this->actingAs($admin)->post('/admin/jadwal-dokter', [
            'dokter_id' => $dokter->id,
            'hari' => 'Senin',
            'jam_mulai' => '11:00',
            'jam_selesai' => '14:00',
        ])->assertSessionHasErrors('jam_mulai');

        // Edit jadwal sendiri di jam yang diperpanjang tetap berhasil
        $this->actingAs($admin)->put("/admin/jadwal-dokter/{$jadwal->id}", [
            'dokter_id' => $dokter->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '13:00',
        ])->assertRedirect('/admin/jadwal-dokter');

        $this->assertSame('13:00:00', $jadwal->fresh()->jam_selesai);

        $this->actingAs($admin)->delete("/admin/jadwal-dokter/{$jadwal->id}")->assertRedirect('/admin/jadwal-dokter');
        $this->assertDatabaseMissing('jadwal_dokter', ['id' => $jadwal->id]);
    }

    public function test_admin_dapat_crud_data_obat_dan_menjaga_relasi_resep(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)->post('/admin/obat', [
            'nama' => 'Paracetamol 500mg',
            'satuan' => 'Tablet',
            'stok' => 100,
            'harga' => 5000,
        ])->assertRedirect('/admin/obat');

        $obat = Obat::where('nama', 'Paracetamol 500mg')->firstOrFail();

        $this->actingAs($admin)->put("/admin/obat/{$obat->id}", [
            'nama' => 'Paracetamol Forte',
            'satuan' => 'Kaplet',
            'stok' => 8,
            'harga' => 7500,
        ])->assertRedirect('/admin/obat');

        $this->assertSame(8, $obat->fresh()->stok);
        $this->assertSame('Paracetamol Forte', $obat->fresh()->nama);

        // Obat yang sudah dipakai di resep tidak boleh dihapus
        $userPasien = User::factory()->create(['role' => User::ROLE_PASIEN]);
        $pasien = Pasien::create([
            'user_id' => $userPasien->id,
            'no_rekam_medis' => 'RM-9999',
            'alamat' => 'Jl. Melati',
            'no_hp' => '081200001111',
            'tgl_lahir' => '1995-01-01',
        ]);
        $userDokter = User::factory()->create(['role' => User::ROLE_DOKTER]);
        $dokter = Dokter::create([
            'user_id' => $userDokter->id,
            'spesialis' => 'Umum',
            'no_sip' => 'SIP-222/2026',
        ]);
        $janji = JanjiTemu::create([
            'pasien_id' => $pasien->id,
            'dokter_id' => $dokter->id,
            'tanggal' => '2026-12-05',
            'jam' => '09:00:00',
            'keluhan' => 'Pusing',
            'status' => JanjiTemu::STATUS_SELESAI,
        ]);
        $rekamMedis = RekamMedis::create([
            'janji_temu_id' => $janji->id,
            'diagnosa' => 'Cephalgia',
            'tindakan' => 'Obat oral',
        ]);
        $resep = Resep::create([
            'rekam_medis_id' => $rekamMedis->id,
            'tanggal' => '2026-12-05',
        ]);
        DetailResep::create([
            'resep_id' => $resep->id,
            'obat_id' => $obat->id,
            'dosis' => '500mg',
            'jumlah' => 2,
            'aturan_pakai' => '3x1',
        ]);

        $this->actingAs($admin)->delete("/admin/obat/{$obat->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('obat', ['id' => $obat->id]);

        // Obat yang belum dipakai dapat dihapus
        $obatBebas = Obat::create([
            'nama' => 'Vitamin C',
            'satuan' => 'Tablet',
            'stok' => 30,
            'harga' => 3000,
        ]);
        $this->actingAs($admin)->delete("/admin/obat/{$obatBebas->id}")->assertRedirect('/admin/obat');
        $this->assertDatabaseMissing('obat', ['id' => $obatBebas->id]);
    }
}
