<x-app-layout>
    <x-slot name="header">
        <h1 class="font-semibold text-xl text-gray-800 leading-tight">
            Create Category
        </h1>
    </x-slot>

   @if($errors->any())
    <ul style="color:red;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif


        <form action="{{ route('categories.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium">Name</label>
                <input type="text" name="name" required>
            </div>

            <div class="flex  gap-2">
                <a href="{{ route('categories.index') }}"
                   class="px-4 py-2 bg-gray-500 text-white rounded">
                    Back
                </a>
                <button type="submit"
                        class="px-4 py-2 bg-green-600 text-white rounded">
                    Save
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
