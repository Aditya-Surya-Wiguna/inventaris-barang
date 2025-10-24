@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <h3 class="mb-4">✏️ Edit Data Pemeliharaan Barang</h3>

  {{-- ⚠️ Pesan error validasi --}}
  @if ($errors->any())
    <div class="alert alert-danger">
      <strong>Terjadi kesalahan!</strong>
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  {{-- 🧾 Form Edit --}}
  <form action="{{ route('pemeliharaan.update', $pemeliharaan->id_pemeliharaan) }}" method="POST" class="card p-4 shadow-sm border-0">
    @csrf
    @method('PUT')

    {{-- 🔹 Nama Barang --}}
    <div class="mb-3">
      <label class="form-label fw-semibold">Nama Barang</label>
      <select name="id_barang" class="form-select" required>
        @foreach($barang as $b)
          <option value="{{ $b->id_barang }}" {{ $pemeliharaan->id_barang == $b->id_barang ? 'selected' : '' }}>
            {{ $b->nama_barang }} ({{ $b->kode_barang }})
          </option>
        @endforeach
      </select>
    </div>

    {{-- 🔹 Tanggal dan Status --}}
    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Tanggal Pemeliharaan</label>
        <input type="date" name="tanggal" class="form-control" value="{{ $pemeliharaan->tanggal ?? date('Y-m-d') }}">
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Status Perbaikan</label>
        <select name="status_perbaikan" class="form-select" required>
          <option value="Rusak" {{ $pemeliharaan->status_perbaikan == 'Rusak' ? 'selected' : '' }}>Rusak</option>
          <option value="Perbaikan" {{ $pemeliharaan->status_perbaikan == 'Perbaikan' ? 'selected' : '' }}>Perbaikan</option>
          <option value="Selesai" {{ $pemeliharaan->status_perbaikan == 'Selesai' ? 'selected' : '' }}>Selesai</option>
        </select>
      </div>
    </div>

    {{-- 🔹 Tanggal Selesai --}}
    <div class="mb-3">
      <label class="form-label fw-semibold">Tanggal Selesai</label>
      <input type="date" name="tanggal_selesai" class="form-control" value="{{ $pemeliharaan->tanggal_selesai }}">
    </div>

    {{-- 🔹 Biaya Perbaikan --}}
    <div class="mb-3">
      <label class="form-label fw-semibold">Biaya Perbaikan (Rp)</label>
      <input type="number" name="biaya_perbaikan" class="form-control" min="0" value="{{ $pemeliharaan->biaya_perbaikan }}">
    </div>

    {{-- 🔹 Keterangan --}}
    <div class="mb-3">
      <label class="form-label fw-semibold">Keterangan</label>
      <textarea name="keterangan" class="form-control" rows="4">{{ $pemeliharaan->keterangan }}</textarea>
    </div>

    {{-- 🔘 Tombol --}}
    <div class="d-flex justify-content-end mt-3">
      <a href="{{ route('pemeliharaan.index') }}" class="btn btn-secondary me-2">
        <i class="bi bi-arrow-left"></i> Kembali
      </a>
      <button type="submit" class="btn btn-primary">
        <i class="bi bi-save"></i> Perbarui Data
      </button>
    </div>
  </form>
</div>
@endsection
