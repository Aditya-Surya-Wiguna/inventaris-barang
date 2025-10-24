<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pemeliharaan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pemeliharaan';
    protected $primaryKey = 'id_pemeliharaan';

    protected $fillable = [
        'id_barang',
        'tanggal',
        'status_perbaikan',
        'keterangan',
        'tanggal_selesai',
        'biaya_perbaikan',
    ];

    // 🔗 Relasi ke Barang
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }

    // 🔧 Accessor opsional untuk format tanggal lebih rapi di tampilan
    public function getTanggalFormattedAttribute()
    {
        return $this->tanggal ? date('d-m-Y', strtotime($this->tanggal)) : '-';
    }

    public function getTanggalSelesaiFormattedAttribute()
    {
        return $this->tanggal_selesai ? date('d-m-Y', strtotime($this->tanggal_selesai)) : '-';
    }
    
}
