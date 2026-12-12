@extends('layouts.app')

@section('title', 'Kelola Pengguna - Klinik Sehat Bersahaja')
@section('header', 'Kelola Pengguna')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-slate-900">Daftar Akun Pengguna</h2>
            <p class="text-sm text-slate-500 mt-0.5">Kelola akun admin, dokter, resepsionis, dan pasien yang terdaftar di klinik.</p>
        </div>
        <a href="{{ route('admin.users.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0B2B23] hover:bg-[#113D32] text-white font-medium px-4 py-2.5 text-sm transition shadow-xs shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <span>Tambah Pengguna</span>
        </a>
    </div>

    <!-- Filter & Search -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama atau email pengguna..."
                       class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
            </div>
            <div class="sm:w-48">
                <select name="role"
                        class="w-full rounded-xl border border-slate-300/90 bg-slate-50/40 px-3.5 py-2 text-sm text-slate-900 focus:bg-white focus:border-emerald-700 focus:ring-4 focus:ring-emerald-900/10 outline-none transition">
                    <option value="">Semua Role</option>
                    @foreach ($roles as $roleOption)
                        <option value="{{ $roleOption }}" @selected($selectedRole === $roleOption)>{{ ucfirst($roleOption) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit"
                        class="rounded-xl bg-[#0B2B23] hover:bg-[#113D32] text-white font-medium px-4 py-2 text-sm transition cursor-pointer">
                    Filter
                </button>
                @if ($search !== '' || $selectedRole !== '')
                    <a href="{{ route('admin.users.index') }}"
                       class="rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-medium px-4 py-2 text-sm transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_1px_3px_rgba(15,23,42,0.03)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pengguna</th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Role</th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">Info Profil</th>
                        <th class="px-6 py-3.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($users as $item)
                        @php
                            $roleBadge = match ($item->role) {
                                'admin' => 'bg-emerald-50 text-emerald-800 border-emerald-200/80',
                                'dokter' => 'bg-teal-50 text-teal-800 border-teal-200/80',
                                'resepsionis' => 'bg-amber-50 text-amber-800 border-amber-200/80',
                                default => 'bg-sky-50 text-sky-800 border-sky-200/80',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-900">{{ $item->nama }}</div>
                                <div class="text-xs text-slate-500 mt-0.5">{{ $item->email }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $roleBadge }}">
                                    {{ ucfirst($item->role) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-600">
                                @if ($item->isDokter() && $item->dokter)
                                    <span class="font-medium text-slate-800">{{ $item->dokter->spesialis }}</span>
                                    <span class="text-slate-400">&bull;</span>
                                    <span>SIP: {{ $item->dokter->no_sip }}</span>
                                @elseif ($item->isPasien() && $item->pasien)
                                    <span class="font-mono font-medium text-slate-800">{{ $item->pasien->no_rekam_medis }}</span>
                                    <span class="text-slate-400">&bull;</span>
                                    <span>{{ $item->pasien->no_hp }}</span>
                                @else
                                    <span class="text-slate-400">Akun {{ ucfirst($item->role) }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.users.edit', $item) }}"
                                       class="rounded-lg border border-slate-200 bg-white hover:bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-700 transition">
                                        Edit
                                    </a>
                                    @if ($item->id !== auth()->id())
                                        <form method="POST"
                                              action="{{ route('admin.users.destroy', $item) }}"
                                              data-confirm-title="Apakah Anda yakin ingin menghapus pengguna ini?"
                                              data-confirm="Akun pengguna {{ $item->nama }} akan dihapus. Tindakan ini tidak dapat dibatalkan."
                                              data-confirm-button="Ya, Hapus"
                                              data-confirm-details="{{ json_encode([
                                                  ['label' => 'Nama', 'value' => $item->nama],
                                                  ['label' => 'Email', 'value' => $item->email],
                                                  ['label' => 'Role', 'value' => ucfirst($item->role)],
                                              ]) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="confirm-trigger-btn rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 hover:-translate-y-0.5 hover:shadow-sm hover:shadow-rose-500/15 active:translate-y-0 active:scale-95 px-3 py-1.5 text-xs font-medium text-rose-700 transition-all duration-150 cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-sm text-slate-500">
                                Belum ada data pengguna yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
