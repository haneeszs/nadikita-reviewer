<?php
namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            AuditLog::create([
                'actor_id' => Auth::user()->reviewer_code ?? 'REV-01',
                'actor_role' => 'Third-Party Reviewer',
                'action' => 'USER_LOGIN',
                'target_record' => Auth::user()->email,
                'details' => 'Reviewer signed in to NadiKita Website.',
            ]);

            return redirect()->intended(route('reviewer.dashboard'));
        }

        // Wrong password or unrecognized email
        return back()
            ->withInput($request->only('email', 'remember'))
            ->withErrors([
                'auth_failed' => 'Incorrect email address or password. Please verify your credentials and try again.',
            ]);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        AuditLog::create([
            'actor_id' => 'REV-' . str_pad($user->id, 2, '0', STR_PAD_LEFT),
            'actor_role' => 'Third-Party Reviewer',
            'action' => 'REGISTERED_ACCOUNT',
            'target_record' => $user->email,
            'details' => "New third-party reviewer account created for {$user->name}.",
        ]);

        return redirect()->route('reviewer.dashboard')
            ->with('success', 'Welcome to NadiKita! Your reviewer account has been created.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('status', 'You have been securely signed out.');
    }
}