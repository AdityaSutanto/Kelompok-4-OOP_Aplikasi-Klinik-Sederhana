<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\Pasien;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Menampilkan daftar seluruh akun pengguna dengan pencarian dan filter role.
     */
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $role = $request->string('role')->trim()->toString();

        $users = User::query()
            ->with(['dokter', 'pasien'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('nama', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when(in_array($role, User::ROLES, true), function ($query) use ($role): void {
                $query->where('role', $role);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'roles' => User::ROLES,
            'search' => $search,
            'selectedRole' => $role,
        ]);
    }

    /**
     * Menampilkan form tambah pengguna baru.
     */
    public function create(): View
    {
        return view('admin.users.create', [
            'roles' => User::ROLES,
        ]);
    }

    /**
     * Menyimpan akun pengguna baru beserta profil role-nya jika dokter atau pasien.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateUser($request);

        $user = DB::transaction(function () use ($validated): User {
            $user = User::create([
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => $validated['role'],
            ]);

            $this->syncRoleProfile($user, $validated);

            return $user;
        });

        return redirect()
            ->route('admin.users.index')
            ->with('status', "Akun pengguna {$user->nama} berhasil ditambahkan.");
    }

    /**
     * Menampilkan form ubah data pengguna.
     */
    public function edit(User $user): View
    {
        $user->load(['dokter', 'pasien']);

        return view('admin.users.edit', [
            'pengguna' => $user,
            'roles' => User::ROLES,
        ]);
    }

    /**
     * Memperbarui data pengguna dan profil role terkait.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $this->validateUser($request, $user);

        if ($user->id === $request->user()?->id && $validated['role'] !== User::ROLE_ADMIN) {
            return back()
                ->withInput()
                ->withErrors(['role' => 'Anda tidak dapat mengubah role akun yang sedang digunakan.']);
        }

        DB::transaction(function () use ($user, $validated): void {
            $payload = [
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'role' => $validated['role'],
            ];

            if (! empty($validated['password'])) {
                $payload['password'] = $validated['password'];
            }

            $user->updateProfil($payload);
            $user->refresh();
            $this->syncRoleProfile($user, $validated);
        });

        return redirect()
            ->route('admin.users.index')
            ->with('status', "Data pengguna {$user->nama} berhasil diperbarui.");
    }

    /**
     * Menghapus akun pengguna kecuali akun yang sedang aktif login.
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()?->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan untuk login.');
        }

        $nama = $user->nama;
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('status', "Akun pengguna {$nama} berhasil dihapus.");
    }

    /**
     * Memvalidasi input form pengguna sesuai role yang dipilih.
     *
     * @return array<string, mixed>
     */
    protected function validateUser(Request $request, ?User $user = null): array
    {
        $rules = [
            'nama' => ['required', 'string', 'max:191'],
            'email' => [
                'required',
                'string',
                'email',
                'max:191',
                $user ? Rule::unique('users', 'email')->ignore($user->id) : 'unique:users,email',
            ],
            'password' => $user
                ? ['nullable', 'string', 'min:6', 'confirmed']
                : ['required', 'string', 'min:6', 'confirmed'],
            'role' => ['required', Rule::in(User::ROLES)],
        ];

        $role = $request->input('role');

        if ($role === User::ROLE_DOKTER) {
            $rules['spesialis'] = ['required', 'string', 'max:191'];
            $rules['no_sip'] = ['required', 'string', 'max:191'];
        }

        if ($role === User::ROLE_PASIEN) {
            $rules['alamat'] = ['required', 'string', 'max:191'];
            $rules['no_hp'] = ['required', 'string', 'max:20'];
            $rules['tgl_lahir'] = ['required', 'date', 'before:today'];
        }

        return $request->validate($rules);
    }

    /**
     * Menyinkronkan profil tambahan pada tabel dokter atau pasien sesuai role.
     *
     * @param  array<string, mixed>  $validated
     */
    protected function syncRoleProfile(User $user, array $validated): void
    {
        if ($user->isDokter()) {
            Dokter::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'spesialis' => $validated['spesialis'],
                    'no_sip' => $validated['no_sip'],
                ],
            );
        }

        if ($user->isPasien()) {
            Pasien::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'no_rekam_medis' => $user->pasien?->no_rekam_medis ?? Pasien::generateNoRekamMedis($user->id),
                    'alamat' => $validated['alamat'],
                    'no_hp' => $validated['no_hp'],
                    'tgl_lahir' => $validated['tgl_lahir'],
                ],
            );
        }
    }
}
