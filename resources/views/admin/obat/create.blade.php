@extends('layouts.app')

@section('title', 'Tambah Obat - Klinik Sehat Bersahaja')
@section('header', 'Tambah Obat')

@section('content')
<div class="max-w-3xl">
    <div class="mb-5">
        <a href="{{ route('admin.obat.index') }}" class="text-sm font-medium text-emerald-800 hover:text-emerald-950">
            &larr; Kembali ke katalog obat
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
        <div class="pb-5 mb-6 border-b border-slate-100">
            <h2 class="text-lg font-semibold text-slate-900">Tambah Obat Baru</h2>
            <p class="text-xs text-slate-500 mt-0.5">Tambahkan item obat beserta satuan, jumlah stok awal, dan harga jual klinik.</p>
        </div>

        <form method="POST" action="{{ route('admin.obat.store') }}">
            @csrf

            @include('admin.obat._form')

            <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.obat.index') }}"
                   class="rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-medium px-4 py-2.5 text-sm transition">
                    Batal
                </a>
                <button type="submit"
                        class="rounded-xl bg-[#0B2B23] hover:bg-[#113D32] text-white font-medium px-5 py-2.5 text-sm transition cursor-pointer shadow-xs">
                    Simpan Obat
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
