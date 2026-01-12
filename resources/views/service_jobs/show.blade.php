<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Service Job Details
        </h2>
    </x-slot>


    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-end mb-4">
                <a href="{{ route('service-jobs.edit', $serviceJob) }}"
                   class="bg-red-500 text-white px-4 py-2 rounded">
                    Edit Service Job
                </a>
                <div class="ml-2">
                    @if(!$serviceJob->invoice)
                    <form action="{{ route('service-jobs.generate-invoice', $serviceJob) }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-black text-white px-4 py-2 rounded">
                            Generate Invoice
                        </button>
                    </form>
                    @else
                    <p class="text-green-600 font-semibold">Invoice already generated:
                        <a href="{{ route('invoices.show', $serviceJob->invoice) }}" class="underline">
                            {{ $serviceJob->invoice->invoice_number }}
                        </a>
                    </p>
                    @endif
                </div>
            </div>


            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3>Customer: {{ $serviceJob->customer->name }}</h3>
                <p>Vehicle: {{ $serviceJob->customer->vehicle_model }} ({{ $serviceJob->customer->vehicle_number }})</p>
                <p>Service: {{ $serviceJob->service->name }}</p>
                <p>Labor Cost: KES {{ number_format($serviceJob->labor_cost) }}</p>
                <p>Status: {{ ucfirst($serviceJob->status) }}</p>
                <p>Notes: {{ $serviceJob->notes }}</p>

                <h4 class="mt-4 font-semibold">Spares Used:</h4>
                <ul class="list-disc pl-5">
                    @foreach($serviceJob->spares as $spare)
                        <li>{{ $spare->product->name }} - Qty: {{ $spare->quantity }} - KES {{ number_format($spare->price) }}</li>
                    @endforeach
                </ul>

                <p class="mt-2 font-bold">
                    Total Cost: KES {{ number_format($serviceJob->total_cost, 2)  }}
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
