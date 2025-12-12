<?php

namespace App\Http\Controllers\Merchant\Auth;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Auth\Events\Registered;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Str;
use App\Mail\MerchantCreatedByAdminMail;
use Illuminate\Support\Facades\Mail;

class MerchantAuthController extends Controller
{
    public function showRegistrationForm()
    {
        return view('merchant.auth.register-step1');
    }

    // Step 1 - Process basic registration
    public function registerStep1(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:merchants',
            'phone_country_code' => 'required|string|max:10',
            'phone' => 'required|string|max:20',
            'nrc' => 'required|string|max:255|regex:/^[0-9]+\/[A-Za-z]+\([A-Za-z]\)[0-9]+$/',
            'nrc_images' => 'required|array|min:2|max:2',
            'nrc_images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'nrc_image_types' => 'required|array|size:2',
            'address' => 'required|string|max:500',
            'age' => 'required|integer|min:18',
            'password' => [
                'required', 
                'confirmed',
                'min:8',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*])[A-Za-z\d!@#$%^&*]+$/'
            ],
        ], [
            'name.required' => 'Please enter your full name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered. Please use a different email.',
            'phone.required' => 'Please enter your phone number.',
            'nrc.required' => 'Please enter your NRC number.',
            'nrc.regex' => 'Invalid NRC format. (e.g., 1/BAMANA(N)098876)',
            'nrc_images.required' => 'Please upload NRC images.',
            'nrc_images.*.image' => 'NRC images must be valid image files.',
            'nrc_images.*.mimes' => 'NRC images must be in JPEG, PNG, JPG, or GIF format.',
            'nrc_images.*.max' => 'Each NRC image must not exceed 2MB.',
            'nrc_images.min' => 'Please upload both front and back sides of NRC.',
            'nrc_images.max' => 'Only two NRC images are allowed.',
            'address.required' => 'Please enter your address.',
            'age.required' => 'Please enter your age.',
            'age.min' => 'You must be at least 18 years old.',
            'password.required' => 'Please enter a password.',
            'password.min' => 'Password must be at least 8 characters long.',
            'password.confirmed' => 'Password confirmation does not match.',
            'password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character (!@#$%^&*).',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Handle NRC images upload with type identification
        $nrcImagePaths = [];
        if ($request->hasFile('nrc_images')) {
            $images = $request->file('nrc_images');
            $imageTypes = $request->input('nrc_image_types', []);
            
            foreach ($images as $index => $image) {
                $type = isset($imageTypes[$index]) ? $imageTypes[$index] : 'unknown';
                $filename = 'nrc_' . $type . '_' . time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $path = $image->storeAs('merchants/nrc_images', $filename, 'storage_uploads');
                $nrcImagePaths[] = $path;
            }
        }

        // Store step 1 data in session with image paths
        $step1Data = $request->except(['_token', 'password_confirmation', 'nrc_images', 'nrc_image_types']);
        $step1Data['nrc_images'] = $nrcImagePaths;
        $step1Data['nrc_image_types'] = $request->input('nrc_image_types');
        $step1Data['password'] = $request->password; // Store password temporarily
        
        $request->session()->put('merchant_registration_step1', $step1Data);

        return redirect()->route('merchant.register.step2');
    }

    // Step 2 - Show detailed registration form
    public function showRegistrationStep2()
    {
        if (!session('merchant_registration_step1')) {
            return redirect()->route('merchant.register')->with('error', 'Please complete step 1 first.');
        }

        return view('merchant.auth.register-step2');
    }

    // Step 2 - Process detailed registration and create merchant
    public function registerStep2(Request $request)
    {
        if (!session('merchant_registration_step1')) {
            return redirect()->route('merchant.register')->with('error', 'Please complete step 1 first.');
        }

        $validator = Validator::make($request->all(), [
            'business_name' => 'required|string|max:255',
            'registration_id' => 'required|string|max:255|unique:merchants,registration_id',
            'business_owner_name' => 'required|string|max:255',
            'business_address' => 'required|string',
            'business_registration_file' => 'required|file|mimes:pdf,jpeg,png,jpg|max:5120',
            'shop_slug' => 'required|string|max:255|unique:merchants,shop_slug',
            'shop_description' => 'nullable|string',
            'shop_phone_country_code' => 'nullable|string|max:10',
            'shop_phone' => 'nullable|string|max:20',
            'shop_email' => 'nullable|email|max:255',
            'shop_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'shop_banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'product_type' => 'required|string|max:255',
            'product_category' => 'required|array|min:1',
            'product_category.*' => 'string',
            'target_audience' => 'required|array|min:1',
            'target_audience.*' => 'string',
            'target_age' => 'required|array|min:1',
            'target_age.*' => 'string',
            'estimated_monthly_revenue' => 'required|array|min:1',
            'estimated_monthly_revenue.*' => 'string',
            'estimated_product_quantity' => 'required|integer|min:1',
            'terms' => 'required|accepted',
        ], [
            // Business Information Messages
            'business_name.required' => 'Please enter your business name.',
            'registration_id.required' => 'Please enter your business registration ID.',
            'registration_id.unique' => 'This registration ID is already registered. Please use a different ID.',
            'business_owner_name.required' => 'Please enter business owner name.',
            'business_address.required' => 'Please enter your business address.',
            'business_registration_file.required' => 'Please upload your business registration file.',
            'business_registration_file.mimes' => 'Business registration file must be in PDF, JPEG, or PNG format.',
            
            // Shop Information Messages
            'shop_slug.required' => 'Please enter your shop URL slug.',
            'shop_slug.unique' => 'This shop slug is already taken. Please choose a different one.',
            
            // Product Information Messages
            'product_type.required' => 'Please enter your product type.',
            'product_category.required' => 'Please select at least one product category.',
            'product_category.min' => 'Please select at least one product category.',
            'target_audience.required' => 'Please select at least one target audience.',
            'target_age.required' => 'Please select at least one target age group.',
            
            // Revenue Information Messages
            'estimated_monthly_revenue.required' => 'Please select at least one estimated monthly revenue.',
            'estimated_product_quantity.required' => 'Please enter estimated product quantity.',
            
            // Terms Message
            'terms.required' => 'You must agree to the BShop Terms of Service and Privacy Policy.',
            'terms.accepted' => 'You must agree to the BShop Terms of Service and Privacy Policy.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Get step 1 data from session
        $step1Data = session('merchant_registration_step1');
        
        // Handle file uploads for step 2
        $shopLogoPath = null;
        $shopBannerPath = null;
        $businessRegistrationFilePath = null;

        if ($request->hasFile('shop_logo')) {
            $shopLogoPath = $request->file('shop_logo')->store('merchants/shop_logos', 'storage_uploads');
        }

        if ($request->hasFile('shop_banner')) {
            $shopBannerPath = $request->file('shop_banner')->store('merchants/shop_banners', 'storage_uploads');
        }

        if ($request->hasFile('business_registration_file')) {
            $businessRegistrationFilePath = $request->file('business_registration_file')->store('merchants/business_files', 'storage_uploads');
        }

        // Create merchant
        $merchant = Merchant::create([
            // Step 1 Data
            'name' => $step1Data['name'],
            'email' => $step1Data['email'],
            'phone' => $step1Data['phone'],
            'phone_country_code' => $step1Data['phone_country_code'] ?? '+95',
            'nrc' => $step1Data['nrc'],
            'nrc_images' => $step1Data['nrc_images'] ?? [],
            'address' => $step1Data['address'],
            'age' => $step1Data['age'],
            'password' => Hash::make($step1Data['password']),
            
            // Step 2 Data
            'business_name' => $request->business_name,
            'registration_id' => $request->registration_id,
            'business_owner_name' => $request->business_owner_name,
            'business_address' => $request->business_address,
            'business_registration_file' => $businessRegistrationFilePath,
            'shop_name' => $request->business_name, // Use business name as shop name initially
            'shop_slug' => Str::slug($request->shop_slug),
            'shop_description' => $request->shop_description,
            'shop_phone_country_code' => $request->shop_phone_country_code ?? '+95',
            'shop_phone' => $request->shop_phone,
            'shop_email' => $request->shop_email,
            'shop_logo' => $shopLogoPath,
            'shop_banner' => $shopBannerPath,
            'product_type' => $request->product_type,
            'product_category' => $request->product_category,
            'target_audience' => $request->target_audience,
            'target_age' => $request->target_age,
            'estimated_monthly_revenue' => $request->estimated_monthly_revenue,
            'estimated_product_quantity' => $request->estimated_product_quantity,
            'status' => Merchant::STATUS_PENDING,
            'email_verified_at' => null,
        ]);

        // Assign merchant role
        $merchant->assignRole('merchant');

        // Send email verification notification
        event(new Registered($merchant));

        // Send email notification to admin about new merchant registration
        $this->sendAdminNotification($merchant);

        // Clear session data
        $request->session()->forget('merchant_registration_step1');

        // Redirect to review page
        return redirect()->route('merchant.review')->with('success', 'Registration completed successfully! Your account is under review. Please verify your email address.');
    }

    public function showLoginForm()
    {
        return view('merchant.auth.login');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'password.required' => 'Please enter your password.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $credentials = $request->only('email', 'password');

        if (Auth::guard('merchant')->attempt($credentials, $request->boolean('remember'))) {
            $merchant = Auth::guard('merchant')->user();
            
            // Step 1: Check email verification
            if (!$merchant->hasVerifiedEmail()) {
                $request->session()->regenerate();
                return redirect()->route('merchant.verification.notice')
                    ->with('warning', 'Please verify your email address.');
            }
            
            // Step 2: Check merchant status
            if ($merchant->isPending()) {
                $request->session()->regenerate();
                return redirect()->route('merchant.review')
                    ->with('info', 'Your account is pending admin approval.');
            }
            
            if ($merchant->isRejected()) {
                Auth::guard('merchant')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                
                return redirect()->route('merchant.login')
                    ->withErrors([
                        'email' => 'Your account has been rejected. Please contact admin for more information.'
                    ])
                    ->withInput();
            }
            
            if ($merchant->isSuspended()) {
                Auth::guard('merchant')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                
                return redirect()->route('merchant.login')
                    ->withErrors([
                        'email' => 'Your account has been suspended. Please contact admin.'
                    ])
                    ->withInput();
            }

            // Step 3: If approved and verified, allow access to dashboard
            if ($merchant->isApproved() && $merchant->hasVerifiedEmail()) {
                $request->session()->regenerate();
                return redirect()->intended(route('merchant.dashboard'))
                    ->with('success', 'Login successful! Welcome to your dashboard.');
            }
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->withInput();
    }

    public function review()
    {
        // Check if there's a success message from registration
        $request = request();
        
        // If user is not logged in but has registration success in session
        if (!Auth::guard('merchant')->check()) {
            if ($request->session()->has('success') || $request->session()->has('registration_success')) {
                // ဒီမှာ session ကိုဖျက်မပေးသေးဘူး။ ဘာလို့လဲဆိုတော့ နောက်တစ်ခါ refresh လုပ်ရင်လည်း ပြဖို့ပါ
                return view('merchant.auth.review');
            }
            
            return redirect()->route('merchant.login')
                ->with('error', 'Please login to view your account status.');
        }

        // If merchant is logged in, check their status
        $merchant = Auth::guard('merchant')->user();
        
        // Only show review page for pending merchants
        if (!$merchant->isPending()) {
            if ($merchant->isApproved()) {
                return redirect()->route('merchant.dashboard')
                    ->with('info', 'Your account is already approved.');
            } elseif ($merchant->isRejected()) {
                Auth::guard('merchant')->logout();
                return redirect()->route('merchant.login')
                    ->with('error', 'Your account has been rejected. Please contact admin.');
            } elseif ($merchant->isSuspended()) {
                Auth::guard('merchant')->logout();
                return redirect()->route('merchant.login')
                    ->with('error', 'Your account has been suspended. Please contact admin.');
            }
        }

        return view('merchant.auth.review');
    }

    public function logout(Request $request)
    {
        Auth::guard('merchant')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function checkEmailVerification(Request $request)
    {
        if ($request->user('merchant') && $request->user('merchant')->hasVerifiedEmail()) {
            return response()->json(['verified' => true]);
        }
        
        return response()->json(['verified' => false]);
    }

    public function updateEmail(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:merchants,email,' . Auth::guard('merchant')->id()],
        ]);

        $merchant = Auth::guard('merchant')->user();
        $merchant->email = $request->email;
        $merchant->email_verified_at = null;
        $merchant->save();

        $merchant->sendEmailVerificationNotification();

        return back()->with('success', 'Email address updated successfully. A new verification link has been sent to your new email address.');
    }

    /**
     * Update the merchant's password.
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password:merchant'],
            'password' => ['required', 'confirmed', 'min:8', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]+$/'],
        ], [
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters long.',
            'password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character (!@#$%^&*).',
            'password.confirmed' => 'Password confirmation does not match.',
        ]);

        $request->user('merchant')->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('status', 'password-updated');
    }

    /**
     * Send notification to admin about new merchant registration
     */
    private function sendAdminNotification($merchant)
    {
        // Send email notification to admin
        \Log::info("New merchant registration: {$merchant->business_name} ({$merchant->email})");
        
        // You can implement email notification here
        // Mail::to(config('mail.admin_email'))->send(new NewMerchantRegistration($merchant));
    }
}