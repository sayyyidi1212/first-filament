<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    
    protected $fillable = [
        'pelaggan_id',
        'tanggal',
        'total',
    ];
}
