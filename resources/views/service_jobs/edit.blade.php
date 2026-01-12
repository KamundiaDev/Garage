<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Service Job
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('service-jobs.update', $serviceJob) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Customer -->
                    <div class="mb-4">
                        <label class="block mb-1">Customer</label>
                        <select name="customer_id" class="w-full border px-2 py-1">
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}"
                                    @selected($customer->id == $serviceJob->customer_id)>
                                    {{ $customer->name }} ({{ $customer->vehicle_number }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Service Type -->
                    <div class="mb-4">
                        <label class="block mb-1">Service Type</label>
                        <select name="service_id" class="w-full border px-2 py-1">
                            @foreach($services as $service)
                                <option value="{{ $service->id }}"
                                    @selected($service->id == $serviceJob->service_id)>
                                    {{ $service->name }} - KES {{ number_format($service->price) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Labor Cost -->
                    <div class="mb-4">
                        <label class="block mb-1">Labor Cost (KES)</label>
                        <input type="number"
                               name="labor_cost"
                               class="w-full border px-2 py-1"
                               value="{{ $serviceJob->labor_cost }}"
                               required>
                    </div>

                    <!-- Status -->
                    <div class="mb-4">
                        <label class="block mb-1">Status</label>
                        <select name="status" class="w-full border px-2 py-1">
                            <option value="pending" @selected($serviceJob->status === 'pending')>Pending</option>
                            <option value="in_progress" @selected($serviceJob->status === 'in_progress')>In Progress</option>
                            <option value="completed" @selected($serviceJob->status === 'completed')>Completed</option>
                        </select>
                    </div>

                    <!-- Notes -->
                    <div class="mb-4">
                        <label class="block mb-1">Notes</label>
                        <textarea name="notes"
                                  class="w-full border px-2 py-1"
                                  rows="3">{{ $serviceJob->notes }}</textarea>
                    </div>

                    <!-- Spares -->
                    <div class="mb-6">
                        <label class="block mb-2 font-semibold">Spares Used</label>

                        <!-- Existing spares -->
                        @foreach($serviceJob->spares as $index => $spare)
                            <div class="flex gap-2 mb-2 items-center">
                                <!-- Spare Select (pre-filled) -->
                                <select name="spares_existing[{{ $spare->id }}][product_id]"
                                        class="border px-2 py-1 w-1/2">
                                    <option value="">-- Select Spare --</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}"
                                            @selected($spare->product_id == $product->id)>
                                            {{ $product->name }}
                                        </option>
                                    @endforeach
                                </select>

                                <!-- Quantity -->
                                <input type="number"
                                       name="spares_existing[{{ $spare->id }}][quantity]"
                                       class="border px-2 py-1 w-1/4"
                                       min="1"
                                       value="{{ $spare->quantity }}">

                                <!-- Price -->
                                <input type="number"
                                       name="spares_existing[{{ $spare->id }}][price]"
                                       class="border px-2 py-1 w-1/4"
                                       min="0"
                                       step="0.01"
                                       value="{{ $spare->price }}">

                                <!-- Cancel checkbox -->
                                <label class="ml-2 text-red-600">
                                    <input type="checkbox"
                                           name="spares_existing[{{ $spare->id }}][remove]"
                                           value="1">
                                    Cancel
                                </label>
                            </div>
                        @endforeach

                        <hr class="my-2">

                        <!-- New spares (empty rows) -->
                        @for($i = 0; $i < 3; $i++)
                            <div class="flex gap-2 mb-2 items-center">
                                <select name="spares_new[{{ $i }}][product_id]"
                                        class="border px-2 py-1 w-1/2">
                                    <option value="">-- Select Spare --</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                                    @endforeach
                                </select>

                                <input type="number"
                                       name="spares_new[{{ $i }}][quantity]"
                                       class="border px-2 py-1 w-1/4"
                                       min="1"
                                       placeholder="Qty">

                                <input type="number"
                                       name="spares_new[{{ $i }}][price]"
                                       class="border px-2 py-1 w-1/4"
                                       min="0"
                                       step="0.01"
                                       placeholder="Price">
                            </div>
                        @endfor
                    </div>



                    <div class="flex gap-3">
                        <button type="submit"
                                class="bg-black text-white px-4 py-2 rounded">
                            Update Service Job
                        </button>

                        <a href="{{ route('service-jobs.show', $serviceJob) }}"
                           class="px-4 py-2 border rounded">
                            Cancel
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
