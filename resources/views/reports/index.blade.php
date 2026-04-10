@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h2 class="mb-0">Laporan Absensi</h2>
            <p class="text-muted mb-0">Rekapitulasi kehadiran siswa</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('reports.export', ['start_date' => $startDate, 'end_date' => $endDate, 'class' => $class]) }}" class="btn btn-success">
                <i class="fas fa-file-export me-1"></i>Export CSV
            </a>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.index') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Tanggal Akhir</label>
                <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Kelas</label>
                <select name="class" class="form-select">
                    <option value="">Semua Kelas</option>
                    @foreach($classes as $cls)
                        <option value="{{ $cls }}" {{ $class == $cls ? 'selected' : '' }}>{{ $cls }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-1"></i>Filter
                </button>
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
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th class="text-center">Hadir</th>
                        <th class="text-center">Sakit</th>
                        <th class="text-center">Izin</th>
                        <th class="text-center">Alpha</th>
                        <th class="text-center">Dispen</th>
                        <th class="text-center">Total</th>
                        <th class="text-center">Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reportData as $index => $data)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $data->student->nis }}</td>
                            <td>{{ $data->student->name }}</td>
                            <td>{{ $data->student->class }}</td>
                            <td class="text-center">
                                <span class="badge bg-success">{{ $data->present }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-warning text-dark">{{ $data->sick }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info">{{ $data->permit }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-danger">{{ $data->absent }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary">{{ $data->dispensation }}</span>
                            </td>
                            <td class="text-center">{{ $data->total }}</td>
                            <td class="text-center">
                                <span class="badge {{ $data->percentage >= 75 ? 'bg-success' : ($data->percentage >= 50 ? 'bg-warning' : 'bg-danger') }}">
                                    {{ $data->percentage }}%
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center py-4 text-muted">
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
@endsection
