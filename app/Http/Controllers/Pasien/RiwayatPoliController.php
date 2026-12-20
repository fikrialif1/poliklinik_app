<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use Illuminate\Support\Facades\Auth;

class RiwayatPoliController extends Controller
{
    /**
     * Menampilkan daftar riwayat pendaftaran poli milik pasien yang sedang login.
     */
    public function index()
    {
        // Filter hanya pendaftaran milik pasien yang login, eager load relasi untuk mencegah N+1 query,
        // urutkan dari yang terbaru, dan terapkan pagination.
        $riwayatPendaftaran = DaftarPoli::with([
            'jadwalPeriksa.dokter.poli',
            'periksa',
        ])
            ->where('id_pasien', Auth::id())
            ->latest()
            ->orderByDesc('id')
            ->paginate(10);

        return view('pasien.riwayat.index', compact('riwayatPendaftaran'));
    }

    /**
     * Menampilkan detail hasil pemeriksaan dari pendaftaran poli yang sudah diperiksa.
     */
    public function show($id)
    {
        // Muat data pendaftaran beserta jadwal, dokter, poli, hasil periksa, dan detail obat
        $daftarPoli = DaftarPoli::with([
            'jadwalPeriksa.dokter.poli',
            'periksa.detailPeriksas.obat',
        ])->findOrFail($id);

        // Validasi kepemilikan: pasien hanya boleh melihat riwayat miliknya sendiri
        if ((int) $daftarPoli->id_pasien !== (int) Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke riwayat pendaftaran ini.');
        }

        // Validasi status: detail hanya dapat diakses jika pendaftaran sudah diperiksa dokter
        if (!$daftarPoli->periksa) {
            return redirect()
                ->route('pasien.riwayat.index')
                ->with('error', 'Detail pemeriksaan belum tersedia karena pendaftaran ini belum diperiksa.');
        }

        $periksa = $daftarPoli->periksa;

        // Hitung total harga obat dari detail_periksa (setiap baris detail = 1 item obat)
        $totalHargaObat = $periksa->detailPeriksas->sum(function ($detail) {
            return $detail->obat?->harga ?? 0;
        });

        // Konsisten dengan PeriksaPasienController::store() yang menyimpan biaya_periksa = total_obat + 150000
        $biayaJasaDokter = $periksa->biaya_periksa >= $totalHargaObat
            ? $periksa->biaya_periksa - $totalHargaObat
            : 150000;

        $totalBiaya = $periksa->biaya_periksa > 0
            ? $periksa->biaya_periksa
            : $biayaJasaDokter + $totalHargaObat;

        return view('pasien.riwayat.show', compact(
            'daftarPoli',
            'periksa',
            'totalHargaObat',
            'biayaJasaDokter',
            'totalBiaya'
        ));
    }
}
