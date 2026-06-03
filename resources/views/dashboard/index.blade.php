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
        <div class="stat-card bg-primary position-relative overflow-hidden">
            <div class="stat-bg-icon"><i class="fas fa-users"></i></div>
            <div class="stat-content position-relative">
                <h5>Total Siswa</h5>
                <h2 class="counter" data-target="{{ $totalStudents }}">0</h2>
                <small><i class="fas fa-check-circle me-1"></i>Terverifikasi</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-success position-relative overflow-hidden">
            <div class="stat-bg-icon"><i class="fas fa-calendar-check"></i></div>
            <div class="stat-content position-relative">
                <h5>Absensi Hari Ini</h5>
                <h2 class="counter" data-target="{{ $todayAttendance }}">0</h2>
                <small><i class="fas fa-clock me-1"></i>{{ now()->format('H:i') }}</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-info position-relative overflow-hidden">
            <div class="stat-bg-icon"><i class="fas fa-calendar-alt"></i></div>
            <div class="stat-content position-relative">
                <h5>Absensi Bulan Ini</h5>
                <h2 class="counter" data-target="{{ $monthAttendance }}">0</h2>
                <small><i class="fas fa-calendar me-1"></i>{{ now()->locale('id')->format('F') }}</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-warning position-relative overflow-hidden">
            <div class="stat-bg-icon"><i class="fas fa-clipboard-list"></i></div>
            <div class="stat-content position-relative">
                <h5>Total Absensi</h5>
                <h2 class="counter" data-target="{{ $totalAttendance }}">0</h2>
                <small><i class="fas fa-chart-bar me-1"></i>Semua waktu</small>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions & Today's Summary -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="fas fa-bolt me-2 text-warning"></i>
                <h5 class="mb-0">Aksi Cepat</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('attendance.create') }}?date={{ now()->format('Y-m-d') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-user-plus me-2"></i>Absen Siswa Hari Ini
                    </a>
                    <a href="{{ route('students.create') }}" class="btn btn-outline-primary">
                        <i class="fas fa-user-plus me-2"></i>Tambah Siswa Baru
                    </a>
                    <a href="{{ route('dispensasi.index') }}" class="btn btn-outline-info">
                        <i class="fas fa-file-signature me-2"></i>Kelola Dispensasi
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <i class="fas fa-chart-pie me-2 text-primary"></i>
                    <h5 class="mb-0">Statistik Kehadiran Bulan Ini</h5>
                </div>
                <span class="badge bg-primary">{{ now()->locale('id')->format('F Y') }}</span>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-lg col-md-4 mb-3">
                        <div class="p-3 bg-success text-white rounded-lg position-relative overflow-hidden stat-box">
                            <div class="stat-icon-bg"><i class="fas fa-check"></i></div>
                            <h3 class="mb-1 stat-number">{{ $statusStats['hadir'] }}</h3>
                            <small class="text-white-50">Hadir</small>
                            <div class="progress mt-2" style="height: 4px; opacity: 0.5;">
                                <div class="progress-bar bg-white" style="width: {{ $monthAttendance > 0 ? ($statusStats['hadir'] / $monthAttendance * 100) : 0 }}%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg col-md-4 mb-3">
                        <div class="p-3 bg-warning text-dark rounded-lg position-relative overflow-hidden stat-box">
                            <div class="stat-icon-bg"><i class="fas fa-user-injured"></i></div>
                            <h3 class="mb-1 stat-number">{{ $statusStats['sakit'] }}</h3>
                            <small class="text-dark-50">Sakit</small>
                            <div class="progress mt-2" style="height: 4px; opacity: 0.5;">
                                <div class="progress-bar bg-dark" style="width: {{ $monthAttendance > 0 ? ($statusStats['sakit'] / $monthAttendance * 100) : 0 }}%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg col-md-4 mb-3">
                        <div class="p-3 bg-info text-white rounded-lg position-relative overflow-hidden stat-box">
                            <div class="stat-icon-bg"><i class="fas fa-file-signature"></i></div>
                            <h3 class="mb-1 stat-number">{{ $statusStats['izin'] }}</h3>
                            <small class="text-white-50">Izin</small>
                            <div class="progress mt-2" style="height: 4px; opacity: 0.5;">
                                <div class="progress-bar bg-white" style="width: {{ $monthAttendance > 0 ? ($statusStats['izin'] / $monthAttendance * 100) : 0 }}%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg col-md-4 mb-3">
                        <div class="p-3 bg-danger text-white rounded-lg position-relative overflow-hidden stat-box">
                            <div class="stat-icon-bg"><i class="fas fa-times"></i></div>
                            <h3 class="mb-1 stat-number">{{ $statusStats['alpha'] }}</h3>
                            <small class="text-white-50">Alpha</small>
                            <div class="progress mt-2" style="height: 4px; opacity: 0.5;">
                                <div class="progress-bar bg-white" style="width: {{ $monthAttendance > 0 ? ($statusStats['alpha'] / $monthAttendance * 100) : 0 }}%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg col-md-4 mb-3">
                        <div class="p-3 bg-primary text-white rounded-lg position-relative overflow-hidden stat-box">
                            <div class="stat-icon-bg"><i class="fas fa-check-circle"></i></div>
                            <h3 class="mb-1 stat-number">{{ $statusStats['dispen'] }}</h3>
                            <small class="text-white-50">Dispensasi</small>
                            <div class="progress mt-2" style="height: 4px; opacity: 0.5;">
                                <div class="progress-bar bg-white" style="width: {{ $monthAttendance > 0 ? ($statusStats['dispen'] / $monthAttendance * 100) : 0 }}%"></div>
                            </div>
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

@section('styles')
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
.stat-bg-icon {
    position: absolute;
    right: -10px;
    bottom: -10px;
    font-size: 4rem;
    opacity: 0.15;
    color: white;
}
.stat-content {
    z-index: 1;
}
.stat-box {
    transition: transform 0.3s, box-shadow 0.3s;
}
.stat-box:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}
.stat-icon-bg {
    position: absolute;
    right: -15px;
    bottom: -15px;
    font-size: 3.5rem;
    opacity: 0.15;
}
.stat-box:hover .stat-icon-bg {
    opacity: 0.25;
}
.stat-number {
    font-weight: 700;
}
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const counters = document.querySelectorAll('.counter');
    counters.forEach(counter => {
        const target = parseInt(counter.getAttribute('data-target'));
        const duration = 1000;
        const increment = target / (duration / 16);
        let current = 0;
        const updateCounter = () => {
            current += increment;
            if (current < target) {
                counter.textContent = Math.floor(current);
                requestAnimationFrame(updateCounter);
            } else {
                counter.textContent = target;
            }
        };
        updateCounter();
    });
});
</script>
@endsection
