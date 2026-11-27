<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Models import
use App\Models\User;
use App\Models\RSVP;
use App\Models\Category;

class Event extends Model
{
    use HasFactory;//Laravel factories enable karta hai

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'user_id',
        'category_id',   //  foreign key
        'title',
        'description',
        'event_date',
        'location',
        'image',
    ];
    protected $casts = [
        'event_date' => 'date',
    ];

    // =========================
    // Relationships
    // =========================

    // 🔹 Event belongs to a user (creator)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 🔹 Event belongs to a category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // 🔹 Event has many RSVPs
    public function rsvps()
    {
        return $this->hasMany(RSVP::class);
    }
}
