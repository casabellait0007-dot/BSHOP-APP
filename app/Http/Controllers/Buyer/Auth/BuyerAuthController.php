<?php

namespace App\Http\Controllers\Buyer\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Auth\Events\Registered;

class BuyerAuthController extends Controller
{
      /**
     * Show login form
     */
    public function showLoginForm(Request $request)
    {
        return view('buyer.auth.login');
    }

    public function showRegistrationForm()
    {
        return view('buyer.auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['required', 'string', 'max:20', 'unique:users,phone'],
            'address' => ['required', 'string', 'max:500'],
            'password' => [
                'required', 
                'confirmed',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
            ],
            'terms' => ['required', 'accepted'],
        ], [
            'name.required' => 'ကျေးဇူးပြု၍ သင့်အမည်ထည့်ပါ',
            'name.string' => 'အမည်သည် စာသားဖြစ်ရမည်',
            'name.max' => 'အမည်သည် အက္ခရာ ၂၅၅ လုံးထက်မကျော်ရ',
            'email.required' => 'ကျေးဇူးပြု၍ သင့်အီးမေးလ်လိပ်စာထည့်ပါ',
            'email.email' => 'ကျေးဇူးပြု၍ မှန်ကန်သောအီးမေးလ်လိပ်စာထည့်ပါ',
            'email.unique' => 'ဤအီးမေးလ်လိပ်စာဖြင့် အကောင့်ရှိပြီးသားဖြစ်သည်',
            'phone.required' => 'ကျေးဇူးပြု၍ သင့်ဖုန်းနံပါတ်ထည့်ပါ',
            'phone.unique' => 'ဤဖုန်းနံပါတ်ဖြင့် အကောင့်ရှိပြီးသားဖြစ်သည်',
            'address.required' => 'ကျေးဇူးပြု၍ သင့်လိပ်စာထည့်ပါ',
            'password.required' => 'ကျေးဇူးပြု၍ လျှို့ဝှက်နံပါတ်ထည့်ပါ',
            'password.confirmed' => 'လျှို့ဝှက်နံပါတ်များ ကိုက်ညီမှုမရှိပါ',
            'password.min' => 'လျှို့ဝှက်နံပါတ်သည် အနည်းဆုံး အက္ခရာ ၈ လုံးရှိရမည်',
            'terms.required' => 'ကျေးဇူးပြု၍ စည်းမျဉ်းများနှင့် သဘောတူညီကြောင်းအတည်ပြုပါ',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'phone_country_code' => $request->phone_country_code ?? '+95',
            'address' => $request->address,
            'usertype' => 'user',
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        // Send success email and SMS
        $this->sendRegistrationSuccessNotification($user);

        // Log in the user
        Auth::login($user);

        // Send email verification notification
        $user->sendEmailVerificationNotification();

        // Redirect to success page first
        return redirect()->route('buyer.success');
    }

    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('web')->attempt($credentials)) {
            $request->session()->regenerate();

            // Check if email is verified
            $user = Auth::user();
            if (!$user->hasVerifiedEmail()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                
                return redirect()->route('buyer.verification.notice')
                    ->with('error', 'Please verify your email address first.');
            }

            return redirect()->intended(route('buyer.dashboard'))
                ->with('success', 'Logged in successfully!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    
    

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function success()
    {
        // Check if user is logged in and not verified
        if (Auth::check() && !Auth::user()->hasVerifiedEmail()) {
            return view('buyer.auth.success');
        }
        
        // If already verified, redirect to dashboard
        return redirect()->route('buyer.dashboard');
    }

    private function sendRegistrationSuccessNotification($user)
    {
        // Send email notification
        // Mail::to($user->email)->send(new BuyerRegistrationSuccess($user));
        
        // Send SMS notification
        // $this->sendSMS($user->phone, 'Registration Successful! Welcome to our platform.');
        
         \Log::info("Buyer registration successful for: {$user->email}");
    }
    
    /**
     * Check email verification status
     */
    public function checkEmailVerification(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            return response()->json([
                'verified' => $user->hasVerifiedEmail()
            ]);
        }
        
        return response()->json(['verified' => false]);
    }

    public function updateEmail(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,' . Auth::id()],
        ]);

        $user = Auth::user();
        $user->email = $request->email;
        $user->email_verified_at = null; // Reset verification status
        $user->save();

        $user->sendEmailVerificationNotification();

        return back()->with('success', 'Email address updated successfully. A new verification link has been sent to your new email address.');
    }
    /**
     * Update the user's password.
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => [
                'required', 
                'confirmed',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
            ],
        ], [
            'current_password.required' => 'လက်ရှိလျှို့ဝှက်နံပါတ်ထည့်ပါ',
            'password.required' => 'လျှို့ဝှက်နံပါတ်ထည့်ပါ',
            'password.confirmed' => 'လျှို့ဝှက်နံပါတ်များ ကိုက်ညီမှုမရှိပါ',
            'password.min' => 'လျှို့ဝှက်နံပါတ်သည် အနည်းဆုံး အက္ခရာ ၈ လုံးရှိရမည်',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('status', 'password-updated');
    }
}