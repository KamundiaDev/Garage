<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Invoice: {{ $invoice->invoice_number }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <button onclick="window.print()"
                        class="bg-black text-white px-4 py-2 rounded mb-4">
                    Print Invoice
                </button>

                <!-- Customer Info -->
                <div class="mb-6">
                    <h3 class="font-semibold text-lg">Customer Information</h3>
                    <p><strong>Name:</strong> {{ $invoice->customer->name }}</p>
                    <p><strong>Phone:</strong> {{ $invoice->customer->phone }}</p>
                    <p><strong>Vehicle:</strong> {{ $invoice->customer->vehicle_model }} ({{ $invoice->customer->vehicle_number }})</p>
                </div>

                <!-- Service Job Info -->
                @if($invoice->serviceJob ?? false)
                    <div class="mb-6">
                        <h3 class="font-semibold text-lg">Service Job Details</h3>
                        <p><strong>Service:</strong> {{ $invoice->serviceJob->service->name ?? '-' }}</p>
                        <p><strong>Status:</strong> {{ ucfirst(str_replace('_', ' ', $invoice->serviceJob->status)) }}</p>
                        <p><strong>Labor Cost:</strong> KES {{ number_format($invoice->serviceJob->labor_cost, 2) }}</p>
                        <p><strong>Notes:</strong> {{ $invoice->serviceJob->notes }}</p>
                    </div>
                @endif

                <!-- Spares Used -->
                <div class="mb-6">
                    <h3 class="font-semibold text-lg">Spares Used</h3>
                    <table class="w-full border-collapse border">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="border px-2 py-1 text-left">Spare</th>
                                <th class="border px-2 py-1 text-left">Qty</th>
                                <th class="border px-2 py-1 text-left">Price (KES)</th>
                                <th class="border px-2 py-1 text-left">Subtotal (KES)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $sparesTotal = 0; @endphp
                            @foreach($invoice->items as $item)
                                @php
                                    $subtotal = $item->price * $item->quantity;
                                    $sparesTotal += $subtotal;
                                @endphp
                                <tr>
                                    <td class="border px-2 py-1">{{ $item->product ? $item->product->name : $item->description }}</td>
                                    <td class="border px-2 py-1">{{ $item->quantity }}</td>
                                    <td class="border px-2 py-1">{{ number_format($item->price, 2) }}</td>
                                    <td class="border px-2 py-1">{{ number_format($subtotal, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Totals -->
                <div class="mb-6">
                    <p><strong>Spares Total:</strong> KES {{ number_format($sparesTotal, 2) }}</p>
                    <p><strong>Labor Cost:</strong> KES {{ number_format($invoice->serviceJob->labor_cost ?? 0, 2) }}</p>
                    <p class="text-xl font-semibold">
                        Total Amount: KES {{ number_format($sparesTotal + ($invoice->serviceJob->labor_cost ?? 0), 2) }}
                    </p>
                </div>

                <!-- Back to Service Job -->
                @if($invoice->serviceJob ?? false)
                    <a href="{{ route('service-jobs.show', $invoice->serviceJob) }}"
                       class="bg-black text-white px-4 py-2 rounded">
                        Back to Service Job
                    </a>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>

<style>
    @media print {
        button, nav, .sidebar {
            display: none;
        }
        body {
            margin: 0;
            padding: 0;
        }
        #invoice-content {
            width: 100%;
        }
    }
    </style>
