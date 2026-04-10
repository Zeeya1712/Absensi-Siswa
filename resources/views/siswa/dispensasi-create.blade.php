@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-1"><i class="fas fa-file-signature me-2"></i>Ajukan Dispensasi</h2>
            <p class="text-muted mb-0">Ajukan izin pulang lebih awal ke guru untuk diproses</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('siswa.dispensasi.store', $attendance->id) }}">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label"><i class="fas fa-calendar me-2"></i>Tanggal Absensi</label>
                    <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($attendance->date)->locale('id')->format('d F Y') }}" readonly>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label"><i class="fas fa-info-circle me-2"></i>Status Absensi Saat Ini</label>
                    <input type="text" class="form-control" value="Hadir" readonly>
                </div>
            </div>
            @if($attendance->note)
            <div class="mb-3">
                <label class="form-label"><i class="fas fa-sticky-note me-2"></i>Catatan Absensi</label>
                <textarea class="form-control" rows="2" readonly>{{ $attendance->note }}</textarea>
            </div>
            @endif
            <div class="mb-3">
                <label class="form-label"><i class="fas fa-comment me-2"></i>Keterangan Pulang Lebih Awal <span class="text-danger">*</span></label>
                <textarea name="alasan" class="form-control @error('alasan') is-invalid @enderror" rows="5" maxlength="1000" required placeholder="Tuliskan alasan mengapa Anda perlu pulang lebih awal...">{{ old('alasan') }}</textarea>
                @error('alasan')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">Keterangan ini akan dibaca guru sebelum pengajuan pulang lebih awal dikonfirmasi atau ditolak.</small>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-paper-plane me-2"></i>Ajukan ke Guru
                </button>
                <a href="{{ route('siswa.attendance') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
