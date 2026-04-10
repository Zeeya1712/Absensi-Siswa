@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-1"><i class="fas fa-calendar-check me-2"></i>Detail Absensi</h2>
            <p class="text-muted mb-0">Informasi lengkap data absensi</p>
        </div>
        <div>
            <a href="{{ route('attendance.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
            <a href="{{ route('attendance.edit', $attendance->id) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>Edit
            </a>
            @if($attendance->dispensation)
            <a href="{{ route('dispensasi.show', $attendance->dispensation->id) }}" class="btn btn-primary">
                <i class="fas fa-file-signature me-2"></i>Lihat Dispensasi
            </a>
            @endif
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center py-4">
                <div class="avatar-lg bg-{{ $attendance->status == 'hadir' ? 'success' : ($attendance->status == 'alpha' ? 'danger' : ($attendance->status == 'sakit' ? 'warning' : ($attendance->status == 'dispen' ? 'primary' : 'info'))) }} text-white rounded-circle mx-auto mb-3">
                    @switch($attendance->status)
                        @case('hadir')
                            <i class="fas fa-check"></i>
                            @break
                        @case('sakit')
                            <i class="fas fa-user-injured"></i>
                            @break
                        @case('izin')
                            <i class="fas fa-file-signature"></i>
                            @break
                        @case('alpha')
                            <i class="fas fa-times"></i>
                            @break
                        @case('dispen')
                            <i class="fas fa-check-circle"></i>
                            @break
                    @endswitch
                </div>
                <h4>{{ $attendance->status === 'dispen' ? 'Dispensasi' : ucfirst($attendance->status) }}</h4>
                <p class="text-muted">
                    @switch($attendance->status)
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
                <span class="badge bg-{{ $attendance->status == 'hadir' ? 'success' : ($attendance->status == 'alpha' ? 'danger' : ($attendance->status == 'sakit' ? 'warning' : ($attendance->status == 'dispen' ? 'primary' : 'info'))) }}">
                    {{ date('d/m/Y', strtotime($attendance->date)) }}
                </span>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-4">
                    <i class="fas fa-user me-2 text-primary"></i>Informasi Siswa
                </h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-light-primary me-3">
                                <i class="fas fa-id-card text-primary"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">NIS</small>
                                <strong>{{ $attendance->student->nis }}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-light-primary me-3">
                                <i class="fas fa-user text-primary"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Nama</small>
                                <strong>{{ $attendance->student->name }}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-light-primary me-3">
                                <i class="fas fa-school text-primary"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Kelas</small>
                                <strong>{{ $attendance->student->class }}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-light-primary me-3">
                                <i class="fas fa-calendar text-primary"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Tanggal</small>
                                <strong>{{ date('d/m/Y', strtotime($attendance->date)) }}</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <h5 class="card-title mb-4 mt-4">
                    <i class="fas fa-clock me-2 text-primary"></i>Waktu Absensi
                </h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-light-success me-3">
                                <i class="fas fa-sign-in-alt text-success"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Jam Masuk</small>
                                <strong>{{ $attendance->time_in ?? '-' }}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-light-danger me-3">
                                <i class="fas fa-sign-out-alt text-danger"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Jam Keluar</small>
                                <strong>{{ $attendance->time_out ?? '-' }}</strong>
                            </div>
                        </div>
                    </div>
                </div>

                @if($attendance->note)
                <h5 class="card-title mb-4 mt-4">
                    <i class="fas fa-sticky-note me-2 text-primary"></i>Catatan
                </h5>
                <div class="alert alert-light">
                    <i class="fas fa-quote-left me-2 text-muted"></i>
                    {{ $attendance->note }}
                </div>
                @endif

                @if($attendance->dispensation)
                <h5 class="card-title mb-4 mt-4">
                    <i class="fas fa-file-signature me-2 text-primary"></i>Pengajuan Dispensasi Pulang Lebih Awal
                </h5>
                <div class="alert alert-light border">
                    <p class="mb-2">
                        <span class="fw-semibold">Status:</span>
                        @switch($attendance->dispensation->status)
                            @case('pending')
                                <span class="badge bg-warning text-dark">Menunggu Konfirmasi</span>
                                @break
                            @case('approved')
                                <span class="badge bg-success">Dispensasi Dikonfirmasi</span>
                                @break
                            @case('rejected')
                                <span class="badge bg-danger">Dispensasi Ditolak</span>
                                @break
                        @endswitch
                    </p>
                    <p class="mb-2"><span class="fw-semibold">Keterangan siswa:</span> {{ $attendance->dispensation->alasan }}</p>
                    @if($attendance->dispensation->catatan_admin)
                    <p class="mb-2"><span class="fw-semibold">Catatan guru:</span> {{ $attendance->dispensation->catatan_admin }}</p>
                    @endif
                    @if($attendance->dispensation->approvedBy)
                    <p class="mb-0 text-muted small">Diproses oleh {{ $attendance->dispensation->approvedBy->name }}</p>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<style>
.avatar-lg {
    width: 80px;
    height: 80px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    font-weight: 600;
}
.icon-box {
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
}
.bg-light-primary {
    background-color: #e8f4fd;
}
.bg-light-success {
    background-color: #e8f9f0;
}
.bg-light-danger {
    background-color: #fde8e8;
}
</style>
@endsection
