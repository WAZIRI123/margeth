<?php

namespace App\Http\Controllers;

use App\Mail\DonationNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class DonationController extends Controller
{
    /**
     * Show the donation form.
     */
    public function show()
    {
        return view('donate');
    }

    /**
     * Handle the donation form submission.
     */
    public function submit(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'fullName' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:255',
            'donationAmount' => 'required|numeric|min:1',
            'donationType' => 'required|string|in:one-time,monthly,quarterly,yearly',
            'currency' => 'required|string|size:3',
            'message' => 'nullable|string|max:1000',
        ]);

        try {
            // In a real application, you would process the payment here
            // For now, we'll just send the email notification
            
            // Send notification to admin
            try {
                $adminEmail = config('mail.admin_email', 'info@mariamargareth.or.tz');
                Mail::to($adminEmail)->send(new \App\Mail\DonationNotification($validated));
            } catch (\Exception $e) {
                Log::error('Failed to send donation notification email: ' . $e->getMessage());
            }

            return redirect()->back()->with('success', 'Thank you for your donation! We appreciate your support.');

        } catch (\Exception $e) {
            Log::error('Donation submission failed: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'An error occurred while processing your donation. Please try again.');
        }
    }
}
