<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportsController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        $class = $request->get('class');

        $students = Student::when($class, fn($q) => $q->where('class', $class))
            ->orderBy('class')
            ->orderBy('name')
            ->get();

        $attendanceData = Attendance::whereBetween('date', [$startDate, $endDate])
            ->when($class, fn($q) => $q->whereHas('student', fn($sq) => $sq->where('class', $class)))
            ->get()
            ->groupBy('student_id');

        $reportData = $students->map(function ($student) use ($attendanceData) {
            $records = $attendanceData->get($student->id, collect());
            $present = $records->where('status', 'hadir')->count();
            $sick = $records->where('status', 'sakit')->count();
            $permit = $records->where('status', 'izin')->count();
            $absent = $records->where('status', 'alpha')->count();
            $dispensation = $records->where('status', 'dispen')->count();
            $total = $records->count();

            return (object) [
                'student' => $student,
                'present' => $present,
                'sick' => $sick,
                'permit' => $permit,
                'absent' => $absent,
                'dispensation' => $dispensation,
                'total' => $total,
                'percentage' => $total > 0 ? round(($present / $total) * 100, 1) : 0,
            ];
        });

        $classes = Student::distinct()->pluck('class')->filter()->values();

        return view('reports.index', compact('reportData', 'startDate', 'endDate', 'classes', 'class'));
    }

    public function export(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        $class = $request->get('class');

        $students = Student::when($class, fn($q) => $q->where('class', $class))
            ->orderBy('class')
            ->orderBy('name')
            ->get();

        $attendanceData = Attendance::whereBetween('date', [$startDate, $endDate])
            ->when($class, fn($q) => $q->whereHas('student', fn($sq) => $sq->where('class', $class)))
            ->get()
            ->groupBy('student_id');

        $filename = 'laporan_absensi_' . $startDate . '_' . $endDate . '.csv';
        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => 'attachment; filename="' . $filename . '"'];

        $callback = function() use ($students, $attendanceData) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['NIS', 'Nama', 'Kelas', 'Hadir', 'Sakit', 'Izin', 'Alpha', 'Dispen', 'Total', 'Persentase']);

            foreach ($students as $student) {
                $records = $attendanceData->get($student->id, collect());
                $present = $records->where('status', 'hadir')->count();
                $sick = $records->where('status', 'sakit')->count();
                $permit = $records->where('status', 'izin')->count();
                $absent = $records->where('status', 'alpha')->count();
                $dispensation = $records->where('status', 'dispen')->count();
                $total = $records->count();
                $percentage = $total > 0 ? round(($present / $total) * 100, 1) : 0;

                fputcsv($handle, [
                    $student->nis,
                    $student->name,
                    $student->class,
                    $present,
                    $sick,
                    $permit,
                    $absent,
                    $dispensation,
                    $total,
                    $percentage . '%'
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
