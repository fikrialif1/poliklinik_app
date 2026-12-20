<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Pasien</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #1e293b;
        }
        .header {
            text-align: center;
            margin-bottom: 14px;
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
            padding: 5px 7px;
            text-align: left;
            vertical-align: top;
            word-wrap: break-word;
        }
        th {
            background-color: #e2e8f0;
            font-weight: bold;
            font-size: 9px;
            text-transform: uppercase;
        }
        .text-center {
            text-align: center;
        }
        .summary {
            margin-top: 10px;
            font-size: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Data Pasien</h2>
        <p class="meta">Tanggal Cetak: {{ $tanggalCetak }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 26px;" class="text-center">No</th>
                <th style="width: 120px;">Nama Pasien</th>
                <th style="width: 85px;">No RM</th>
                <th style="width: 105px;">No KTP</th>
                <th style="width: 135px;">Email</th>
                <th style="width: 90px;">No HP</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pasiens as $index => $pasien)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $pasien->nama }}</td>
                    <td>{{ $pasien->no_rm ?? '-' }}</td>
                    <td>{{ $pasien->no_ktp ?? '-' }}</td>
                    <td>{{ $pasien->email }}</td>
                    <td>{{ $pasien->no_hp ?? '-' }}</td>
                    <td>{{ $pasien->alamat ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data pasien.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="summary">Total Pasien: {{ $pasiens->count() }} orang</p>
</body>
</html>
