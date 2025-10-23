<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class peminjamanbuku extends Model
{

     use HasFactory;

    protected $table = 'peminjamanbukus';

     protected $fillable = [
        'nomor',
        'nama_peminjam',
        'nama_buku',
        'jumlah_buku',
        'gambar_buku',
        'status_buku',
        'tanggal_pinjam',
        'tanggal_kembali',
    ];

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'nama_buku', 'nama_buku');
    }

    protected static function boot()
{
    parent::boot();

    static::creating(function ($model) {
        $model->nomor = 'PB' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
    });
}

}
