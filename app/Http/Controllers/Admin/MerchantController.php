<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Mail\MerchantApprovedMail;
use App\Mail\MerchantRejectedMail;
use App\Mail\MerchantStatusUpdatedMail;
use App\Mail\MerchantCreatedByAdminMail;
use Illuminate\Support\Facades\Mail;

class MerchantController extends Controller
{
    public function index(Request $request)
    {
        $query = Merchant::withCount('products');

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('business_name', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('registration_id', 'like', "%{$search}%")
                  ->orWhere('shop_name', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter by featured
        if ($request->has('featured') && $request->featured != '') {
            $query->where('is_featured', $request->featured == '1');
        }

        $merchants = $query->latest()->paginate(5);

        // Statistics for the cards
        $totalMerchants = Merchant::count();
        $approvedMerchants = Merchant::where('status', 'approved')->count();
        $pendingMerchants = Merchant::where('status', 'pending')->count();
        $featuredMerchants = Merchant::where('is_featured', true)->count();

        return view('admin.merchants.index', compact(
            'merchants', 
            'totalMerchants', 
            'approvedMerchants', 
            'pendingMerchants', 
            'featuredMerchants'
        ));
    }

    public function create()
    {
        return view('admin.merchants.create');
    }

    public function store(Request $request)
    {
        // Password validation rules
        $passwordRules = [
            'required',
            'string',
            'min:8',
            'confirmed',
            'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*])[A-Za-z\d!@#$%^&*]+$/'
        ];

        $validated = $request->validate([
            // Personal Information
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:merchants,email',
            'phone_country_code' => 'required|string|max:10',
            'phone' => 'required|string|max:20',
            'nrc' => 'required|string|max:255|regex:/^[0-9]+\/[A-Za-z]+\([A-Za-z]\)[0-9]+$/',
            'nrc_images' => 'required|array|min:2|max:2',
            'nrc_images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'address' => 'required|string|max:500',
            'age' => 'required|integer|min:18|max:100',
            'password' => $passwordRules,

            // Business Information
            'business_name' => 'required|string|max:255',
            'registration_id' => 'required|string|unique:merchants,registration_id',
            'business_owner_name' => 'required|string|max:255',
            'business_address' => 'required|string',
            'business_registration_file' => 'required|file|mimes:pdf,jpeg,png,jpg|max:5120',

            // Shop Information
            'shop_name' => 'required|string|max:255',
            'shop_slug' => 'required|alpha_dash|unique:merchants,shop_slug',
            'shop_description' => 'nullable|string',
            'shop_phone_country_code' => 'nullable|string|max:10',
            'shop_phone' => 'nullable|string|max:20',
            'shop_email' => 'nullable|email',
            'shop_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'shop_banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',

            // Additional Information
            'estimated_monthly_revenue' => 'required|array|min:1',
            'estimated_monthly_revenue.*' => 'string|in:2500000,5000000,7500000,10000000,above_10m',
            'estimated_product_quantity' => 'required|integer|min:1',
            'product_type' => 'required|string|max:255',
            'product_category' => 'required|array|min:1',
            'product_category.*' => 'string|in:electronics,fashion,home,beauty,sports,toys,food,books,automotive,other',
            'target_audience' => 'required|array|min:1',
            'target_audience.*' => 'string|in:male,female,kids',
            'target_age' => 'required|array|min:1',
            'target_age.*' => 'string|in:<10,10-20,20-40,40-60,>60',
            'status' => 'required|in:pending,approved,rejected,suspended',
            'is_featured' => 'sometimes|boolean',
            'admin_notes' => 'nullable|string',
        ], [
            // Custom validation messages
            'name.required' => 'Please enter merchant name.',
            'email.required' => 'Please enter email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
            'phone.required' => 'Please enter phone number.',
            'nrc.required' => 'Please enter NRC number.',
            'nrc.regex' => 'Invalid NRC format. (e.g., 1/BAMANA(N)098876)',
            'nrc_images.required' => 'Please upload NRC images.',
            'nrc_images.min' => 'Please upload both front and back sides of NRC.',
            'nrc_images.max' => 'Only two NRC images are allowed.',
            'age.required' => 'Please enter age.',
            'age.min' => 'Merchant must be at least 18 years old.',
            'password.required' => 'Please enter password.',
            'password.min' => 'Password must be at least 8 characters long.',
            'password.confirmed' => 'Password confirmation does not match.',
            'password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character (!@#$%^&*).',
        ]);

        // Handle NRC images upload - USING storage_uploads DISK
        $nrcImagePaths = [];
        if ($request->hasFile('nrc_images')) {
            $images = $request->file('nrc_images');
            $imageTypes = ['front', 'back'];
            
            foreach ($images as $index => $image) {
                $type = $imageTypes[$index] ?? 'unknown';
                $filename = 'nrc_' . $type . '_' . time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $path = $image->storeAs('merchants/nrc_images', $filename, 'storage_uploads');
                $nrcImagePaths[] = $path;
            }
        }

        // Handle business registration file - USING storage_uploads DISK
        $businessRegistrationFilePath = null;
        if ($request->hasFile('business_registration_file')) {
            $filename = 'business_reg_' . time() . '_' . uniqid() . '.' . $request->file('business_registration_file')->getClientOriginalExtension();
            $businessRegistrationFilePath = $request->file('business_registration_file')->storeAs('merchants/business_files', $filename, 'storage_uploads');
        }

        // Handle shop logo - USING storage_uploads DISK
        $shopLogoPath = null;
        if ($request->hasFile('shop_logo')) {
            $filename = 'logo_' . time() . '_' . uniqid() . '.' . $request->file('shop_logo')->getClientOriginalExtension();
            $shopLogoPath = $request->file('shop_logo')->storeAs('merchants/shop_logos', $filename, 'storage_uploads');
        }

        // Handle shop banner - USING storage_uploads DISK
        $shopBannerPath = null;
        if ($request->hasFile('shop_banner')) {
            $filename = 'banner_' . time() . '_' . uniqid() . '.' . $request->file('shop_banner')->getClientOriginalExtension();
            $shopBannerPath = $request->file('shop_banner')->storeAs('merchants/shop_banners', $filename, 'storage_uploads');
        }

        // Generate shop slug if not provided
        $shopSlug = $validated['shop_slug'];
        if (empty($shopSlug)) {
            $shopSlug = Str::slug($validated['shop_name']);
            
            // Make sure slug is unique
            $count = Merchant::where('shop_slug', 'like', $shopSlug . '%')->count();
            if ($count > 0) {
                $shopSlug = $shopSlug . '-' . ($count + 1);
            }
        }

        // Create merchant
        $merchant = Merchant::create([
            // Personal Information
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone_country_code' => $validated['phone_country_code'],
            'phone' => $validated['phone'],
            'nrc' => $validated['nrc'],
            'nrc_images' => $nrcImagePaths,
            'address' => $validated['address'],
            'age' => $validated['age'],
            'password' => Hash::make($validated['password']),

            // Business Information
            'business_name' => $validated['business_name'],
            'registration_id' => $validated['registration_id'],
            'business_owner_name' => $validated['business_owner_name'],
            'business_address' => $validated['business_address'],
            'business_registration_file' => $businessRegistrationFilePath,

            // Shop Information
            'shop_name' => $validated['shop_name'],
            'shop_slug' => $shopSlug,
            'shop_description' => $validated['shop_description'],
            'shop_phone_country_code' => $validated['shop_phone_country_code'] ?? '+95',
            'shop_phone' => $validated['shop_phone'],
            'shop_email' => $validated['shop_email'],
            'shop_logo' => $shopLogoPath,
            'shop_banner' => $shopBannerPath,

            // Additional Information
            'estimated_monthly_revenue' => $validated['estimated_monthly_revenue'],
            'estimated_product_quantity' => $validated['estimated_product_quantity'],
            'product_type' => $validated['product_type'],
            'product_category' => $validated['product_category'],
            'target_audience' => $validated['target_audience'],
            'target_age' => $validated['target_age'],
            'status' => 'pending', // Always start with pending
            'is_featured' => $request->boolean('is_featured', false),
            'admin_notes' => $validated['admin_notes'],
            
            // Email verification
            'email_verified_at' => null, // Will be set when approved
        ]);

        // Assign merchant role
        $merchant->assignRole('merchant');

        // Send email verification notification
        $merchant->sendEmailVerificationNotification();

        // Send welcome email with temporary password
        try {
            Mail::to($merchant->email)->send(new MerchantCreatedByAdminMail($merchant, $validated['password']));
        } catch (\Exception $e) {
            \Log::error('Failed to send merchant creation email: ' . $e->getMessage());
        }

        // Redirect to review page with success message
        return redirect()->route('main.merchants.show', $merchant)
            ->with('success', 'Merchant created successfully. Verification email has been sent.');
    }

    public function show(Merchant $merchant)
    {
        $merchant->load('products');
        return view('admin.merchants.show', compact('merchant'));
    }

    public function edit(Merchant $merchant)
    {
        // Ensure product_category is always an array for the form
        if ($merchant->product_category && !is_array($merchant->product_category)) {
            $merchant->product_category = is_string($merchant->product_category) 
                ? json_decode($merchant->product_category, true) 
                : (array)$merchant->product_category;
        }
        
        // Ensure other JSON fields are arrays
        if ($merchant->target_audience && !is_array($merchant->target_audience)) {
            $merchant->target_audience = json_decode($merchant->target_audience, true);
        }
        
        if ($merchant->target_age && !is_array($merchant->target_age)) {
            $merchant->target_age = json_decode($merchant->target_age, true);
        }
        
        if ($merchant->estimated_monthly_revenue && !is_array($merchant->estimated_monthly_revenue)) {
            $merchant->estimated_monthly_revenue = json_decode($merchant->estimated_monthly_revenue, true);
        }
        
        // Handle NRC images for display
        $nrcImages = $merchant->nrc_images;
        if (is_string($nrcImages)) {
            $nrcImages = json_decode($nrcImages, true);
        }
        $merchant->nrc_images_for_edit = $nrcImages;
        
        return view('admin.merchants.edit', compact('merchant'));
    }

    public function update(Request $request, Merchant $merchant)
    {
        $passwordRules = [
            'nullable',
            'string',
            'min:8',
            'confirmed',
            'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*])[A-Za-z\d!@#$%^&*]+$/'
        ];

        $validated = $request->validate([
            // Personal Information
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('merchants')->ignore($merchant->id),
            ],
            'phone_country_code' => 'required|string|max:10',
            'phone' => 'required|string|max:20',
            'nrc' => 'required|string|max:255|regex:/^[0-9]+\/[A-Za-z]+\([A-Za-z]\)[0-9]+$/',
            'nrc_images' => 'nullable|array|min:1|max:2',
            'nrc_images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'address' => 'required|string|max:500',
            'age' => 'required|integer|min:18|max:100',
            'password' => $passwordRules,

            // Business Information
            'business_name' => 'required|string|max:255',
            'registration_id' => [
                'required',
                'string',
                Rule::unique('merchants')->ignore($merchant->id),
            ],
            'business_owner_name' => 'required|string|max:255',
            'business_address' => 'required|string',
            'business_registration_file' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:5120',

            // Shop Information
            'shop_name' => 'required|string|max:255',
            'shop_slug' => [
                'required',
                'alpha_dash',
                Rule::unique('merchants')->ignore($merchant->id),
            ],
            'shop_description' => 'nullable|string',
            'shop_phone_country_code' => 'nullable|string|max:10',
            'shop_phone' => 'nullable|string|max:20',
            'shop_email' => 'nullable|email',
            'shop_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'shop_banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',

            // Additional Information
            'estimated_monthly_revenue' => 'required|array|min:1',
            'estimated_monthly_revenue.*' => 'string|in:2500000,5000000,7500000,10000000,above_10m',
            'estimated_product_quantity' => 'required|integer|min:1',
            'product_type' => 'required|string|max:255',
            'product_category' => 'required|array|min:1',
            'product_category.*' => 'string|in:electronics,fashion,home,beauty,sports,toys,food,books,automotive,other',
            'target_audience' => 'required|array|min:1',
            'target_audience.*' => 'string|in:male,female,kids',
            'target_age' => 'required|array|min:1',
            'target_age.*' => 'string|in:<10,10-20,20-40,40-60,>60',
            'status' => 'required|in:pending,approved,rejected,suspended',
            'is_featured' => 'sometimes|boolean',
            'admin_notes' => 'nullable|string',
            
            // Remove file checkboxes
            'remove_nrc_images' => 'nullable|boolean',
            'remove_shop_logo' => 'nullable|boolean',
            'remove_shop_banner' => 'nullable|boolean',
            'remove_business_file' => 'nullable|boolean',
        ], [
            'age.min' => 'Merchant must be at least 18 years old.',
            'password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character (!@#$%^&*).',
        ]);

        // Handle NRC images
        $nrcImagePaths = $merchant->nrc_images ?? [];
        
        // Convert string to array if needed
        if (is_string($nrcImagePaths)) {
            $nrcImagePaths = json_decode($nrcImagePaths, true) ?? [];
        }
        
        // If user wants to remove NRC images
        if ($request->has('remove_nrc_images') && $request->remove_nrc_images == '1') {
            // Delete old images from storage
            if (!empty($nrcImagePaths)) {
                foreach ($nrcImagePaths as $oldImage) {
                    if ($oldImage && Storage::disk('storage_uploads')->exists($oldImage)) {
                        Storage::disk('storage_uploads')->delete($oldImage);
                    }
                }
            }
            $nrcImagePaths = [];
        }
        
        // Upload new NRC images if provided
        if ($request->hasFile('nrc_images')) {
            // Delete old images first
            if (!empty($nrcImagePaths)) {
                foreach ($nrcImagePaths as $oldImage) {
                    if ($oldImage && Storage::disk('storage_uploads')->exists($oldImage)) {
                        Storage::disk('storage_uploads')->delete($oldImage);
                    }
                }
            }
            
            $nrcImagePaths = [];
            $images = $request->file('nrc_images');
            
            foreach ($images as $index => $image) {
                $type = ($index == 0) ? 'front' : 'back';
                $filename = 'nrc_' . $type . '_' . time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                
                // Store in storage_uploads disk
                $path = $image->storeAs('merchants/nrc_images', $filename, 'storage_uploads');
                $nrcImagePaths[] = $path;
            }
        }

        // Handle business registration file
        $businessRegistrationFilePath = $merchant->business_registration_file;
        if ($request->has('remove_business_file') && $request->remove_business_file == '1') {
            if ($businessRegistrationFilePath && Storage::disk('storage_uploads')->exists($businessRegistrationFilePath)) {
                Storage::disk('storage_uploads')->delete($businessRegistrationFilePath);
            }
            $businessRegistrationFilePath = null;
        }
        
        if ($request->hasFile('business_registration_file')) {
            if ($businessRegistrationFilePath && Storage::disk('storage_uploads')->exists($businessRegistrationFilePath)) {
                Storage::disk('storage_uploads')->delete($businessRegistrationFilePath);
            }
            $filename = 'business_reg_' . time() . '_' . uniqid() . '.' . $request->file('business_registration_file')->getClientOriginalExtension();
            $businessRegistrationFilePath = $request->file('business_registration_file')->storeAs('merchants/business_files', $filename, 'storage_uploads');
        }

        // Handle shop logo
        $shopLogoPath = $merchant->shop_logo;
        if ($request->has('remove_shop_logo') && $request->remove_shop_logo == '1') {
            if ($shopLogoPath && Storage::disk('storage_uploads')->exists($shopLogoPath)) {
                Storage::disk('storage_uploads')->delete($shopLogoPath);
            }
            $shopLogoPath = null;
        }
        
        if ($request->hasFile('shop_logo')) {
            if ($shopLogoPath && Storage::disk('storage_uploads')->exists($shopLogoPath)) {
                Storage::disk('storage_uploads')->delete($shopLogoPath);
            }
            $filename = 'logo_' . time() . '_' . uniqid() . '.' . $request->file('shop_logo')->getClientOriginalExtension();
            $shopLogoPath = $request->file('shop_logo')->storeAs('merchants/shop_logos', $filename, 'storage_uploads');
        }

        // Handle shop banner
        $shopBannerPath = $merchant->shop_banner;
        if ($request->has('remove_shop_banner') && $request->remove_shop_banner == '1') {
            if ($shopBannerPath && Storage::disk('storage_uploads')->exists($shopBannerPath)) {
                Storage::disk('storage_uploads')->delete($shopBannerPath);
            }
            $shopBannerPath = null;
        }
        
        if ($request->hasFile('shop_banner')) {
            if ($shopBannerPath && Storage::disk('storage_uploads')->exists($shopBannerPath)) {
                Storage::disk('storage_uploads')->delete($shopBannerPath);
            }
            $filename = 'banner_' . time() . '_' . uniqid() . '.' . $request->file('shop_banner')->getClientOriginalExtension();
            $shopBannerPath = $request->file('shop_banner')->storeAs('merchants/shop_banners', $filename, 'storage_uploads');
        }

        // Check if status changed
        $statusChanged = $merchant->status !== $validated['status'];
        $oldStatus = $merchant->status;
        $newStatus = $validated['status'];

        // Prepare update data
        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone_country_code' => $validated['phone_country_code'],
            'phone' => $validated['phone'],
            'nrc' => $validated['nrc'],
            'nrc_images' => $nrcImagePaths,
            'address' => $validated['address'],
            'age' => $validated['age'],
            'business_name' => $validated['business_name'],
            'registration_id' => $validated['registration_id'],
            'business_owner_name' => $validated['business_owner_name'],
            'business_address' => $validated['business_address'],
            'business_registration_file' => $businessRegistrationFilePath,
            'shop_name' => $validated['shop_name'],
            'shop_slug' => $validated['shop_slug'],
            'shop_description' => $validated['shop_description'],
            'shop_phone_country_code' => $validated['shop_phone_country_code'] ?? '+95',
            'shop_phone' => $validated['shop_phone'],
            'shop_email' => $validated['shop_email'],
            'shop_logo' => $shopLogoPath,
            'shop_banner' => $shopBannerPath,
            'estimated_monthly_revenue' => $validated['estimated_monthly_revenue'],
            'estimated_product_quantity' => $validated['estimated_product_quantity'],
            'product_type' => $validated['product_type'],
            'product_category' => $validated['product_category'],
            'target_audience' => $validated['target_audience'],
            'target_age' => $validated['target_age'],
            'status' => $newStatus,
            'is_featured' => $request->boolean('is_featured', false),
            'admin_notes' => $validated['admin_notes'],
        ];

        // Update password if provided
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        // Handle email verification based on status
        if ($newStatus === 'approved' && !$merchant->email_verified_at) {
            $updateData['email_verified_at'] = now();
        } elseif ($newStatus !== 'approved' && $merchant->email_verified_at) {
            $updateData['email_verified_at'] = null;
        }

        // Update merchant
        $merchant->update($updateData);

        // Send status change email if status changed
        if ($statusChanged) {
            try {
                if ($newStatus === 'approved') {
                    Mail::to($merchant->email)->send(new MerchantApprovedMail($merchant));
                } elseif ($newStatus === 'rejected') {
                    Mail::to($merchant->email)->send(new MerchantRejectedMail($merchant));
                } elseif ($newStatus === 'suspended') {
                    Mail::to($merchant->email)->send(new MerchantStatusUpdatedMail($merchant, $oldStatus, $newStatus));
                }
            } catch (\Exception $e) {
                \Log::error('Failed to send status update email: ' . $e->getMessage());
            }
        }

        return redirect()->route('main.merchants.index', $merchant)
            ->with('success', 'Merchant updated successfully.' . 
                   ($statusChanged ? ' Merchant has been notified about status change.' : ''));
    }

    // Update status method
    public function updateStatus(Request $request, Merchant $merchant)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected,suspended',
            'admin_notes' => 'nullable|string',
        ]);

        $oldStatus = $merchant->status;
        $newStatus = $request->status;

        $updateData = [
            'status' => $newStatus,
            'admin_notes' => $request->admin_notes,
        ];

        // Handle email verification based on status
        if ($newStatus === 'approved') {
            $updateData['email_verified_at'] = now();
        }

        $merchant->update($updateData);

        // Send email notification
        try {
            if ($newStatus === 'approved') {
                Mail::to($merchant->email)->send(new MerchantApprovedMail($merchant));
            } elseif ($newStatus === 'rejected') {
                Mail::to($merchant->email)->send(new MerchantRejectedMail($merchant));
            } elseif ($newStatus === 'suspended') {
                Mail::to($merchant->email)->send(new MerchantStatusUpdatedMail($merchant, $oldStatus, $newStatus));
            }
        } catch (\Exception $e) {
            \Log::error('Failed to send status update email: ' . $e->getMessage());
        }

        return redirect()->route('main.merchants.show', $merchant)
            ->with('success', 'Merchant status updated successfully. Merchant has been notified.');
    }

    // Toggle featured status
    public function toggleFeatured(Merchant $merchant)
    {
        $merchant->update([
            'is_featured' => !$merchant->is_featured
        ]);

        $message = $merchant->is_featured 
            ? 'Merchant marked as featured successfully.' 
            : 'Merchant removed from featured successfully.';

        return redirect()->route('main.merchants.index', $merchant)
            ->with('success', $message);
    }

    public function destroy(Merchant $merchant)
    {
        // Delete associated files from storage_uploads
        if ($merchant->nrc_images) {
            foreach ($merchant->nrc_images as $image) {
                if ($image && Storage::disk('storage_uploads')->exists($image)) {
                    Storage::disk('storage_uploads')->delete($image);
                }
            }
        }
        
        if ($merchant->business_registration_file && Storage::disk('storage_uploads')->exists($merchant->business_registration_file)) {
            Storage::disk('storage_uploads')->delete($merchant->business_registration_file);
        }
        
        if ($merchant->shop_logo && Storage::disk('storage_uploads')->exists($merchant->shop_logo)) {
            Storage::disk('storage_uploads')->delete($merchant->shop_logo);
        }
        
        if ($merchant->shop_banner && Storage::disk('storage_uploads')->exists($merchant->shop_banner)) {
            Storage::disk('storage_uploads')->delete($merchant->shop_banner);
        }

        $merchant->delete();

        return redirect()->route('main.merchants.index')
            ->with('success', 'Merchant deleted successfully.');
    }
}