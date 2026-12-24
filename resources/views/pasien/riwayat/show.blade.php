<x-layouts.app title="Detail Riwayat Pendaftaran Poli">

    @php
        $jadwal = $daftarPoli->jadwalPeriksa;
        $dokter = $jadwal?->dokter;
        $poli = $dokter?->poli;
        $tanggalJadwalText = $daftarPoli->tanggal_jadwal
            ? $daftarPoli->tanggal_jadwal->copy()->locale('id')->translatedFormat('l, d F Y')
            : '-';
        $tanggalDaftar = \Carbon\Carbon::parse($daftarPoli->created_at)
            ->locale('id')
            ->translatedFormat('l, d F Y');
        $tanggalPeriksa = \Carbon\Carbon::parse($periksa->tgl_periksa)
            ->locale('id')
            ->translatedFormat('l, d F Y H:i');
    @endphp

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-3">
            <a href="{{ route('pasien.riwayat.index') }}"
                class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200 transition">
                <i class="fas fa-arrow-left text-sm"></i>
            </a>
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Detail Riwayat Pemeriksaan
                </h2>
                <p class="text-sm text-slate-500">
                    Ringkasan pendaftaran poli, catatan dokter, resep obat, dan rincian biaya.
                </p>
            </div>
        </div>

        <a href="{{ route('pasien.riwayat.index') }}"
            class="btn btn-sm bg-slate-200 hover:bg-slate-300 text-slate-700 border-none rounded-lg px-4">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    <div class="w-full flex flex-col gap-5">

        {{-- Informasi Pendaftaran --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h3 class="font-bold text-slate-800">Informasi Pendaftaran</h3>
                    <span class="badge bg-green-100 text-green-700 border border-green-200 rounded-lg px-3 py-1 text-xs font-semibold">
                        <i class="fas fa-circle-check mr-1"></i>
                        Sudah Diperiksa
                    </span>
                </div>
                <div class="px-6 py-5 flex flex-col gap-3 text-sm">
                    <div class="flex gap-2">
                        <span class="w-44 text-slate-500 font-medium">Poli</span>
                        <span class="text-slate-800 font-semibold">{{ $poli?->nama_poli ?? '-' }}</span>
                    </div>
                    <div class="flex gap-2">
                        <span class="w-44 text-slate-500 font-medium">Dokter</span>
                        <span class="text-slate-800">{{ $dokter?->nama ?? '-' }}</span>
                    </div>
                    <div class="flex gap-2">
                        <span class="w-44 text-slate-500 font-medium">Jadwal Periksa</span>
                        <span class="text-slate-800">
                            {{ $tanggalJadwalText }}
                            @if ($jadwal)
                                ({{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} -
                                {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }} WIB)
                            @endif
                        </span>
                    </div>
                    <div class="flex gap-2">
                        <span class="w-44 text-slate-500 font-medium">Tanggal Pendaftaran</span>
                        <span class="text-slate-800">{{ $tanggalDaftar }}</span>
                    </div>
                    <div class="flex gap-2">
                        <span class="w-44 text-slate-500 font-medium">Tanggal Diperiksa</span>
                        <span class="text-slate-800">{{ $tanggalPeriksa }} WIB</span>
                    </div>
                    <div class="flex gap-2">
                        <span class="w-44 text-slate-500 font-medium">No. Antrian</span>
                        <span class="text-slate-800 font-semibold">#{{ $daftarPoli->no_antrian }}</span>
                    </div>
                    <div class="flex gap-2">
                        <span class="w-44 text-slate-500 font-medium">Keluhan</span>
                        <span class="text-slate-800">{{ $daftarPoli->keluhan ?: '-' }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Catatan Dokter --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h3 class="font-bold text-slate-800">Catatan Dokter</h3>
                </div>
                <div class="px-6 py-5 text-sm text-slate-700 leading-relaxed">
                    {{ $periksa->catatan ?: 'Tidak ada catatan dari dokter.' }}
                </div>
            </div>
        </div>

        {{-- Daftar Obat yang Diresepkan --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">
                <div class="px-6 py-4 border-b border-slate-200 flex justify-between items-center">
                    <h3 class="font-bold text-slate-800">Obat yang Diresepkan</h3>
                    <span class="text-sm font-medium text-slate-500 bg-slate-100 px-3 py-1 rounded-full">
                        {{ $periksa->detailPeriksas->count() }} obat diresepkan
                    </span>
                </div>
                <div class="overflow-x-auto">
                    @if ($periksa->detailPeriksas->isNotEmpty())
                    <table class="table table-zebra w-full">
                        <thead class="bg-slate-100 text-slate-500 text-xs uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-4">#</th>
                                <th class="px-6 py-4">Nama Obat</th>
                                <th class="px-6 py-4">Kemasan</th>
                                <th class="px-6 py-4 text-center">Jumlah</th>
                                <th class="px-6 py-4 text-right">Harga Satuan</th>
                                <th class="px-6 py-4 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($periksa->detailPeriksas as $index => $detail)
                            @php
                                $hargaSatuan = $detail->obat?->harga ?? 0;
                                $jumlah = 1;
                                $subtotal = $hargaSatuan * $jumlah;
                            @endphp
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-4 text-slate-500">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 font-semibold text-slate-800">
                                    {{ $detail->obat?->nama_obat ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-slate-600">
                                    {{ $detail->obat?->kemasan ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-center text-slate-600">
                                    {{ $jumlah }}
                                </td>
                                <td class="px-6 py-4 text-right text-slate-600">
                                    Rp {{ number_format($hargaSatuan, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-right font-semibold text-slate-800">
                                    Rp {{ number_format($subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @else
                    <div class="px-6 py-5 text-sm text-slate-400">
                        Tidak ada obat yang diresepkan.
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Rincian & Total Biaya --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body px-6 py-5 flex flex-col gap-3 text-sm">
                <div class="flex items-center justify-between text-slate-600">
                    <span>Biaya Pemeriksaan / Jasa Dokter</span>
                    <span>Rp {{ number_format($biayaJasaDokter, 0, ',', '.') }}</span>
                </div>
                <div class="flex items-center justify-between text-slate-600">
                    <span>Total Harga Obat</span>
                    <span>Rp {{ number_format($totalHargaObat, 0, ',', '.') }}</span>
                </div>
                <div class="border-t border-slate-200 pt-3 flex items-center justify-between">
                    <span class="font-bold text-slate-800 text-base">Total Biaya</span>
                    <span class="text-2xl font-bold text-[#2d4499]">
                        Rp {{ number_format($totalBiaya, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

    </div>

</x-layouts.app>
