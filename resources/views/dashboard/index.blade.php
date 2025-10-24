@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <h3 class="mb-4">📊 Dashboard Inventaris Barang</h3>

  <div class="row g-3">
    <div class="col-md-4 col-lg-3">
      <div class="card text-bg-primary shadow-sm">
        <div class="card-body text-center">
          <h4>{{ $totalBarang }}</h4>
          <p class="mb-0">Total Barang</p>
        </div>
      </div>
    </div>

    <div class="col-md-4 col-lg-3">
      <div class="card text-bg-success shadow-sm">
        <div class="card-body text-center">
          <h4>{{ $barangTersedia }}</h4>
          <p class="mb-0">Barang Tersedia</p>
        </div>
      </div>
    </div>

    <div class="col-md-4 col-lg-3">
      <div class="card text-bg-warning shadow-sm">
        <div class="card-body text-center">
          <h4>{{ $barangDipinjam }}</h4>
          <p class="mb-0">Barang Dipinjam</p>
        </div>
      </div>
    </div>

    <div class="col-md-4 col-lg-3">
      <div class="card text-bg-danger shadow-sm">
        <div class="card-body text-center">
          <h4>{{ $barangRusak + $barangHilang }}</h4>
          <p class="mb-0">Rusak / Hilang</p>
        </div>
      </div>
    </div>
  </div>

  <hr class="my-4">

  <div class="card shadow-sm">
    <div class="card-body">
      <h5>📦 Barang Terbaru</h5>
      <table class="table table-striped mt-3">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Kondisi</th>
            <th>Lokasi</th>
          </tr>
        </thead>
        <tbody>
          @forelse(\App\Models\Barang::latest()->take(5)->get() as $b)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $b->nama_barang }}</td>
            <td>{{ $b->kategori }}</td>
            <td>{{ $b->kondisi }}</td>
            <td>{{ $b->lokasi }}</td>
          </tr>
          @empty
          <tr><td colspan="5" class="text-center">Belum ada data barang</td></tr>
          @endforelse
        </tbody>
      </table>
      <a href="{{ route('barang.index') }}" class="btn btn-outline-primary btn-sm">Lihat Semua Barang</a>
    </div>
  </div>
</div>
@endsection
