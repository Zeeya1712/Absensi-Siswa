@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-1"><i class="fas fa-file-signature me-2"></i>Ajukan Dispensasi</h2>
            <p class="text-muted mb-0">Ajukan dispensasi untuk absensi siswa</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('dispensasi.store', $attendance->id) }}">
            @csrf
            <div class="mb-3">
                <label class="form-label"><i class="fas fa-user me-2"></i>Siswa</label>
                <input type="text" class="form-control" value="{{ $attendance->student->name }} ({{ $attendance->student->nis }})" readonly>
            </div>
            <div class="mb-3">
                <label class="form-label"><i class="fas fa-calendar me-2"></i>Tanggal Absensi</label>
                <input type="text" class="form-control" value="{{ date('d/m/Y', strtotime($attendance->date)) }}" readonly>
            </div>
            <div class="mb-3">
                <label class="form-label"><i class="fas fa-info-circle me-2"></i>Status Absensi</label>
                <input type="text" class="form-control" value="{{ $attendance->status }}" readonly>
            </div>
            <div class="mb-3">
                <label class="form-label"><i class="fas fa-comment me-2"></i>Alasan Dispensasi <span class="text-danger">*</span></label>
                <textarea name="alasan" class="form-control @error('alasan') is-invalid @enderror" rows="4" required placeholder="Masukkan alasan dispensasi...">{{ old('alasan') }}</textarea>
                @error('alasan')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-paper-plane me-2"></i>Kirim
                </button>
                <a href="{{ route('attendance.show', $attendance->id) }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection