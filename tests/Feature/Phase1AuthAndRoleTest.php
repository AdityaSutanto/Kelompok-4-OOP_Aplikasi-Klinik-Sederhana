<?php

namespace Tests\Feature;

use App\Http\Middleware\RoleMiddleware;
use App\Models\Pasien;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class Phase1AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_login_dan_register_dapat_diakses_tamu(): void
    {
        $this->get('/login')->assertStatus(200)->assertSee('Masuk');
        $this->get('/register')->assertStatus(200)->assertSee('Registrasi Pasien');
    }

    public function test_tamu_diarahkan_ke_login_saat_mengakses_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_pasien_baru_dapat_registrasi_dan_masuk_ke_dashboard(): void
    {
        $response = $this->post('/register', [
            'nama' => 'Siti Aisyah',
            'email' => 'siti@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'alamat' => 'Jl. Melati No. 5',
            'no_hp' => '08123456789',
            'tgl_lahir' => '2000-01-15',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $user = User::where('email', 'siti@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame(User::ROLE_PASIEN, $user->role);

        $pasien = Pasien::where('user_id', $user->id)->first();
        $this->assertNotNull($pasien);
        $this->assertStringStartsWith('RM-', $pasien->no_rekam_medis);
    }

    public function test_pengguna_dapat_login_dan_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@klinik.test',
            'password' => 'password123',
            'role' => User::ROLE_ADMIN,
        ]);

        $this->post('/login', [
            'email' => 'admin@klinik.test',
            'password' => 'password123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);

        $this->get('/dashboard')->assertStatus(200)->assertSee($user->nama);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_login_dengan_password_salah_gagal(): void
    {
        User::factory()->create([
            'email' => 'dokter@klinik.test',
            'password' => 'password123',
            'role' => User::ROLE_DOKTER,
        ]);

        $this->post('/login', [
            'email' => 'dokter@klinik.test',
            'password' => 'salah',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_role_middleware_membatasi_akses_berdasarkan_role(): void
    {
        Route::middleware(['web', 'auth', RoleMiddleware::class.':admin'])->get('/_test-admin-only', function () {
            return response('OK');
        });

        $pasien = User::factory()->create(['role' => User::ROLE_PASIEN]);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($pasien)->get('/_test-admin-only')->assertStatus(403);
        $this->actingAs($admin)->get('/_test-admin-only')->assertStatus(200);
    }
}
