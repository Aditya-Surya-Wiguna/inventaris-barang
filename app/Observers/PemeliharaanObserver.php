<?php

namespace App\Observers;

use App\Models\Pemeliharaan;
use App\Models\Barang;

class PemeliharaanObserver
{
    /**
     * Saat data pemeliharaan baru dibuat
     */
    public function created(Pemeliharaan $pemeliharaan)
    {
        $this->updateBarangStatus($pemeliharaan);
    }

    /**
     * Saat data pemeliharaan diperbarui
     */
    public function updated(Pemeliharaan $pemeliharaan)
    {
        $this->updateBarangStatus($pemeliharaan);
    }

    /**
     * Saat data pemeliharaan dihapus (soft delete)
     */
    public function deleted(Pemeliharaan $pemeliharaan)
    {
        $barang = Barang::find($pemeliharaan->id_barang);
        if ($barang) {
            // Jika data pemeliharaan terakhir tidak ada, ubah kembali jadi Baik
            $lastMaintenance = Pemeliharaan::where('id_barang', $barang->id_barang)
                ->latest('tanggal')
                ->first();

            if ($lastMaintenance) {
                $barang->kondisi = $lastMaintenance->status_perbaikan;
            } else {
                $barang->kondisi = 'Baik';
            }

            $barang->save();
        }
    }

    /**
     * Helper untuk sinkronisasi kondisi barang
     */
    private function updateBarangStatus(Pemeliharaan $pemeliharaan)
    {
        $barang = Barang::find($pemeliharaan->id_barang);
        if ($barang) {
            switch ($pemeliharaan->status_perbaikan) {
                case 'Rusak':
                    $barang->kondisi = 'Rusak';
                    break;
                case 'Perbaikan':
                    $barang->kondisi = 'Perbaikan';
                    break;
                case 'Selesai':
                    $barang->kondisi = 'Baik';
                    break;
            }
            $barang->save();
        }
    }
}
