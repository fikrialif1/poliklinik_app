<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use App\Models\Poli;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PoliController extends Controller
{
    public function get()
    {
        $user = Auth::user();
        $polis = Poli::all();
        $jadwal = JadwalPeriksa::with('dokter', 'dokter.poli')->get();

        return view('pasien.daftar', [
            'user' => $user,
            'polis' => $polis,
            'jadwals' => $jadwal,
        ]);
    }

    public function submit(Request $request)
    {
        $request->validate([
            'id_poli' => 'required|exists:poli,id',
            'id_jadwal' => 'required|exists:jadwal_periksa,id',
            'keluhan' => 'nullable|string',
            'id_pasien' => 'required|exists:users,id',
        ]);

        $jadwal = JadwalPeriksa::findOrFail($request->id_jadwal);

        // Pemetaan nama hari Indonesia ke Carbon dayOfWeek (0 = Minggu .. 6 = Sabtu)
        $hariMap = [
            'Minggu' => 0,
            'Senin' => 1,
            'Selasa' => 2,
            'Rabu' => 3,
            'Kamis' => 4,
            'Jumat' => 5,
            'Sabtu' => 6,
        ];

        $now = Carbon::now();
        $targetDay = $hariMap[$jadwal->hari] ?? $now->dayOfWeek;

        // Hitung selisih hari ke kemunculan hari jadwal berikutnya (0..6)
        $daysUntil = ($targetDay - $now->dayOfWeek + 7) % 7;

        // Jika hari ini sama dengan hari jadwal namun jam selesai sudah lewat, geser ke minggu depan
        if ($daysUntil === 0) {
            $jamSelesaiHariIni = Carbon::parse($now->toDateString() . ' ' . $jadwal->jam_selesai);
            if ($now->greaterThanOrEqualTo($jamSelesaiHariIni)) {
                $daysUntil = 7;
            }
        }

        $tanggalJadwal = $now->copy()->addDays($daysUntil)->toDateString();

        // Hitung nomor antrian per jadwal DAN per tanggal_jadwal agar reset setiap tanggal praktik
        $jumlahSudahDaftar = DaftarPoli::where('id_jadwal', $request->id_jadwal)
            ->whereDate('tanggal_jadwal', $tanggalJadwal)
            ->count();

        DaftarPoli::create([
            'id_pasien' => $request->id_pasien,
            'id_jadwal' => $request->id_jadwal,
            'tanggal_jadwal' => $tanggalJadwal,
            'keluhan' => $request->keluhan,
            'no_antrian' => $jumlahSudahDaftar + 1,
        ]);

        return redirect()
            ->back()
            ->with('message', 'Berhasil Mendaftar ke Poli')
            ->with('type', 'success');
    }
}