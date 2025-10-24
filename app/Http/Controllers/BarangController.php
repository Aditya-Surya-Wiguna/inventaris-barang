<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    // 🏠 Menampilkan daftar barang
    public function index()
    {
        $barang = Barang::latest()->paginate(10);
        return view('barang.index', compact('barang'));
    }

    // ➕ Halaman form tambah barang
    public function create()
    {
        return view('barang.create');
    }

    // 💾 Simpan data barang baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang'     => 'required|string|max:100',
            'kategori'        => 'nullable|string|max:50',
            'merek'           => 'nullable|string|max:100',
            'jumlah'          => 'required|integer|min:1',
            'kondisi'         => 'required|in:Baik,Rusak,Perbaikan,Hilang',
            'lokasi'          => 'nullable|string|max:100',
            'tanggal_masuk'   => 'nullable|date',
            'foto'            => 'nullable|image|max:2048',
        ]);

        $data = $request->all();
        $data['kode_barang'] = 'BRG' . strtoupper(Str::random(5));

        // Upload foto jika ada
        if ($request->hasFile('foto')) {
            $filename = time() . '_' . $request->file('foto')->getClientOriginalName();
            $request->file('foto')->storeAs('barang', $filename, 'public');
            $data['foto'] = $filename;
        }

        // Simpan data barang
        $barang = Barang::create($data);

        // Generate barcode path dinamis
        $tahun = $barang->tanggal_masuk ? date('Y', strtotime($barang->tanggal_masuk)) : date('Y');
        $barang->update(['barcode_path' => $barang->kode_barang . '-' . $tahun]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    // ✏️ Edit barang
    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('barang.edit', compact('barang'));
    }

    // 🔄 Update data barang
    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $request->validate([
            'nama_barang'     => 'required|string|max:100',
            'kategori'        => 'nullable|string|max:50',
            'merek'           => 'nullable|string|max:100',
            'jumlah'          => 'required|integer|min:1',
            'kondisi'         => 'required|in:Baik,Rusak,Perbaikan,Hilang',
            'lokasi'          => 'nullable|string|max:100',
            'tanggal_masuk'   => 'nullable|date',
            'foto'            => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        // Jika upload foto baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($barang->foto && Storage::disk('public')->exists('barang/' . $barang->foto)) {
                Storage::disk('public')->delete('barang/' . $barang->foto);
            }

            // Simpan foto baru
            $filename = time() . '_' . $request->file('foto')->getClientOriginalName();
            $request->file('foto')->storeAs('barang', $filename, 'public');
            $data['foto'] = $filename;
        }

        // Update data barang
        $barang->update($data);

        // Update kode QR berbasis kode_barang + tahun masuk
        $tahun = $barang->tanggal_masuk ? date('Y', strtotime($barang->tanggal_masuk)) : date('Y');
        $barang->update(['barcode_path' => $barang->kode_barang . '-' . $tahun]);

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil diperbarui!');
    }

    // 🗑️ Hapus barang
    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);

        // Hapus foto jika ada di storage
        if ($barang->foto && Storage::disk('public')->exists('barang/' . $barang->foto)) {
            Storage::disk('public')->delete('barang/' . $barang->foto);
        }

        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus!');
    }
}
