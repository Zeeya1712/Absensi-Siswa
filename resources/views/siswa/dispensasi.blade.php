@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-1"><i class="fas fa-file-signature me-2"></i>Dispensasi Saya</h2>
            <p class="text-muted mb-0">Riwayat pengajuan dispensasi pulang lebih awal Anda</p>
        </div>
        <a href="{{ route('siswa.dispensasi.request') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Ajukan Pulang Lebih Awal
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
