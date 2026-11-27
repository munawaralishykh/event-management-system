<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Rsvp;   // model
use Illuminate\Support\Facades\Auth;

class RsvpController extends Controller
{
    public function store(Event $event)
    {
        // Create or update RSVP for the current user
        Rsvp::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'event_id'=> $event->id
            ],
            [
                'status' => 'going'   // default status
            ]
        );

        return back()->with('success', 'RSVP successful!');
    }
}
