<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-black">
            Create Event
        </h2>
    </x-slot>

    <div class="max-w-md mx-auto py-8"
         style="background-image: url('https://i.pinimg.com/1200x/ee/31/66/ee3166ea577270e737ad08f43ceaa564.jpg');
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;">
        
        <!-- Form Container -->
        <div class="p-6 rounded-lg shadow-lg bg-white/70">

            <!-- Validation Errors -->
            @if($errors->any())
                <ul class="text-red-600 mb-4 list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <!-- Event Form -->
            <form action="{{ route('events.store') }}" method="POST">
                @csrf

                <label class="block text-gray-800 font-medium mb-1">Title</label>
                <input type="text" name="title" value="{{ old('title') }}" required
                       class="w-full border rounded px-3 py-2 mb-3 bg-white text-gray-900 focus:outline-none focus:border-teal-500">

                <label class="block text-gray-800 font-medium mb-1">Description</label>
                <textarea name="description" required
                          class="w-full border rounded px-3 py-2 mb-3 bg-white text-gray-900 focus:outline-none focus:border-teal-500">{{ old('description') }}</textarea>

                <label class="block text-gray-800 font-medium mb-1">Event Date</label>
                <input type="date" name="event_date" value="{{ old('event_date') }}" required
                       class="w-full border rounded px-3 py-2 mb-3 bg-white text-gray-900 focus:outline-none focus:border-teal-500">

                <label class="block text-gray-800 font-medium mb-1">Category</label>
                <select name="category_id" required
                        class="w-full border rounded px-3 py-2 mb-3 bg-white text-gray-900 focus:outline-none focus:border-teal-500">
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <label class="block text-gray-800 font-medium mb-1">Location</label>
                <input type="text" name="location" value="{{ old('location') }}" required
                       class="w-full border rounded px-3 py-2 mb-4 bg-white text-gray-900 focus:outline-none focus:border-teal-500">

                <div class="flex justify-end gap-2">
                    <a href="{{ route('events.index') }}" 
                       class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-500 transition">
                        Back
                    </a>
                    <button type="submit" 
                            class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-500 transition">
                        Create Event
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
