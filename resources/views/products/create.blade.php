<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Add Product
        </h2>
    </x-slot>

    <div class="max-w-xl mx-auto py-6">
<form method="POST" enctype="multipart/form-data" action="{{ route('products.store') }}">
    @csrf

    <label class="py-2">Product Name</label>
    <input name="name" placeholder="Product name" class="w-full border p-2 mb-4" required>

    <label class="py-2">Product Price</label>
    <input name="price" placeholder="Product price" class="w-full border p-2 mb-4" required>

    <label class="py-2">Product Description</label>
    <textarea name="description" class="w-full border p-2 mb-4"></textarea>

    <label class="py-2">Product Images</label>
    <input type="file" name="images[]" multiple class="w-full border p-2 mb-4">


    <button type="submit" class="py-2 px-4 bg-black text-white rounded-lg">Save</button>
</form>

</div>
</x-app-layout>
