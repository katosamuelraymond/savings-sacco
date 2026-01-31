<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    /**
     * Display the form to request a password reset link.
     */
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Send a reset link to the given user.
     */
    public function sendResetLinkEmail(Request $request)
    {
        // Validate email exists in users table
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email'
        ], [
            'email.exists' => 'We could not find a user with that email address.'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            // We will send the password reset link to this user.
            $response = Password::broker()->sendResetLink(
                $request->only('email')
            );

            // Check the response
            switch ($response) {
                case Password::RESET_LINK_SENT:
                    // Log successful attempt
                    Log::info('Password reset link sent to: ' . $request->email);

                    return back()->with('status', __($response))
                                 ->with('success', 'Password reset link has been sent to your email.');

                case Password::INVALID_USER:
                    return back()->withErrors(['email' => __($response)]);

                case Password::RESET_THROTTLED:
                    return back()->withErrors(['email' => 'Please wait before requesting another reset link.']);

                default:
                    return back()->withErrors(['email' => 'Unable to send reset link. Please try again.']);
            }

        } catch (\Swift_TransportException $e) {
            // Handle SMTP/connection errors
            Log::error('Brevo SMTP Error: ' . $e->getMessage());

            return back()->withErrors([
                'email' => 'Unable to connect to email server. Please try again later.'
            ]);

        } catch (\Exception $e) {
            // Handle other errors
            Log::error('Password reset error: ' . $e->getMessage());

            return back()->withErrors([
                'email' => 'An unexpected error occurred. Please try again or contact support.'
            ]);
        }
    }

    /**
     * Test Brevo connection (for debugging)
     */
    public function testBrevoConnection()
    {
        try {
            // Test connection
            $transport = new \Swift_SmtpTransport(
                env('MAIL_HOST'),
                env('MAIL_PORT'),
                env('MAIL_ENCRYPTION')
            );

            $transport->setUsername(env('MAIL_USERNAME'));
            $transport->setPassword(env('MAIL_PASSWORD'));

            $mailer = new \Swift_Mailer($transport);

            // Test email
            $message = (new \Swift_Message('Brevo Connection Test'))
                ->setFrom([env('MAIL_FROM_ADDRESS') => env('MAIL_FROM_NAME')])
                ->setTo(['test@example.com'])
                ->setBody('This is a test email to verify Brevo SMTP connection.');

            $result = $mailer->send($message);

            return response()->json([
                'success' => true,
                'message' => 'Brevo connection successful. Test email sent.',
                'result' => $result
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Brevo connection failed.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
