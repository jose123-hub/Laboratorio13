<x-app-layout>

    <div class="py-12">

        <div class="max-w-7xl mx-auto px-4">

            <h1 class="text-3xl font-bold mb-4">
                {{ $album->name }}
            </h1>

            <a href="{{ route('photos.create', ['album' => $album->id]) }}"
               class="inline-block bg-blue-600 text-white px-4 py-2 rounded mb-6">
                Create Photo
            </a>

            <div class="flex flex-wrap gap-6">

                @forelse($photos as $photo)

                    <div class="bg-white rounded-lg shadow overflow-hidden w-72">

                        <img
                            src="{{ asset('storage/' . $photo->image) }}"
                            alt="{{ $photo->title }}"
                            class="w-48 h-48 object-cover rounded-lg shadow mb-3"
                        >

                        <div class="p-4">

                            <h3 class="font-bold text-lg mb-2">
                                {{ $photo->title }}
                            </h3>

                            <p class="text-gray-600 mb-4">
                                {{ $photo->description }}
                            </p>

                            <div class="flex gap-2">

                                <a href="#"
                                   class="bg-green-600 text-white px-3 py-2 rounded">
                                    Edit
                                </a>

                                <form action="{{ route('photos.destroy', $photo->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="bg-red-600 text-white px-3 py-2 rounded"
                                        onclick="return confirm('Delete this photo?')">
                                        Delete
                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                @empty

                    <p>No photos available.</p>

                @endforelse

            </div>

        </div>

    </div>

</x-app-layout>