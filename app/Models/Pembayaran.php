<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    //

    use HasFactory;

    protected $fillable = ['ticket_id', 'jumblah', 'bukti_pembayaran', 'status'];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function getProofUrlAttribute()
    {
        return $this->proof_path
            ? asset('storage/' . $this->proof_path)
            : null;
    }
}
