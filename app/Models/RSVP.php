<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\User;
use App\Models\Event;

class RSVP extends Model
{
    use HasFactory;

    protected $table = 'rsvps';  

    protected $fillable = [
        'user_id',
        'event_id',
        'status',
    ];

    // =========================
    // Relationships
    // =========================

    // 🔹 RSVP belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 🔹 RSVP belongs to an event
    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
