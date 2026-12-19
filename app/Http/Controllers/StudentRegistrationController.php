<?php

namespace App\Http\Controllers;

use App\Mail\RegistrationOtpMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class StudentRegistrationController extends Controller
{
    // STEP 1: Validate registration details and send OTP
    public function sendOtp(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim($request->email ?? '')),
        ]);

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'dob' => ['required', 'date', 'before:today'],
            'gender' => ['required', 'in:female,male,other,prefer_not_to_say'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            'student_id' => ['required', 'string', 'max:255', 'unique:users,student_id'],
            'faculty' => ['required', 'string', 'max:255'],
            'department' => ['required', 'string', 'max:255'],
            'academic_year' => ['required', 'string', 'max:255'],
            'semester' => ['required', 'string', 'max:255'],
            'batch' => ['required', 'string', 'max:255'],
            'section' => ['nullable', 'string', 'max:255'],

            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Generate username from the student's first name
        $name = trim($validated['full_name']);
        $username = preg_split('/\s+/', $name)[0];

        // Store optional profile photo
        $photoPath = null;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')
                ->store('student-photos', 'public');
        }

        // Generate six-digit OTP
        $otp = (string) random_int(100000, 999999);

        // Temporarily store registration details
        $registrationData = [
            'name' => $name,
            'username' => $username,
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'dob' => $validated['dob'],
            'gender' => $validated['gender'],
            'phone' => $validated['phone'],
            'photo' => $photoPath,
            'student_id' => $validated['student_id'],
            'faculty' => $validated['faculty'],
            'department' => $validated['department'],
            'academic_year' => $validated['academic_year'],
            'semester' => $validated['semester'],
            'batch' => $validated['batch'],
            'section' => $validated['section'] ?? null,
        ];

        // Store pending registration and hashed OTP
        DB::table('pending_student_registrations')->updateOrInsert(
            ['email' => $validated['email']],
            [
                'registration_data' => json_encode($registrationData),
                'otp_hash' => Hash::make($otp),
                'expires_at' => now()->addMinutes(10),
                'attempts' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Send OTP email
        try {
            Mail::to($validated['email'])->send(
                new RegistrationOtpMail($otp)
            );

        } catch (\Throwable $e) {

            return back()
                ->withInput($request->except([
                    'password',
                    'password_confirmation'
                ]))
                ->withErrors([
                    'email' => 'Unable to send the verification email. Please check the email configuration and try again.',
                ]);
        }

        // Show OTP verification screen
        return back()
            ->withInput($request->except([
                'password',
                'password_confirmation'
            ]))
            ->with('otp_sent', true)
            ->with('registration_email', $validated['email'])
            ->with('success', 'A six-digit verification code has been sent to your email.');
    }


    // STEP 2: Verify OTP and create student account
    public function verifyOtp(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim($request->email ?? '')),
        ]);

        $request->validate([
            'email' => ['required', 'email'],
            'otp' => ['required', 'digits:6'],
        ]);

        $email = $request->email;

        // Find pending registration
        $pending = DB::table('pending_student_registrations')
            ->where('email', $email)
            ->first();

        // Check whether pending registration exists
        if (!$pending) {

            return back()
                ->withInput(['email' => $email])
                ->with('otp_sent', true)
                ->with('registration_email', $email)
                ->withErrors([
                    'otp' => 'No pending registration found. Please start your registration again.',
                ]);
        }

        // Check OTP expiry
        if (now()->greaterThan($pending->expires_at)) {

            DB::table('pending_student_registrations')
                ->where('email', $email)
                ->delete();

            return back()
                ->withInput(['email' => $email])
                ->with('otp_sent', true)
                ->with('registration_email', $email)
                ->withErrors([
                    'otp' => 'Your verification code has expired. Please start your registration again.',
                ]);
        }

        // Limit incorrect OTP attempts
        if ($pending->attempts >= 5) {

            return back()
                ->withInput(['email' => $email])
                ->with('otp_sent', true)
                ->with('registration_email', $email)
                ->withErrors([
                    'otp' => 'Too many incorrect attempts. Please start your registration again.',
                ]);
        }

        // Check entered OTP
        if (!Hash::check($request->otp, $pending->otp_hash)) {

            DB::table('pending_student_registrations')
                ->where('email', $email)
                ->increment('attempts');

            return back()
                ->withInput(['email' => $email])
                ->with('otp_sent', true)
                ->with('registration_email', $email)
                ->withErrors([
                    'otp' => 'The verification code is incorrect. Please try again.',
                ]);
        }

        // Retrieve stored registration details
        $data = json_decode($pending->registration_data, true);

        // Check again that email and student ID are available
        if (
            User::where('email', $email)->exists() ||
            User::where('student_id', $data['student_id'])->exists()
        ) {

            DB::table('pending_student_registrations')
                ->where('email', $email)
                ->delete();

            return redirect()->route('register')->withErrors([
                'email' => 'An account with these registration details already exists.',
            ]);
        }

        // Create verified student account
        User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'student',
            'dob' => $data['dob'],
            'gender' => $data['gender'],
            'phone' => $data['phone'],
            'photo' => $data['photo'],
            'student_id' => $data['student_id'],
            'faculty' => $data['faculty'],
            'department' => $data['department'],
            'academic_year' => $data['academic_year'],
            'semester' => $data['semester'],
            'batch' => $data['batch'],
            'section' => $data['section'],
            'email_verified_at' => now(),
        ]);

        // Delete temporary registration details
        DB::table('pending_student_registrations')
            ->where('email', $email)
            ->delete();

        // Stay on registration page and show success message
        return redirect()->route('register')->with(
            'registration_success',
            'Your CampusHub student account has been created successfully!'
        );
    }
}
