@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-1"><i class="fas fa-users me-2"></i>Daftar Siswa</h2>
            <p class="text-muted mb-0">Kelola data siswa di sekolah</p>
        </div>
        <a href="{{ route('students.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Tambah Siswa
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label"><i class="fas fa-search me-2"></i>Cari</label>
                <input type="text" name="search" class="form-control" placeholder="Nama atau NIS..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label"><i class="fas fa-school me-2"></i>Kelas</label>
                <select name="class" class="form-select">
                    <option value="">Semua Kelas</option>
                    @foreach($classes as $cls)
                        <option value="{{ $cls }}" {{ request('class') == $cls ? 'selected' : '' }}>{{ $cls }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label"><i class="fas fa-venus-mars me-2"></i>Jenis Kelamin</label>
                <select name="gender" class="form-select">
                    <option value="">Semua</option>
                    <option value="L" {{ request('gender') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ request('gender') == 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100 me-2">
                    <i class="fas fa-search me-1"></i>Filter
                </button>
                <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-redo"></i>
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
                        <th><i class="fas fa-id-card me-2"></i>NIS</th>
                        <th><i class="fas fa-user me-2"></i>Nama</th>
                        <th><i class="fas fa-school me-2"></i>Kelas</th>
                        <th><i class="fas fa-venus-mars me-2"></i>Jenis Kelamin</th>
                        <th><i class="fas fa-cogs me-2"></i>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                    <tr>
                        <td class="ps-4">{{ $loop->iteration }}</td>
                        <td><code class="bg-light px-2 py-1 rounded">{{ $student->nis }}</code></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm bg-primary text-white rounded-circle me-3">
                                    {{ strtoupper(substr($student->name, 0, 1)) }}
                                </div>
                                <div>
                                    <strong>{{ $student->name }}</strong>
                                    @if($student->email)
                                    <br><small class="text-muted">{{ $student->email }}</small>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-info">
                                <i class="fas fa-door-open me-1"></i>{{ $student->class }}
                            </span>
                        </td>
                        <td>
                            @if($student->gender == 'L')
                            <span class="badge bg-primary">
                                <i class="fas fa-male me-1"></i>Laki-laki
                            </span>
                            @else
                            <span class="badge bg-pink">
                                <i class="fas fa-female me-1"></i>Perempuan
                            </span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('students.show', $student->id) }}" class="btn btn-sm btn-info" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus siswa {{ $student->name }}?')" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="fas fa-users-slash fa-3x text-muted mb-3"></i>
                            <p class="text-muted mb-2">Belum ada data siswa</p>
                            <a href="{{ route('students.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus me-1"></i>Tambah Siswa Pertama
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if($students->hasPages())
<div class="mt-4">
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center">
            @if($students->onFirstPage())
            <li class="page-item disabled">
                <span class="page-link"><i class="fas fa-chevron-left"></i></span>
            </li>
            @else
            <li class="page-item">
                <a class="page-link" href="{{ $students->previousPageUrl() }}"><i class="fas fa-chevron-left"></i></a>
            </li>
            @endif

            @foreach($students->getUrlRange(1, $students->lastPage()) as $page => $url)
            <li class="page-item {{ $page == $students->currentPage() ? 'active' : '' }}">
                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
            </li>
            @endforeach

            @if($students->hasMorePages())
            <li class="page-item">
                <a class="page-link" href="{{ $students->nextPageUrl() }}"><i class="fas fa-chevron-right"></i></a>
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
    width: 40px;
    height: 40px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    font-weight: 600;
}
.bg-pink {
    background-color: #e83e8c !important;
    color: white;
}
</style>
@endsection
