@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <h3 class="mb-4">
    <i class="bi bi-pencil-square"></i> ✏️ Edit Data Barang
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

  {{-- 📝 Form Edit Barang --}}
  <form action="{{ route('barang.update', $barang->id_barang) }}" method="POST" enctype="multipart/form-data" class="card shadow-sm p-4 border-0">
    @csrf
    @method('PUT')

    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Nama Barang <span class="text-danger">*</span></label>
        <input type="text" name="nama_barang" class="form-control" value="{{ old('nama_barang', $barang->nama_barang) }}" required>
      </div>

      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Kategori</label>
        <input type="text" name="kategori" class="form-control" value="{{ old('kategori', $barang->kategori) }}">
      </div>
    </div>

    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Merek</label>
        <input type="text" name="merek" class="form-control" value="{{ old('merek', $barang->merek) }}">
      </div>

      <div class="col-md-3 mb-3">
        <label class="form-label fw-semibold">Jumlah <span class="text-danger">*</span></label>
        <input type="number" name="jumlah" class="form-control" min="1" value="{{ old('jumlah', $barang->jumlah) }}" required>
      </div>

      <div class="col-md-3 mb-3">
        <label class="form-label fw-semibold">Kondisi <span class="text-danger">*</span></label>
        <select name="kondisi" class="form-select" required>
          <option value="Baik" {{ $barang->kondisi == 'Baik' ? 'selected' : '' }}>Baik</option>
          <option value="Rusak" {{ $barang->kondisi == 'Rusak' ? 'selected' : '' }}>Rusak</option>
          <option value="Hilang" {{ $barang->kondisi == 'Hilang' ? 'selected' : '' }}>Hilang</option>
        </select>
      </div>
    </div>

    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Tanggal Masuk</label>
        <input type="date" name="tanggal_masuk" class="form-control" value="{{ old('tanggal_masuk', $barang->tanggal_masuk) }}">
        <small class="text-muted">Tanggal ini akan digunakan dalam QR Code barang.</small>
      </div>

      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Lokasi Barang</label>
        <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $barang->lokasi) }}">
      </div>
    </div>

    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Foto Barang</label><br>
        @if($barang->foto)
          <img src="{{ asset('storage/barang/'.$barang->foto) }}" alt="Foto Barang" width="120" class="img-thumbnail mb-2"><br>
        @endif
        <input type="file" name="foto" id="fotoInput" class="form-control" accept="image/*" onchange="previewImage(event)">
        <small class="text-muted">Kosongkan jika tidak ingin mengganti foto.</small>

        {{-- 🔍 Preview Foto Baru --}}
        <div class="mt-3 text-center">
          <img id="preview" src="#" alt="Preview Foto" class="img-thumbnail d-none" width="200">
        </div>
      </div>

      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Keterangan</label>
        <textarea name="keterangan" class="form-control" rows="5">{{ old('keterangan', $barang->keterangan) }}</textarea>
      </div>
    </div>

    {{-- 🧾 Tampilkan QR Code Dinamis --}}
    <div class="mt-4">
      <label class="form-label fw-semibold">QR Code Barang</label><br>
      @php
        $tahun = $barang->tanggal_masuk ? date('Y', strtotime($barang->tanggal_masuk)) : date('Y');
        $isiQR = $barang->kode_barang . '-' . $tahun;
      @endphp

      <div class="p-2 border rounded bg-light d-inline-block">
        {!! QrCode::size(120)->generate($isiQR) !!}
        <small class="text-muted d-block mt-1">{{ $isiQR }}</small>
      </div>
    </div>

    <div class="d-flex justify-content-end mt-4">
      <a href="{{ route('barang.index') }}" class="btn btn-secondary me-2">
        <i class="bi bi-arrow-left"></i> Kembali
      </a>
      <button type="submit" class="btn btn-success">
        <i class="bi bi-save"></i> Simpan Perubahan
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
