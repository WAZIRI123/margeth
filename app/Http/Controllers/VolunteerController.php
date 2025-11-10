<?php

namespace App\Http\Controllers;

use App\Mail\VolunteerNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class VolunteerController extends Controller
{
    /**
     * Show the volunteer form.
     */
    public function show()
    {
        return view('volunteer');
    }

    /**
     * Handle the volunteer form submission.
     */
    public function submit(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'fullName' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'occupation' => 'required|string|max:255',
            'skills' => 'required|string|max:1000',
            'availability' => 'required|string|max:500',
            'interests' => 'required|string|max:1000',
            'experience' => 'nullable|string|max:2000',
        ]);

        try {
            // Send notification to admin
            try {
                $adminEmail = config('mail.admin_email', 'info@mariamargareth.or.tz');
                Mail::to($adminEmail)->send(new VolunteerNotification($validated));
            } catch (\Exception $e) {
                Log::error('Failed to send volunteer notification email: ' . $e->getMessage());
            }

            return redirect()->back()->with('success', 'Thank you for your volunteer application! We will review your application and get back to you soon.');

        } catch (\Exception $e) {
            Log::error('Volunteer submission failed: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'An error occurred while submitting your application. Please try again.');
        }
    }
}
