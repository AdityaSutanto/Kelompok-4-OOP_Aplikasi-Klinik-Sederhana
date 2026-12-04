<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DokterController extends Controller
{
    /**
     * Menampilkan daftar dokter beserta informasi akun dan jumlah jadwalnya.
     */
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();

        $dokters = Dokter::query()
            ->with('user')
            ->withCount('jadwalDokter')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('spesialis', 'like', "%{$search}%")
                        ->orWhere('no_sip', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($userQuery) use ($search): void {
                            $userQuery->where('nama', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.dokter.index', [
            'dokters' => $dokters,
            'search' => $search,
        ]);
    }

    /**
     * Menampilkan form tambah data dokter.
     */
    public function create(): View
    {
        $unlinkedUsers = User::query()
            ->where('role', User::ROLE_DOKTER)
            ->doesntHave('dokter')
            ->orderBy('nama')
            ->get();

        return view('admin.dokter.create', [
            'unlinkedUsers' => $unlinkedUsers,
        ]);
    }

    /**
     * Menyimpan profil dokter baru (membuat akun baru atau menautkan akun dokter yang tersedia).
     */
    public function store(Request $request): RedirectResponse
    {
        $existingUserId = $request->input('user_id');

        if (! empty($existingUserId)) {
            $validated = $request->validate([
                'user_id' => [
                    'required',
                    'integer',
                    Rule::exists('users', 'id')->where('role', User::ROLE_DOKTER),
                    'unique:dokter,user_id',
                ],
                'spesialis' => ['required', 'string', 'max:191'],
                'no_sip' => ['required', 'string', 'max:191'],
            ]);

            $dokter = Dokter::create([
                'user_id' => $validated['user_id'],
                'spesialis' => $validated['spesialis'],
                'no_sip' => $validated['no_sip'],
            ]);

            $nama = $dokter->user?->nama ?? 'Dokter';

            return redirect()
                ->route('admin.dokter.index')
                ->with('status', "Profil dokter {$nama} berhasil ditambahkan.");
        }

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:191'],
            'email' => ['required', 'string', 'email', 'max:191', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'spesialis' => ['required', 'string', 'max:191'],
            'no_sip' => ['required', 'string', 'max:191'],
        ]);

        $dokter = DB::transaction(function () use ($validated): Dokter {
            $user = User::create([
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => User::ROLE_DOKTER,
            ]);

            return Dokter::create([
                'user_id' => $user->id,
                'spesialis' => $validated['spesialis'],
                'no_sip' => $validated['no_sip'],
            ]);
        });

        return redirect()
            ->route('admin.dokter.index')
            ->with('status', "Data dokter {$dokter->user->nama} berhasil ditambahkan.");
    }

    /**
     * Menampilkan form ubah profil dan akun dokter.
     */
    public function edit(Dokter $dokter): View
    {
        $dokter->load('user');

        return view('admin.dokter.edit', [
            'dokter' => $dokter,
        ]);
    }

    /**
     * Memperbarui data akun dan profil dokter.
     */
    public function update(Request $request, Dokter $dokter): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:191'],
            'email' => [
                'required',
                'string',
                'email',
                'max:191',
                Rule::unique('users', 'email')->ignore($dokter->user_id),
            ],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'spesialis' => ['required', 'string', 'max:191'],
            'no_sip' => ['required', 'string', 'max:191'],
        ]);

        DB::transaction(function () use ($dokter, $validated): void {
            $userPayload = [
                'nama' => $validated['nama'],
                'email' => $validated['email'],
            ];

            if (! empty($validated['password'])) {
                $userPayload['password'] = $validated['password'];
            }

            $dokter->user->updateProfil($userPayload);

            $dokter->update([
                'spesialis' => $validated['spesialis'],
                'no_sip' => $validated['no_sip'],
            ]);
        });

        return redirect()
            ->route('admin.dokter.index')
            ->with('status', "Data dokter {$validated['nama']} berhasil diperbarui.");
    }

    /**
     * Menghapus profil dokter beserta jadwal praktiknya.
     */
    public function destroy(Dokter $dokter): RedirectResponse
    {
        $nama = $dokter->user?->nama ?? 'Dokter';
        $dokter->delete();

        return redirect()
            ->route('admin.dokter.index')
            ->with('status', "Data dokter {$nama} berhasil dihapus.");
    }
}
