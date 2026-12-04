@extends('layouts.app')

@section('title', 'Tambah Jadwal Dokter - Klinik Sehat Bersahaja')
@section('header', 'Tambah Jadwal Dokter')

@section('content')
<div class="max-w-3xl">
    <div class="mb-5">
        <a href="{{ route('admin.jadwal-dokter.index') }}" class="text-sm font-medium text-emerald-800 hover:text-emerald-950">
            &larr; Kembali ke daftar jadwal
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
        <div class="pb-5 mb-6 border-b border-slate-100">
            <h2 class="text-lg font-semibold text-slate-900">Tambah Jadwal Praktik Baru</h2>
            <p class="text-xs text-slate-500 mt-0.5">Sistem otomatis mencegah jadwal yang bentrok untuk dokter dan hari yang sama.</p>
        </div>

        @if ($dokters->isEmpty())
            <div class="rounded-xl bg-amber-50 border border-amber-200 p-4 text-sm text-amber-900">
                Belum ada data dokter. Silakan <a href="{{ route('admin.dokter.create') }}" class="font-semibold underline">tambahkan dokter</a> terlebih dahulu sebelum membuat jadwal praktik.
            </div>
        @else
            <form method="POST" action="{{ route('admin.jadwal-dokter.store') }}">
                @csrf

                @include('admin.jadwal-dokter._form')

                <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('admin.jadwal-dokter.index') }}"
                       class="rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-medium px-4 py-2.5 text-sm transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="rounded-xl bg-[#0B2B23] hover:bg-[#113D32] text-white font-medium px-5 py-2.5 text-sm transition cursor-pointer shadow-xs">
                        Simpan Jadwal
                    </button>
                </div>
            </form>
        @endif
    </div>
</div>
@endsection
