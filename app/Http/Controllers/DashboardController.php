<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();
        $totalAttendance = Attendance::count();

        // Get today's attendance
        $todayAttendance = Attendance::whereDate('date', Carbon::today())->count();

        // Get this month's attendance
        $monthAttendance = Attendance::whereMonth('date', Carbon::now()->month)
            ->whereYear('date', Carbon::now()->year)
            ->count();

        // Recent attendance records
        $recentAttendances = Attendance::with('student')
            ->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Attendance statistics by status this month
        $statusStats = Attendance::whereMonth('date', Carbon::now()->month)
            ->whereYear('date', Carbon::now()->year)
            ->select('status')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $statusStats += [
            'hadir' => 0,
            'sakit' => 0,
            'izin' => 0,
            'alpha' => 0,
            'dispen' => 0,
        ];

        return view('dashboard.index', compact(
            'totalStudents',
            'totalAttendance',
            'todayAttendance',
            'monthAttendance',
            'recentAttendances',
            'statusStats'
        ));
    }
}
