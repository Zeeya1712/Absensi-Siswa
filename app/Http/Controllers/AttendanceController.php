<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Attendance::with(['student', 'dispensation']);

        if ($request->has('date') && $request->date) {
            $query->whereDate('date', $request->date);
        }

        if ($request->has('student_id') && $request->student_id) {
            $query->where('student_id', $request->student_id);
        }

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $attendances = $query->orderBy('date', 'desc')->orderBy('student_id')->paginate(20);
        $students = Student::all();

        return view('attendance.index', compact('attendances', 'students'));
    }

    public function create()
    {
        $students = Student::all();
        return view('attendance.create', compact('students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'date' => 'required|date',
            'time_in' => 'nullable',
            'time_out' => 'nullable',
            'status' => 'required|in:hadir,sakit,izin,alpha,dispen',
            'note' => 'nullable',
        ]);

        Attendance::create($validated);

        return redirect()->route('attendance.index')->with('success', 'Absensi berhasil ditambahkan');
    }

    public function show(Attendance $attendance)
    {
        $attendance->load(['student', 'dispensation.approvedBy']);

        return view('attendance.show', compact('attendance'));
    }

    public function edit(Attendance $attendance)
    {
        $students = Student::all();
        return view('attendance.edit', compact('attendance', 'students'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'date' => 'required|date',
            'time_in' => 'nullable',
            'time_out' => 'nullable',
            'status' => 'required|in:hadir,sakit,izin,alpha,dispen',
            'note' => 'nullable',
        ]);

        $attendance->update($validated);

        return redirect()->route('attendance.index')->with('success', 'Absensi berhasil diperbarui');
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();
        return redirect()->route('attendance.index')->with('success', 'Absensi berhasil dihapus');
    }

    public function bulkStore(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'attendance' => 'required|array',
        ]);

        foreach ($request->attendance as $studentId => $data) {
            Attendance::updateOrCreate(
                ['student_id' => $studentId, 'date' => $request->date],
                [
                    'status' => $data['status'],
                    'note' => $data['note'] ?? null,
                ]
            );
        }

        return redirect()->route('attendance.index')->with('success', 'Absensi massal berhasil disimpan');
    }

    public function requestDispensation(Request $request, Attendance $attendance)
    {
        $request->validate([
            'dispensation_note' => 'required|string|min:10',
        ]);

        $attendance->update([
            'status' => 'dispen',
            'dispensation_status' => 'pending',
            'dispensation_note' => $request->dispensation_note,
        ]);

        return redirect()->back()->with('success', 'Pengajuan dispensasi berhasil dikirim');
    }

    public function processDispensation(Request $request, Attendance $attendance)
    {
        $request->validate([
            'dispensation_status' => 'required|in:approved,rejected',
            'dispensation_note' => 'nullable|string',
        ]);

        $attendance->update([
            'dispensation_status' => $request->dispensation_status,
            'dispensation_processed_at' => now(),
            'processed_by' => auth()->id(),
        ]);

        $message = $request->dispensation_status == 'approved' 
            ? 'Dispensasi berhasil disetujui' 
            : 'Dispensasi berhasil ditolak';

        return redirect()->back()->with('success', $message);
    }

    public function pendingDispensations()
    {
        $dispensations = Attendance::where('dispensation_status', 'pending')
            ->with('student')
            ->orderBy('date', 'desc')
            ->paginate(20);

        return view('attendance.dispensations', compact('dispensations'));
    }
}
