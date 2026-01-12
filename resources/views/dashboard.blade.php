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

    </div>
</x-app-layout>
