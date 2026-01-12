<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Product
        </h2>
    </x-slot>

    <div class="p-6 max-w-4xl mx-auto">

        {{-- Validation errors --}}
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ route('products.update', $product) }}"
              enctype="multipart/form-data"
              class="space-y-4">

            @csrf
            @method('PUT')

            {{-- Name --}}
            <div>
                <label class="block font-medium">Product Name</label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $product->name) }}"
                    class="w-full border rounded p-2"
                    required
                >
            </div>

            {{-- Description --}}
            <div>
                <label class="block font-medium">Description</label>
                <textarea
                    name="description"
                    class="w-full border rounded p-2"
                    rows="4"
                >{{ old('description', $product->description) }}</textarea>
            </div>

            {{-- Existing images --}}
            <div>
                <label class="block font-medium mb-2">Existing Images</label>

                <div class="flex gap-4 flex-wrap">
                    @forelse ($product->images as $image)
                        <div class="border rounded p-2">
                            <img
                                src="{{ asset('storage/'.$image->image_path) }}"
                                class="w-24 h-24 object-cover rounded"
                            >
                        </div>
                    @empty
                        <p class="text-gray-500">No images uploaded.</p>
                    @endforelse
                </div>
            </div>

            {{-- Add more images --}}
            <div>
                <label class="block font-medium">Add More Images</label>
                <input
                    type="file"
                    name="images[]"
                    multiple
                    class="border p-2 w-full"
                >
                <p class="text-sm text-gray-500 mt-1">
                    You can upload multiple images. Existing images will stay.
                </p>
            </div>

            {{-- Actions --}}
            <div class="flex gap-4">
                <button
                    type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded"
                >
                    Update Product
                </button>

                <a href="{{ route('products.index') }}"
                   class="text-gray-600 underline">
                    Cancel
                </a>
            </div>

        </form>
    </div>
</x-app-layout>
