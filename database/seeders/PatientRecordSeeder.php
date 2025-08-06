<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PatientRecord;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PatientRecordSeeder extends Seeder
{
    public function run(): void
    {
        // Create sample patients
        $patients = [
            [
                'name' => 'John Smith',
                'email' => 'john.smith@example.com',
                'password' => Hash::make('password'),
                'role' => 'patient',
                'phone' => '+1-555-0101',
                'address' => '123 Main St, New York, NY 10001',
            ],
            [
                'name' => 'Sarah Johnson',
                'email' => 'sarah.johnson@example.com',
                'password' => Hash::make('password'),
                'role' => 'patient',
                'phone' => '+1-555-0102',
                'address' => '456 Oak Ave, Los Angeles, CA 90210',
            ],
            [
                'name' => 'Michael Brown',
                'email' => 'michael.brown@example.com',
                'password' => Hash::make('password'),
                'role' => 'patient',
                'phone' => '+1-555-0103',
                'address' => '789 Pine Rd, Chicago, IL 60601',
            ],
        ];

        foreach ($patients as $patientData) {
            $patient = User::create($patientData);

            // Create sample records for each patient
            $this->createSampleRecords($patient);
        }
    }

    private function createSampleRecords(User $patient)
    {
        $records = [
            [
                'title' => 'Blood Test Results',
                'description' => 'Complete blood count and comprehensive metabolic panel',
                'category' => 'lab_results',
                'record_date' => now()->subDays(30),
                'doctor_name' => 'Dr. Emily Wilson',
                'hospital_clinic' => 'City General Hospital',
                'notes' => 'All values within normal range',
            ],
            [
                'title' => 'Prescription - Amoxicillin',
                'description' => 'Antibiotic for bacterial infection',
                'category' => 'prescriptions',
                'record_date' => now()->subDays(15),
                'doctor_name' => 'Dr. Emily Wilson',
                'hospital_clinic' => 'City General Hospital',
                'notes' => 'Take 500mg twice daily for 7 days',
            ],
            [
                'title' => 'Annual Physical Exam',
                'description' => 'Routine annual checkup',
                'category' => 'medical_history',
                'record_date' => now()->subDays(60),
                'doctor_name' => 'Dr. Emily Wilson',
                'hospital_clinic' => 'City General Hospital',
                'notes' => 'Patient in good health, no concerns',
            ],
            [
                'title' => 'Flu Shot',
                'description' => 'Annual influenza vaccination',
                'category' => 'vaccinations',
                'record_date' => now()->subDays(90),
                'doctor_name' => 'Dr. Emily Wilson',
                'hospital_clinic' => 'City General Hospital',
                'notes' => 'Standard flu vaccine administered',
            ],
            [
                'title' => 'X-Ray - Chest',
                'description' => 'Chest X-ray for respiratory symptoms',
                'category' => 'imaging',
                'record_date' => now()->subDays(45),
                'doctor_name' => 'Dr. Emily Wilson',
                'hospital_clinic' => 'City General Hospital',
                'notes' => 'No abnormalities detected',
            ],
        ];

        foreach ($records as $recordData) {
            $recordData['user_id'] = $patient->id;
            PatientRecord::create($recordData);
        }
    }
}
