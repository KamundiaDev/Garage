<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 py-6">

        {{-- Page header --}}
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-semibold text-gray-800">
                Service Jobs
            </h2>

            <a href="{{ route('service-jobs.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700">
                + New Service Job
            </a>
        </div>

        {{-- Flash message --}}
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- Table --}}
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3">Job #</th>
                        <th class="px-4 py-3">Customer</th>
                        <th class="px-4 py-3">Vehicle</th>
                        <th class="px-4 py-3">Service</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3 text-right">Total (KES)</th>
                        <th class="px-4 py-3 text-center">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse ($serviceJobs as $job)
                        <tr class="hover:bg-gray-50">

                            <td class="px-4 py-3 font-medium text-gray-700">
                                #{{ $job->id }}
                            </td>

                            <td class="px-4 py-3">
                                <div class="font-medium">{{ $job->customer->name }}</div>
                                <div class="text-gray-500 text-xs">{{ $job->customer->phone }}</div>
                            </td>

                            <td class="px-4 py-3">
                                <div>{{ $job->customer->vehicle_model }}</div>
                                <div class="text-gray-500 text-xs">{{ $job->customer->vehicle_number }}</div>
                            </td>

                            <td class="px-4 py-3">
                                {{ $job->service->name }}
                            </td>

                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded text-xs font-semibold
                                    @if($job->status === 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($job->status === 'in_progress') bg-blue-100 text-blue-800
                                    @else bg-green-100 text-green-800
                                    @endif
                                ">
                                    {{ ucfirst(str_replace('_', ' ', $job->status)) }}
                                </span>
                            </td>

                            <td class="px-4 py-2 text-sm text-gray-600">
                                {{ $job->created_at->diffForHumans() }}
                                <br>
                                <span class="text-xs text-gray-400">
                                    {{ $job->created_at->format('d M Y, H:i') }}
                                </span>
                            </td>

                            <td class="px-4 py-3 text-right font-semibold">
                                {{ number_format($job->total_cost, 2) }}
                            </td>

                            <td class="px-4 py-3 text-center">
                                <a href="{{ route('service-jobs.show', $job) }}"
                                   class="text-blue-600 hover:underline text-sm">
                                    View
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-6 text-gray-500">
                                No service jobs found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-6">
                {{ $serviceJobs->links() }}
            </div>
        </div>

    </div>
</x-app-layout>
