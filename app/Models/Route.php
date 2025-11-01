<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    //

    use HasFactory;

    protected $fillable = [
        'asal',
        'tujuan',
        'durasi',
    ];


    public function jadwals()
    {
        return $this->hasMany(Jadwal::class);

    }

    public function getNameAttribut()
    {
        return "{$this->asal} -> {$this->tujuan}";
    }
}
