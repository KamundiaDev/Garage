

<x-app-layout>
    <x-slot name="header">Products</x-slot>


    <div class="p-6 max-w-7xl mx-auto sm:px-6 lg:px-8 mt-4">
<a href="{{ route('products.create') }}" class="btn bg-black text-white px-4 py-2 rounded-lg">Add Product</a>


<table class="w-full mt-4">
    <tr class="border-b">
        <th>Image</th>
        <th>Product</th>
        <th>Description</th>
        <th>Date created</th>
        <th>Actions</th>
    </tr>
@foreach($products as $product)
<tr class="border-b text-center">
<td class="p-2 px-auto">
@if($product->mainImage())
<img src="{{ asset('storage/'.$product->mainImage()->image_path) }}" class="w-16 h-16 object-cover rounded">
@else
<span>No image</span>
@endif
</td>
<td class="p-2">{{ $product->name }}</td>
<td class="p-2">{{ Str::limit($product->description, 40) }}</td>
<td class="p-2">{{ $product->created_at->diffForHumans() }}</td>
<td class="p-2">
    <a
    href="{{ route('products.show', $product) }}"
    class="text-white bg-black px-4 py-2 rounded-lg"
>
    View
</a></td>
</tr>
@endforeach
</table>
</div>
</x-app-layout>
