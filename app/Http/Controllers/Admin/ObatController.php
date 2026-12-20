<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ObatExport;
use App\Http\Controllers\Controller;
use App\Models\Obat;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ObatController extends Controller
{
    public function index()
    {
        $obats = Obat::all();
        return view('admin.obat.index', compact('obats'));
    }

    public function create()
    {
        return view('admin.obat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_obat' => 'required|string|max:255',
            'kemasan' => 'required|string',
            'harga' => 'required|integer',
            'stok' => 'required|integer|min:0',
        ], [
            'stok.required' => 'Stok obat wajib diisi.',
            'stok.integer' => 'Stok obat harus berupa angka bulat.',
            'stok.min' => 'Stok obat tidak boleh kurang dari 0.',
        ]);

        Obat::create([
            'nama_obat' => $request->nama_obat,
            'kemasan' => $request->kemasan,
            'harga' => $request->harga,
            'stok' => $request->stok,
        ]);

        return redirect()
            ->route('obat.index')
            ->with('message', 'Data Obat Berhasil dibuat')
            ->with('type', 'success');
    }

    public function edit(string $id)
    {
        $obat = Obat::findOrFail($id);
        return view('admin.obat.edit')->with([
            'obat' => $obat
        ]);
    }
public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_obat' => 'required|string',
            'kemasan' => 'nullable|string',
            'harga' => 'required|integer',
            'stok' => 'required|integer|min:0',
        ], [
            'stok.required' => 'Stok obat wajib diisi.',
            'stok.integer' => 'Stok obat harus berupa angka bulat.',
            'stok.min' => 'Stok obat tidak boleh kurang dari 0.',
        ]);

        $obat = Obat::findOrFail($id);
        $obat->update([
            'nama_obat' => $request->nama_obat,
            'kemasan' => $request->kemasan,
            'harga' => $request->harga,
            'stok' => $request->stok,
        ]);

        return redirect()
            ->route('obat.index')
            ->with('message', 'Data Obat berhasil di edit')
            ->with('type', 'success');
    }

    public function destroy(string $id)
    {
        $obat = Obat::findOrFail($id);
        $obat->delete();

        return redirect()
            ->route('obat.index')
            ->with('message', 'Data Obat berhasil di Hapus')
            ->with('type', 'success');
    }

    /**
     * Mengekspor seluruh data obat (termasuk stok & harga) ke file Excel (.xlsx).
     */
    public function exportExcel()
    {
        $filename = 'data-obat-' . now()->format('Y-m-d') . '.xlsx';
        return Excel::download(new ObatExport, $filename);
    }

    /**
     * Mengekspor seluruh data obat (termasuk stok & harga) ke file PDF (A4 portrait).
     */
    public function exportPdf()
    {
        $obats = Obat::orderBy('nama_obat')->get();
        $tanggalCetak = Carbon::now()->locale('id')->translatedFormat('d F Y H:i') . ' WIB';

        $pdf = Pdf::loadView('admin.export.obat-pdf', compact('obats', 'tanggalCetak'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('data-obat-' . now()->format('Y-m-d') . '.pdf');
    }
}