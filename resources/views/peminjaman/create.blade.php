@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <h3>➕ Tambah Data Peminjaman</h3>

  <form action="{{ route('peminjaman.store') }}" method="POST">
    @csrf
    <div class="mb-3">
      <label class="form-label">Barang</label>
      <select name="id_barang" class="form-select" required>
        <option value="">-- Pilih Barang --</option>
        @foreach($barang as $b)
          <option value="{{ $b->id_barang }}">{{ $b->nama_barang }}</option>
        @endforeach
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Nama Peminjam</label>
      <input type="text" name="nama_peminjam" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Kontak Peminjam</label>
      <input type="text" name="kontak_peminjam" class="form-control">
    </div>

    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label">Tanggal Pinjam</label>
        <input type="date" name="tanggal_pinjam" class="form-control" required>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Tanggal Kembali</label>
        <input type="date" name="tanggal_kembali" class="form-control">
      </div>
    </div>

    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Kembali</a>
  </form>
</div>
@endsection
