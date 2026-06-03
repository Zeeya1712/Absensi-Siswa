@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-1"><i class="fas fa-user me-2"></i>Detail Siswa</h2>
            <p class="text-muted mb-0">Informasi lengkap data siswa</p>
        </div>
        <div>
            <a href="{{ route('attendance.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
            <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                <i class="fas fa-key me-2"></i>Ganti Password
            </button>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center py-4">
                <div class="avatar-lg bg-primary text-white rounded-circle mx-auto mb-3">
                    {{ strtoupper(substr($student->name, 0, 1)) }}
                </div>
                <h4>{{ $student->name }}</h4>
                <p class="text-muted">{{ $student->nis }}</p>
                <span class="badge bg-info">
                    <i class="fas fa-school me-1"></i>{{ $student->class }}
                </span>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-4">
                    <i class="fas fa-info-circle me-2 text-primary"></i>Informasi Pribadi
                </h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-light-primary me-3">
                                <i class="fas fa-id-card text-primary"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">NIS</small>
                                <strong>{{ $student->nis }}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-light-primary me-3">
                                <i class="fas fa-user text-primary"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Nama Lengkap</small>
                                <strong>{{ $student->name }}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-light-primary me-3">
                                <i class="fas fa-venus-mars text-primary"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Jenis Kelamin</small>
                                <strong>{{ $student->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-light-primary me-3">
                                <i class="fas fa-calendar text-primary"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Tanggal Lahir</small>
                                <strong>{{ $student->birth_date ? date('d/m/Y', strtotime($student->birth_date)) : '-' }}</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <h5 class="card-title mb-4 mt-4">
                    <i class="fas fa-address-book me-2 text-primary"></i>Kontak & Alamat
                </h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-light-info me-3">
                                <i class="fas fa-envelope text-info"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Email</small>
                                <strong>{{ $student->email ?? '-' }}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-light-info me-3">
                                <i class="fas fa-phone text-info"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Nomor Telepon</small>
                                <strong>{{ $student->phone ?? '-' }}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-light-info me-3">
                                <i class="fas fa-map-marker-alt text-info"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Alamat</small>
                                <strong>{{ $student->address ?? '-' }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <i class="fas fa-history me-2 text-primary"></i>
                    <h5 class="mb-0">Riwayat Absensi</h5>
                </div>
                <div class="btn-group">
                    <a href="{{ route('students.show', $student->id) }}?filter=all" class="btn btn-sm btn-outline-secondary {{ request('filter', 'all') == 'all' ? 'active' : '' }}">Semua</a>
                    <a href="{{ route('students.show', $student->id) }}?filter=bulan" class="btn btn-sm btn-outline-primary {{ request('filter') == 'bulan' ? 'active' : '' }}">Bulan Ini</a>
                    <a href="{{ route('students.show', $student->id) }}?filter=minggu" class="btn btn-sm btn-outline-info {{ request('filter') == 'minggu' ? 'active' : '' }}">Minggu Ini</a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4"><i class="fas fa-calendar me-2"></i>Tanggal</th>
                                <th><i class="fas fa-sign-in-alt me-2"></i>Jam Masuk</th>
                                <th><i class="fas fa-sign-out-alt me-2"></i>Jam Keluar</th>
                                <th><i class="fas fa-info-circle me-2"></i>Status</th>
                                <th><i class="fas fa-sticky-note me-2"></i>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($attendances as $attendance)
                            <tr>
                                <td class="ps-4">
                                    <span class="badge bg-light text-dark">
                                        <i class="fas fa-calendar me-1"></i>
                                        {{ date('d/m/Y', strtotime($attendance->date)) }}
                                    </span>
                                </td>
                                <td>{{ $attendance->time_in ? date('H:i', strtotime($attendance->time_in)) : '-' }}</td>
                                <td>{{ $attendance->time_out ? date('H:i', strtotime($attendance->time_out)) : '-' }}</td>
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
                                            <span class="badge bg-primary"><i class="fas fa-check-circle me-1"></i>Dispensasi</span>
                                            @break
                                    @endswitch
                                </td>
                                <td>
                                    @if($attendance->note)
                                    <span class="text-truncate d-inline-block" style="max-width: 150px;" title="{{ $attendance->note }}">
                                        {{ $attendance->note }}
                                    </span>
                                    @else
                                    <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                    <p class="text-muted mb-0">Belum ada riwayat absensi</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($attendances->hasPages())
            <div class="card-body border-top">
                {{ $attendances->links() }}
            </div>
            @endif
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
.bg-light-info {
    background-color: #e8fcf6;
}
</style>
<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <form action="{{ route('students.password', $student->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-key me-2"></i>Ganti Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="password" class="form-control" required minlength="8">
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required minlength="8">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan Password</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
