@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-1"><i class="fas fa-file-signature me-2"></i>Daftar Dispensasi</h2>
            <p class="text-muted mb-0">Kelola pengajuan dispensasi pulang lebih awal dari siswa</p>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label"><i class="fas fa-info-circle me-2"></i>Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Dikonfirmasi</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="fas fa-search me-1"></i>Filter
                </button>
                <a href="{{ route('dispensasi.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-redo me-1"></i>Reset
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4"><i class="fas fa-hashtag me-2"></i>No</th>
                        <th><i class="fas fa-calendar me-2"></i>Tanggal Absensi</th>
                        <th><i class="fas fa-user me-2"></i>Siswa</th>
                        <th><i class="fas fa-id-card me-2"></i>NIS</th>
                        <th><i class="fas fa-school me-2"></i>Kelas</th>
                        <th><i class="fas fa-info-circle me-2"></i>Status Absen</th>
                        <th><i class="fas fa-comment me-2"></i>Keterangan Pulang Lebih Awal</th>
                        <th><i class="fas fa-check-circle me-2"></i>Status Dispensasi</th>
                        <th><i class="fas fa-cogs me-2"></i>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dispensasi as $item)
                    <tr>
                        <td class="ps-4">{{ $loop->iteration }}</td>
                        <td>
                            <span class="badge bg-light text-dark">
                                <i class="fas fa-calendar me-1"></i>
                                {{ date('d/m/Y', strtotime($item->attendance->date)) }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm bg-primary text-white rounded-circle me-2">
                                    {{ strtoupper(substr($item->attendance->student->name, 0, 1)) }}
                                </div>
                                {{ $item->attendance->student->name }}
                            </div>
                        </td>
                        <td><code>{{ $item->attendance->student->nis }}</code></td>
                        <td>
                            <span class="badge bg-secondary">{{ $item->attendance->student->class }}</span>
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
                            <span class="text-truncate d-inline-block" style="max-width: 150px;" title="{{ $item->alasan }}">
                                {{ $item->alasan }}
                            </span>
                        </td>
                        <td>
                            @switch($item->status)
                                @case('pending')
                                    <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i>Menunggu Konfirmasi</span>
                                    @break
                                @case('approved')
                                    <span class="badge bg-success"><i class="fas fa-check me-1"></i>Dispensasi Dikonfirmasi</span>
                                    @break
                                @case('rejected')
                                    <span class="badge bg-danger"><i class="fas fa-times me-1"></i>Dispensasi Ditolak</span>
                                    @break
                            @endswitch
                        </td>
                        <td>
                            @if($item->status === 'pending')
                            <div class="btn-group">
                                <form method="POST" action="{{ route('dispensasi.update', $item->id) }}" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="approved">
                                    <input type="hidden" name="catatan_admin" value="">
                                    <button type="submit" class="btn btn-sm btn-success" title="Konfirmasi" onclick="return confirm('Konfirmasi dispensasi ini?')">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('dispensasi.update', $item->id) }}" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="rejected">
                                    <input type="hidden" name="catatan_admin" value="">
                                    <button type="submit" class="btn btn-sm btn-danger" title="Tolak" onclick="return confirm('Tolak dispensasi ini?')">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                                <a href="{{ route('dispensasi.show', $item->id) }}" class="btn btn-sm btn-info" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                            @else
                            <a href="{{ route('dispensasi.show', $item->id) }}" class="btn btn-sm btn-info" title="Lihat">
                                <i class="fas fa-eye"></i>
                            </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5">
                            <i class="fas fa-file-signature fa-3x text-muted mb-3"></i>
                            <p class="text-muted mb-2">Belum ada pengajuan dispensasi</p>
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
            @if($dispensasi->onFirstPage())
            <li class="page-item disabled">
                <span class="page-link"><i class="fas fa-chevron-left"></i></span>
            </li>
            @else
            <li class="page-item">
                <a class="page-link" href="{{ $dispensasi->previousPageUrl() }}"><i class="fas fa-chevron-left"></i></a>
            </li>
            @endif

            @foreach($dispensasi->getUrlRange(1, $dispensasi->lastPage()) as $page => $url)
            <li class="page-item {{ $page == $dispensasi->currentPage() ? 'active' : '' }}">
                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
            </li>
            @endforeach

            @if($dispensasi->hasMorePages())
            <li class="page-item">
                <a class="page-link" href="{{ $dispensasi->nextPageUrl() }}"><i class="fas fa-chevron-right"></i></a>
            </li>
            @else
            <li class="page-item disabled">
                <span class="page-link"><i class="fas fa-chevron-right"></i></span>
            </li>
            @endif
        </ul>
    </nav>
</div>
@endif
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
