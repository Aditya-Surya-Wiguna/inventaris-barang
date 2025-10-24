<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Peminjaman Barang</title>
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    h2 { text-align: center; margin-bottom: 10px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #000; padding: 6px; text-align: left; }
    th { background-color: #ddd; }
  </style>
</head>
<body>
  <h2>LAPORAN PEMINJAMAN BARANG</h2>

  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Nama Barang</th>
        <th>Peminjam</th>
        <th>Tanggal Pinjam</th>
        <th>Tanggal Kembali</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      @foreach($peminjaman as $p)
      <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $p->barang->nama_barang ?? '-' }}</td>
        <td>{{ $p->nama_peminjam }}</td>
        <td>{{ $p->tanggal_pinjam }}</td>
        <td>{{ $p->tanggal_kembali ?? '-' }}</td>
        <td>{{ $p->status }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>

  <p style="margin-top:30px;">Tanggal Cetak: {{ now()->format('d-m-Y') }}</p>
</body>
</html>
