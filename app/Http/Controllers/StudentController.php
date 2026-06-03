<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::query();

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('nis', 'like', '%' . $search . '%');
            });
        }

        if ($request->has('class') && $request->class) {
            $query->where('class', $request->class);
        }

        if ($request->has('gender') && $request->gender) {
            $query->where('gender', $request->gender);
        }

        $students = $query->orderBy('name')->paginate(20)->appends($request->query());
        $classes = Student::distinct()->pluck('class')->filter()->values();

        return view('students.index', compact('students', 'classes'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => 'required|unique:students',
            'name' => 'required',
            'class' => 'required',
            'email' => 'nullable|email',
            'phone' => 'nullable',
            'address' => 'nullable',
            'gender' => 'required|in:L,P',
            'birth_date' => 'nullable|date',
            'create_account' => 'nullable|boolean',
        ]);

        $createAccount = $request->boolean('create_account');

        $student = Student::create([
            'nis' => $validated['nis'],
            'name' => $validated['name'],
            'class' => $validated['class'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'gender' => $validated['gender'],
            'birth_date' => $validated['birth_date'] ?? null,
        ]);

        if ($createAccount && $validated['email']) {
            $tempPassword = Str::random(8);
            
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($tempPassword),
                'role' => 'siswa',
                'student_id' => $student->id,
            ]);

            session()->flash('account_created', [
                'email' => $validated['email'],
                'password' => $tempPassword,
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json($student, 201);
        }

        return redirect()->route('students.index')->with('success', 'Siswa berhasil ditambahkan');
    }

    public function show(Student $student, Request $request)
    {
        $query = Attendance::where('student_id', $student->id);

        $filter = $request->get('filter', 'all');
        
        switch ($filter) {
            case 'bulan':
                $query->whereMonth('date', now()->month)
                     ->whereYear('date', now()->year);
                break;
            case 'minggu':
                $query->whereBetween('date', [now()->startOfWeek(), now()->endOfWeek()]);
                break;
        }

        $attendances = $query->orderByDesc('date')->paginate(10)->appends($request->query());

        return view('students.show', compact('student', 'attendances'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'nis' => 'required|unique:students,nis,' . $student->id,
            'name' => 'required',
            'class' => 'required',
            'email' => 'nullable|email',
            'phone' => 'nullable',
            'address' => 'nullable',
            'gender' => 'required|in:L,P',
            'birth_date' => 'nullable|date',
        ]);

        $student->update($validated);

        return redirect()->route('students.index')->with('success', 'Siswa berhasil diperbarui');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Siswa berhasil dihapus');
    }

    public function updatePassword(Request $request, Student $student)
    {
        $validated = $request->validate([
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        if (!$student->user) {
            return back()->with('error', 'Siswa ini belum memiliki akun pengguna. Silakan buat akun terlebih dahulu.');
        }

        $student->user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Password siswa berhasil diubah');
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');

        $students = Student::where('name', 'like', '%' . $query . '%')
            ->orWhere('nis', 'like', '%' . $query . '%')
            ->orWhere('class', 'like', '%' . $query . '%')
            ->limit(20)
            ->get(['id', 'nis', 'name', 'class']);

        return response()->json($students);
    }
}
