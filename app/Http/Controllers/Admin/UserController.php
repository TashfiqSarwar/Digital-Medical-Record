<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PatientRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display a listing of all users except admins
     */
    public function index()
    {
        // Only allow admin access
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }

        $users = User::where('role', '!=', 'admin')
            ->orderBy('role')
            ->orderBy('name')
            ->paginate(15);

        $userCounts = [
            'doctors' => User::where('role', 'doctor')->count(),
            'nurses' => User::where('role', 'nurse')->count(),
            'patients' => User::where('role', 'patient')->count(),
        ];

        return view('admin.users.index', compact('users', 'userCounts'));
    }

    /**
     * Display the specified user's profile
     */
    public function show(User $user)
    {
        // Only allow admin access
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }

        // Don't allow viewing other admin profiles
        if ($user->isAdmin()) {
            abort(403, 'Cannot view admin profiles.');
        }

        // Load additional data for patients
        $patientRecords = null;
        if ($user->isPatient()) {
            $patientRecords = $user->patientRecords()
                ->orderBy('record_date', 'desc')
                ->limit(5)
                ->get();
        }

        return view('admin.users.show', compact('user', 'patientRecords'));
    }

    /**
     * Display patient records for a specific patient
     */
    public function patientRecords(User $user)
    {
        // Only allow admin access
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }

        // Only allow viewing patient records
        if (!$user->isPatient()) {
            abort(403, 'User is not a patient.');
        }

        $records = $user->patientRecords()
            ->orderBy('record_date', 'desc')
            ->paginate(10);

        return view('admin.users.patient-records', compact('user', 'records'));
    }

    /**
     * Display a specific patient record
     */
    public function showPatientRecord(User $user, PatientRecord $record)
    {
        // Only allow admin access
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }

        // Ensure the record belongs to the user
        if ($record->user_id !== $user->id) {
            abort(403, 'Record does not belong to this user.');
        }

        return view('admin.users.record-detail', compact('user', 'record'));
    }

    /**
     * Filter users by role
     */
    public function filterByRole(Request $request)
    {
        // Only allow admin access
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }

        $role = $request->get('role');
        $search = $request->get('search');

        $query = User::where('role', '!=', 'admin');

        if ($role && in_array($role, ['doctor', 'nurse', 'patient'])) {
            $query->where('role', $role);
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('role')
            ->orderBy('name')
            ->paginate(15);

        $userCounts = [
            'doctors' => User::where('role', 'doctor')->count(),
            'nurses' => User::where('role', 'nurse')->count(),
            'patients' => User::where('role', 'patient')->count(),
        ];

        return view('admin.users.index', compact('users', 'userCounts', 'role', 'search'));
    }
}