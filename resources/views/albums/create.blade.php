<x-app-layout>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded shadow">

                <h1 class="text-2xl font-bold mb-4">
                    Create Album
                </h1>

                <form action="{{ route('albums.store') }}" method="POST">

                    @csrf

                    <div class="mb-4">
                        <label class="block font-semibold">
                            Album Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="border rounded w-full p-2"
                            required
                        >
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold">
                            Description
                        </label>

                        <textarea
                            name="description"
                            class="border rounded w-full p-2"
                            rows="4"
                        ></textarea>
                    </div>

                    <button
                        type="submit"
                        class="bg-green-600 hover:bg-green-700 text-red font-bold py-2 px-4 rounded"
                    >
                        Save Album
                    </button>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>