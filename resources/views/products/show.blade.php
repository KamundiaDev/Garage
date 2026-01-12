<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $product->name }}
        </h2>
    </x-slot>

    <div class="p-6 max-w-7xl mx-auto sm:px-6 lg:px-8 mt-4">

        {{-- Images --}}
        <div class="flex gap-4 flex-wrap">
            @forelse ($product->images as $image)
                <img
                    src="{{ asset('storage/'.$image->image_path) }}"
                    class="h-36 w-24 object-cover rounded border hover:scale-110 transition"
                >
            @empty
                <p class="text-gray-500">No images available.</p>
            @endforelse
        </div>

        {{-- Description --}}
        <div>
            <h3 class="font-semibold text-lg mb-1">Description</h3>
            <p class="text-gray-700">{{ $product->description }}</p>
        </div>

        {{-- Meta --}}
        <div class="text-sm text-gray-500">
            Added {{ $product->created_at->diffForHumans() }}
        </div>

        {{-- Actions --}}
        <div class="flex gap-4 pt-4 border-t">
            <a
                href="{{ route('products.edit', $product) }}"
                class="bg-gray-500 text-white px-4 py-2 rounded"
            >
                Edit
            </a>

            <form
                method="POST"
                action="{{ route('products.destroy', $product) }}"
                onsubmit="return confirm('Delete this product?')"
            >
                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="bg-red-600 text-white px-4 py-2 rounded"
                >
                    Delete
                </button>
            </form>

            <a
                href="{{ route('products.index') }}"
                class="text-gray-600 underline self-center"
            >
                Back
            </a>
        </div>

    </div>
</x-app-layout>
