@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-1"><i class="fas fa-calendar-check me-2"></i>Daftar Absensi</h2>
            <p class="text-muted mb-0">Kelola data absensi siswa</p>
        </div>
        <a href="{{ route('attendance.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Tambah Absensi
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-12 mb-3">
                <label class="form-label"><i class="fas fa-filter me-2"></i>Filter Cepat</label>
                <div class="btn-group flex-wrap" role="group">
                    <a href="{{ route('attendance.index') }}" class="btn btn-sm {{ !request('date') && !request('status') ? 'btn-primary' : 'btn-outline-secondary' }}">
                        <i class="fas fa-list me-1"></i>Semua
                    </a>
                    <a href="{{ route('attendance.index') }}?date={{ now()->format('Y-m-d') }}" class="btn btn-sm {{ request('date') == now()->format('Y-m-d') ? 'btn-primary' : 'btn-outline-secondary' }}">
                        <i class="fas fa-calendar me-1"></i>Hari Ini
                    </a>
                    <a href="{{ route('attendance.index') }}?status=hadir" class="btn btn-sm {{ request('status') == 'hadir' ? 'btn-success' : 'btn-outline-secondary' }}">
                        <i class="fas fa-check me-1"></i>Hadir
                    </a>
                    <a href="{{ route('attendance.index') }}?status=sakit" class="btn btn-sm {{ request('status') == 'sakit' ? 'btn-warning' : 'btn-outline-secondary' }}">
                        <i class="fas fa-user-injured me-1"></i>Sakit
                    </a>
                    <a href="{{ route('attendance.index') }}?status=izin" class="btn btn-sm {{ request('status') == 'izin' ? 'btn-info' : 'btn-outline-secondary' }}">
                        <i class="fas fa-file-signature me-1"></i>Izin
                    </a>
                    <a href="{{ route('attendance.index') }}?status=alpha" class="btn btn-sm {{ request('status') == 'alpha' ? 'btn-danger' : 'btn-outline-secondary' }}">
                        <i class="fas fa-times me-1"></i>Alpha
                    </a>
                    <a href="{{ route('attendance.index') }}?status=dispen" class="btn btn-sm {{ request('status') == 'dispen' ? 'btn-primary' : 'btn-outline-secondary' }}">
                        <i class="fas fa-check-circle me-1"></i>Dispensasi
                    </a>
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label"><i class="fas fa-calendar me-2"></i>Tanggal</label>
                <input type="date" name="date" class="form-control" value="{{ request('date') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label"><i class="fas fa-user me-2"></i>Siswa</label>
                <select name="student_id" class="form-select">
                    <option value="">Semua Siswa</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}" {{ request('student_id') == $student->id ? 'selected' : '' }}>
                            {{ $student->nis }} - {{ $student->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label"><i class="fas fa-info-circle me-2"></i>Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="hadir" {{ request('status') == 'hadir' ? 'selected' : '' }}>Hadir</option>
                    <option value="sakit" {{ request('status') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                    <option value="izin" {{ request('status') == 'izin' ? 'selected' : '' }}>Izin</option>
                    <option value="alpha" {{ request('status') == 'alpha' ? 'selected' : '' }}>Alpha</option>
                    <option value="dispen" {{ request('status') == 'dispen' ? 'selected' : '' }}>Dispensasi</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="fas fa-search me-1"></i>Filter
                </button>
                <a href="{{ route('attendance.index') }}" class="btn btn-outline-secondary">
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
                        <th><i class="fas fa-calendar me-2"></i>Tanggal</th>
                        <th><i class="fas fa-id-card me-2"></i>NIS</th>
                        <th><i class="fas fa-user me-2"></i>Nama</th>
                        <th><i class="fas fa-school me-2"></i>Kelas</th>
                        <th><i class="fas fa-info-circle me-2"></i>Status</th>
                        <th><i class="fas fa-sticky-note me-2"></i>Catatan</th>
                        <th><i class="fas fa-cogs me-2"></i>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $attendance)
                    <tr>
                        <td class="ps-4">{{ $loop->iteration }}</td>
                        <td>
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
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('attendance.show', $attendance->id) }}" class="btn btn-sm btn-info" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('attendance.edit', $attendance->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('attendance.destroy', $attendance->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus absensi ini?')" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                            <p class="text-muted mb-2">Belum ada data absensi</p>
                            <a href="{{ route('attendance.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus me-1"></i>Tambah Absensi
                            </a>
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
            @if($attendances->onFirstPage())
            <li class="page-item disabled">
                <span class="page-link"><i class="fas fa-chevron-left"></i></span>
            </li>
            @else
            <li class="page-item">
                <a class="page-link" href="{{ $attendances->previousPageUrl() }}"><i class="fas fa-chevron-left"></i></a>
            </li>
            @endif

            @foreach($attendances->getUrlRange(1, $attendances->lastPage()) as $page => $url)
            <li class="page-item {{ $page == $attendances->currentPage() ? 'active' : '' }}">
                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
            </li>
            @endforeach

            @if($attendances->hasMorePages())
            <li class="page-item">
                <a class="page-link" href="{{ $attendances->nextPageUrl() }}"><i class="fas fa-chevron-right"></i></a>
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
