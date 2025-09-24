<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registration;
use App\Models\Application;

class RegistrationController extends Controller
{
    // Hiển thị form
    public function showForm()
    {
        return view('registrations.create');
    }

    // Xử lý submit form
    public function submitForm(Request $request)
    {
        $validated = $request->validate([
            'student_name' => 'required|string|max:255',
            'programme' => 'required|string|max:255',
            'intake' => 'required|string|max:255',
            'email' => 'required|email|unique:registrations,email',
            'phone' => 'required|string|max:20',
        ]);

        // Lưu vào bảng registrations
        $registration = \App\Models\Registration::create($validated);

        // Tạo application_id theo format APP-YYYY-####
        $applicationId = 'APP-' . date('Y') . '-' . rand(1000, 9999);

        // Lưu vào bảng applications, đồng thời copy email
        \App\Models\Application::create([
            'application_id' => $applicationId,
            'applicant_name' => $registration->student_name,
            'programme' => $registration->programme,
            'intake' => $registration->intake,
            'email' => $registration->email, // copy email sang application
            'status' => 'Submitted',
            'payment_status' => 'unpaid',
        ]);

        return redirect()->back()->with('success', 'Registration successful! Application created.');
    }
}
