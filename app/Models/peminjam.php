<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjam extends Model
{
    use HasFactory;

    protected $table = 'peminjams';

    protected $fillable = ['nama','kelas','alamat','no_hp'];

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'peminjam_id');
    }

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }
}
