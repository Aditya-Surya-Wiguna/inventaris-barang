<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Barang;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PeminjamanController extends Controller
{
    // 🏠 Tampilkan semua peminjaman
    public function index()
    {
        $peminjaman = Peminjaman::with('barang')->latest()->paginate(10);
        return view('peminjaman.index', compact('peminjaman'));
    }

    // ➕ Form tambah peminjaman
    public function create()
    {
        $barang = Barang::where('kondisi', 'Baik')->get();
        return view('peminjaman.create', compact('barang'));
    }

    // 💾 Simpan peminjaman baru
    public function store(Request $request)
    {
        $request->validate([
            'id_barang' => 'required|exists:barang,id_barang',
            'nama_peminjam' => 'required|string|max:100',
            'kontak_peminjam' => 'nullable|string|max:50',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
        ]);

        Peminjaman::create($request->all());

        return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil ditambahkan!');
    }

    // ✏️ Form edit peminjaman
    public function edit($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $barang = Barang::all();
        return view('peminjaman.edit', compact('peminjaman', 'barang'));
    }

    // 🔄 Update peminjaman
    public function update(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $request->validate([
            'id_barang' => 'required|exists:barang,id_barang',
            'nama_peminjam' => 'required|string|max:100',
            'kontak_peminjam' => 'nullable|string|max:50',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'status' => 'required|in:Dipinjam,Dikembalikan',
        ]);

        $peminjaman->update($request->all());

        return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil diperbarui!');
    }

    // 🗑️ Hapus peminjaman
    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->delete();
        return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil dihapus!');
    }

    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update([
            'status' => 'Dikembalikan',
            'tanggal_kembali' => now(),
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Barang berhasil dikembalikan!');
    }

    public function exportPDF(Request $request)
    {
        $query = Peminjaman::with('barang');

        // Filter berdasarkan status (opsional)
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter tanggal (opsional)
        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('tanggal_pinjam', [$request->from, $request->to]);
        }

        $peminjaman = $query->get();

        $pdf = Pdf::loadView('peminjaman.export_pdf', compact('peminjaman'))->setPaper('a4', 'portrait');
        return $pdf->download('Laporan_Peminjaman.pdf');
    }
}
