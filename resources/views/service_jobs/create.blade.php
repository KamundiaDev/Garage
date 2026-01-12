<x-app-layout>
    <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Create Service Job</h2>
    </x-slot>

    <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white shadow-sm sm:rounded-lg p-6">

    <form action="{{ route('service-jobs.store') }}" method="POST">
        @csrf

        <!-- Customer -->
        <div class="mb-4">
            <label class="block mb-1">Customer</label>
            <select name="customer_id" class="w-full border px-2 py-1">
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}">{{ $customer->name }} ({{ $customer->vehicle_number }})</option>
                @endforeach
            </select>
        </div>

        <!-- Service Type -->
        <div class="mb-4">
            <label class="block mb-1">Service Type</label>
            <select name="service_id" class="w-full border px-2 py-1">
                @foreach($services as $service)
                    <option value="{{ $service->id }}">{{ $service->name }} - KES {{ number_format($service->price) }}</option>
                @endforeach
            </select>
        </div>

        <!-- Labor Cost -->
        <div class="mb-4">
            <label class="block mb-1">Labor Cost (KES)</label>
            <input type="number" name="labor_cost" class="w-full border px-2 py-1" required>
        </div>

        <!-- Status -->
        <div class="mb-4">
            <label class="block mb-1">Status</label>
            <select name="status" class="w-full border px-2 py-1">
                <option value="pending">Pending</option>
                <option value="in_progress">In Progress</option>
                <option value="completed">Completed</option>
            </select>
        </div>

        <!-- Notes -->
        <div class="mb-4">
            <label class="block mb-1">Notes</label>
            <textarea name="notes" class="w-full border px-2 py-1"></textarea>
        </div>

        <!-- Spares Section -->
        <div class="mb-4">
            <label class="block mb-1">Spares</label>
            <div id="spares-container">
                <div class="flex mb-2">
                    <select name="spares[0][product_id]" class="border px-2 py-1 mr-2">
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                        @endforeach
                    </select>
                    <input type="number" name="spares[0][quantity]" class="border px-2 py-1 mr-2" placeholder="Qty" min="1" value="1">
                    <input type="number" name="spares[0][price]" min="0" step="0.01" class="border px-2 py-1" placeholder="Price">

                </div>
            </div>
            <button type="button" id="add-spare" class="bg-black text-white px-3 py-1 mt-2 rounded">Add Another Spare</button>
        </div>

        <button type="submit" class=" text-white px-4 py-2 rounded bg-black">Create Service Job</button>
    </form>

    </div>
    </div>
    </div>

    <script>
    let spareIndex = 1;
    document.getElementById('add-spare').addEventListener('click', function() {
        const container = document.getElementById('spares-container');
        const html = `
            <div class="flex mb-2">
                <select name="spares[${spareIndex}][product_id]" class="border px-2 py-1 mr-2">
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                    @endforeach
                </select>
                <input type="number" name="spares[${spareIndex}][quantity]" class="border px-2 py-1 mr-2" placeholder="Qty" min="1" value="1">
                <input type="number" name="spares[${spareIndex}][price]" class="border px-2 py-1" placeholder="Price per unit" min="0">
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        spareIndex++;
    });
    </script>

    </x-app-layout>
