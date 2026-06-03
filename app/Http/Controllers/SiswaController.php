<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Dispensation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    public function myAttendance(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->student) {
            return redirect()->route('dashboard')->with('error', 'Akun belum terhubung dengan data siswa');
        }

        $query = Attendance::with('dispensation')->where('student_id', $user->student_id);

        if ($request->has('month') && $request->month) {
            $query->whereMonth('date', $request->month)->whereYear('date', date('Y'));
        }

        $attendances = $query->orderBy('date', 'desc')->paginate(30);

        $statsQuery = Attendance::where('student_id', $user->student_id)
            ->whereMonth('date', date('m'))
            ->whereYear('date', date('Y'));
        
        $stats = [
            'total' => (clone $statsQuery)->count(),
            'hadir' => (clone $statsQuery)->where('status', 'hadir')->count(),
            'sakit' => (clone $statsQuery)->where('status', 'sakit')->count(),
            'izin' => (clone $statsQuery)->where('status', 'izin')->count(),
            'alpha' => (clone $statsQuery)->where('status', 'alpha')->count(),
            'dispen' => (clone $statsQuery)->where('status', 'dispen')->count(),
        ];

        return view('siswa.attendance', compact('attendances', 'stats'));
    }

    public function myDispensasi(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->student) {
            return redirect()->route('dashboard')->with('error', 'Akun belum terhubung dengan data siswa');
        }

        $query = Dispensation::whereHas('attendance', function ($q) use ($user) {
            $q->where('student_id', $user->student_id);
        })->with(['attendance', 'approvedBy']);

        $dispensasi = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('siswa.dispensasi', compact('dispensasi'));
    }

    public function requestDispensasi()
    {
        $user = Auth::user();

        if (!$user->student) {
            return redirect()->route('dashboard')->with('error', 'Akun belum terhubung dengan data siswa');
        }

        $eligibleAttendances = Attendance::with('dispensation')
            ->where('student_id', $user->student_id)
            ->where('status', 'hadir')
            ->whereDoesntHave('dispensation')
            ->orderBy('date', 'desc')
            ->get();

        return view('siswa.dispensasi-request', compact('eligibleAttendances'));
    }

    public function createDispensasi(Attendance $attendance)
    {
        $user = Auth::user();

        if (!$user->student || $attendance->student_id !== $user->student_id) {
            return redirect()->route('siswa.attendance')->with('error', 'Akses ditolak');
        }

        $attendance->load('dispensation');

        if ($attendance->status !== 'hadir') {
            return redirect()->route('siswa.attendance')->with('error', 'Dispensasi pulang lebih awal hanya bisa diajukan untuk absensi yang masih berstatus hadir');
        }

        if ($attendance->dispensation) {
            return redirect()->route('siswa.dispensasi')->with('error', 'Dispensasi untuk absensi ini sudah pernah diajukan');
        }

        return view('siswa.dispensasi-create', compact('attendance'));
    }

    public function storeDispensasi(Request $request, Attendance $attendance)
    {
        $user = Auth::user();

        if (!$user->student || $attendance->student_id !== $user->student_id) {
            return redirect()->route('siswa.attendance')->with('error', 'Akses ditolak');
        }

        $validated = $request->validate([
            'alasan' => 'required|string|max:1000',
        ]);

        $attendance->load('dispensation');

        if ($attendance->status !== 'hadir') {
            return redirect()->route('siswa.attendance')->with('error', 'Dispensasi pulang lebih awal hanya bisa diajukan untuk absensi yang masih berstatus hadir');
        }

        if ($attendance->dispensation) {
            return redirect()->route('siswa.dispensasi')->with('error', 'Dispensasi sudah pernah diajukan untuk absensi ini');
        }

        Dispensation::create([
            'attendance_id' => $attendance->id,
            'alasan' => $validated['alasan'],
        ]);

        return redirect()->route('siswa.dispensasi')->with('success', 'Dispensasi berhasil diajukan');
    }
}
