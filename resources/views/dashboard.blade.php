<x-app-layout>
    <x-slot name="header">
        <div class="flex items-baseline justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Homepage
            </h2>
            <span class="text-sm text-gray-600">
                You're logged in!
            </span>
        </div>
    </x-slot>

    <div class="min-h-screen"
         style="background-image: url('https://i.pinimg.com/1200x/f2/cc/3f/f2cc3fc084f731004d73c3ad77c6b9ec.jpg');
                background-size: cover;
                background-position: center;">

        <div class="min-h-screen bg-black/40 flex flex-col items-center justify-center space-y-4">

            <h2 class="font-semibold text-3xl text-white"
                style="font-family: 'Times New Roman';">
                Welcome to Event Management
            </h2>

            <a href="{{ route('events.create') }}"
               class="px-6 py-2.5 bg-green-600 text-white rounded-lg w-48 text-center">
                Create Event
            </a>

            <a href="{{ route('events.index') }}"
               class="px-6 py-2.5 bg-blue-600 text-white rounded-lg w-48 text-center">
                View Events
            </a>

            <a href="{{ route('calendar') }}"
               class="px-6 py-2.5 bg-purple-600 text-white rounded-lg w-48 text-center">
                View Calendar
            </a>
        </div>
    </div>
</x-app-layout>
