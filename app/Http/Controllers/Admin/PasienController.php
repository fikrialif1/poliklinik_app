<?php

namespace App\Http\Controllers\Admin;

use App\Exports\PasienExport;
use App\Http\Controllers\Controller;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;

class PasienController extends Controller
{
    public function index()
    {
        $pasiens = User::where('role', 'pasien')->with('poli')->get();
        return view('admin.pasien.index', compact('pasiens'));
    }

    public function create()
    {
        return view('admin.pasien.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_ktp' => 'required|string|max:16|unique:users,no_ktp',
            'no_hp' => 'required|string|max:15',
            'email' => 'required|string|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'no_ktp' => $request->no_ktp,
            'no_hp' => $request->no_hp,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'pasien',
        ]);

        return redirect()->route('pasien.index')->with('message', 'Data Pasien berhasil di Tambah>')->with('type', 'success');
    }

    public function edit(User $pasien)
    {
        return view('admin.pasien.edit', compact('pasien'));
    }

    public function update(Request $request, User $pasien)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_ktp' => 'required|string|max:16|unique:users,no_ktp,' . $pasien->id,
            'no_hp' => 'required|string|max:15',
            'email' => 'required|string|email|unique:users,email,' . $pasien->id,
            'password' => 'required|string|min:6',
        ]);

        $updateData = [
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'no_ktp' => $request->no_ktp,
            'no_hp' => $request->no_hp,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $pasien->password = Hash::make($request->password);
        }

        $pasien->update($updateData);

        return redirect()
            ->route('pasien.index')
            ->with('message', 'Data Pasien berhasil di Ubah>')
            ->with('type', 'success');
    }

    public function destroy(User $pasien)
    {
        $pasien->delete();
        return redirect()
            ->route('pasien.index')
            ->with('message', 'Data Pasien berhasil dihapus')
            ->with('type', 'success');
    }

    /**
     * Mengekspor seluruh data pasien ke file Excel (.xlsx).
     */
    public function exportExcel()
    {
        $filename = 'data-pasien-' . now()->format('Y-m-d') . '.xlsx';
        return Excel::download(new PasienExport, $filename);
    }

    /**
     * Mengekspor seluruh data pasien ke file PDF (A4 landscape).
     */
    public function exportPdf()
    {
        $pasiens = User::where('role', 'pasien')->orderBy('nama')->get();
        $tanggalCetak = Carbon::now()->locale('id')->translatedFormat('d F Y H:i') . ' WIB';

        $pdf = Pdf::loadView('admin.export.pasien-pdf', compact('pasiens', 'tanggalCetak'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('data-pasien-' . now()->format('Y-m-d') . '.pdf');
    }
}
