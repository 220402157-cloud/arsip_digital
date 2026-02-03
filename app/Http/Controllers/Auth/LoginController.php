<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse; // Explicitly import RedirectResponse
use Illuminate\Support\Facades\Auth; // Use the Auth facade for clarity

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home'; // This will be the default if no specific type match

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // Guests can access the login form, but authenticated users are redirected away
        $this->middleware('guest')->except('logout');
    }

    /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request): RedirectResponse
    {
        // Validate the form data
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Attempt to log the user in
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            // Authentication successful
            $user = Auth::user(); // Get the authenticated user

            // Redirect based on user type
          
        }

        // If authentication fails, redirect back to the login form with an error message
        return redirect()->route('login')
                         ->withErrors(['email' => 'These credentials do not match our records.'])
                         ->withInput($request->only('email')); // Keep the email input for convenience
    }
}