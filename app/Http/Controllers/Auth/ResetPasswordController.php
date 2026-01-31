<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class ResetPasswordController extends Controller
{
    /**
     * Display the password reset view for the given token.
     */
    public function showResetForm(Request $request, $token = null)
    {
        return view('auth.reset-password')->with(
            ['token' => $token, 'email' => $request->email]
        );
    }

    /**
     * Reset the given user's password.
     */
    public function reset(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/',
        ], [
            'password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, one number and one special character.',
            'password.confirmed' => 'Password confirmation does not match.',
            'password.min' => 'Password must be at least 8 characters long.'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            // Here we will attempt to reset the user's password.
            $response = Password::broker()->reset(
                $request->only('email', 'password', 'password_confirmation', 'token'),
                function ($user, $password) {
                    $this->resetPassword($user, $password);
                }
            );

            // Check the response
            switch ($response) {
                case Password::PASSWORD_RESET:
                    // Log successful password reset
                    Log::info('Password reset successful for: ' . $request->email);

                    return redirect()->route('login.page')
                        ->with('status', 'Your password has been reset successfully! You can now login with your new password.')
                        ->with('success', true);

                case Password::INVALID_TOKEN:
                    return back()->withErrors(['token' => 'This password reset token is invalid or has expired.']);

                case Password::INVALID_USER:
                    return back()->withErrors(['email' => 'We cannot find a user with that email address.']);

                default:
                    return back()->withErrors(['email' => __($response)]);
            }

        } catch (\Exception $e) {
            Log::error('Password reset error: ' . $e->getMessage());

            return back()->withErrors([
                'email' => 'An error occurred while resetting your password. Please try again.'
            ]);
        }
    }

    /**
     * Reset the given user's password.
     */
    protected function resetPassword($user, $password)
    {
        $user->password = Hash::make($password);
        $user->setRememberToken(Str::random(60));
        $user->save();

        event(new PasswordReset($user));

        // Optional: Send confirmation email via Brevo
        $this->sendPasswordChangeConfirmation($user);
    }

    /**
     * Send password change confirmation email
     */
    protected function sendPasswordChangeConfirmation($user)
    {
        try {
            Mail::send('emails.password-changed', ['user' => $user], function ($message) use ($user) {
                $message->to($user->email)
                        ->subject('Password Changed Successfully - Capital Investment Club');
            });

            Log::info('Password change confirmation sent to: ' . $user->email);

        } catch (\Exception $e) {
            Log::error('Failed to send password change confirmation: ' . $e->getMessage());
            // Don't throw error - password reset was successful
        }
    }
}
