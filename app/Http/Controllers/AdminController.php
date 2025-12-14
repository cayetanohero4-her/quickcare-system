<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    // ADMIN DASHBOARD
    public function dashboard()
    {
        $appointments = [
            [
                "name" => "Hero Cayetano",
                "doctor" => "Dr. Elena Reyes",
                "service" => "General Check-up",
                "status" => "Pending",
                "code" => "EQ-2025-001"
            ],
            [
                "name" => "John Adrian",
                "doctor" => "Dr. Carlos Mendez",
                "service" => "Diabetes Medicine",
                "status" => "Completed",
                "code" => "MF-2025-002"
            ],
            [
                "name" => "Christian Canales",
                "doctor" => "Dr. Miguel Dayotista",
                "service" => "Dental Cleaning",
                "status" => "Cancelled",
                "code" => "DR-2025-003"
            ],
        ];

        return view('admin-dashboard', compact('appointments'));
    }

    // BHW DASHBOARD
    public function bhwDashboard()
    {
        $appointments = [
            [
                "name" => "Luzviminda Manto",
                "doctor" => "Dr. Geraldine R. Mamba",
                "service" => "Medical Check-up (High Blood Pressure)",
                "status" => "Pending",
                "code" => "MR-2025-002"
            ],
            [
                "name" => "Hero Cayetano",
                "doctor" => "Dr. Carlos Martinez",
                "service" => "A&E Basic Consultation",
                "status" => "Completed",
                "code" => "AR-2025-009"
            ],
            [
                "name" => "Jhon Adrian",
                "doctor" => "Dr. Carlos Martinez",
                "service" => "Diabetes Medicine Consultation",
                "status" => "Completed",
                "code" => "MR-2025-001"
            ],
            [
                "name" => "Christian Canales",
                "doctor" => "Dr. Miguel Cayetano",
                "service" => "Consultation",
                "status" => "Cancelled",
                "code" => "CR-2025-004"
            ]
        ];

        return view('bhw-dashboard', compact('appointments'));
    }
}
