<x-layouts.app title="Riwayat Pendaftaran Poli">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">
                Riwayat Pendaftaran Poli
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Daftar seluruh pendaftaran poli dan status pemeriksaan Anda.
            </p>
        </div>

        <a href="{{ route('pasien.daftar') }}"
            class="btn btn-sm bg-[#2d4499] hover:bg-[#1e2d6b] text-white border-none rounded-lg px-4">
            <i class="fas fa-plus"></i>
            Daftar Poli Baru
        </a>
    </div>

    {{-- Card Tabel Riwayat --}}
    <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200">
        <div class="card-body p-0">

            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">

                    {{-- Head --}}
                    <thead class="bg-slate-100 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4">No</th>
                            <th class="px-6 py-4">Poli</th>
                            <th class="px-6 py-4">Dokter</th>
                            <th class="px-6 py-4">Hari / Tanggal Jadwal</th>
                            <th class="px-6 py-4">No. Antrian</th>
                            <th class="px-6 py-4">Status Pemeriksaan</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>

                    {{-- Body --}}
                    <tbody>
                        @forelse ($riwayatPendaftaran as $daftar)
                        @php
                            $jadwal = $daftar->jadwalPeriksa;
                            $dokter = $jadwal?->dokter;
                            $poli = $dokter?->poli;
                            $sudahDiperiksa = $daftar->periksa !== null;
                            $tanggalJadwalText = $daftar->tanggal_jadwal
                                ? $daftar->tanggal_jadwal->copy()->locale('id')->translatedFormat('l, d F Y')
                                : '-';
                        @endphp
                        <tr class="hover:bg-slate-50 transition">

                            {{-- Nomor Urut --}}
                            <td class="px-6 py-4 text-slate-500">
                                {{ ($riwayatPendaftaran->currentPage() - 1) * $riwayatPendaftaran->perPage() + $loop->iteration }}
                            </td>

                            {{-- Nama Poli --}}
                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ $poli?->nama_poli ?? '-' }}
                            </td>

                            {{-- Nama Dokter --}}
                            <td class="px-6 py-4 text-slate-700">
                                {{ $dokter?->nama ?? '-' }}
                            </td>

                            {{-- Hari / Tanggal Jadwal --}}
                            <td class="px-6 py-4 text-slate-600">
                                <div class="font-medium text-slate-800">
                                    {{ $tanggalJadwalText }}
                                </div>
                                @if ($jadwal)
                                <div class="text-xs text-slate-400">
                                    {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} -
                                    {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }} WIB
                                </div>
                                @endif
                            </td>

                            {{-- Nomor Antrian --}}
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 font-semibold text-xs">
                                    #{{ $daftar->no_antrian }}
                                </span>
                            </td>

                            {{-- Status Pemeriksaan --}}
                            <td class="px-6 py-4">
                                @if ($sudahDiperiksa)
                                    <span class="badge bg-green-100 text-green-700 border border-green-200 rounded-lg px-3 py-1 text-xs font-semibold">
                                        <i class="fas fa-circle-check mr-1"></i>
                                        Sudah Diperiksa
                                    </span>
                                @else
                                    <span class="badge bg-amber-100 text-amber-700 border border-amber-200 rounded-lg px-3 py-1 text-xs font-semibold">
                                        <i class="fas fa-clock mr-1"></i>
                                        Belum Diperiksa
                                    </span>
                                @endif
                            </td>

                            {{-- Aksi: Tombol Detail hanya tampil jika sudah diperiksa --}}
                            <td class="px-6 py-4 text-right">
                                @if ($sudahDiperiksa)
                                    <a href="{{ route('pasien.riwayat.show', $daftar->id) }}"
                                        class="btn btn-sm bg-blue-500 hover:bg-blue-600 text-white border-none rounded-lg px-4">
                                        <i class="fas fa-eye"></i>
                                        Detail
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400 italic">Menunggu pemeriksaan</span>
                                @endif
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-14 text-slate-400">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <i class="fas fa-inbox text-3xl"></i>
                                    <span>Belum ada riwayat pendaftaran</span>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            @if ($riwayatPendaftaran->hasPages())
            <div class="px-6 py-4 flex justify-between items-center border-t border-slate-100">
                <div>
                    @if (!$riwayatPendaftaran->onFirstPage())
                        <a href="{{ $riwayatPendaftaran->previousPageUrl() }}"
                            class="btn btn-sm bg-slate-200 hover:bg-slate-300 text-slate-700 border-none">
                            « Sebelumnya
                        </a>
                    @endif
                </div>

                <div class="text-xs text-slate-500">
                    Halaman {{ $riwayatPendaftaran->currentPage() }} dari {{ $riwayatPendaftaran->lastPage() }}
                </div>

                <div>
                    @if ($riwayatPendaftaran->hasMorePages())
                        <a href="{{ $riwayatPendaftaran->nextPageUrl() }}"
                            class="btn btn-sm bg-slate-200 hover:bg-slate-300 text-slate-700 border-none">
                            Berikutnya »
                        </a>
                    @endif
                </div>
            </div>
            @endif

        </div>
    </div>

</x-layouts.app>
