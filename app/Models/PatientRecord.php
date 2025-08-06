<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'category',
        'file_path',
        'file_name',
        'file_type',
        'file_size',
        'record_date',
        'doctor_name',
        'hospital_clinic',
        'notes',
        'is_public'
    ];

    protected $casts = [
        'record_date' => 'date',
        'is_public' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getCategoryLabelAttribute()
    {
        return ucwords(str_replace('_', ' ', $this->category));
    }

    public function getFileSizeFormattedAttribute()
    {
        if (!$this->file_size) return null;
        
        $units = ['B', 'KB', 'MB', 'GB'];
        $size = $this->file_size;
        $unit = 0;
        
        while ($size >= 1024 && $unit < count($units) - 1) {
            $size /= 1024;
            $unit++;
        }
        
        return round($size, 2) . ' ' . $units[$unit];
    }

    public static function getCategories()
    {
        return [
            'lab_results' => 'Lab Results',
            'prescriptions' => 'Prescriptions',
            'medical_history' => 'Medical History',
            'vaccinations' => 'Vaccinations',
            'allergies' => 'Allergies',
            'surgeries' => 'Surgeries',
            'imaging' => 'Imaging',
            'dental' => 'Dental',
            'mental_health' => 'Mental Health',
            'other' => 'Other'
        ];
    }
}
