<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Service;
use App\Models\ServiceJob;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index() {
        $today = Carbon::today();

        $todayBookings = ServiceJob::whereDate('created_at', $today)->count();
        $totalBookings = ServiceJob::count();
        $completedJobs = ServiceJob::where('status', 'completed')->count();
        $pendingJobs = ServiceJob::whereIn('status', ['pending', 'in_progress'])->count();
        $revenue = Invoice::sum('total');

        // Last 7 days including today
        $dates = collect(range(6, 0))->map(function ($i) {
            return Carbon::today()->subDays($i)->format('Y-m-d');
        });

        // Fetch job counts grouped by date
        $jobs = ServiceJob::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as count')
        )
        ->where('created_at', '>=', Carbon::today()->subDays(6))
        ->groupBy('date')
        ->pluck('count', 'date');

        // Align counts with all dates (fill missing with 0)
        $jobCounts = $dates->map(fn ($date) => $jobs[$date] ?? 0);

        $labels = $dates->map(fn ($d) => Carbon::parse($d)->format('D'))->values();
        $data   = $jobCounts->values();


        return view('dashboard', compact(
            'todayBookings',
            'totalBookings',
            'completedJobs',
            'pendingJobs',
            'revenue',
            'labels',
            'data'
        ));
    }
}
