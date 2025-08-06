<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'specialization', // For doctors
        'license_number', // For doctors and nurses
        'hospital_id', // For doctors and nurses
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Check if user has a specific role
     */
    public function hasRole($role)
    {
        return $this->role === $role;
    }

    /**
     * Check if user is admin
     */
    public function isAdmin()
    {
        return $this->hasRole('admin');
    }

    /**
     * Check if user is doctor
     */
    public function isDoctor()
    {
        return $this->hasRole('doctor');
    }

    /**
     * Check if user is nurse
     */
    public function isNurse()
    {
        return $this->hasRole('nurse');
    }

    /**
     * Check if user is patient
     */
    public function isPatient()
    {
        return $this->hasRole('patient');
    }

    /**
     * Get available roles
     */
    public static function getRoles()
    {
        return ['admin', 'doctor', 'nurse', 'patient'];
    }

    /**
     * Patient records relationship
     */
    public function patientRecords()
    {
        return $this->hasMany(PatientRecord::class);
    }

    /**
     * Permissions requested by this user
     */
    public function requestedPermissions()
    {
        return $this->hasMany(RecordPermission::class, 'requested_by');
    }

    /**
     * Permissions requested for this user (as patient)
     */
    public function receivedPermissions()
    {
        return $this->hasMany(RecordPermission::class, 'patient_id');
    }

    /**
     * Get patients with records (for doctors/nurses)
     */
    public function getPatientsWithRecords()
    {
        return User::where('role', 'patient')
            ->whereHas('patientRecords')
            ->withCount('patientRecords')
            ->get();
    }
}
