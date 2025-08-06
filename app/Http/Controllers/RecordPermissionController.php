<?php

namespace App\Http\Controllers;

use App\Models\RecordPermission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecordPermissionController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isPatient()) {
            $permissions = $user->receivedPermissions()->with('requester')->orderBy('created_at', 'desc')->get();
            return view('patient.permissions.index', compact('permissions'));
        } else {
            $permissions = $user->requestedPermissions()->with('patient')->orderBy('created_at', 'desc')->get();
            return view('doctor.permissions.index', compact('permissions'));
        }
    }

    public function create()
    {
        $patients = User::where('role', 'patient')
            ->whereHas('patientRecords')
            ->get();
        
        return view('doctor.permissions.create', compact('patients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:users,id',
            'reason' => 'required|string|max:500',
        ]);

        // Check if request already exists
        $existingRequest = RecordPermission::where('requested_by', Auth::id())
            ->where('patient_id', $request->patient_id)
            ->where('status', 'pending')
            ->first();

        if ($existingRequest) {
            return back()->with('error', 'You already have a pending request for this patient.');
        }

        RecordPermission::create([
            'requested_by' => Auth::id(),
            'patient_id' => $request->patient_id,
            'reason' => $request->reason,
        ]);

        return redirect()->route('permissions.index')->with('success', 'Permission request sent successfully!');
    }

    public function respond(Request $request, RecordPermission $permission)
    {
        $this->authorize('respond', $permission);

        $request->validate([
            'status' => 'required|in:approved,denied',
            'patient_notes' => 'nullable|string|max:500',
        ]);

        $permission->update([
            'status' => $request->status,
            'patient_notes' => $request->patient_notes,
            'responded_at' => now(),
        ]);

        $status = $request->status === 'approved' ? 'approved' : 'denied';
        return redirect()->route('permissions.index')->with('success', "Request {$status} successfully!");
    }

    public function show(RecordPermission $permission)
    {
        $this->authorize('view', $permission);
        
        if (Auth::user()->isPatient()) {
            return view('patient.permissions.show', compact('permission'));
        } else {
            return view('doctor.permissions.show', compact('permission'));
        }
    }
}
