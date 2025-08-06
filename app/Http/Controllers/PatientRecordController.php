<?php

namespace App\Http\Controllers;

use App\Models\PatientRecord;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class PatientRecordController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $records = $user->patientRecords()->orderBy('created_at', 'desc')->get();
        
        return view('patient.records.index', compact('records'));
    }

    public function create()
    {
        $categories = PatientRecord::getCategories();
        return view('patient.records.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|in:' . implode(',', array_keys(PatientRecord::getCategories())),
            'record_date' => 'required|date',
            'doctor_name' => 'nullable|string|max:255',
            'hospital_clinic' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'file' => 'nullable|file|max:10240', // 10MB max
        ]);

        $data = $request->except('file');
        $data['user_id'] = Auth::id();

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('patient_records', $fileName, 'public');
            
            $data['file_path'] = $filePath;
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_type'] = $file->getClientMimeType();
            $data['file_size'] = $file->getSize();
        }

        PatientRecord::create($data);

        return redirect()->route('patient.records.index')->with('success', 'Record created successfully!');
    }

    public function show(PatientRecord $record)
    {
        $this->authorize('view', $record);
        return view('patient.records.show', compact('record'));
    }

    public function edit(PatientRecord $record)
    {
        $this->authorize('update', $record);
        $categories = PatientRecord::getCategories();
        return view('patient.records.edit', compact('record', 'categories'));
    }

    public function update(Request $request, PatientRecord $record)
    {
        $this->authorize('update', $record);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|in:' . implode(',', array_keys(PatientRecord::getCategories())),
            'record_date' => 'required|date',
            'doctor_name' => 'nullable|string|max:255',
            'hospital_clinic' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'file' => 'nullable|file|max:10240',
        ]);

        $data = $request->except('file');

        if ($request->hasFile('file')) {
            // Delete old file if exists
            if ($record->file_path) {
                Storage::disk('public')->delete($record->file_path);
            }

            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('patient_records', $fileName, 'public');
            
            $data['file_path'] = $filePath;
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_type'] = $file->getClientMimeType();
            $data['file_size'] = $file->getSize();
        }

        $record->update($data);

        return redirect()->route('patient.records.index')->with('success', 'Record updated successfully!');
    }

    public function destroy(PatientRecord $record)
    {
        $this->authorize('delete', $record);

        if ($record->file_path) {
            Storage::disk('public')->delete($record->file_path);
        }

        $record->delete();

        return redirect()->route('patient.records.index')->with('success', 'Record deleted successfully!');
    }

    public function download(PatientRecord $record)
    {
        $this->authorize('view', $record);

        if (!$record->file_path || !Storage::disk('public')->exists($record->file_path)) {
            return back()->with('error', 'File not found!');
        }

        return Storage::disk('public')->download($record->file_path, $record->file_name);
    }

    // Admin methods
    public function adminIndex()
    {
        $records = PatientRecord::with('user')->orderBy('created_at', 'desc')->get();
        return view('admin.records.index', compact('records'));
    }

    // Doctor/Nurse methods
    public function patientsWithRecords()
    {
        $patients = User::getPatientsWithRecords();
        return view('doctor.patients.index', compact('patients'));
    }

    public function viewPatientRecords(User $patient)
    {
        $records = $patient->patientRecords()->orderBy('created_at', 'desc')->get();
        return view('doctor.patients.records', compact('patient', 'records'));
    }
}
