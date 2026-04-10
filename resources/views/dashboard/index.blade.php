@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-1"><i class="fas fa-chart-line me-2"></i>Dashboard</h2>
            <p class="text-muted mb-0">Selamat datang di sistem absensi siswa</p>
        </div>
        <div class="text-muted">
            <i class="fas fa-calendar me-1"></i>{{ now()->locale('id')->format('d F Y') }}
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card bg-primary position-relative">
            <div class="icon"><i class="fas fa-users"></i></div>
            <h5>Total Siswa</h5>
            <h2>{{ $totalStudents }}</h2>
            <small><i class="fas fa-arrow-up me-1"></i>Terverifikasi</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-success position-relative">
            <div class="icon"><i class="fas fa-calendar-check"></i></div>
            <h5>Absensi Hari Ini</h5>
            <h2>{{ $todayAttendance }}</h2>
            <small><i class="fas fa-clock me-1"></i>{{ now()->format('H:i') }}</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-info position-relative">
            <div class="icon"><i class="fas fa-calendar-alt"></i></div>
            <h5>Absensi Bulan Ini</h5>
            <h2>{{ $monthAttendance }}</h2>
            <small><i class="fas fa-calendar me-1"></i>{{ now()->locale('id')->format('F') }}</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-warning position-relative">
            <div class="icon"><i class="fas fa-clipboard-list"></i></div>
            <h5>Total Absensi</h5>
            <h2>{{ $totalAttendance }}</h2>
            <small><i class="fas fa-chart-bar me-1"></i>Semua waktu</small>
        </div>
    </div>
</div>

<!-- Status Statistics -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <i class="fas fa-chart-pie me-2 text-primary"></i>
                <h5 class="mb-0">Statistik Kehadiran Bulan Ini</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-lg col-md-4 mb-3">
                        <div class="p-4 bg-success text-white rounded-lg position-relative overflow-hidden">
                            <div class="position-absolute" style="right: -20px; top: -20px; opacity: 0.2;">
                                <i class="fas fa-check fa-4x"></i>
                            </div>
                            <h2 class="mb-1">{{ $statusStats['hadir'] }}</h2>
                            <small class="text-white-50"><i class="fas fa-check-circle me-1"></i>Hadir</small>
                        </div>
                    </div>
                    <div class="col-lg col-md-4 mb-3">
                        <div class="p-4 bg-warning text-dark rounded-lg position-relative overflow-hidden">
                            <div class="position-absolute" style="right: -20px; top: -20px; opacity: 0.2;">
                                <i class="fas fa-user-injured fa-4x"></i>
                            </div>
                            <h2 class="mb-1">{{ $statusStats['sakit'] }}</h2>
                            <small class="text-dark-50"><i class="fas fa-procedures me-1"></i>Sakit</small>
                        </div>
                    </div>
                    <div class="col-lg col-md-4 mb-3">
                        <div class="p-4 bg-info text-white rounded-lg position-relative overflow-hidden">
                            <div class="position-absolute" style="right: -20px; top: -20px; opacity: 0.2;">
                                <i class="fas fa-envelope fa-4x"></i>
                            </div>
                            <h2 class="mb-1">{{ $statusStats['izin'] }}</h2>
                            <small class="text-white-50"><i class="fas fa-file-signature me-1"></i>Izin</small>
                        </div>
                    </div>
                    <div class="col-lg col-md-4 mb-3">
                        <div class="p-4 bg-danger text-white rounded-lg position-relative overflow-hidden">
                            <div class="position-absolute" style="right: -20px; top: -20px; opacity: 0.2;">
                                <i class="fas fa-times fa-4x"></i>
                            </div>
                            <h2 class="mb-1">{{ $statusStats['alpha'] }}</h2>
                            <small class="text-white-50"><i class="fas fa-user-times me-1"></i>Alpha</small>
                        </div>
                    </div>
                    <div class="col-lg col-md-4 mb-3">
                        <div class="p-4 bg-primary text-white rounded-lg position-relative overflow-hidden">
                            <div class="position-absolute" style="right: -20px; top: -20px; opacity: 0.2;">
                                <i class="fas fa-check-circle fa-4x"></i>
                            </div>
                            <h2 class="mb-1">{{ $statusStats['dispen'] }}</h2>
                            <small class="text-white-50"><i class="fas fa-file-signature me-1"></i>Dispen</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Attendances -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <i class="fas fa-history me-2 text-primary"></i>
                    <h5 class="mb-0">Absensi Terbaru</h5>
                </div>
                <a href="{{ route('attendance.index') }}" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-eye me-1"></i>Lihat Semua
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4"><i class="fas fa-calendar me-2"></i>Tanggal</th>
                                <th><i class="fas fa-id-card me-2"></i>NIS</th>
                                <th><i class="fas fa-user me-2"></i>Nama</th>
                                <th><i class="fas fa-school me-2"></i>Kelas</th>
                                <th><i class="fas fa-info-circle me-2"></i>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentAttendances as $attendance)
                            <tr>
                                <td class="ps-4">
                                    <span class="badge bg-light text-dark">
                                        <i class="fas fa-calendar me-1"></i>
                                        {{ date('d/m/Y', strtotime($attendance->date)) }}
                                    </span>
                                </td>
                                <td><code>{{ $attendance->student->nis }}</code></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary text-white rounded-circle me-2">
                                            {{ strtoupper(substr($attendance->student->name, 0, 1)) }}
                                        </div>
                                        {{ $attendance->student->name }}
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $attendance->student->class }}</span>
                                </td>
                                <td>
                                    @switch($attendance->status)
                                        @case('hadir')
                                            <span class="badge bg-success"><i class="fas fa-check me-1"></i>Hadir</span>
                                            @break
                                        @case('sakit')
                                            <span class="badge bg-warning text-dark"><i class="fas fa-user-injured me-1"></i>Sakit</span>
                                            @break
                                        @case('izin')
                                            <span class="badge bg-info"><i class="fas fa-file-signature me-1"></i>Izin</span>
                                            @break
                                        @case('alpha')
                                            <span class="badge bg-danger"><i class="fas fa-times me-1"></i>Alpha</span>
                                            @break
                                        @case('dispen')
                                            <span class="badge bg-primary"><i class="fas fa-check-circle me-1"></i>Dispen</span>
                                            @break
                                    @endswitch
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <p class="text-muted mb-0">Belum ada absensi</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<style>
.avatar-sm {
    width: 32px;
    height: 32px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 600;
}
</style>
@endsection
