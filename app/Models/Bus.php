<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bus extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'no_plat',
        'nama_sopir',
        'jumblah_kursi'
    ];

    public function jadwals()
    {
        return $this->hasMany(Jadwal::class);
    }
}
