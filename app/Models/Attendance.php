<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Attendance extends Model
{
    use HasFactory;

    protected $table = 'attendance';

    protected $fillable = [
        'student_id',
        'date',
        'time_in',
        'time_out',
        'status',
        'note',
        'dispensation_status',
        'dispensation_note',
        'dispensation_processed_at',
        'processed_by',
    ];

    protected $casts = [
        'date' => 'date',
        'time_in' => 'datetime:H:i:s',
        'time_out' => 'datetime:H:i:s',
        'dispensation_processed_at' => 'datetime',
    ];

    const DISPENSATION_STATUS = [
        'pending' => 'Menunggu Konfirmasi',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function dispensation(): HasOne
    {
        return $this->hasOne(Dispensation::class);
    }
}
