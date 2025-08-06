<?php

use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\PatientRecordController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecordPermissionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Note: Authentication routes are handled by auth.php

Route::middleware('auth')->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    
    // Role-based dashboard routes
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
    
    Route::get('/doctor/dashboard', function () {
        return view('doctor.dashboard');
    })->name('doctor.dashboard');
    
    Route::get('/nurse/dashboard', function () {
        return view('nurse.dashboard');
    })->name('nurse.dashboard');
    
    Route::get('/patient/dashboard', function () {
        return view('patient.dashboard');
    })->name('patient.dashboard');
    
    Route::get('/dashboard', function () {
        $user = auth()->user();
        switch ($user->role) {
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'doctor':
                return redirect()->route('doctor.dashboard');
            case 'nurse':
                return redirect()->route('nurse.dashboard');
            case 'patient':
                return redirect()->route('patient.dashboard');
            default:
                return redirect('/');
        }
    })->name('dashboard');

    // Patient Records Management
    Route::prefix('patient/records')->name('patient.records.')->group(function () {
        Route::get('/', [PatientRecordController::class, 'index'])->name('index');
        Route::get('/create', [PatientRecordController::class, 'create'])->name('create');
        Route::post('/', [PatientRecordController::class, 'store'])->name('store');
        Route::get('/{record}', [PatientRecordController::class, 'show'])->name('show');
        Route::get('/{record}/edit', [PatientRecordController::class, 'edit'])->name('edit');
        Route::put('/{record}', [PatientRecordController::class, 'update'])->name('update');
        Route::delete('/{record}', [PatientRecordController::class, 'destroy'])->name('destroy');
        Route::get('/{record}/download', [PatientRecordController::class, 'download'])->name('download');
    });

    // Permissions Management
    Route::prefix('permissions')->name('permissions.')->group(function () {
        Route::get('/', [RecordPermissionController::class, 'index'])->name('index');
        Route::get('/create', [RecordPermissionController::class, 'create'])->name('create');
        Route::post('/', [RecordPermissionController::class, 'store'])->name('store');
        Route::get('/{permission}', [RecordPermissionController::class, 'show'])->name('show');
        Route::post('/{permission}/respond', [RecordPermissionController::class, 'respond'])->name('respond');
    });

    // Admin Routes
    Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
        Route::get('/records', [PatientRecordController::class, 'adminIndex'])->name('records.index');
        
        // User Management
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/filter', [AdminUserController::class, 'filterByRole'])->name('users.filter');
        Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
        Route::get('/users/{user}/records', [AdminUserController::class, 'patientRecords'])->name('users.patient-records');
        Route::get('/users/{user}/records/{record}', [AdminUserController::class, 'showPatientRecord'])->name('users.patient-record');
    });

    // Doctor/Nurse Routes
    Route::prefix('doctor')->name('doctor.')->middleware('auth')->group(function () {
        Route::get('/patients', [PatientRecordController::class, 'patientsWithRecords'])->name('patients.index');
        Route::get('/patients/{patient}/records', [PatientRecordController::class, 'viewPatientRecords'])->name('patients.records');
    });
});

require __DIR__.'/auth.php';
