<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecordPermission extends Model
{
    use HasFactory;

    protected $fillable = [
        'requested_by',
        'patient_id',
        'status',
        'reason',
        'patient_notes',
        'responded_at'
    ];

    protected $casts = [
        'requested_at' => 'datetime',
        'responded_at' => 'datetime',
    ];

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function getStatusLabelAttribute()
    {
        return ucfirst($this->status);
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'pending' => 'yellow',
            'approved' => 'green',
            'denied' => 'red',
            default => 'gray'
        };
    }
}
