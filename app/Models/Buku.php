<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
     use HasFactory;

     protected $table = 'buku';

    protected $fillable = [
        'nomor',
        'nama_buku',
        'kategori',
        'gambar_buku',
        'jumlah_buku',
        'deskripsi_buku',
    ];

     public function peminjamBuku()
    {
        return $this->hasMany(PeminjamBuku::class, 'nama_buku', 'nama_buku');
    }

}
