<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratJalan extends Model
{
    //

    use HasFactory;

    protected $fillable = [
        'jadwal_id',
        'bus_id',
        'nama_sopir',
        'created_by',
    ];

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class);
    }

    public function bus()
    {
        return $this->belongsTo(Bus::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

}
