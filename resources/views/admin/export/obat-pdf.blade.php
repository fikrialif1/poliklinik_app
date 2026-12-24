<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Obat</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1e293b;
        }
        .header {
            text-align: center;
            margin-bottom: 16px;
            border-bottom: 2px solid #334155;
            padding-bottom: 8px;
        }
        .header h2 {
            margin: 0 0 4px 0;
            font-size: 16px;
            text-transform: uppercase;
        }
        .meta {
            font-size: 10px;
            color: #475569;
            margin: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #94a3b8;
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #e2e8f0;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .summary {
            margin-top: 12px;
            font-size: 11px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Data Obat</h2>
        <p class="meta">Tanggal Cetak: {{ $tanggalCetak }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 32px;" class="text-center">No</th>
                <th>Nama Obat</th>
                <th style="width: 120px;">Kemasan</th>
                <th style="width: 60px;" class="text-center">Stok</th>
                <th style="width: 110px;" class="text-right">Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($obats as $index => $obat)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $obat->nama_obat }}</td>
                    <td>{{ $obat->kemasan ?? '-' }}</td>
                    <td class="text-center">{{ $obat->stok ?? 0 }}</td>
                    <td class="text-right">Rp {{ number_format($obat->harga ?? 0, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data obat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="summary">Jumlah Jenis Obat: {{ $obats->count() }} jenis</p>
</body>
</html>
