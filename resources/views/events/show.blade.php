<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $event->title }}
        </h2>
    </x-slot>

    <div class="py-6"
         style="
            background-image: url('https://i.pinimg.com/1200x/88/09/6f/88096fdde9f8ba798796e8ed4f5e0f19.jpg');
            background-size: cover;
            background-position: center;
         ">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/85 shadow sm:rounded-lg p-6 space-y-2">

                <p><strong>Category:</strong> {{ $event->category->name ?? 'No Category' }}</p>
                <p><strong>Date:</strong> {{ $event->event_date }}</p>
                <p><strong>Location:</strong> {{ $event->location }}</p>
                <p><strong>Description:</strong> {{ $event->description }}</p>
                <p><strong>Created by:</strong> {{ $event->user->name }}</p>

                @if(auth()->id() !== $event->user_id)
                    <form action="{{ route('rsvp.store', $event) }}" method="POST" class="mt-4">
                        @csrf
                        <button type="submit"
                                class="px-4 py-2 bg-green-600 text-white rounded">
                            RSVP
                        </button>
                    </form>
                @endif

                <div class="mt-4">
                    <h3 class="font-semibold mb-2">Attendees</h3>
                    <ul class="list-disc ms-4">
                        @forelse($event->rsvps as $rsvp)
                            <li>{{ $rsvp->user->name }} ({{ $rsvp->status }})</li>
                        @empty
                            <li>No attendees yet.</li>
                        @endforelse
                    </ul>
                </div>

                <a href="{{ route('events.index') }}"
                   class="inline-block mt-4 px-4 py-2 bg-gray-500 text-white rounded">
                    Back to Events
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
