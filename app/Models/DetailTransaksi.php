<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    use HasFactory;
    protected $table = 'detail_transaksi';
    protected $guarded = ['id'];

    protected function transaksi() 
    {
        return $this->belongsTo(Transaksi::class, 'id', 'id_transaksi');
    }

    protected function jenis() 
    {
        return $this->belongsTo(Jenis::class, 'id_jenis', 'id');
    }
}
