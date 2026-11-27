<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-white">
            Edit Event
        </h2>
    </x-slot>

    <div class="max-w-xl mx-auto py-8"
         style="background-image: url('https://i.pinimg.com/1200x/f1/49/d2/f149d29518441939bdf068ceff2dfc26.jpg');
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;">
        
        <!-- Form Container without overlay -->
        <div class="p-6 rounded-lg shadow-lg">

            <!-- Validation Errors -->
            @if($errors->any())
                <ul class="text-red-400 mb-4 list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <!-- Edit Event Form -->
            <form method="POST" action="{{ route('events.update', $event) }}">
                @csrf
                @method('PUT')

                <label class="block text-black-300 font-medium mb-1">Title</label>
                <input type="text" name="title" value="{{ $event->title }}" required
                       class="w-full mb-3 px-3 py-2 rounded bg-slate-800 text-gray-100 border border-gray-600 focus:outline-none focus:border-teal-400">

                <label class="block text-black-300 font-medium mb-1">Description</label>
                <textarea name="description" rows="4" required
                          class="w-full mb-3 px-3 py-2 rounded bg-slate-800 text-gray-100 border border-gray-600 focus:outline-none focus:border-teal-400">{{ $event->description }}</textarea>

                <label class="block text-black-300 font-medium mb-1">Event Date</label>
                <input type="datetime-local" name="event_date"
                       value="{{ $event->event_date?->format('Y-m-d\TH:i') }}"
                       required
                       class="w-full mb-3 px-3 py-2 rounded bg-slate-800 text-gray-100 border border-gray-600 focus:outline-none focus:border-teal-400">

                <label class="block text-black-300 font-medium mb-1">Category</label>
                <select name="category_id" required
                        class="w-full mb-3 px-3 py-2 rounded bg-slate-800 text-gray-100 border border-gray-600 focus:outline-none focus:border-teal-400">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ $event->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <label class="block text-black-300 font-medium mb-1">Location</label>
                <input type="text" name="location" value="{{ $event->location }}" required
                       class="w-full mb-4 px-3 py-2 rounded bg-slate-800 text-gray-100 border border-gray-600 focus:outline-none focus:border-teal-400">

                <div class="flex gap-2">
                    <a href="{{ route('events.show', $event) }}" 
                       class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-500 transition">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="px-4 py-2 bg-teal-600 text-white rounded hover:bg-teal-500 transition">
                        Update
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
