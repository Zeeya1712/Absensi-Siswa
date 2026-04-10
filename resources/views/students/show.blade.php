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
            <a href="{{ route('attendance.create') }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>Edit
            </a>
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
@endsection
