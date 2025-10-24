<?php

namespace App\Http\Controllers;

use App\Models\Pemeliharaan;
use App\Models\Barang;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PemeliharaanController extends Controller
{
    // 🏠 Tampilkan semua data pemeliharaan
    public function index()
    {
        $pemeliharaan = Pemeliharaan::with('barang')->latest()->paginate(10);
        return view('pemeliharaan.index', compact('pemeliharaan'));
    }

    // ➕ Form tambah data
    public function create()
    {
        $barang = Barang::where('kondisi', '!=', 'Hilang')->get();
        return view('pemeliharaan.create', compact('barang'));
    }

    // 💾 Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'id_barang'         => 'required|exists:barang,id_barang',
            'tanggal'           => 'required|date',
            'status_perbaikan'  => 'required|in:Rusak,Perbaikan,Selesai',
            'tanggal_selesai'   => 'nullable|date|after_or_equal:tanggal',
            'biaya_perbaikan'   => 'nullable|numeric|min:0',
            'keterangan'        => 'nullable|string|max:255',
        ]);

        Pemeliharaan::create($request->all());

        return redirect()->route('pemeliharaan.index')->with('success', 'Data pemeliharaan berhasil ditambahkan!');
    }

    // ✏️ Form edit data
    public function edit($id)
    {
        $pemeliharaan = Pemeliharaan::findOrFail($id);
        $barang = Barang::all();
        return view('pemeliharaan.edit', compact('pemeliharaan', 'barang'));
    }

    // 🔄 Update data pemeliharaan
    public function update(Request $request, $id)
    {
        $request->validate([
            'id_barang'         => 'required|exists:barang,id_barang',
            'tanggal'           => 'required|date',
            'status_perbaikan'  => 'required|in:Rusak,Perbaikan,Selesai',
            'tanggal_selesai'   => 'nullable|date|after_or_equal:tanggal',
            'biaya_perbaikan'   => 'nullable|numeric|min:0',
            'keterangan'        => 'nullable|string|max:255',
        ]);

        $pemeliharaan = Pemeliharaan::findOrFail($id);
        $pemeliharaan->update($request->all());

        return redirect()->route('pemeliharaan.index')->with('success', 'Data pemeliharaan berhasil diperbarui!');
    }

    // 🗑️ Hapus data
    public function destroy($id)
    {
        $pemeliharaan = Pemeliharaan::findOrFail($id);
        $pemeliharaan->delete();

        return redirect()->route('pemeliharaan.index')->with('success', 'Data pemeliharaan berhasil dihapus!');
    }

    // 📄 Export PDF
    public function exportPDF(Request $request)
    {
        $query = Pemeliharaan::with('barang');

        // Filter berdasarkan status
        if ($request->filled('status_perbaikan')) {
            $query->where('status_perbaikan', $request->status_perbaikan);
        }

        // Filter berdasarkan tanggal
        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('tanggal', [$request->from, $request->to]);
        }

        $pemeliharaan = $query->get();

        $pdf = Pdf::loadView('pemeliharaan.laporan', compact('pemeliharaan'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Laporan_Pemeliharaan_Barang.pdf');
    }
}
