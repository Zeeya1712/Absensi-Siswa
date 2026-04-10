@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-1"><i class="fas fa-file-signature me-2"></i>Ajukan Dispensasi</h2>
            <p class="text-muted mb-0">Pilih absensi hadir yang ingin Anda ajukan sebagai izin pulang lebih awal</p>
        </div>
        <a href="{{ route('siswa.dispensasi') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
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
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($eligibleAttendances as $attendance)
                    <tr>
                        <td class="ps-4">{{ $loop->iteration }}</td>
                        <td>{{ \Carbon\Carbon::parse($attendance->date)->locale('id')->format('d F Y') }}</td>
                        <td>
                            <span class="badge bg-success">Hadir</span>
                        </td>
                        <td>{{ $attendance->note ?? '-' }}</td>
                        <td>
                            <a href="{{ route('siswa.dispensasi.create', $attendance->id) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-paper-plane me-1"></i>Ajukan
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            <i class="fas fa-check-circle fa-2x mb-2"></i>
                            <p class="mb-1">Tidak ada absensi yang bisa diajukan saat ini.</p>
                            <small>Pengajuan hanya tersedia untuk absensi berstatus hadir yang belum pernah diajukan dispensasi.</small>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
