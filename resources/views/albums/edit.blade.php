<x-app-layout>

    <div class="py-12">
        <div class="max-w-4xl mx-auto">

            <div class="bg-white p-6 rounded shadow">

                <h1 class="text-2xl font-bold mb-4">
                    Edit Album
                </h1>

                <form
                    action="{{ route('albums.update', $album->id) }}"
                    method="POST"
                >

                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label>Album Name</label>

                        <input
                            type="text"
                            name="name"
                            value="{{ $album->name }}"
                            class="border rounded w-full p-2"
                        >
                    </div>

                    <div class="mb-4">
                        <label>Description</label>

                        <textarea
                            name="description"
                            class="border rounded w-full p-2"
                        >{{ $album->description }}</textarea>
                    </div>

                    <button
                        type="submit"
                        class="bg-green-600 text-blue px-7 py-2 rounded"
                    >
                        Update Album
                    </button>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>