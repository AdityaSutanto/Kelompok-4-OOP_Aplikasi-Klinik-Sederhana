<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ObatController extends Controller
{
    /**
     * Menampilkan katalog obat beserta fitur pencarian dan filter stok menipis.
     */
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $lowStockOnly = $request->boolean('stok_rendah');

        $obats = Obat::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('nama', 'like', "%{$search}%")
                        ->orWhere('satuan', 'like', "%{$search}%");
                });
            })
            ->when($lowStockOnly, function ($query): void {
                $query->where('stok', '<=', 10);
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.obat.index', [
            'obats' => $obats,
            'search' => $search,
            'lowStockOnly' => $lowStockOnly,
            'totalObat' => Obat::count(),
            'stokMenipisCount' => Obat::where('stok', '<=', 10)->count(),
        ]);
    }

    /**
     * Menampilkan form tambah data obat baru.
     */
    public function create(): View
    {
        return view('admin.obat.create');
    }

    /**
     * Menyimpan data obat baru ke katalog farmasi.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateObat($request);
        $obat = Obat::create($validated);

        return redirect()
            ->route('admin.obat.index')
            ->with('status', "Obat {$obat->nama} berhasil ditambahkan.");
    }

    /**
     * Menampilkan form ubah data obat.
     */
    public function edit(Obat $obat): View
    {
        return view('admin.obat.edit', [
            'obat' => $obat,
        ]);
    }

    /**
     * Memperbarui data obat.
     */
    public function update(Request $request, Obat $obat): RedirectResponse
    {
        $validated = $this->validateObat($request);
        $obat->update($validated);

        return redirect()
            ->route('admin.obat.index')
            ->with('status', "Data obat {$obat->nama} berhasil diperbarui.");
    }

    /**
     * Menghapus obat jika belum pernah digunakan pada detail resep.
     */
    public function destroy(Obat $obat): RedirectResponse
    {
        if ($obat->detailResep()->exists()) {
            return back()->with('error', "Obat {$obat->nama} tidak dapat dihapus karena sudah tercatat dalam resep.");
        }

        $nama = $obat->nama;
        $obat->delete();

        return redirect()
            ->route('admin.obat.index')
            ->with('status', "Obat {$nama} berhasil dihapus.");
    }

    /**
     * Memvalidasi input data obat.
     *
     * @return array{nama: string, satuan: string, stok: int, harga: numeric-string|int|float}
     */
    protected function validateObat(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:191'],
            'satuan' => ['required', 'string', 'max:50'],
            'stok' => ['required', 'integer', 'min:0'],
            'harga' => ['required', 'numeric', 'min:0'],
        ]);
    }
}
