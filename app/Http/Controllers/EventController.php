<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    // =======================
    // INDEX + SEARCH
    // =======================
    public function index(Request $request)
    {
        $search = $request->search;

        $events = Event::with('category', 'user')
            ->when($search, fn($q) => $q->where('title', 'like', "%$search%")
                                         ->orWhere('location', 'like', "%$search%")
                                         ->orWhereHas('category', fn($q2) => $q2->where('name', 'like', "%$search%")))
            ->orderBy('event_date', 'desc')
            ->paginate(10);

        return view('events.index', compact('events'));
    }

    // =======================
    // CREATE + EDIT FORM
    // =======================
    public function create()
    {
        return view('events.create', ['categories' => Category::all()]);
    }

    public function edit(Event $event)
    {
        return view('events.edit', [
            'event'      => $event,
            'categories' => Category::all()
        ]);
    }

    // =======================
    // STORE + UPDATE
    // =======================
    protected function validateEvent(Request $request): array
    {
        return $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'event_date'  => 'required|date|after:today',
            'category_id' => 'required|exists:categories,id',
            'location'    => 'required|string|max:255',
        ]);
    }

    public function store(Request $request)
    {
        Event::create(array_merge(
            $this->validateEvent($request),
            ['user_id' => Auth::id()]
        ));

        return redirect()->route('events.index')
                         ->with('success', 'Event created successfully!');
    }

    public function update(Request $request, Event $event)
    {
        $event->update($this->validateEvent($request));

        return redirect()->route('events.show', $event)
                         ->with('success', 'Event updated!');
    }

    // =======================
    // SHOW
    // =======================
    public function show(Event $event)
    {
        $event->load('rsvps.user', 'category');
        return view('events.show', compact('event'));
    }

    // =======================
    // DELETE
    // =======================
    public function destroy(Event $event)
    {
        $event->delete();
        return redirect()->route('events.index')
                         ->with('success', 'Event deleted!');
    }
}
