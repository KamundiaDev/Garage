<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Service;
use App\Models\ServiceJob;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index() {
        $today = Carbon::today();

        $todayBookings = ServiceJob::whereDate('created_at', $today)->count();
        $totalBookings = ServiceJob::count();
        $completedJobs = ServiceJob::where('status', 'completed')->count();
        $pendingJobs = ServiceJob::whereIn('status', ['pending', 'in_progress'])->count();
        $revenue = Invoice::sum('total');

        return view('dashboard', compact(
            'todayBookings',
            'totalBookings',
            'completedJobs',
            'pendingJobs',
            'revenue'
        ));
    }
}
