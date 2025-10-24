@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <h3 class="mb-4">🧰 Data Pemeliharaan Barang</h3>

  {{-- ✅ Notifikasi sukses --}}
  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  {{-- 🔧 Tombol tambah & filter cetak --}}
  <div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('pemeliharaan.create') }}" class="btn btn-primary btn-sm">
      + Tambah Data
    </a>

    <form action="{{ route('pemeliharaan.export.pdf') }}" method="GET" class="d-flex flex-wrap gap-2 align-items-center">
      <select name="status_perbaikan" class="form-select form-select-sm" style="width:150px;">
        <option value="">Semua Status</option>
        <option value="Rusak">Rusak</option>
        <option value="Perbaikan">Perbaikan</option>
        <option value="Selesai">Selesai</option>
      </select>
      <input type="date" name="from" class="form-control form-control-sm">
      <input type="date" name="to" class="form-control form-control-sm">
      <button type="submit" class="btn btn-danger btn-sm">📄 Cetak PDF</button>
    </form>
  </div>

  {{-- 🧾 Tabel Data Pemeliharaan --}}
  <div class="table-responsive shadow-sm">
    <table class="table table-bordered table-hover align-middle text-center">
      <thead class="table-dark">
        <tr>
          <th>No</th>
          <th>Nama Barang</th>
          <th>Tanggal</th>
          <th>Status</th>
          <th>Tanggal Selesai</th>
          <th>Biaya</th>
          <th>Keterangan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($pemeliharaan as $p)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td class="fw-semibold">{{ $p->barang->nama_barang ?? '-' }}</td>
          <td>{{ $p->tanggal ? date('d/m/Y', strtotime($p->tanggal)) : '-' }}</td>

          <td>
            <span class="badge 
              @if($p->status_perbaikan == 'Rusak') bg-danger 
              @elseif($p->status_perbaikan == 'Perbaikan') bg-warning text-dark 
              @elseif($p->status_perbaikan == 'Selesai') bg-success 
              @else bg-secondary @endif">
              {{ $p->status_perbaikan }}
            </span>
          </td>

          <td>{{ $p->tanggal_selesai ? date('d/m/Y', strtotime($p->tanggal_selesai)) : '-' }}</td>
          <td>
            {{ $p->biaya_perbaikan 
              ? 'Rp ' . number_format($p->biaya_perbaikan, 0, ',', '.') 
              : '-' }}
          </td>
          <td>{{ $p->keterangan ?? '-' }}</td>

          <td>
            <a href="{{ route('pemeliharaan.edit', $p->id_pemeliharaan) }}" class="btn btn-warning btn-sm mb-1">
              ✏️ Edit
            </a>
            <form action="{{ route('pemeliharaan.destroy', $p->id_pemeliharaan) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm">🗑️ Hapus</button>
            </form>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="8" class="text-center text-muted">Belum ada data pemeliharaan</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- 🔁 Pagination --}}
  <div class="mt-3">
    {{ $pemeliharaan->links() }}
  </div>
</div>
@endsection
