<div class="d-flex flex-column flex-shrink-0 p-3 bg-dark text-white" style="width: 250px; height: 100vh; position: fixed;">
  <a href="{{ route('dashboard') }}" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
    <span class="fs-5 fw-bold">📦 Inventaris</span>
  </a>
  <hr>
  <ul class="nav nav-pills flex-column mb-auto">
    <li class="nav-item">
      <a href="{{ route('dashboard') }}" class="nav-link text-white {{ request()->routeIs('dashboard') ? 'active bg-primary' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
      </a>
    </li>

    <li>
      <a href="{{ route('barang.index') }}" class="nav-link text-white {{ request()->is('barang*') ? 'active bg-primary' : '' }}">
        <i class="bi bi-box-seam"></i> Data Barang
      </a>
    </li>

    <li>
      <a href="{{ route('peminjaman.index') }}" class="nav-link text-white {{ request()->is('peminjaman*') ? 'active bg-primary' : '' }}">
        <i class="bi bi-arrow-left-right"></i> Peminjaman
      </a>
    </li>

    <li>
      <a href="{{ route('pemeliharaan.index') }}" class="nav-link text-white {{ request()->is('pemeliharaan*') ? 'active bg-primary' : '' }}">
        <i class="bi bi-tools"></i> Pemeliharaan
      </a>
    </li>
  </ul>
  <hr>
  <div>
    <small class="text-secondary">© {{ date('Y') }} Universitas</small>
  </div>
</div>
