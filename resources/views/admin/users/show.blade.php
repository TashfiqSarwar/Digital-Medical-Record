<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $user->name }} Profile - {{ config('app.name', 'Digital Medical Record') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100">
        <!-- Navigation -->
        <nav class="bg-white shadow-sm border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 flex items-center">
                            <div class="h-8 w-8 bg-gray-800 rounded-lg flex items-center justify-center">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <span class="ml-2 text-xl font-bold text-gray-900">DMR Admin</span>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('admin.users.index') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">Back to Users</a>
                        <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">Dashboard</a>
                        <span class="text-gray-700">Welcome, {{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-gray-600 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
            <div class="px-4 py-6 sm:px-0">
                <!-- Header -->
                <div class="mb-8">
                    <div class="flex items-center">
                        <div class="h-16 w-16 rounded-full bg-gray-800 flex items-center justify-center mr-4">
                            <span class="text-2xl font-medium text-white">
                                {{ substr($user->name, 0, 2) }}
                            </span>
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">{{ $user->name }}</h1>
                            <p class="text-gray-600">
                                <span class="inline-flex px-2 py-1 text-sm font-semibold rounded-full 
                                    @if($user->role == 'doctor') bg-blue-100 text-blue-800
                                    @elseif($user->role == 'nurse') bg-green-100 text-green-800  
                                    @elseif($user->role == 'patient') bg-purple-100 text-purple-800
                                    @endif">
                                    {{ ucfirst($user->role) }}
                                </span>
                                • Member since {{ $user->created_at->format('M Y') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Profile Information -->
                <div class="bg-white shadow rounded-lg mb-6">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">Profile Information</h2>
                    </div>
                    <div class="px-6 py-6">
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Full Name</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $user->name }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Email Address</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $user->email }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Phone Number</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $user->phone ?: 'Not provided' }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Role</label>
                                <p class="mt-1 text-sm text-gray-900">{{ ucfirst($user->role) }}</p>
                            </div>

                            @if($user->specialization)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Specialization</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $user->specialization }}</p>
                                </div>
                            @endif

                            @if($user->license_number)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">License Number</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $user->license_number }}</p>
                                </div>
                            @endif

                            @if($user->hospital_id)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Hospital/Clinic ID</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $user->hospital_id }}</p>
                                </div>
                            @endif

                            @if($user->address)
                                <div class="sm:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700">Address</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $user->address }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Patient Records Summary (for patients only) -->
                @if($user->isPatient())
                    <div class="bg-white shadow rounded-lg mb-6">
                        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                            <h2 class="text-lg font-semibold text-gray-900">Medical Records Summary</h2>
                            @if($user->patientRecords()->count() > 0)
                                <a href="{{ route('admin.users.patient-records', $user) }}" 
                                   class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-gray-800 hover:bg-gray-700">
                                    View All Records
                                </a>
                            @endif
                        </div>
                        <div class="px-6 py-6">
                            @if($user->patientRecords()->count() > 0)
                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 mb-6">
                                    <div class="text-center">
                                        <div class="text-2xl font-bold text-gray-900">{{ $user->patientRecords()->count() }}</div>
                                        <div class="text-sm text-gray-500">Total Records</div>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-2xl font-bold text-gray-900">{{ $user->patientRecords()->where('category', 'prescriptions')->count() }}</div>
                                        <div class="text-sm text-gray-500">Prescriptions</div>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-2xl font-bold text-gray-900">{{ $user->patientRecords()->where('category', 'lab_results')->count() }}</div>
                                        <div class="text-sm text-gray-500">Lab Results</div>
                                    </div>
                                </div>

                                <!-- Recent Records -->
                                @if($patientRecords && $patientRecords->count() > 0)
                                    <div>
                                        <h3 class="text-sm font-medium text-gray-900 mb-3">Recent Records</h3>
                                        <div class="space-y-3">
                                            @foreach($patientRecords as $record)
                                                <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                                                    <div class="flex items-center">
                                                        <div class="flex-shrink-0">
                                                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                            </svg>
                                                        </div>
                                                        <div class="ml-3">
                                                            <div class="text-sm font-medium text-gray-900">{{ $record->title }}</div>
                                                            <div class="text-sm text-gray-500">{{ $record->category_label }} • {{ $record->record_date->format('M d, Y') }}</div>
                                                        </div>
                                                    </div>
                                                    <a href="{{ route('admin.users.patient-record', [$user, $record]) }}" 
                                                       class="text-gray-600 hover:text-gray-900 text-sm">View</a>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @else
                                <p class="text-gray-500 text-center py-8">No medical records found.</p>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Account Details -->
                <div class="bg-white shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">Account Details</h2>
                    </div>
                    <div class="px-6 py-6">
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Account Created</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $user->created_at->format('F d, Y \a\t g:i A') }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Last Updated</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $user->updated_at->format('F d, Y \a\t g:i A') }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Email Verified</label>
                                <p class="mt-1 text-sm text-gray-900">
                                    @if($user->email_verified_at)
                                        <span class="text-green-600">✓ Verified on {{ $user->email_verified_at->format('M d, Y') }}</span>
                                    @else
                                        <span class="text-red-600">✗ Not verified</span>
                                    @endif
                                </p>
                            </div>

                            @if($user->isPatient())
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Total Medical Records</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ $user->patientRecords()->count() }} records</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>