@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-1"><i class="fas fa-file-signature me-2"></i>Riwayat Dispensasi</h2>
            <p class="text-muted mb-0">Pengajuan dispensasi pulang lebih awal Anda</p>
        </div>
        <div class="text-end">
            <div class="text-muted small">
                <i class="fas fa-calendar me-1"></i>{{ now()->locale('id')->format('d F Y') }}
            </div>
        </div>
    </div>
</div>

<!-- Stats Summary -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="stat-card bg-warning position-relative overflow-hidden">
            <div class="stat-bg-icon"><i class="fas fa-clock"></i></div>
            <div class="stat-content position-relative">
                <h5>Menunggu</h5>
                <h2>{{ $dispensasi->where('status', 'pending')->count() }}</h2>
                <small><i class="fas fa-hourglass-half me-1"></i>Konfirmasi</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card bg-success position-relative overflow-hidden">
            <div class="stat-bg-icon"><i class="fas fa-check"></i></div>
            <div class="stat-content position-relative">
                <h5>Disetujui</h5>
                <h2>{{ $dispensasi->where('status', 'approved')->count() }}</h2>
                <small><i class="fas fa-check-circle me-1"></i>Dikonfirmasi</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card bg-danger position-relative overflow-hidden">
            <div class="stat-bg-icon"><i class="fas fa-times"></i></div>
            <div class="stat-content position-relative">
                <h5>Ditolak</h5>
                <h2>{{ $dispensasi->where('status', 'rejected')->count() }}</h2>
                <small><i class="fas fa-ban me-1"></i>Tidak Disetujui</small>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="card mb-4 border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex flex-wrap gap-3 align-items-center">
            <span class="fw-semibold text-muted"><i class="fas fa-bolt me-2 text-warning"></i>Aksi:</span>
            <a href="{{ route('siswa.dispensasi.request') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Ajukan Baru
            </a>
            <a href="{{ route('siswa.attendance') }}" class="btn btn-outline-primary">
                <i class="fas fa-calendar-check me-2"></i>Lihat Absensi
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Tanggal Absensi</th>
                        <th>Status Absensi</th>
                        <th>Keterangan Siswa</th>
                        <th>Status Dispensasi</th>
                        <th>Catatan Guru</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dispensasi as $item)
                    <tr>
                        <td class="ps-4">{{ $loop->iteration }}</td>
                        <td>
                            <span class="badge bg-light text-dark">
                                {{ \Carbon\Carbon::parse($item->attendance->date)->locale('id')->format('d F Y') }}
                            </span>
                        </td>
                        <td>
                            @switch($item->attendance->status)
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
                            <span class="text-truncate d-inline-block" style="max-width: 200px;" title="{{ $item->alasan }}">
                                {{ $item->alasan }}
                            </span>
                        </td>
                        <td>
                            @switch($item->status)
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
                        </td>
                        <td>{{ $item->catatan_admin ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="fas fa-inbox fa-2x mb-2"></i>
                            <p>Belum ada pengajuan dispensasi</p>
                            <a href="{{ route('siswa.dispensasi.request') }}" class="btn btn-primary btn-sm">Ajukan Pulang Lebih Awal</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if($dispensasi->hasPages())
<div class="mt-4">
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center">
            {{ $dispensasi->links() }}
        </ul>
    </nav>
</div>
@endif
@endsection
