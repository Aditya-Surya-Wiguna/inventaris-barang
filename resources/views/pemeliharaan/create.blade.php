@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <h3 class="mb-4">➕ Tambah Data Pemeliharaan Barang</h3>

  {{-- ⚠️ Tampilkan error validasi --}}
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

  {{-- 📝 Form tambah data --}}
  <form action="{{ route('pemeliharaan.store') }}" method="POST" class="card p-4 shadow-sm border-0">
    @csrf

    {{-- 🔹 Pilih Barang --}}
    <div class="mb-3">
      <label class="form-label fw-semibold">Nama Barang <span class="text-danger">*</span></label>
      <select name="id_barang" class="form-select" required>
        <option value="">-- Pilih Barang --</option>
        @foreach($barang as $b)
          <option value="{{ $b->id_barang }}">{{ $b->nama_barang }} ({{ $b->kode_barang }})</option>
        @endforeach
      </select>
    </div>

    {{-- 🔹 Tanggal dan Status --}}
    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Tanggal Pemeliharaan</label>
        <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}">
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Status Perbaikan</label>
        <select name="status_perbaikan" class="form-select" required>
          <option value="Rusak">Rusak</option>
          <option value="Perbaikan">Perbaikan</option>
          <option value="Selesai">Selesai</option>
        </select>
      </div>
    </div>

    {{-- 🔹 Tanggal Selesai --}}
    <div class="mb-3">
      <label class="form-label fw-semibold">Tanggal Selesai</label>
      <input type="date" name="tanggal_selesai" class="form-control">
      <small class="text-muted">Isi jika perbaikan sudah selesai.</small>
    </div>

    {{-- 🔹 Biaya Perbaikan --}}
    <div class="mb-3">
      <label class="form-label fw-semibold">Biaya Perbaikan (Rp)</label>
      <input type="number" name="biaya_perbaikan" class="form-control" min="0" placeholder="Contoh: 150000">
    </div>

    {{-- 🔹 Keterangan --}}
    <div class="mb-3">
      <label class="form-label fw-semibold">Keterangan</label>
      <textarea name="keterangan" class="form-control" rows="4" placeholder="Contoh: Kerusakan pada layar, sedang diperbaiki di vendor..."></textarea>
    </div>

    {{-- 🔘 Tombol --}}
    <div class="d-flex justify-content-end mt-3">
      <a href="{{ route('pemeliharaan.index') }}" class="btn btn-secondary me-2">
        <i class="bi bi-arrow-left"></i> Kembali
      </a>
      <button type="submit" class="btn btn-success">
        <i class="bi bi-save"></i> Simpan Data
      </button>
    </div>
  </form>
</div>
@endsection
