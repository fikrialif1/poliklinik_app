<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PeriksaPasienController extends Controller
{
    public function index()
    {
        $dokterId = Auth::id();

        $daftarPasien = DaftarPoli::with(['pasien', 'jadwalPeriksa', 'periksas'])
            ->whereHas('jadwalPeriksa', function ($query) use ($dokterId) {
                $query->where('id_dokter', $dokterId);
            })
            ->orderBy('no_antrian')
            ->get();

        return view('dokter.periksa-pasien.index', compact('daftarPasien'));
    }

    public function create($id)
    {
        $obats = Obat::all();
        return view('dokter.periksa-pasien.create', compact('obats', 'id'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'obat_json' => 'required',
            'catatan' => 'nullable|string',
            'biaya_periksa' => 'required|integer',
        ]);

        $obatIds = json_decode($request->obat_json, true);

        try {
            // Bungkus simpan pemeriksaan, detail resep, dan pengurangan stok dalam satu transaksi
            // agar jika ada obat yang stoknya habis, seluruh proses otomatis dibatalkan (rollback).
            DB::transaction(function () use ($request, $obatIds) {
                $periksa = Periksa::create([
                    'id_daftar_poli' => $request->id_daftar_poli,
                    'tgl_periksa' => now(),
                    'catatan' => $request->catatan,
                    'biaya_periksa' => $request->biaya_periksa + 150000,
                ]);

                if (is_array($obatIds)) {
                    foreach ($obatIds as $idObat) {
                        // Kunci baris obat selama transaksi (SELECT ... FOR UPDATE)
                        // untuk mencegah race condition / stok minus saat dua dokter menyimpan bersamaan.
                        $obat = Obat::where('id', $idObat)->lockForUpdate()->firstOrFail();

                        // Setiap baris detail_periksa mengurangi stok obat sebesar 1
                        if ($obat->stok < 1) {
                            throw new RuntimeException("Stok obat {$obat->nama_obat} tidak mencukupi.");
                        }

                        DetailPeriksa::create([
                            'id_periksa' => $periksa->id,
                            'id_obat' => $idObat,
                        ]);

                        $obat->decrement('stok', 1);
                    }
                }
            });
        } catch (RuntimeException $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }

        return redirect()
            ->route('periksa-pasien.index')
            ->with('success', 'Data periksa berhasil disimpan.');
    }
}