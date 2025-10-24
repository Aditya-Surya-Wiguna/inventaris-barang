<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Pemeliharaan Barang</title>
  <style>
    body {
      font-family: DejaVu Sans, sans-serif;
      font-size: 12px;
      margin: 20px;
    }
    h2, h4 {
      text-align: center;
      margin: 0;
    }
    h4 { margin-top: 4px; font-weight: normal; }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }
    th, td {
      border: 1px solid #000;
      padding: 6px;
      text-align: center;
      vertical-align: middle;
    }
    th {
      background-color: #eaeaea;
      font-weight: bold;
    }
    td.text-left { text-align: left; }
    p {
      margin: 4px 0;
    }
    .footer {
      margin-top: 40px;
      width: 100%;
      display: flex;
      justify-content: flex-end;
    }
    .footer div {
      text-align: center;
      margin-right: 40px;
    }
  </style>
</head>
<body>

  <h2>LAPORAN PEMELIHARAAN BARANG</h2>
  <h4>Unit HSSE - Environment</h4>
  <hr style="margin: 10px 0; border: 1px solid #000;">

  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Nama Barang</th>
        <th>Tanggal Pemeliharaan</th>
        <th>Status</th>
        <th>Tanggal Selesai</th>
        <th>Biaya (Rp)</th>
        <th>Keterangan</th>
      </tr>
    </thead>
    <tbody>
      @forelse($pemeliharaan as $p)
      <tr>
        <td>{{ $loop->iteration }}</td>
        <td class="text-left">{{ $p->barang->nama_barang ?? '-' }}</td>
        <td>{{ $p->tanggal ? date('d/m/Y', strtotime($p->tanggal)) : '-' }}</td>
        <td>
          @if($p->status_perbaikan == 'Rusak')
            Rusak
          @elseif($p->status_perbaikan == 'Perbaikan')
            Proses Perbaikan
          @elseif($p->status_perbaikan == 'Selesai')
            Selesai Diperbaiki
          @else
            -
          @endif
        </td>
        <td>{{ $p->tanggal_selesai ? date('d/m/Y', strtotime($p->tanggal_selesai)) : '-' }}</td>
        <td>
          {{ $p->biaya_perbaikan 
              ? 'Rp ' . number_format($p->biaya_perbaikan, 0, ',', '.') 
              : '-' }}
        </td>
        <td class="text-left">{{ $p->keterangan ?? '-' }}</td>
      </tr>
      @empty
      <tr>
        <td colspan="7" style="text-align:center;">Tidak ada data pemeliharaan</td>
      </tr>
      @endforelse
    </tbody>
  </table>

  <p style="margin-top: 20px;">Tanggal Cetak: {{ now()->format('d/m/Y') }}</p>

  <div class="footer">
    <div>
      <p>Palembang, {{ now()->translatedFormat('d F Y') }}</p>
      <p><strong>Petugas Pemeliharaan</strong></p>
      <br><br><br>
      <p>(_________________________)</p>
    </div>
  </div>

</body>
</html>
