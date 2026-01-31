<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StaffController extends Controller
{
    // Show create staff form
    public function create()
    {
        return view('admin.staff.create');
    }

    // Store new staff member
    public function store(Request $request)
    {
        // Only admin can create staff
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        // Validate using User model rules for staff creation
        $validated = $request->validate(User::getValidationRules(null, true));

        try {
            // Generate staff ID
            $staffId = $this->generateStaffId($validated['user_type']);

            // Create staff user
            $staff = User::create([
                // Basic Information
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'gender' => $validated['gender'] ?? null,
                'date_of_birth' => $validated['date_of_birth'] ?? null,

                // Contact Information
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'address' => $validated['address'] ?? null,

                // Authentication
                'password' => Hash::make($validated['password']),

                // Role & Staff Information
                'user_type' => $validated['user_type'],
                'staff_id' => $staffId,
                'position' => $validated['position'],
                'employment_date' => $validated['employment_date'],

                // Status & Approval
                'status' => 'active',
                'is_approved' => true, // Staff don't need approval
                'has_agreed_to_terms' => true,

                // Audit
                'created_by' => auth()->id(),
            ]);

            // TODO: Send welcome email with credentials
            // $this->sendWelcomeEmail($staff, $validated['password']);

            return redirect()->route('admin.staff.index')
                ->with('success', ucfirst($validated['user_type']) . ' created successfully! Staff ID: ' . $staffId);

        } catch (\Exception $e) {
            \Log::error('Staff creation failed: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Failed to create staff. Please try again.');
        }
    }

    // Generate staff ID based on role
    private function generateStaffId($userType)
    {
        $prefix = match($userType) {
            'admin' => 'ADM',
            'treasurer' => 'TRS',
            'secretary' => 'SEC',
            default => 'STF',
        };

        $lastStaff = User::where('staff_id', 'like', $prefix . '%')
            ->where('user_type', $userType)
            ->orderBy('staff_id', 'desc')
            ->first();

        if ($lastStaff && preg_match('/' . $prefix . '(\d{3})/', $lastStaff->staff_id, $matches)) {
            $lastNumber = intval($matches[1]);
            $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '001';
        }

        return $prefix . $newNumber;
    }
}
