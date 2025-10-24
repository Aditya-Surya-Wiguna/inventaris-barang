@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <h3>📋 Data Peminjaman Barang</h3>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary btn-sm">+ Tambah Peminjaman</a>

    <form action="{{ route('peminjaman.export.pdf') }}" method="GET" class="d-flex gap-2">
      <select name="status" class="form-select form-select-sm" style="width:150px;">
        <option value="">Semua Status</option>
        <option value="Dipinjam">Dipinjam</option>
        <option value="Dikembalikan">Dikembalikan</option>
      </select>
      <input type="date" name="from" class="form-control form-control-sm">
      <input type="date" name="to" class="form-control form-control-sm">
      <button class="btn btn-danger btn-sm">📄 Cetak PDF</button>
    </form>
  </div>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>No</th>
        <th>Nama Barang</th>
        <th>Peminjam</th>
        <th>Tgl Pinjam</th>
        <th>Tgl Kembali</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($peminjaman as $p)
      <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $p->barang->nama_barang ?? '-' }}</td>
        <td>{{ $p->nama_peminjam }}</td>
        <td>{{ $p->tanggal_pinjam }}</td>
        <td>{{ $p->tanggal_kembali ?? '-' }}</td>
        <td>
          <span class="badge {{ $p->status == 'Dipinjam' ? 'bg-warning text-dark' : 'bg-success' }}">
            {{ $p->status }}
          </span>
        </td>
        <td>
          @if($p->status == 'Dipinjam')
            <a href="{{ route('peminjaman.kembalikan', $p->id_peminjaman) }}" class="btn btn-success btn-sm" onclick="return confirm('Konfirmasi pengembalian barang ini?')">
              Kembalikan
            </a>
          @endif
          <a href="{{ route('peminjaman.edit', $p->id_peminjaman) }}" class="btn btn-warning btn-sm">Edit</a>
          <form action="{{ route('peminjaman.destroy', $p->id_peminjaman) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm">Hapus</button>
          </form>
        </td>
      </tr>
      @empty
      <tr><td colspan="7" class="text-center">Belum ada data peminjaman</td></tr>
      @endforelse
    </tbody>
  </table>

  {{ $peminjaman->links() }}
</div>
@endsection
