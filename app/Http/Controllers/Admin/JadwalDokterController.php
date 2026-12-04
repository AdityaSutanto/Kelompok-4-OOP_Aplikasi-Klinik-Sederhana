<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\JadwalDokter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JadwalDokterController extends Controller
{
    /**
     * Menampilkan daftar jadwal praktik dokter dengan filter dokter dan hari.
     */
    public function index(Request $request): View
    {
        $dokterId = $request->integer('dokter_id');
        $hari = $request->string('hari')->trim()->toString();

        $jadwals = JadwalDokter::query()
            ->with('dokter.user')
            ->when($dokterId > 0, function ($query) use ($dokterId): void {
                $query->where('dokter_id', $dokterId);
            })
            ->when(in_array($hari, JadwalDokter::HARI_LIST, true), function ($query) use ($hari): void {
                $query->where('hari', $hari);
            })
            ->orderBy('dokter_id')
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->paginate(12)
            ->withQueryString();

        return view('admin.jadwal-dokter.index', [
            'jadwals' => $jadwals,
            'dokters' => $this->sortedDokters(),
            'hariList' => JadwalDokter::HARI_LIST,
            'selectedDokterId' => $dokterId,
            'selectedHari' => $hari,
        ]);
    }

    /**
     * Menampilkan form tambah jadwal praktik dokter.
     */
    public function create(Request $request): View
    {
        return view('admin.jadwal-dokter.create', [
            'dokters' => $this->sortedDokters(),
            'hariList' => JadwalDokter::HARI_LIST,
            'selectedDokterId' => $request->integer('dokter_id'),
        ]);
    }

    /**
     * Menyimpan jadwal praktik dokter baru dengan pengecekan bentrok jam.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateSchedule($request);

        if ($this->hasOverlappingSchedule($validated)) {
            return back()
                ->withInput()
                ->withErrors(['jam_mulai' => 'Jadwal praktik bentrok dengan jadwal dokter yang sudah ada pada hari tersebut.']);
        }

        JadwalDokter::create([
            'dokter_id' => $validated['dokter_id'],
            'hari' => $validated['hari'],
            'jam_mulai' => $validated['jam_mulai'].':00',
            'jam_selesai' => $validated['jam_selesai'].':00',
        ]);

        return redirect()
            ->route('admin.jadwal-dokter.index')
            ->with('status', 'Jadwal praktik dokter berhasil ditambahkan.');
    }

    /**
     * Menampilkan form ubah jadwal praktik dokter.
     */
    public function edit(JadwalDokter $jadwalDokter): View
    {
        $jadwalDokter->load('dokter.user');

        return view('admin.jadwal-dokter.edit', [
            'jadwal' => $jadwalDokter,
            'dokters' => $this->sortedDokters(),
            'hariList' => JadwalDokter::HARI_LIST,
        ]);
    }

    /**
     * Memperbarui jadwal praktik dokter.
     */
    public function update(Request $request, JadwalDokter $jadwalDokter): RedirectResponse
    {
        $validated = $this->validateSchedule($request);

        if ($this->hasOverlappingSchedule($validated, $jadwalDokter->id)) {
            return back()
                ->withInput()
                ->withErrors(['jam_mulai' => 'Jadwal praktik bentrok dengan jadwal dokter yang sudah ada pada hari tersebut.']);
        }

        $jadwalDokter->update([
            'dokter_id' => $validated['dokter_id'],
            'hari' => $validated['hari'],
            'jam_mulai' => $validated['jam_mulai'].':00',
            'jam_selesai' => $validated['jam_selesai'].':00',
        ]);

        return redirect()
            ->route('admin.jadwal-dokter.index')
            ->with('status', 'Jadwal praktik dokter berhasil diperbarui.');
    }

    /**
     * Menghapus jadwal praktik dokter.
     */
    public function destroy(JadwalDokter $jadwalDokter): RedirectResponse
    {
        $jadwalDokter->delete();

        return redirect()
            ->route('admin.jadwal-dokter.index')
            ->with('status', 'Jadwal praktik dokter berhasil dihapus.');
    }

    /**
     * Menormalisasi format waktu H:i:s menjadi H:i lalu memvalidasi input jadwal.
     *
     * @return array{dokter_id: int, hari: string, jam_mulai: string, jam_selesai: string}
     */
    protected function validateSchedule(Request $request): array
    {
        $request->merge([
            'jam_mulai' => $this->normalizeTime($request->input('jam_mulai')),
            'jam_selesai' => $this->normalizeTime($request->input('jam_selesai')),
        ]);

        return $request->validate([
            'dokter_id' => ['required', 'integer', 'exists:dokter,id'],
            'hari' => ['required', Rule::in(JadwalDokter::HARI_LIST)],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
        ]);
    }

    /**
     * Mengecek apakah rentang jam bentrok dengan jadwal lain di hari yang sama.
     *
     * @param  array{dokter_id: int, hari: string, jam_mulai: string, jam_selesai: string}  $validated
     */
    protected function hasOverlappingSchedule(array $validated, ?int $ignoreId = null): bool
    {
        $jamMulai = $validated['jam_mulai'].':00';
        $jamSelesai = $validated['jam_selesai'].':00';

        return JadwalDokter::query()
            ->where('dokter_id', $validated['dokter_id'])
            ->where('hari', $validated['hari'])
            ->when($ignoreId !== null, function ($query) use ($ignoreId): void {
                $query->where('id', '!=', $ignoreId);
            })
            ->where('jam_mulai', '<', $jamSelesai)
            ->where('jam_selesai', '>', $jamMulai)
            ->exists();
    }

    protected function normalizeTime(mixed $value): mixed
    {
        if (is_string($value) && strlen($value) === 8 && substr_count($value, ':') === 2) {
            return substr($value, 0, 5);
        }

        return $value;
    }

    /**
     * @return \Illuminate\Support\Collection<int, Dokter>
     */
    protected function sortedDokters(): \Illuminate\Support\Collection
    {
        return Dokter::with('user')
            ->get()
            ->sortBy(fn (Dokter $dokter): string => $dokter->user?->nama ?? '')
            ->values();
    }
}
