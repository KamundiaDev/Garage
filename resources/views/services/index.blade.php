<x-app-layout>
    <x-slot name="header">Services</x-slot>


    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-4">
    <a href="{{ route('services.create') }}" class="bg-black text-white px-4 py-2 rounded-lg">Add Service</a>


    @if(session('success'))
    <div class="mt-4 text-green-600">{{ session('success') }}</div>
    @endif


    <table class="w-full mt-6 border">
    <thead class="bg-gray-100">
    <tr>
    <th class="p-2">Name</th>
    <th class="p-2">Description</th>
    <th class="p-2">Price</th>
    <th class="p-2">Date</th>
    <th class="p-2">Actions</th>
    </tr>
    </thead>
    <tbody>
    @foreach($services as $service)
    <tr class="border-t text-center">
    <td class="p-2">{{ $service->name }}</td>
    <td class="p-2">{{ $service->description }}</td>
    <td class="p-2">{{ number_format($service->price,2) }}</td>
    <td class="p-2">{{ $service->created_at->diffForHumans()}}</td>
    <td class="p-2">
    <a href="{{ route('services.edit',$service) }}" class="text-white bg-slate-500 px-4 py-2 rounded-lg">Edit</a>
    <form action="{{ route('services.destroy',$service) }}" method="POST" class="inline">
    @csrf @method('DELETE')
    <button class="text-white bg-red-500 px-4 py-2 rounded-lg" onclick="return confirm('Delete service?')">Delete</button>
    </form>
    </td>
    </tr>
    @endforeach
    </tbody>
    </table>


    <div class="mt-4">{{ $services->links() }}</div>
    </div>
    </x-app-layout>
