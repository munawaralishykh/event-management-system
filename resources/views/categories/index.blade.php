<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Categories
        </h2>
    </x-slot>

    <div class="py-6"
         style="background-image: url('https://i.pinimg.com/1200x/3f/28/25/3f2825375caf0e1faa862079aa7ac5de.jpg'); 
                background-size: cover; 
                background-position: center; 
                background-repeat: no-repeat; 
                min-height: 100vh;">
        <div class="max-w-6xl mx-auto px-6">

            @if(session('success'))
                <div class="mb-4 text-green-600 bg-white p-3 rounded shadow">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-4 flex justify-end">
                <a href="{{ route('categories.create') }}"
                   class="px-4 py-2 bg-green-600 text-white rounded shadow">
                    Add Category
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left bg-white/80 shadow rounded">
                    <thead>
                    <tr>
                        <th class="px-4 py-2">Name</th>
                        <th class="px-4 py-2 w-40">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($categories as $category)
                        <tr class="border-t">
                            <td class="px-4 py-2">{{ $category->name }}</td>
                            <td class="px-4 py-2">
                                <a href="{{ route('categories.edit', $category) }}"
                                   class="text-blue-500 mr-2">Edit</a>

                                <form action="{{ route('categories.destroy', $category) }}"
                                      method="POST"
                                      class="inline"
                                      onsubmit="return confirm('Delete this category?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="px-4 py-4 text-center">
                                No categories found.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $categories->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
