@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Pengajuan Dispensasi Menunggu</span>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Siswa</th>
                                    <th>Tanggal</th>
                                    <th>Keterangan Dispensasi</th>
                                    <th>Tanggal Pengajuan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($dispensations as $key => $dispensation)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $dispensation->student->name }}</td>
                                    <td>{{ $dispensation->date->format('d-m-Y') }}</td>
                                    <td>{{ $dispensation->dispensation_note }}</td>
                                    <td>{{ $dispensation->created_at->format('d-m-Y H:i') }}</td>
                                    <td>
                                        <form action="{{ route('attendance.dispensation.process', $dispensation) }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="dispensation_status" value="approved">
                                            <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Yakin menyetujui dispensasi ini?')">Setujui</button>
                                        </form>
                                        <form action="{{ route('attendance.dispensation.process', $dispensation) }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="dispensation_status" value="rejected">
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin menolak dispensasi ini?')">Tolak</button>
                                        </form>
                                        <a href="{{ route('attendance.show', $dispensation) }}" class="btn btn-info btn-sm">Detail</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{ $dispensations->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
