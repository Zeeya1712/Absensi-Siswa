@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-1"><i class="fas fa-calendar-check me-2"></i>Absensi Saya</h2>
            <p class="text-muted mb-0">Histori kehadiran dan pengajuan dispensasi Anda</p>
        </div>
        <div class="text-end">
            <div class="text-muted small">
                <i class="fas fa-calendar me-1"></i>{{ now()->locale('id')->format('d F Y') }}
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card bg-primary position-relative overflow-hidden">
            <div class="stat-bg-icon"><i class="fas fa-calendar-check"></i></div>
            <div class="stat-content position-relative">
                <h5>Total Kehadiran</h5>
                <h2>{{ $stats['total'] }}</h2>
                <small><i class="fas fa-chart-line me-1"></i>Bulan ini</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-success position-relative overflow-hidden">
            <div class="stat-bg-icon"><i class="fas fa-check"></i></div>
            <div class="stat-content position-relative">
                <h5>Hadir</h5>
                <h2>{{ $stats['hadir'] }}</h2>
                <small><i class="fas fa-check-circle me-1"></i>Terverifikasi</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-warning position-relative overflow-hidden">
            <div class="stat-bg-icon"><i class="fas fa-user-injured"></i></div>
            <div class="stat-content position-relative">
                <h5>Sakit & Izin</h5>
                <h2>{{ $stats['sakit'] + $stats['izin'] }}</h2>
                <small><i class="fas fa-procedures me-1"></i>Dengan Surat</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-danger position-relative overflow-hidden">
            <div class="stat-bg-icon"><i class="fas fa-times"></i></div>
            <div class="stat-content position-relative">
                <h5>Alpha</h5>
                <h2>{{ $stats['alpha'] }}</h2>
                <small><i class="fas fa-exclamation-triangle me-1"></i>Tanpa Keterangan</small>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex flex-wrap gap-3 align-items-center">
                    <span class="fw-semibold text-muted"><i class="fas fa-bolt me-2 text-warning"></i>Aksi Cepat:</span>
                    <a href="{{ route('siswa.dispensasi.request') }}" class="btn btn-primary">
                        <i class="fas fa-file-signature me-2"></i>Ajukan Pulang Lebih Awal
                    </a>
                    <a href="{{ route('siswa.dispensasi') }}" class="btn btn-outline-primary">
                        <i class="fas fa-history me-2"></i>Lihat Riwayat Dispensasi
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label"><i class="fas fa-calendar me-2"></i>Pilih Bulan</label>
                <select name="month" class="form-select">
                    <option value="">Semua Bulan</option>
                    @for($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" {{ request('month') == $i ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($i)->locale('id')->format('F') }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-1"></i>Filter
                </button>
            </div>
            @if(request('month'))
            <div class="col-md-2">
                <a href="{{ route('siswa.attendance') }}" class="btn btn-outline-secondary w-100">
                    <i class="fas fa-redo me-1"></i>Reset
                </a>
            </div>
            @endif
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Tanggal</th>
                        <th>Status Absensi</th>
                        <th>Status Dispensasi</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $attendance)
                    @php
                        $dispensation = $attendance->dispensation;
                    @endphp
                    <tr>
                        <td class="ps-4">{{ $loop->iteration }}</td>
                        <td>
                            <span class="badge bg-light text-dark">
                                {{ \Carbon\Carbon::parse($attendance->date)->locale('id')->format('d F Y') }}
                            </span>
                        </td>
                        <td>
                            @switch($attendance->status)
                                @case('hadir')
                                    <span class="badge bg-success">Hadir</span>
                                    @break
                                @case('sakit')
                                    <span class="badge bg-warning text-dark">Sakit</span>
                                    @break
                                @case('izin')
                                    <span class="badge bg-info">Izin</span>
                                    @break
                                @case('alpha')
                                    <span class="badge bg-danger">Alpha</span>
                                    @break
                                @case('dispen')
                                    <span class="badge bg-primary">Dispensasi</span>
                                    @break
                            @endswitch
                        </td>
                        <td>
                            @if(!$dispensation)
                                <span class="badge bg-secondary">Belum Diajukan</span>
                            @else
                                @switch($dispensation->status)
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
                            @endif
                        </td>
                        <td>
                            @if($dispensation)
                                <div class="small mb-1">
                                    <span class="fw-semibold">Keterangan siswa:</span>
                                    {{ $dispensation->alasan }}
                                </div>
                                @if($dispensation->catatan_admin)
                                <div class="small text-muted">
                                    <span class="fw-semibold">Catatan guru:</span>
                                    {{ $dispensation->catatan_admin }}
                                </div>
                                @endif
                            @else
                                {{ $attendance->note ?? '-' }}
                            @endif
                        </td>
                        <td>
                            @if($attendance->status === 'hadir' && !$dispensation)
                                <a href="{{ route('siswa.dispensasi.create', $attendance->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-file-signature me-1"></i>Ajukan Pulang Lebih Awal
                                </a>
                            @elseif($dispensation)
                                <a href="{{ route('siswa.dispensasi') }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye me-1"></i>Lihat Pengajuan
                                </a>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="fas fa-inbox fa-2x mb-2"></i>
                            <p>Tidak ada data absensi</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if($attendances->hasPages())
<div class="mt-4">
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center">
            {{ $attendances->links() }}
        </ul>
    </nav>
</div>
@endif
@endsection
