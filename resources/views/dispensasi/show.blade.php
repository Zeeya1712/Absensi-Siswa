@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-1"><i class="fas fa-file-signature me-2"></i>Detail Dispensasi</h2>
            <p class="text-muted mb-0">Lihat keterangan siswa untuk pengajuan pulang lebih awal dan proses dispensasinya</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-user me-2"></i>Informasi Siswa</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted"><i class="fas fa-id-card me-2"></i>NIS</label>
                        <p class="mb-0 fw-bold">{{ $dispensation->attendance->student->nis }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted"><i class="fas fa-user me-2"></i>Nama</label>
                        <p class="mb-0 fw-bold">{{ $dispensation->attendance->student->name }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted"><i class="fas fa-school me-2"></i>Kelas</label>
                        <p class="mb-0 fw-bold">{{ $dispensation->attendance->student->class }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted"><i class="fas fa-calendar me-2"></i>Tanggal Absensi</label>
                        <p class="mb-0 fw-bold">{{ date('d/m/Y', strtotime($dispensation->attendance->date)) }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted"><i class="fas fa-info-circle me-2"></i>Status Absensi Saat Ini</label>
                        <p class="mb-0 fw-bold">
                            @switch($dispensation->attendance->status)
                                @case('hadir')
                                    Hadir
                                    @break
                                @case('sakit')
                                    Sakit
                                    @break
                                @case('izin')
                                    Izin
                                    @break
                                @case('alpha')
                                    Alpha
                                    @break
                                @case('dispen')
                                    Dispensasi
                                    @break
                            @endswitch
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-comment me-2"></i>Keterangan Pulang Lebih Awal</h5>
            </div>
            <div class="card-body">
                <p>{{ $dispensation->alasan }}</p>
            </div>
        </div>

        @if($dispensation->status === 'pending')
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-check-circle me-2"></i>Proses Dispensasi</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('dispensasi.update', $dispensation->id) }}">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label"><i class="fas fa-info-circle me-2"></i>Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="">Pilih Status</option>
                            <option value="approved">Konfirmasi Dispensasi</option>
                            <option value="rejected">Tolak Dispensasi</option>
                        </select>
                        @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="fas fa-sticky-note me-2"></i>Catatan Admin</label>
                        <textarea name="catatan_admin" class="form-control @error('catatan_admin') is-invalid @enderror" rows="3" placeholder="Tambahkan catatan...">{{ old('catatan_admin') }}</textarea>
                        @error('catatan_admin')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Simpan
                    </button>
                    <a href="{{ route('dispensasi.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                </form>
            </div>
        </div>
        @else
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Status Dispensasi</h5>
            </div>
            <div class="card-body">
                @switch($dispensation->status)
                    @case('approved')
                        <span class="badge bg-success"><i class="fas fa-check me-1"></i>Dispensasi Dikonfirmasi</span>
                        @break
                    @case('rejected')
                        <span class="badge bg-danger"><i class="fas fa-times me-1"></i>Dispensasi Ditolak</span>
                        @break
                    @default
                        <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i>Menunggu Konfirmasi</span>
                @endswitch
                @if($dispensation->catatan_admin)
                <div class="mt-3">
                    <label class="form-label text-muted"><i class="fas fa-sticky-note me-2"></i>Catatan Guru</label>
                    <p>{{ $dispensation->catatan_admin }}</p>
                </div>
                @endif
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('dispensasi.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
        @endif
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Riwayat</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label text-muted">Diajukan</label>
                    <p class="mb-0">{{ date('d/m/Y H:i', strtotime($dispensation->created_at)) }}</p>
                </div>
                @if($dispensation->approved_at)
                <div class="mb-3">
                    <label class="form-label text-muted">Diproses Oleh</label>
                    <p class="mb-0">{{ $dispensation->approvedBy?->name ?? '-' }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted">Diproses</label>
                    <p class="mb-0">{{ date('d/m/Y H:i', strtotime($dispensation->approved_at)) }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
