@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <h3>✏️ Edit Peminjaman</h3>

  <form action="{{ route('peminjaman.update', $peminjaman->id_peminjaman) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
      <label class="form-label">Barang</label>
      <select name="id_barang" class="form-select">
        @foreach($barang as $b)
          <option value="{{ $b->id_barang }}" {{ $peminjaman->id_barang == $b->id_barang ? 'selected' : '' }}>
            {{ $b->nama_barang }}
          </option>
        @endforeach
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Nama Peminjam</label>
      <input type="text" name="nama_peminjam" class="form-control" value="{{ $peminjaman->nama_peminjam }}">
    </div>

    <div class="mb-3">
      <label class="form-label">Kontak Peminjam</label>
      <input type="text" name="kontak_peminjam" class="form-control" value="{{ $peminjaman->kontak_peminjam }}">
    </div>

    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label">Tanggal Pinjam</label>
        <input type="date" name="tanggal_pinjam" class="form-control" value="{{ $peminjaman->tanggal_pinjam }}">
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Tanggal Kembali</label>
        <input type="date" name="tanggal_kembali" class="form-control" value="{{ $peminjaman->tanggal_kembali }}">
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">Status</label>
      <select name="status" class="form-select">
        <option value="Dipinjam" {{ $peminjaman->status == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
        <option value="Dikembalikan" {{ $peminjaman->status == 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Catatan</label>
      <textarea name="catatan" class="form-control">{{ $peminjaman->catatan }}</textarea>
    </div>

    <button type="submit" class="btn btn-primary">Perbarui</button>
    <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Kembali</a>
  </form>
</div>
@endsection
