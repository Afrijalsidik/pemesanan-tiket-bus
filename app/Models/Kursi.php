<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kursi extends Model
{
    //

    use HasFactory;

    protected $fillable = ['ticket_id', 'nomor_kursi'];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    // Shortcut
    public function jadwal()
    {
        return $this->ticket->jadwal();
    }
}
