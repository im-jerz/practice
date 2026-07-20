<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\EmailVerificationCode;
use App\Mail\VerificationCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|alpha_dash|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        $this->sendVerificationCode($user);

        return redirect()->route('verify.show')->with('success', 'Account created! Please check your email for the verification code.');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $login = $credentials['login'];
        $password = $credentials['password'];

        $user = User::where('email', $login)
            ->orWhere('username', $login)
            ->first();

        if (!$user || !Hash::check($password, $user->password)) {
            return back()->withErrors([
                'login' => 'The provided credentials do not match our records.',
            ])->onlyInput('login');
        }

        Auth::login($user);

        return redirect()->intended(route('tasks.index'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function showVerify()
    {
        if (Auth::check() && Auth::user()->email_verified_at) {
            return redirect()->route('tasks.index');
        }

        if (!Auth::check()) {
            return redirect()->route('login');
        }

        return view('auth.verify');
    }

    public function showVerifyFromDashboard()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->email_verified_at) {
            return redirect()->route('tasks.index')->with('success', 'Your email is already verified!');
        }

        $this->sendVerificationCode(Auth::user());

        return redirect()->route('verify.show')->with('success', 'A verification code has been sent to your email.');
    }

    public function verify(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->email_verified_at) {
            return redirect()->route('tasks.index');
        }

        $verificationCode = EmailVerificationCode::where('user_id', $user->id)
            ->where('code', $validated['code'])
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (!$verificationCode) {
            return back()->withErrors([
                'code' => 'Invalid or expired verification code.',
            ])->onlyInput('code');
        }

        $user->update(['email_verified_at' => now()]);
        $verificationCode->delete();

        Auth::login($user);

        return redirect()->route('tasks.index')->with('success', 'Email verified successfully!');
    }

    public function resendCode(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->email_verified_at) {
            return redirect()->route('tasks.index');
        }

        $this->sendVerificationCode($user);

        return back()->with('success', 'A new verification code has been sent to your email.');
    }

    private function sendVerificationCode(User $user): void
    {
        $user->verificationCodes()->delete();

        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        EmailVerificationCode::create([
            'user_id' => $user->id,
            'code' => $code,
            'expires_at' => now()->addMinutes(15),
        ]);

        Mail::to($user->email)->send(new VerificationCode($user, $code));
    }
}
