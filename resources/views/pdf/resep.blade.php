<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Resep Obat - {{ $pasien->no_rekam_medis }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #1e293b;
            margin: 24px;
            line-height: 1.5;
        }
        .header {
            border-bottom: 2px solid #0b2b23;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .clinic-name {
            font-size: 18px;
            font-weight: bold;
            color: #0b2b23;
            margin: 0;
        }
        .clinic-sub {
            font-size: 11px;
            color: #475569;
            margin: 2px 0 0 0;
        }
        .doc-title {
            font-size: 14px;
            font-weight: bold;
            color: #0b2b23;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0 0 12px 0;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .meta-table td {
            padding: 4px 6px;
            vertical-align: top;
            font-size: 11px;
        }
        .meta-label {
            width: 130px;
            color: #64748b;
            font-weight: bold;
        }
        .diagnosa-box {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            padding: 10px 12px;
            margin-bottom: 16px;
        }
        .rx-symbol {
            font-size: 16px;
            font-weight: bold;
            color: #0b2b23;
            margin: 0 0 8px 0;
        }
        .obat-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .obat-table th {
            background-color: #0b2b23;
            color: #ffffff;
            text-align: left;
            padding: 8px 10px;
            font-size: 11px;
        }
        .obat-table td {
            border-bottom: 1px solid #e2e8f0;
            padding: 8px 10px;
            font-size: 11px;
        }
        .obat-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .text-right {
            text-align: right;
        }
        .signature {
            width: 240px;
            margin-left: auto;
            text-align: center;
            margin-top: 28px;
            font-size: 11px;
        }
        .signature-space {
            height: 55px;
        }
        .footer {
            margin-top: 28px;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
            font-size: 10px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="header">
        <p class="clinic-name">KLINIK SEHAT BERSAHAJA</p>
        <p class="clinic-sub">Layanan Kesehatan Umum, Spesialis &amp; Farmasi Terpadu</p>
    </div>

    <p class="doc-title">Resep Obat Pasien (#{{ $resep->id }})</p>

    <table class="meta-table">
        <tr>
            <td class="meta-label">Nama Pasien</td>
            <td>: {{ $pasien->user?->nama ?? '-' }}</td>
            <td class="meta-label">Tanggal Resep</td>
            <td>: {{ $resep->tanggal?->format('d/m/Y') ?? $janjiTemu->tanggal->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td class="meta-label">No. Rekam Medis</td>
            <td>: {{ $pasien->no_rekam_medis }}</td>
            <td class="meta-label">Dokter Pemeriksa</td>
            <td>: {{ $dokter?->user?->nama ?? '-' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Tanggal Lahir</td>
            <td>: {{ $pasien->tgl_lahir?->format('d/m/Y') ?? '-' }}</td>
            <td class="meta-label">Spesialisasi / SIP</td>
            <td>: {{ $dokter?->spesialis ?? '-' }} ({{ $dokter?->no_sip ?? '-' }})</td>
        </tr>
    </table>

    <div class="diagnosa-box">
        <strong>Diagnosa:</strong> {{ $rekamMedis->diagnosa }}<br>
        <strong>Tindakan:</strong> {{ $rekamMedis->tindakan }}
        @if ($rekamMedis->catatan)
            <br><strong>Catatan:</strong> {{ $rekamMedis->catatan }}
        @endif
    </div>

    <p class="rx-symbol">R/ Daftar Obat yang Diresepkan</p>

    <table class="obat-table">
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th>Nama Obat</th>
                <th>Dosis</th>
                <th>Jumlah</th>
                <th>Aturan Pakai</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($resep->detailResep as $index => $detail)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $detail->obat?->nama ?? '-' }}</strong></td>
                    <td>{{ $detail->dosis }}</td>
                    <td>{{ $detail->jumlah }} {{ $detail->obat?->satuan ?? '' }}</td>
                    <td>{{ $detail->aturan_pakai }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="signature">
        <p>Dokter Penanggung Jawab,</p>
        <div class="signature-space"></div>
        <p><strong>{{ $dokter?->user?->nama ?? '-' }}</strong><br>SIP: {{ $dokter?->no_sip ?? '-' }}</p>
    </div>

    <div class="footer">
        Dicetak oleh sistem Klinik Sehat Bersahaja pada {{ $dicetakPada->format('d/m/Y H:i') }} WIB.
    </div>
</body>
</html>
