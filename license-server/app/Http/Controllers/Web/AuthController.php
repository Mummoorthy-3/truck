<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;

class AuthController extends Controller
{
    /**
     * Show login form.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Handle login and generate OTP.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Generate 6-digit OTP
            $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $user->update([
                'otp_code' => $otp,
                'otp_expires_at' => Carbon::now()->addMinutes(10),
            ]);

            // LOG OTP for development
            \Log::info("OTP for {$user->email}: {$otp}");

            // Redirect to OTP verification
            return redirect()->route('auth.otp')->with('email', $user->email);
        }

        return back()->withErrors(['email' => 'The provided credentials do not match our records.']);
    }

    /**
     * Show signup form.
     */
    public function showSignup()
    {
        return view('auth.signup');
    }

    /**
     * Handle signup.
     */
    public function signup(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $company = \App\Models\Company::firstOrCreate(
            ['email' => $data['email']],
            ['name' => $data['name'] . "'s Company"]
        );

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'user',
            'company_id' => $company->id,
        ]);

        // Automatically create and assign the Free plan
        $freePlan = \App\Models\SubscriptionPlan::firstOrCreate(
            ['slug' => 'free'],
            [
                'name' => 'Free',
                'price' => 0,
                'offline_days' => 3,
                'max_devices' => 1,
                'features' => ['Basic Access', '1 Device'],
                'is_active' => true,
            ]
        );

        \App\Models\Subscription::create([
            'company_id' => $company->id,
            'subscription_plan_id' => $freePlan->id,
            'starts_at' => now(),
            'expires_at' => now()->addMonth(), // Free plan valid for 1 month by default
            'status' => 'active',
            'payment_reference' => 'FREE_WELCOME_SIGNUP',
            'meta' => ['gateway' => 'system']
        ]);

        Auth::login($user);

        return redirect()->route('user.dashboard');
    }

    /**
     * Show OTP verification form.
     */
    public function showOtp()
    {
        if (!Auth::check())
            return redirect()->route('login');
        return view('auth.otp');
    }

    /**
     * Verify OTP.
     */
    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => 'required|digits:6']);
        $user = Auth::user();

        if ($user->otp_code === $request->otp && Carbon::now()->lt($user->otp_expires_at)) {
            $user->update(['otp_code' => null, 'otp_expires_at' => null]);

            return $user->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('user.dashboard');
        }

        return back()->withErrors(['otp' => 'Invalid or expired OTP code.']);
    }

    /**
     * Handle logout.
     */
    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
}
