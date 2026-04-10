<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Dispensation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DispensationController extends Controller
{
    public function index(Request $request)
    {
        $query = Dispensation::with(['attendance.student', 'approvedBy']);

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $dispensasi = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('dispensasi.index', compact('dispensasi'));
    }

    public function create(Attendance $attendance)
    {
        return view('dispensasi.create', compact('attendance'));
    }

    public function store(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'alasan' => 'required|string',
        ]);

        Dispensation::create([
            'attendance_id' => $attendance->id,
            'alasan' => $validated['alasan'],
        ]);

        return redirect()->route('attendance.show', $attendance)->with('success', 'Dispensasi berhasil diajukan');
    }

    public function show(Dispensation $dispensation)
    {
        $dispensation->load(['attendance.student', 'approvedBy']);

        return view('dispensasi.show', compact('dispensation'));
    }

    public function update(Request $request, Dispensation $dispensation)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
            'catatan_admin' => 'nullable|string',
        ]);

        if ($dispensation->status !== 'pending') {
            return redirect()->route('dispensasi.index')->with('error', 'Dispensasi ini sudah diproses sebelumnya');
        }

        $dispensation->update([
            'status' => $validated['status'],
            'catatan_admin' => $validated['catatan_admin'] ?? null,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        if ($validated['status'] === 'approved') {
            $dispensation->attendance->update(['status' => 'dispen']);
        }

        return redirect()->route('dispensasi.index')->with('success', 'Dispensasi berhasil diproses');
    }
}
