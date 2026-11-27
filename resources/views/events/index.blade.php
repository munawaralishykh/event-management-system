<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-white">
            Events
        </h2>
    </x-slot>

    <div class="py-8 min-h-screen"
         style="background-image: url('https://i.pinimg.com/736x/82/14/70/821470617887bb925acf09d27f0eb2de.jpg');
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;">
        <div class="max-w-7xl mx-auto px-6 space-y-6">

          {{-- Heading + Search + Button --}}
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <h1 class="text-3xl md:text-4xl font-extrabold text-black tracking-wide">
        Events List
    </h1>
    <br>
    <br>
    <br>
    <br>
    

                <form method="GET" action="{{ route('events.index') }}" class="flex gap-2">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search events..."
                        class="border border-gray-600 rounded px-3 py-2 bg-gray-800 text-white placeholder-gray-400"
                    >
                    <button class="bg-gray-900 text-white px-4 py-2 rounded hover:bg-gray-700">
                        Search
                    </button>
                </form>

                <a href="{{ route('events.create') }}"
                   class="bg-green-700 text-white px-6 py-2 rounded hover:bg-green-800">
                    + Create Event
                </a>
            </div>

            {{-- Dark Glass Table --}}
            <div class="overflow-x-auto">
    <table class="w-full border-collapse text-white bg-black/70 rounded-lg shadow-lg">
       <thead class="bg-teal-800">
    <tr class="font-bold border-b border-white/30">
        <th class="px-4 py-3 text-left border-r border-white/30">Title</th>
        <th class="px-4 py-3 text-left border-r border-white/30">Category</th>
        <th class="px-4 py-3 text-left border-r border-white/30">Date</th>
        <th class="px-4 py-3 text-left border-r border-white/30">Location</th>
        <th class="px-4 py-3 text-left">Actions</th>
    </tr>
</thead>

        <tbody>
            @forelse($events as $event)
                <tr class="border-b border-white/20 hover:bg-white/10">
                    <td class="px-4 py-3 font-medium text-gray-200 border-r border-white/20">{{ $event->title }}</td>
                    <td class="px-4 py-3 text-gray-200 border-r border-white/20">{{ $event->category->name ?? 'Uncategorized' }}</td>
                    <td class="px-4 py-3 text-gray-200 border-r border-white/20">{{ $event->event_date->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-gray-200 border-r border-white/20">{{ $event->location }}</td>
                    <td class="px-4 py-3 space-x-2 text-gray-200">
                        <a href="{{ route('events.show', $event) }}" class="text-blue-400 font-medium hover:underline">
                            View
                        </a>

                        @if($event->user_id === auth()->id())
                            <a href="{{ route('events.edit', $event) }}" class="text-green-400 font-medium hover:underline">
                                Edit
                            </a>

                            <form action="{{ route('events.destroy', $event) }}"
                                  method="POST"
                                  class="inline"
                                  onsubmit="return confirm('Delete this event?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-400 font-medium hover:underline">
                                    Delete
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-8 text-white/70">
                        No events found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

</x-app-layout>
