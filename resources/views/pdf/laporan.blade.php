<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Klinik ({{ $tanggalMulai }} s/d {{ $tanggalSelesai }})</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1e293b;
            margin: 22px;
            line-height: 1.45;
        }
        .header {
            border-bottom: 2px solid #0b2b23;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .clinic-name {
            font-size: 17px;
            font-weight: bold;
            color: #0b2b23;
            margin: 0;
        }
        .clinic-sub {
            font-size: 10px;
            color: #475569;
            margin: 2px 0 0 0;
        }
        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #0b2b23;
            margin: 16px 0 8px 0;
            text-transform: uppercase;
        }
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        .summary-table td {
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
            width: 25%;
            background-color: #f8fafc;
        }
        .summary-label {
            font-size: 9px;
            text-transform: uppercase;
            color: #64748b;
            display: block;
        }
        .summary-val {
            font-size: 13px;
            font-weight: bold;
            color: #0b2b23;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        .data-table th {
            background-color: #0b2b23;
            color: #ffffff;
            text-align: left;
            padding: 6px 8px;
            font-size: 10px;
        }
        .data-table td {
            border-bottom: 1px solid #e2e8f0;
            padding: 6px 8px;
            font-size: 10px;
        }
        .data-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .text-right {
            text-align: right;
        }
        .footer {
            margin-top: 20px;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
            font-size: 9px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="header">
        <p class="clinic-name">KLINIK SEHAT BERSAHAJA</p>
        <p class="clinic-sub">
            Laporan Operasional &amp; Keuangan &bull; Periode {{ \Carbon\Carbon::parse($tanggalMulai)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($tanggalSelesai)->format('d/m/Y') }}
        </p>
    </div>

    <table class="summary-table">
        <tr>
            <td>
                <span class="summary-label">Total Kunjungan</span>
                <span class="summary-val">{{ $ringkasan['total_kunjungan'] }} ({{ $ringkasan['kunjungan_selesai'] }} selesai)</span>
            </td>
            <td>
                <span class="summary-label">Pendapatan Lunas</span>
                <span class="summary-val">Rp {{ number_format($ringkasan['total_pendapatan'], 0, ',', '.') }}</span>
            </td>
            <td>
                <span class="summary-label">Belum Lunas</span>
                <span class="summary-val">Rp {{ number_format($ringkasan['piutang_belum_lunas'], 0, ',', '.') }}</span>
            </td>
            <td>
                <span class="summary-label">Stok Farmasi</span>
                <span class="summary-val">{{ $ringkasan['total_jenis_obat'] }} obat ({{ $ringkasan['obat_stok_menipis'] }} menipis)</span>
            </td>
        </tr>
    </table>

    <p class="section-title">1. Rekap Pembayaran Lunas</p>
    <table class="data-table">
        <thead>
            <tr>
                <th>Tgl Bayar</th>
                <th>Pasien</th>
                <th>Dokter</th>
                <th>Metode</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pembayaranLunasList as $trx)
                <tr>
                    <td>{{ $trx->tgl_bayar?->format('d/m/Y') ?? '-' }}</td>
                    <td>{{ $trx->janjiTemu?->pasien?->user?->nama ?? '-' }} ({{ $trx->janjiTemu?->pasien?->no_rekam_medis ?? '-' }})</td>
                    <td>{{ $trx->janjiTemu?->dokter?->user?->nama ?? '-' }}</td>
                    <td>{{ $trx->metode ?? '-' }}</td>
                    <td class="text-right">Rp {{ number_format((float) $trx->total, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Tidak ada transaksi pembayaran lunas pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="section-title">2. Rekap Kunjungan Pasien</p>
    <table class="data-table">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Pasien</th>
                <th>Dokter</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kunjunganList as $kunjungan)
                <tr>
                    <td>{{ $kunjungan->tanggal->format('d/m/Y') }}</td>
                    <td>{{ substr((string) $kunjungan->jam, 0, 5) }}</td>
                    <td>{{ $kunjungan->pasien?->user?->nama ?? '-' }}</td>
                    <td>{{ $kunjungan->dokter?->user?->nama ?? '-' }}</td>
                    <td>{{ ucfirst($kunjungan->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada kunjungan pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="section-title">3. Status Stok Obat Farmasi</p>
    <table class="data-table">
        <thead>
            <tr>
                <th>Nama Obat</th>
                <th>Satuan</th>
                <th class="text-right">Stok</th>
                <th class="text-right">Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($obatList as $obat)
                <tr>
                    <td>{{ $obat->nama }}</td>
                    <td>{{ $obat->satuan }}</td>
                    <td class="text-right">{{ $obat->stok }}</td>
                    <td class="text-right">Rp {{ number_format((float) $obat->harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada data obat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak oleh Admin Klinik Sehat Bersahaja pada {{ $dicetakPada->format('d/m/Y H:i') }} WIB.
    </div>
</body>
</html>
