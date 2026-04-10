@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-1"><i class="fas fa-calendar-edit me-2"></i>Edit Absensi</h2>
            <p class="text-muted mb-0">Perbarui data absensi siswa</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('attendance.update', $attendance->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label"><i class="fas fa-user me-2"></i>Siswa</label>
                    <div class="input-group">
                        <select name="student_id" id="student-select" class="form-select @error('student_id') is-invalid @enderror" required>
                            <option value="">Pilih Siswa</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ old('student_id', $attendance->student_id) == $student->id ? 'selected' : '' }}>
                                    {{ $student->nis }} - {{ $student->name }} ({{ $student->class }})
                                </option>
                            @endforeach
                        </select>
                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                            <i class="fas fa-plus"></i> Tambah
                        </button>
                    </div>
                    @error('student_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label"><i class="fas fa-calendar me-2"></i>Tanggal</label>
                    <input type="date" name="date" class="form-control @error('date') is-invalid @enderror" value="{{ old('date', $attendance->date) }}" required>
                    @error('date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label"><i class="fas fa-sign-in-alt me-2"></i>Jam Masuk</label>
                    <input type="time" name="time_in" class="form-control" value="{{ old('time_in', $attendance->time_in) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label"><i class="fas fa-sign-out-alt me-2"></i>Jam Keluar</label>
                    <input type="time" name="time_out" class="form-control" value="{{ old('time_out', $attendance->time_out) }}">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label"><i class="fas fa-info-circle me-2"></i>Status</label>
                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                    <option value="">Pilih Status</option>
                    <option value="hadir" {{ old('status', $attendance->status) == 'hadir' ? 'selected' : '' }}><i class="fas fa-check text-success"></i> Hadir</option>
                    <option value="sakit" {{ old('status', $attendance->status) == 'sakit' ? 'selected' : '' }}><i class="fas fa-user-injured text-warning"></i> Sakit</option>
                    <option value="izin" {{ old('status', $attendance->status) == 'izin' ? 'selected' : '' }}><i class="fas fa-file-signature text-info"></i> Izin</option>
                    <option value="alpha" {{ old('status', $attendance->status) == 'alpha' ? 'selected' : '' }}><i class="fas fa-times text-danger"></i> Alpha</option>
                    <option value="dispen" {{ old('status', $attendance->status) == 'dispen' ? 'selected' : '' }}><i class="fas fa-check-circle text-primary"></i> Dispensasi</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label"><i class="fas fa-sticky-note me-2"></i>Catatan</label>
                <textarea name="note" class="form-control" rows="3" placeholder="Opsional">{{ old('note', $attendance->note) }}</textarea>
            </div>
            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('attendance.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Perbarui
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah Siswa -->
<div class="modal fade" id="addStudentModal" tabindex="-1" aria-labelledby="addStudentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addStudentModalLabel">
                    <i class="fas fa-user-plus me-2"></i>Tambah Siswa Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="quickAddStudentForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label"><i class="fas fa-id-card me-2"></i>NIS</label>
                        <input type="text" name="nis" id="quick-nis" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="fas fa-user me-2"></i>Nama</label>
                        <input type="text" name="name" id="quick-name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="fas fa-school me-2"></i>Kelas</label>
                        <input type="text" name="class" id="quick-class" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="fas fa-venus-mars me-2"></i>Jenis Kelamin</label>
                        <select name="gender" id="quick-gender" class="form-select" required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div id="quick-student-error" class="alert alert-danger d-none"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-primary" id="quick-save-btn">
                        <i class="fas fa-save me-1"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Initialize Select2
    $('#student-select').select2({
        theme: 'bootstrap-5',
        placeholder: 'Pilih Siswa',
        allowClear: true,
        ajax: {
            url: '{{ route("students.search") }}',
            dataType: 'json',
            delay: 250,
            processResults: function(data) {
                return {
                    results: $.map(data, function(item) {
                        return {
                            id: item.id,
                            text: item.nis + ' - ' + item.name + ' (' + item.class + ')'
                        }
                    })
                };
            }
        }
    });

    // Quick add student
    $('#quickAddStudentForm').on('submit', function(e) {
        e.preventDefault();

        const btn = $('#quick-save-btn');
        const originalText = btn.html();
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i>Menyimpan...');

        $.ajax({
            url: '{{ route("students.store") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                nis: $('#quick-nis').val(),
                name: $('#quick-name').val(),
                class: $('#quick-class').val(),
                gender: $('#quick-gender').val()
            },
            success: function(response) {
                // Add new student to select options
                const newOption = new Option(
                    response.nis + ' - ' + response.name + ' (' + response.class + ')',
                    response.id,
                    true,
                    true
                );
                $('#student-select').append(newOption).trigger('change');

                // Close modal and reset form
                $('#addStudentModal').modal('hide');
                $('#quickAddStudentForm')[0].reset();
                $('#quick-student-error').addClass('d-none');

                // Show success message
                alert('Siswa berhasil ditambahkan!');
            },
            error: function(xhr) {
                $('#quick-student-error').removeClass('d-none');
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    let errors = Object.values(xhr.responseJSON.errors).flat();
                    $('#quick-student-error').html(errors.join('<br>'));
                } else {
                    $('#quick-student-error').text('Terjadi kesalahan. Silakan coba lagi.');
                }
            },
            complete: function() {
                btn.prop('disabled', false).html(originalText);
            }
        });
    });

    // Reset error when modal opens
    $('#addStudentModal').on('show.bs.modal', function() {
        $('#quick-student-error').addClass('d-none');
    });
});
</script>
@endsection
