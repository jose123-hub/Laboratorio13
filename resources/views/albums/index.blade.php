<x-app-layout>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4">

            <h1 class="text-3xl font-bold mb-4">
                My Albums
            </h1>

            <a href="{{ route('albums.create') }}"
               class="inline-block bg-blue-600 text-white px-4 py-2 rounded mb-6">
                Create Album
            </a>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                @forelse($albums as $album)

                    <div class="bg-white rounded-lg shadow p-5">

                        <h2 class="text-xl font-bold mb-2">
                            {{ $album->name }}
                        </h2>

                        <p class="text-gray-600 mb-4">
                            {{ $album->description }}
                        </p>

                        <div class="flex flex-wrap gap-2">

                            <a href="{{ route('albums.show', $album->id) }}"
                               class="bg-blue-600 text-white px-3 py-2 rounded">
                                View Photos
                            </a>

                            <a href="{{ route('albums.edit', $album->id) }}"
                               class="bg-green-600 text-white px-3 py-2 rounded">
                                Edit
                            </a>

                            <form action="{{ route('albums.destroy', $album->id) }}"
                                  method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="bg-red-600 text-white px-3 py-2 rounded"
                                    onclick="return confirm('Delete this album?')">
                                    Delete
                                </button>

                            </form>

                        </div>

                    </div>

                @empty

                    <p>No albums available.</p>

                @endforelse

            </div>

        </div>
    </div>

</x-app-layout>