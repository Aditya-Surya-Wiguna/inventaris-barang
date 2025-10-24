<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inventaris Barang Universitas</title>

  {{-- Bootstrap & Icons --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
      overflow-x: hidden;
    }

    /* === Sidebar === */
    .sidebar {
      width: 250px;
      height: 100vh;
      position: fixed;
      left: 0;
      top: 0;
      background-color: #212529;
      color: white;
      padding-top: 1rem;
      transition: all 0.3s ease;
      z-index: 1000;
    }

    .sidebar.hide {
      transform: translateX(-250px);
    }

    .sidebar .logo {
      font-size: 20px;
      font-weight: bold;
      color: white;
      padding: 0 20px 10px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.2);
      margin-bottom: 15px;
    }

    .sidebar a {
      color: #adb5bd;
      text-decoration: none;
      display: block;
      padding: 10px 20px;
      border-radius: 5px;
      margin: 2px 10px;
      transition: all 0.2s ease;
    }

    .sidebar a:hover,
    .sidebar a.active {
      background-color: #0d6efd;
      color: #fff;
    }

    /* === Konten utama === */
    .main-content {
      margin-left: 250px;
      padding: 20px;
      transition: all 0.3s ease;
    }

    .main-content.full {
      margin-left: 0;
    }

    /* === Tombol toggle === */
    .toggle-btn {
      background: none;
      border: none;
      color: #212529;
      font-size: 24px;
      cursor: pointer;
      position: fixed;
      top: 10px;
      left: 10px;
      z-index: 1100;
    }

    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-250px);
      }
      .sidebar.show {
        transform: translateX(0);
      }
      .main-content {
        margin-left: 0;
      }
    }
  </style>
</head>

<body>
  {{-- Tombol Toggle --}}
  <button class="toggle-btn" id="toggleSidebar">
    ☰
  </button>

  {{-- Sidebar --}}
  <div class="sidebar" id="sidebar">
    <div class="logo">
      <i class="bi bi-box-seam"></i> Inventaris
    </div>
    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
      <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="{{ route('barang.index') }}" class="{{ request()->is('barang*') ? 'active' : '' }}">
      <i class="bi bi-box"></i> Data Barang
    </a>
    <a href="{{ route('peminjaman.index') }}" class="{{ request()->is('peminjaman*') ? 'active' : '' }}">
      <i class="bi bi-arrow-left-right"></i> Peminjaman
    </a>
    <a href="{{ route('pemeliharaan.index') }}" class="{{ request()->is('pemeliharaan*') ? 'active' : '' }}">
      <i class="bi bi-tools"></i> Pemeliharaan
    </a>
  </div>

  {{-- Konten utama --}}
  <div class="main-content" id="mainContent">
    @yield('content')
  </div>

  {{-- Script Bootstrap & Sidebar Toggle --}}
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const toggleBtn = document.getElementById('toggleSidebar');
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('mainContent');

    toggleBtn.addEventListener('click', () => {
      if (window.innerWidth <= 768) {
        sidebar.classList.toggle('show');
      } else {
        sidebar.classList.toggle('hide');
        mainContent.classList.toggle('full');
      }
    });
  </script>
</body>
</html>
