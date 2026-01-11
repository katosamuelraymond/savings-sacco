<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    // Show registration form
    public function showRegistrationForm()
    {
        return view('memberreg'); // This should point to your Blade file
    }

   public function register(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'gender' => 'required|in:Female,Male,Other',
        'dob' => 'required|date|before:-18 years',
        'address' => 'required|string|max:500',
        'phone' => 'required|string|max:15|unique:users,phone',
        'email' => 'required|email|unique:users,email',
        'job_type' => 'required|string|max:255',
        'employment_status' => 'required|string|max:255',
        'national_id' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'password' => 'required|string|min:8|confirmed',
        'next_of_kin_name' => 'required|string|max:255',
        'next_of_kin_relationship' => 'required|string|max:255',
        'next_of_kin_contact' => 'required|string|max:15',
        'agree_terms' => 'required|accepted',
    ]);

    try {
        // Handle file upload
        if ($request->hasFile('national_id')) {
            $file = $request->file('national_id');
            $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('national_ids', $fileName, 'public');
        }

        // Generate unique member number
        $memberNumber = $this->generateMemberNumber();

        // Create user with pending status (requires admin approval)
        $user = User::create([
            'member_number' => $memberNumber,
            'first_name' => $this->extractFirstName($validated['name']),
            'last_name' => $this->extractLastName($validated['name']),
            'gender' => $validated['gender'],
            'date_of_birth' => $validated['dob'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'job_type' => $validated['job_type'],
            'employment_status' => $validated['employment_status'],
            'password' => Hash::make($validated['password']),
            'user_type' => 'member',
            'date_joined' => now()->toDateString(),
            'status' => 'pending', // Requires admin approval
            'is_approved' => false,
            'has_agreed_to_terms' => true,
            'national_id_path' => $filePath ?? null,
            'next_of_kin_name' => $validated['next_of_kin_name'],
            'next_of_kin_relationship' => $validated['next_of_kin_relationship'],
            'next_of_kin_contact' => $validated['next_of_kin_contact'],
        ]);

        // Create initial savings balance
        \App\Models\SavingsBalance::create([
            'user_id' => $user->id,
            'current_balance' => 0,
            'total_deposits' => 0,
            'total_withdrawals' => 0,
        ]);

        return redirect()->route('login')
            ->with('success', 'Registration submitted successfully! Your account is pending admin approval. You will be notified once approved.');

    } catch (\Exception $e) {
        if (isset($filePath)) {
            Storage::disk('public')->delete($filePath);
        }

        return back()
            ->withInput()
            ->with('error', 'Registration failed. Please try again. Error: ' . $e->getMessage());
    }
}

    // Show login form
    public function showLoginForm()
    {
        return view('login'); // Create a login.blade.php file
    }

    // Handle login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (auth()->attempt($credentials)) {
            $request->session()->regenerate();
            
            return redirect()->route('dashboard')
                ->with('success', 'Login successful!');
        }

        return back()
            ->withInput()
            ->with('error', 'Invalid credentials. Please try again.');
    }

    // Handle logout
    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->with('success', 'You have been logged out successfully.');
    }

    // Dashboard
    public function dashboard()
    {
        $user = auth()->user();
        $savingsBalance = $user->savingsBalance;
        $loans = $user->loans()->latest()->take(5)->get();
        
        return view('dashboard', compact('user', 'savingsBalance', 'loans'));
    }

    // Helper method to generate member number
    private function generateMemberNumber()
    {
        $prefix = 'CIC';
        $year = date('Y');
        $lastMember = User::where('member_number', 'like', $prefix . $year . '%')
            ->orderBy('member_number', 'desc')
            ->first();

        if ($lastMember) {
            $lastNumber = intval(substr($lastMember->member_number, -4));
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return $prefix . $year . $newNumber;
    }

    // Helper method to extract first name
    private function extractFirstName($fullName)
    {
        $names = explode(' ', $fullName);
        return $names[0];
    }

    // Helper method to extract last name
    private function extractLastName($fullName)
    {
        $names = explode(' ', $fullName);
        return count($names) > 1 ? end($names) : '';
    }
}