<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate(User::getValidationRules());

        try {
            // Handle file upload
            $nationalIdPath = null;
            if ($request->hasFile('national_id')) {
                $nationalIdPath = $request->file('national_id')->store('national_ids', 'public');
            }

            // Generate member number
            $memberNumber = 'MEM' . strtoupper(substr(md5(uniqid()), 0, 8)) . date('Ymd');

            // Create user
            $user = User::create([
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'password' => Hash::make($validated['password']),
                'user_type' => 'member',
                'member_number' => $memberNumber,
                'membership_type' => 'regular',
                'date_joined' => now(),
                'job_type' => $validated['job_type'],
                'employment_status' => $validated['employment_status'],
                'next_of_kin_name' => $validated['next_of_kin_name'],
                'next_of_kin_relationship' => $validated['next_of_kin_relationship'],
                'next_of_kin_contact' => $validated['next_of_kin_contact'],
                'next_of_kin_address' => $validated['address'],
                'national_id_path' => $nationalIdPath,
                'has_agreed_to_terms' => true,
                'status' => 'pending',
                'is_approved' => false,
            ]);

            // Log the user in
            Auth::login($user);

            // Record login
            $user->recordLogin($request->ip());

            // Send notification to admin for approval (you can implement this later)

            return redirect()->route('member.dashboard')
                ->with('success', 'Registration successful! Your account is pending admin approval.');

        } catch (\Exception $e) {
            // Delete uploaded file if registration fails
            if (isset($nationalIdPath) && Storage::disk('public')->exists($nationalIdPath)) {
                Storage::disk('public')->delete($nationalIdPath);
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'Registration failed. Please try again.');
        }
    }
}
