<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show welcome page
     */
    public function welcome()
    {
        return view('welcome');
    }

    /**
     * Show home page (redirects based on auth)
     */
    public function home()
    {
        if (auth()->check()) {
            $user = auth()->user();

            return match($user->user_type) {
                'admin' => redirect()->route('admin.dashboard'),
                'treasurer' => redirect()->route('treasurer.dashboard'),
                'secretary' => redirect()->route('secretary.dashboard'),
                default => redirect()->route('member.dashboard'),
            };
        }

        return redirect()->route('welcome');
    }
}
