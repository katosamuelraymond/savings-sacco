<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Update validation to accept 'email' field
        $request->validate([
            'email' => 'required|string', // Changed from 'login' to 'email'
            'password' => 'required',
        ]);

        // Determine if login is email or phone
        $loginType = $this->getLoginType($request->email);

        // Build credentials
        $credentials = [
            $loginType => $request->email,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Check if user can login
            if (!$this->userCanLogin($user)) {
                Auth::logout();
                throw ValidationException::withMessages([
                    'email' => $this->getLoginErrorMessage($user), // Changed from 'login' to 'email'
                ]);
            }

            // Record login
            $user->recordLogin($request->ip());

            // Redirect based on role
            return $this->redirectToDashboard($user);
        }

        throw ValidationException::withMessages([
            'email' => 'Invalid credentials. Please try again.', // Changed from 'login' to 'email'
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * Determine if login input is email or phone
     */
    private function getLoginType($login)
    {
        // Check if it's an email
        if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            return 'email';
        }

        // Otherwise assume it's a phone number
        return 'phone';
    }

    /**
     * Check if user can login
     */
    private function userCanLogin($user)
    {
        // User must be active
        if (!$user->isActive()) {
            return false;
        }

        // User must have login credentials (email OR phone AND password)
        if (!$user->canLogin()) {
            return false;
        }

        return true;
    }

    /**
     * Get appropriate error message based on user status
     */
    private function getLoginErrorMessage($user)
    {
        if (!$user->isActive()) {
            switch ($user->status) {
                case 'pending':
                    return 'Your account is pending approval. Please wait for admin approval.';

                case 'suspended':
                    return 'Your account has been suspended. Reason: ' .
                        ($user->suspension_reason ?? 'Contact administrator for details.');

                case 'inactive':
                    return 'Your account is inactive. Please contact administrator.';

                default:
                    return 'Your account status is invalid. Please contact administrator.';
            }
        }

        // User is active but cannot login (no email/phone or password)
        if (!$user->canLogin()) {
            return 'Your account does not have login access. Please contact your branch.';
        }

        return 'Unable to login. Please contact administrator.';
    }

    /**
     * Redirect user to appropriate dashboard based on role
     */
    private function redirectToDashboard($user)
    {
        // System Admin
        if ($user->isSystemAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        // Head Office
        if ($user->isHeadOfficeAdmin() || $user->isHeadOfficeManager()) {
            return redirect()->route('head-office.dashboard');
        }

        // Branch Manager
        if ($user->isBranchManager()) {
            return redirect()->route('branch-manager.dashboard');
        }

        // Branch Secretary
        if ($user->isBranchSecretary()) {
            return redirect()->route('secretary.dashboard');
        }

        // Branch Treasurer
        if ($user->isBranchTreasurer()) {
            return redirect()->route('branch-treasurer.dashboard');
        }

        // Mobile Treasurer
        if ($user->isMobileTreasurer()) {
            return redirect()->route('mobile-treasurer.dashboard');
        }

        // Member
        if ($user->isMember()) {
            return redirect()->route('member.dashboard');
        }

        // Fallback - Home page
        return redirect()->route('home');
    }
}
