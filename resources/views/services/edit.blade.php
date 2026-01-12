<x-app-layout>
    <x-slot name="header">Edit Service</x-slot>


    <div class="max-w-xl mx-auto">
    <form method="POST" action="{{ route('services.update',$service) }}">
    @csrf @method('PUT')


    <input name="name" value="{{ $service->name }}" class="w-full border p-2 mb-4" required>
    <input name="price" type="number" step="0.01" value="{{ $service->price }}" class="w-full border p-2 mb-4" required>
    <textarea name="description" class="w-full border p-2 mb-4">{{ $service->description }}</textarea>


    <button class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
    </form>
    </div>
</x-app-layout>
