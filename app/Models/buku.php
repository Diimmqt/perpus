<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'bukus';

    protected $fillable = ['judul','penulis','tahun','stok'];

    function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'buku_id');
    }

    function transaksi()
    {
        return $this->hasMany(Peminjaman::class, 'buku_id');
    }

    function transaksis()
    {
        return $this->hasMany(Peminjaman::class);
    }
}
