@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <h3 class="mb-4">
    <i class="bi bi-box-seam"></i> ➕ Tambah Barang Baru
  </h3>

  {{-- 🔔 Pesan error jika validasi gagal --}}
  @if ($errors->any())
    <div class="alert alert-danger">
      <strong>Terjadi kesalahan:</strong>
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  {{-- 📝 Form Tambah Barang --}}
  <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data" class="card shadow-sm p-4 border-0">
    @csrf

    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Nama Barang <span class="text-danger">*</span></label>
        <input type="text" name="nama_barang" class="form-control" required placeholder="Contoh: Laptop ASUS">
      </div>

      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Kategori</label>
        <input type="text" name="kategori" class="form-control" placeholder="Contoh: Elektronik, Furniture, Lab">
      </div>
    </div>

    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Merek</label>
        <input type="text" name="merek" class="form-control" placeholder="Contoh: ASUS, LG, Panasonic">
      </div>

      <div class="col-md-3 mb-3">
        <label class="form-label fw-semibold">Jumlah <span class="text-danger">*</span></label>
        <input type="number" name="jumlah" class="form-control" min="1" value="1" required>
      </div>

      <div class="col-md-3 mb-3">
        <label class="form-label fw-semibold">Kondisi <span class="text-danger">*</span></label>
        <select name="kondisi" class="form-select" required>
          <option value="Baik">Baik</option>
          <option value="Rusak">Rusak</option>
          <option value="Hilang">Hilang</option>
        </select>
      </div>
    </div>

    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Tanggal Masuk</label>
        <input type="date" name="tanggal_masuk" class="form-control" value="{{ date('Y-m-d') }}">
        <small class="text-muted">
          Tanggal ini akan digunakan untuk pembuatan QR Code otomatis.
        </small>
      </div>

      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Lokasi Barang</label>
        <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Lab Komputer / Ruang Dosen">
      </div>
    </div>

    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Foto Barang</label>
        <input type="file" name="foto" id="fotoInput" class="form-control" accept="image/*" onchange="previewImage(event)">
        <small class="text-muted">Format: JPG, PNG — Maksimal 2MB</small>

        {{-- 🔍 Preview Foto --}}
        <div class="mt-3 text-center">
          <img id="preview" src="#" alt="Preview Foto" class="img-thumbnail d-none" width="200">
        </div>
      </div>

      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Keterangan</label>
        <textarea name="keterangan" class="form-control" rows="5" placeholder="Contoh: Digunakan untuk praktikum mahasiswa..."></textarea>
      </div>
    </div>

    {{-- ✅ Tombol aksi --}}
    <div class="d-flex justify-content-end mt-4">
      <a href="{{ route('barang.index') }}" class="btn btn-secondary me-2">
        <i class="bi bi-arrow-left"></i> Kembali
      </a>
      <button type="submit" class="btn btn-success">
        <i class="bi bi-save"></i> Simpan Barang
      </button>
    </div>
  </form>
</div>

{{-- 🖼️ Script Preview Foto --}}
<script>
  function previewImage(event) {
    const preview = document.getElementById('preview');
    const file = event.target.files[0];
    if (file) {
      preview.src = URL.createObjectURL(file);
      preview.classList.remove('d-none');
    } else {
      preview.src = '#';
      preview.classList.add('d-none');
    }
  }
</script>
@endsection
