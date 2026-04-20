<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Bus extends Model
{
    use HasFactory;

    protected $table = 'bus';

    protected $fillable = [
        'nomor_bus',
        'pabrikan',
        'rute',
        'nomor_plat',
        'nama_pengemudi',
    ];
}