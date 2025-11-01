<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chekcin extends Model
{
    //

    use HasFactory;

    protected $fillable = ['ticket_id', 'checked_by', 'checked_at', 'status'];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function checker()
    {
        return $this->belongsTo(User::class, 'checked_by');
    }
}
