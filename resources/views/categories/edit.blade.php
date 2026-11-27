<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Category
        </h2>
    </x-slot>

    <div>
        @if($errors->any())
            <div class="mb-4 text-red-600">
                <ul class="list-disc ml-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('categories.update', $category) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium">Name</label>
                <input type="text" name="name"
                     required>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('categories.index') }}"
                   class="px-4 py-2 bg-gray-500 text-white rounded">
                    Back
                </a>
                <button type="submit"
                        class="px-4 py-2 bg-indigo-600 text-white rounded">
                    Update
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
