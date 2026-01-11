<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class LoginController extends Controller
{
    // Show login form
    public function showLoginForm()
    {
        return view('login');
    }

    // Handle login
    public function login(Request $request)
    {
        // Validate the request
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Attempt to log the user in
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();
            
            // Check if user is approved
            if (!$user->is_approved) {
                Auth::logout();
                return back()
                    ->withInput()
                    ->with('error', 'Your account is pending approval. Please wait for admin approval.');
            }

            // Check if user is active
            if ($user->status !== 'active') {
                Auth::logout();
                return back()
                    ->withInput()
                    ->with('error', 'Your account is ' . $user->status . '. Please contact administrator.');
            }

            // Record login information
            $user->recordLogin($request->ip());

            // Regenerate session
            $request->session()->regenerate();

            // Redirect based on user type
            return $this->redirectToDashboard($user);
        }

        // Authentication failed
        return back()
            ->withInput()
            ->with('error', 'Invalid credentials. Please try again.');
    }

    // Handle logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->with('success', 'You have been logged out successfully.');
    }

    // Dashboard
    public function dashboard()
    {
        $user = Auth::user();
        $savingsBalance = $user->savingsBalance;
        $loans = $user->loans()->latest()->take(5)->get();
        $recentSavings = $user->savings()->latest()->take(5)->get();
        
        return view('dashboard', compact('user', 'savingsBalance', 'loans', 'recentSavings'));
    }

    // Contribution page
    public function contribution()
    {
        $user = Auth::user();
        return view('contribution', compact('user'));
    }

    // Redirect users based on their type
    private function redirectToDashboard($user)
    {
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard')
                ->with('success', 'Welcome back, Administrator!');
        }

        return redirect()->route('dashboard')
            ->with('success', 'Welcome back, ' . $user->first_name . '!');
    }
    // Show forgot password form
public function showForgotPasswordForm()
{
    return view('auth.forgot-password');
}

// Send password reset link
public function sendResetLink(Request $request)
{
    $request->validate(['email' => 'required|email']);

    $status = Password::sendResetLink(
        $request->only('email')
    );

    return $status === Password::RESET_LINK_SENT
        ? back()->with(['status' => __($status)])
        : back()->withErrors(['email' => __($status)]);
}

// Show reset password form
public function showResetForm(Request $request, $token = null)
{
    return view('auth.reset-password', [
        'token' => $token,
        'email' => $request->email
    ]);
}

// Reset password
public function resetPassword(Request $request)
{
    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:8|confirmed',
    ]);

    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function ($user, $password) {
            $user->forceFill([
                'password' => Hash::make($password)
            ])->save();
        }
    );

    return $status == Password::PASSWORD_RESET
        ? redirect()->route('login')->with('status', __($status))
        : back()->withErrors(['email' => [__($status)]]);
}
}