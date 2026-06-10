<x-app-layout>

    <div class="py-12">
        <div class="max-w-4xl mx-auto">

            <div class="bg-white p-6 rounded shadow">

                <h1 class="text-2xl font-bold mb-4">
                    Add Photo
                </h1>

                <form
                    action="{{ route('photos.store') }}"
                    method="POST"
                    enctype="multipart/form-data"
                >

                    @csrf

                    <input
                        type="hidden"
                        name="album_id"
                        value="{{ $album->id }}"
                    >

                    <div class="mb-4">

                        <label>Title</label>

                        <input
                            type="text"
                            name="title"
                            class="border rounded w-full p-2"
                        >

                    </div>

                    <div class="mb-4">

                        <label>Description</label>

                        <textarea
                            name="description"
                            class="border rounded w-full p-2"
                        ></textarea>

                    </div>

                    <div class="mb-4">

                        <label>Image</label>

                        <input
                            type="file"
                            name="image"
                            class="border rounded w-full p-2"
                        >

                    </div>

                    <button
                        class="bg-red-500 !text-red-500 px-4 py-2 rounded"
>
    TEST
                    </button>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>