<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-4">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-8">

            <x-dashboard-card title="Today's Bookings" :value="$todayBookings" />

            <x-dashboard-card title="Total Bookings" :value="$totalBookings" />

            <x-dashboard-card title="Completed Jobs" :value="$completedJobs" />

            <x-dashboard-card title="Pending Jobs" :value="$pendingJobs" />

            <x-dashboard-card title="Revenue" value="KES {{ number_format($revenue, 2) }}" />

        </div>
       {{-- Dashboard --}}

        <div class="mb-6">
            <h2 class="text-lg">Service Jobs (Last 7 Days)</h2>
            <p class="text-gray-500">Daily booking activity</p>
        </div>

        <div class="bg-white p-6 rounded shadow">
            <canvas id="jobsChart" height="100"></canvas>
        </div>

        <!-- Chart.js -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script>
            const ctx = document.getElementById('jobsChart').getContext('2d');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($labels),
                    datasets: [{
                        label: 'Service Jobs',
                        data: @json($data),
                        borderWidth: 2,
                        tension: 0.3,
                        fill: true,
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
        </script>


    </div>
</x-app-layout>
