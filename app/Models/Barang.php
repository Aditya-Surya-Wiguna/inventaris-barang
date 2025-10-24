<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Barang extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'barang';
    protected $primaryKey = 'id_barang';

    // Jika kamu ingin Laravel tidak menambah 'id' di setiap route model binding
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'kode_barang',       // otomatis dari controller
        'barcode_path',      // menyimpan isi teks QR (kode_barang-tahun)
        'nama_barang',
        'kategori',
        'merek',
        'jumlah',
        'kondisi',
        'lokasi',
        'tanggal_masuk',
        'foto',
        'keterangan',
    ];

    // 🔹 (Opsional) accessor untuk ambil tahun dari tanggal_masuk
    public function getTahunMasukAttribute()
    {
        return $this->tanggal_masuk
            ? date('Y', strtotime($this->tanggal_masuk))
            : null;
    }

    // 🔹 (Opsional) accessor untuk isi QR Code (tanpa perlu hitung ulang di Blade)
    public function getIsiQrAttribute()
    {
        return $this->kode_barang . '-' . ($this->tahun_masuk ?? date('Y'));
    }

    public function pemeliharaan()
    {
        return $this->hasMany(Pemeliharaan::class, 'id_barang', 'id_barang');
    }

}
