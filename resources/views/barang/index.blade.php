@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <h3 class="mb-4">
    📦 Data Barang
  </h3>

  {{-- ✅ Notifikasi sukses --}}
  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  {{-- Tombol tambah --}}
  <div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('barang.create') }}" class="btn btn-primary btn-sm">
      + Tambah Barang
    </a>
    <small class="text-muted">Total Data: {{ $barang->total() }}</small>
  </div>

  {{-- ✅ Tabel data --}}
  <div class="table-responsive">
    <table class="table table-bordered table-striped align-middle text-center">
      <thead class="table-dark">
        <tr>
          <th>No</th>
          <th>Kode</th>
          <th>Nama Barang</th>
          <th>Kategori</th>
          <th>Jumlah</th>
          <th>Kondisi</th>
          <th>Lokasi</th>
          <th>Foto</th>
          <th>QR Code</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($barang as $b)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td class="fw-semibold">{{ $b->kode_barang }}</td>
          <td>{{ $b->nama_barang }}</td>
          <td>{{ $b->kategori ?? '-' }}</td>
          <td>{{ $b->jumlah }}</td>
          <td>
            @if($b->kondisi == 'Baik')
              <span class="badge bg-success">Baik</span>
            @elseif($b->kondisi == 'Rusak')
              <span class="badge bg-warning text-dark">Rusak</span>
            @else
              <span class="badge bg-danger">Diperbaiki</span>
            @endif
          </td>
          <td>{{ $b->lokasi ?? '-' }}</td>

          {{-- 🖼️ Foto --}}
          <td>
            @if($b->foto)
              <img src="{{ asset('storage/barang/' . $b->foto) }}" alt="Foto" width="60" class="rounded">
            @else
              <span class="text-muted">Tidak ada</span>
            @endif
          </td>

          {{-- 🧾 QR Code (Dynamic tanpa file) --}}
          <td>
            @php
              $tahun = $b->tanggal_masuk ? date('Y', strtotime($b->tanggal_masuk)) : date('Y');
              $isiQR = $b->kode_barang . '-' . $tahun;
            @endphp

            <div class="p-2 border rounded bg-light d-inline-block">
              {!! QrCode::size(100)->generate($isiQR) !!}
              <small class="text-muted d-block mt-1">{{ $isiQR }}</small>
            </div>
          </td>

          {{-- ⚙️ Aksi --}}
          <td>
            <a href="{{ route('barang.edit', $b->id_barang) }}" class="btn btn-warning btn-sm mb-1">
              ✏️ Edit
            </a>
            <form action="{{ route('barang.destroy', $b->id_barang) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm">🗑️ Hapus</button>
            </form>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="10" class="text-center text-muted">Belum ada data barang</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- Pagination --}}
  <div class="mt-3">
    {{ $barang->links() }}
  </div>
</div>
@endsection
