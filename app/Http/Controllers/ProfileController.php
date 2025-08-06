<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class ProfileController extends Controller
{
    /**
     * Show the profile dashboard based on user role
     */
    public function show()
    {
        $user = Auth::user();
        
        switch ($user->role) {
            case 'admin':
                return view('admin.profile');
            case 'doctor':
                return view('doctor.profile');
            case 'nurse':
                return view('nurse.profile');
            case 'patient':
                return view('patient.profile');
            default:
                return redirect()->route('dashboard');
        }
    }

    /**
     * Update the user's profile information
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
        ];

        // Add role-specific validation rules
        if ($user->isDoctor()) {
            $rules['specialization'] = ['nullable', 'string', 'max:255'];
            $rules['license_number'] = ['nullable', 'string', 'max:100'];
            $rules['hospital_id'] = ['nullable', 'string', 'max:100'];
        } elseif ($user->isNurse()) {
            $rules['license_number'] = ['nullable', 'string', 'max:100'];
            $rules['hospital_id'] = ['nullable', 'string', 'max:100'];
        }

        $validatedData = $request->validate($rules);

        $user->update($validatedData);

        return back()->with('success', 'Profile updated successfully.');
    }

    /**
     * Update the user's password
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'The current password is incorrect.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password updated successfully.');
    }
}