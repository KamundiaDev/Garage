<x-app-layout>
    <x-slot name="header">Add Service</x-slot>


    <div class="max-w-xl mx-auto py-2">
    <form method="POST" action="{{ route('services.store') }}">
    @csrf

    <label class="py-2">Service Name</label>
    <input name="name" placeholder="Service name" class="w-full border p-2 mb-4" required>
    <label class="py-2">Service cost</label>
    <input name="price" type="number" step="0.01" placeholder="Price" class="w-full border p-2 mb-4" required>
    <textarea name="description" placeholder="Description" class="w-full border p-2 mb-4"></textarea>


    <button class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
    </form>
    </div>
</x-app-layout>
