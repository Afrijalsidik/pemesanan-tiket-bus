<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    //

    use HasFactory;

    protected $fillable = [
        'route_id',
        'bus_id',
        'waktu',
        'jam_berangkat',
        'harga',
        'jumblah_kursi',
        'status',
    ];

    public function route()
    {
        return $this->belongsTo(Route::class);
    }

    public function bus()
    {
        return $this->belongsTo(Bus::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function surat_jalans()
    {
        return $this->hasOne(SuratJalan::class);
    }


    // Helper
    public function getDisplayNameAttribute()
    {
        return "{$this->route->origin} - {$this->route->destination} ({$this->date})";
    }

    public function getAvailableSeatsAttribute()
    {
        $booked = Kursi::whereHas('ticket', function ($q) {
            $q->where('jadwal_id', $this->id)
                ->whereIn('status', ['pending', 'confirmed']);
        })->count();

        return $this->seats_total - $booked;
    }


}
