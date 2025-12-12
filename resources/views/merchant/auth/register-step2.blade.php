<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merchant Registration - Step 2 - BShop</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), 
                        url('/usercss/assets/images/bg/bg.png') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar-brand {
            font-weight: 800;
            font-size: 1.8rem;
            color: #2c3e50;
        }
        .registration-container {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
            margin: 2rem 0;
            width: 100%;
        }
        .footer-section h5 {
            font-weight: 600;
            margin-bottom: 15px;
            color: #2c3e50;
        }
        .footer-section a {
            color: #6c757d;
            text-decoration: none;
            display: block;
            margin-bottom: 8px;
            transition: color 0.3s;
        }
        .footer-section a:hover {
            color: #3498db;
        }
        .social-icons a {
            display: inline-block;
            margin-right: 15px;
            font-size: 1.2rem;
            color: #6c757d;
            transition: color 0.3s;
        }
        .social-icons a:hover {
            color: #3498db;
        }
        .form-control:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }
        .btn-primary {
            background-color: #8f0e0e;
            border-color: #3498db;
        }
        .btn-primary:hover {
            background-color: #c80f0f;
            border-color: #2980b9;
        }
        footer {
            margin-top: auto;
        }
        .main-content {
            flex: 1;
        }
        .app-download-footer {
            text-align: center;
            padding: 20px 0;
        }
        .form-section {
            padding: 30px;
        }
        
        /* Form styles */
        .form-label {
            font-weight: 500;
            margin-bottom: 8px;
            display: block;
        }
        .form-control {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        .checkbox-group {
            margin-bottom: 15px;
        }
        .checkbox-group label {
            display: inline-flex;
            align-items: center;
            margin-right: 15px;
            margin-bottom: 8px;
        }
        .checkbox-group input[type="checkbox"] {
            margin-right: 5px;
        }
        
        .section-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #8f0e0e;
            color: #2c3e50;
        }
        
        .sub-section-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 1px solid #e9ecef;
            color: #2c3e50;
        }
        
        .progress-bar {
            background-color: #8f0e0e;
            height: 5px;
            width: 66%;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .file-upload {
            border: 2px dashed #ddd;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            margin-bottom: 20px;
            cursor: pointer;
            transition: border-color 0.3s;
        }

        .file-upload:hover {
            border-color: #3498db;
        }

        .file-upload.dragover {
            border-color: #3498db;
            background-color: #f8f9fa;
        }

        .file-preview {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }

        .file-preview-item {
            position: relative;
            width: 100px;
            height: 100px;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #ddd;
        }

        .file-preview-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .file-preview-item .remove-btn {
            position: absolute;
            top: 5px;
            right: 5px;
            background: rgba(0,0,0,0.7);
            color: white;
            border: none;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 12px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .text-danger {
            font-size: 0.875em;
            margin-top: 5px;
        }

        .slug-preview {
            background-color: #f8f9fa;
            padding: 8px 12px;
            border-radius: 4px;
            margin-top: 5px;
            font-family: monospace;
        }

        /* Add phone input group styles */
        .phone-input-group {
            display: flex;
            gap: 10px;
        }
        
        .phone-input-group .country-code {
            width: 120px;
            flex-shrink: 0;
        }
        
        .phone-input-group .phone-number {
            flex: 1;
        }

        /* Custom multiple select with dropdown icon */
        .custom-multiselect {
            position: relative;
        }

        .custom-multiselect select[multiple] {
            padding-right: 35px;
            height: auto;
            min-height: 120px;
        }

        .custom-multiselect .select-icon {
            position: absolute;
            right: 12px;
            top: 12px;
            pointer-events: none;
            color: #6c757d;
        }

        /* Selected items display */
        .selected-items {
            margin-top: 10px;
        }

        .selected-item {
            display: inline-block;
            background-color: #e9ecef;
            border-radius: 15px;
            padding: 5px 12px;
            margin: 3px;
            font-size: 0.875rem;
        }

        .selected-item .remove-item {
            margin-left: 5px;
            cursor: pointer;
            color: #dc3545;
        }
        
        /* Success Message */
        .alert-success {
            background-color: #d1e7dd;
            border-color: #badbcc;
            color: #0f5132;
            padding: 10px 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        /* Error Message */
        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
            padding: 10px 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        @media (max-width: 576px) {
            .phone-input-group {
                flex-direction: column;
            }
            
            .phone-input-group .country-code {
                width: 100%;
            }
            
            .custom-multiselect select[multiple] {
                height: auto;
                min-height: 100px;
            }
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand fw-bold" href="#">LOGO</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>
        </nav>
    </header>

    <!-- Main Content Section -->
    <div class="container main-content">
        <div class="row">
            <div class="col-12">
                <div class="registration-container">
                    <!-- Registration Form Section -->
                    <div class="form-section">
                        <div class="container-fluid">
                            <h2 class="mb-4 fw-bold">Merchant Registration</h2>
                            <div class="progress-bar"></div>
                            <p class="text-muted mb-4">Step 2: Shop & Business Information</p>

                            <!-- Success Message -->
                            @if (session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif
                            
                            <!-- Error Message -->
                            @if (session('error'))
                                <div class="alert alert-danger">
                                    {{ session('error') }}
                                </div>
                            @endif

                            <!-- Display Validation Errors -->
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            
                            <!-- Merchant Registration Form Step 2 -->
                            <!-- FIXED: Changed action to correct route for step2 store -->
                            <form method="POST" action="{{ route('merchant.register.step2.submit') }}" enctype="multipart/form-data" id="step2Form">
                                @csrf
                                
                                <div class="row">
                                    <!-- Left Column - Shop Information -->
                                    <div class="col-md-6">
                                        <div class="section-title">Shop Information</div>
                                        
                                        <div class="form-group">
                                            <label for="business_name" class="form-label">Shop Name</label>
                                            <input type="text" class="form-control @error('business_name') is-invalid @enderror" 
                                                   id="business_name" name="business_name" value="{{ old('business_name') }}" 
                                                   placeholder="Enter your shop name" required>
                                            @error('business_name')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="shop_slug" class="form-label">Shop URL Slug</label>
                                            <input type="text" class="form-control @error('shop_slug') is-invalid @enderror" 
                                                   id="shop_slug" name="shop_slug" value="{{ old('shop_slug') }}" 
                                                   placeholder="your-shop-name" required>
                                            <div class="slug-preview">
                                                bshop.com/shop/<strong id="slug-preview">your-shop-name</strong>
                                            </div>
                                            @error('shop_slug')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="shop_description" class="form-label">Shop Description</label>
                                            <textarea class="form-control @error('shop_description') is-invalid @enderror" 
                                                      id="shop_description" name="shop_description" rows="3" 
                                                      placeholder="Describe your shop and products...">{{ old('shop_description') }}</textarea>
                                            @error('shop_description')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <!-- Shop Contact Phone with Country Code -->
                                        <div class="form-group">
                                            <label for="shop_phone" class="form-label">Shop Contact Phone</label>
                                            <div class="phone-input-group">
                                                <select class="form-control country-code @error('shop_phone_country_code') is-invalid @enderror" 
                                                        name="shop_phone_country_code">
                                                    <option value="+95" {{ old('shop_phone_country_code', '+95') == '+95' ? 'selected' : '' }}>+95 (MM)</option>
                                                    <option value="+66" {{ old('shop_phone_country_code') == '+66' ? 'selected' : '' }}>+66 (TH)</option>
                                                    <option value="+60" {{ old('shop_phone_country_code') == '+60' ? 'selected' : '' }}>+60 (MY)</option>
                                                    <option value="+65" {{ old('shop_phone_country_code') == '+65' ? 'selected' : '' }}>+65 (SG)</option>
                                                    <option value="+1" {{ old('shop_phone_country_code') == '+1' ? 'selected' : '' }}>+1 (US)</option>
                                                </select>
                                                <input type="tel" class="form-control phone-number @error('shop_phone') is-invalid @enderror" 
                                                       id="shop_phone" name="shop_phone" value="{{ old('shop_phone') }}" 
                                                       placeholder="9xxxxxxxxxxxxx">
                                            </div>
                                            @error('shop_phone')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                            @error('shop_phone_country_code')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="shop_email" class="form-label">Shop Contact Email</label>
                                            <input type="email" class="form-control @error('shop_email') is-invalid @enderror" 
                                                   id="shop_email" name="shop_email" value="{{ old('shop_email') }}" 
                                                   placeholder="Enter shop contact email">
                                            @error('shop_email')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label">Shop Logo</label>
                                            <div class="file-upload" id="logoUploadArea">
                                                <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-3"></i>
                                                <p class="text-muted mb-2">Click to upload shop logo</p>
                                                <p class="text-muted small">PNG, JPG, GIF up to 2MB</p>
                                                <input type="file" id="shop_logo" name="shop_logo" 
                                                       accept="image/*" class="d-none">
                                            </div>
                                            <div class="file-preview" id="logoPreview"></div>
                                            @error('shop_logo')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label">Shop Banner</label>
                                            <div class="file-upload" id="bannerUploadArea">
                                                <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-3"></i>
                                                <p class="text-muted mb-2">Click to upload shop banner</p>
                                                <p class="text-muted small">PNG, JPG, GIF up to 5MB</p>
                                                <input type="file" id="shop_banner" name="shop_banner" 
                                                       accept="image/*" class="d-none">
                                            </div>
                                            <div class="file-preview" id="bannerPreview"></div>
                                            @error('shop_banner')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <!-- Product Detail Section -->
                                        <div class="sub-section-title">Product Detail</div>
                                        
                                        <div class="form-group">
                                            <label for="product_type" class="form-label">Product Type</label>
                                            <input type="text" class="form-control @error('product_type') is-invalid @enderror" 
                                                   id="product_type" name="product_type" value="{{ old('product_type') }}" 
                                                   placeholder="e.g., Electronics, Clothing, Food, etc." required>
                                            @error('product_type')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        
                                        <!-- Multiple Product Categories with Dropdown Icon -->
                                        <div class="form-group">
                                            <label for="product_category" class="form-label">Main Product Category (Multiple Select)</label>
                                            <div class="custom-multiselect">
                                                <select class="form-control @error('product_category') is-invalid @enderror" 
                                                        id="product_category" name="product_category[]" multiple required>
                                                    <option value="">Select Categories (Hold Ctrl/Cmd to select multiple)</option>
                                                    <option value="electronics" {{ in_array('electronics', old('product_category', [])) ? 'selected' : '' }}>Electronics</option>
                                                    <option value="fashion" {{ in_array('fashion', old('product_category', [])) ? 'selected' : '' }}>Fashion</option>
                                                    <option value="home" {{ in_array('home', old('product_category', [])) ? 'selected' : '' }}>Home & Garden</option>
                                                    <option value="beauty" {{ in_array('beauty', old('product_category', [])) ? 'selected' : '' }}>Beauty & Health</option>
                                                    <option value="sports" {{ in_array('sports', old('product_category', [])) ? 'selected' : '' }}>Sports & Outdoors</option>
                                                    <option value="toys" {{ in_array('toys', old('product_category', [])) ? 'selected' : '' }}>Toys & Games</option>
                                                    <option value="food" {{ in_array('food', old('product_category', [])) ? 'selected' : '' }}>Food & Beverages</option>
                                                    <option value="books" {{ in_array('books', old('product_category', [])) ? 'selected' : '' }}>Books & Stationery</option>
                                                    <option value="automotive" {{ in_array('automotive', old('product_category', [])) ? 'selected' : '' }}>Automotive</option>
                                                    <option value="other" {{ in_array('other', old('product_category', [])) ? 'selected' : '' }}>Other</option>
                                                </select>
                                                <span class="select-icon">
                                                    {{-- <i class="fas fa-chevron-down"></i> --}}
                                                </span>
                                            </div>
                                            <div class="selected-items" id="selectedCategories"></div>
                                            @error('product_category')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                            <small class="text-muted">Hold Ctrl (Windows) or Cmd (Mac) to select multiple categories</small>
                                        </div>

                                        <!-- Target Audience Section -->
                                        <div class="form-group">
                                            <label class="form-label">Target Audience</label>
                                            <div class="checkbox-group">
                                                <label>
                                                    <input type="checkbox" name="target_audience[]" value="male" {{ in_array('male', old('target_audience', [])) ? 'checked' : '' }}> Male
                                                </label>
                                                <label>
                                                    <input type="checkbox" name="target_audience[]" value="female" {{ in_array('female', old('target_audience', [])) ? 'checked' : '' }}> Female
                                                </label>
                                                <label>
                                                    <input type="checkbox" name="target_audience[]" value="kids" {{ in_array('kids', old('target_audience', [])) ? 'checked' : '' }}> Kids
                                                </label>
                                            </div>
                                            @error('target_audience')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label">Target Age Group</label>
                                            <div class="checkbox-group">
                                                <label>
                                                    <input type="checkbox" name="target_age[]" value="<10" {{ in_array('<10', old('target_age', [])) ? 'checked' : '' }}> &lt;10
                                                </label>
                                                <label>
                                                    <input type="checkbox" name="target_age[]" value="10-20" {{ in_array('10-20', old('target_age', [])) ? 'checked' : '' }}> 10 to 20
                                                </label>
                                                <label>
                                                    <input type="checkbox" name="target_age[]" value="20-40" {{ in_array('20-40', old('target_age', [])) ? 'checked' : '' }}> 20 to 40
                                                </label>
                                                <label>
                                                    <input type="checkbox" name="target_age[]" value="40-60" {{ in_array('40-60', old('target_age', [])) ? 'checked' : '' }}> 40 to 60
                                                </label>
                                                <label>
                                                    <input type="checkbox" name="target_age[]" value=">60" {{ in_array('>60', old('target_age', [])) ? 'checked' : '' }}> &gt;60
                                                </label>
                                            </div>
                                            @error('target_age')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <!-- Right Column - Business Information -->
                                    <div class="col-md-6">
                                        <div class="section-title">Business Information</div>
                                        
                                        <div class="form-group">
                                            <label for="registration_id" class="form-label">Business Registration ID</label>
                                            <input type="text" class="form-control @error('registration_id') is-invalid @enderror" 
                                                   id="registration_id" name="registration_id" value="{{ old('registration_id') }}" 
                                                   placeholder="Enter business registration ID" required>
                                            @error('registration_id')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="business_owner_name" class="form-label">Business Owner Name</label>
                                            <input type="text" class="form-control @error('business_owner_name') is-invalid @enderror" 
                                                   id="business_owner_name" name="business_owner_name" value="{{ old('business_owner_name') }}" 
                                                   placeholder="Enter business owner name" required>
                                            @error('business_owner_name')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="business_address" class="form-label">Business Address</label>
                                            <textarea class="form-control @error('business_address') is-invalid @enderror" 
                                                      id="business_address" name="business_address" rows="3" 
                                                      placeholder="Enter business address" required>{{ old('business_address') }}</textarea>
                                            @error('business_address')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label">Business Registration File</label>
                                            <div class="file-upload" id="businessFileUploadArea">
                                                <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-3"></i>
                                                <p class="text-muted mb-2">Click to upload business registration file</p>
                                                <p class="text-muted small">PDF, JPEG, PNG up to 5MB</p>
                                                <input type="file" id="business_registration_file" name="business_registration_file" 
                                                       accept=".pdf,.jpeg,.jpg,.png" class="d-none" required>
                                            </div>
                                            <div class="file-preview" id="businessFilePreview"></div>
                                            @error('business_registration_file')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        
                                        <!-- Revenue Section -->
                                        <div class="section-title">Revenue Information</div>
                                        
                                        <div class="form-group">
                                            <label class="form-label">What is the estimated monthly sales revenue?</label>
                                            <div class="checkbox-group">
                                                <label>
                                                    <input type="checkbox" name="estimated_monthly_revenue[]" value="2500000" {{ in_array('2500000', old('estimated_monthly_revenue', [])) ? 'checked' : '' }}> 2,500,000 MMK
                                                </label>
                                                <label>
                                                    <input type="checkbox" name="estimated_monthly_revenue[]" value="5000000" {{ in_array('5000000', old('estimated_monthly_revenue', [])) ? 'checked' : '' }}> 5,000,000 MMK
                                                </label>
                                                <label>
                                                    <input type="checkbox" name="estimated_monthly_revenue[]" value="7500000" {{ in_array('7500000', old('estimated_monthly_revenue', [])) ? 'checked' : '' }}> 7,500,000 MMK
                                                </label>
                                                <label>
                                                    <input type="checkbox" name="estimated_monthly_revenue[]" value="10000000" {{ in_array('10000000', old('estimated_monthly_revenue', [])) ? 'checked' : '' }}> 10,000,000 MMK
                                                </label>
                                                <label>
                                                    <input type="checkbox" name="estimated_monthly_revenue[]" value="above_10m" {{ in_array('above_10m', old('estimated_monthly_revenue', [])) ? 'checked' : '' }}> Above 10,000,000 MMK
                                                </label>
                                            </div>
                                            @error('estimated_monthly_revenue')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="estimated_product_quantity" class="form-label">Estimated Products to Sell per Month</label>
                                            <input type="number" class="form-control @error('estimated_product_quantity') is-invalid @enderror" 
                                                   id="estimated_product_quantity" name="estimated_product_quantity" 
                                                   value="{{ old('estimated_product_quantity') }}" 
                                                   placeholder="Enter estimated quantity" min="1" required>
                                            @error('estimated_product_quantity')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Terms and Submit -->
                                <div class="row mt-4">
                                    <div class="col-12">
                                        <div class="form-check mb-4">
                                            <input class="form-check-input @error('terms') is-invalid @enderror" type="checkbox" id="terms" name="terms" {{ old('terms') ? 'checked' : '' }} required>
                                            <label class="form-check-label" for="terms">
                                                I have read and agree to the BShop Terms of Service and Privacy Policy.
                                            </label>
                                            @error('terms')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        
                                        <div class="d-flex justify-content-between">
                                            <a href="{{ route('merchant.register') }}" class="btn btn-secondary">
                                                <i class="fa-solid fa-arrow-left me-2"></i> Back to Step 1
                                            </a>
                                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                                <i class="fa-solid fa-floppy-disk me-2"></i> Complete Registration
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Section -->
    <footer class="bg-white py-5 border-top">
        <div class="container">
            <div class="row">
                <!-- Customer Service -->
                <div class="col-md-3 mb-4">
                    <div class="footer-section">
                        <h5>Customer Service</h5>
                        <a href="#">Help To Buy</a>
                        <a href="#">How To Sell</a>
                        <a href="#">How To Buy</a>
                        <a href="#">Return Retired</a>
                        <a href="#">Payment Method</a>
                        <a href="#">Contact Us</a>
                    </div>
                </div>
                
                <!-- Info -->
                <div class="col-md-3 mb-4">
                    <div class="footer-section">
                        <h5>Info</h5>
                        <a href="#">About Us</a>
                        <a href="#">Careers</a>
                        <a href="#">Privacy Policy</a>
                        <a href="#">Blog</a>
                        <a href="#">Flash Deal</a>
                        <a href="#">Seller Centre</a>
                    </div>
                </div>
                
                <!-- Payment & Follow Us -->
                <div class="col-md-3 mb-4">
                    <div class="footer-section">
                        <h5>Payment</h5>
                        <div class="d-flex flex-wrap">
                            <div class="payment-icon">
                                <img src="{{ asset('/vendorcsss/assets/images/payments/visa.png') }}" alt="Visa" class="payment-icon me-2 mb-2" style="height: 24px; width: 40px;" onerror="this.style.display='none'">
                            </div>
                        </div>
                    </div>
                    
                    <div class="footer-section mt-4">
                        <h5>Follow Us</h5>
                        <div class="social-icons">
                            <a href="#"><i class="fab fa-facebook"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                        </div>
                    </div>
                </div>
                
                <!-- App Download with QR Code -->
                <div class="col-md-3 mb-4">
                    <div class="footer-section app-download-footer">
                        <h5>App Download</h5>
                        <div class="qr-code mb-3" style="width: 150px; height: 150px; background: #f8f9fa; border-radius: 10px; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                            <span class="text-muted">QR Code</span>
                        </div>
                        <p class="text-muted">Scan to download our mobile app</p>
                        <div class="mt-3">
                            <button class="btn btn-outline-dark me-1 mb-1">
                                <i class="fab fa-apple me-1"></i> App Store
                            </button>
                            <button class="btn btn-outline-dark mb-1">
                                <i class="fab fa-google-play me-1"></i> Google Play
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4 pt-3 border-top">
                <div class="col-12 text-center">
                    <p class="text-muted mb-0">©2025 Copyright. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-generate slug from shop name
            document.getElementById('business_name').addEventListener('input', function() {
                const shopName = this.value;
                const slug = shopName
                    .toLowerCase()
                    .replace(/[^a-z0-9 -]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-')
                    .trim();
                
                document.getElementById('shop_slug').value = slug;
                document.getElementById('slug-preview').textContent = slug;
            });

            // Initialize slug preview with existing value
            const shopSlug = document.getElementById('shop_slug').value;
            if (shopSlug) {
                document.getElementById('slug-preview').textContent = shopSlug;
            }

            // File upload functionality for shop logo
            setupFileUpload('logoUploadArea', 'shop_logo', 'logoPreview');
            
            // File upload functionality for shop banner
            setupFileUpload('bannerUploadArea', 'shop_banner', 'bannerPreview');
            
            // File upload functionality for business registration file
            setupFileUpload('businessFileUploadArea', 'business_registration_file', 'businessFilePreview', true);

            // Multiple select category functionality
            const productCategorySelect = document.getElementById('product_category');
            const selectedCategoriesDiv = document.getElementById('selectedCategories');

            // Update selected categories display
            function updateSelectedCategories() {
                const selectedOptions = Array.from(productCategorySelect.selectedOptions);
                selectedCategoriesDiv.innerHTML = '';
                
                selectedOptions.forEach(option => {
                    if (option.value) {
                        const selectedItem = document.createElement('span');
                        selectedItem.className = 'selected-item';
                        selectedItem.innerHTML = `
                            ${option.text}
                            <span class="remove-item" data-value="${option.value}">&times;</span>
                        `;
                        selectedCategoriesDiv.appendChild(selectedItem);
                    }
                });
                
                // Add event listeners to remove buttons
                document.querySelectorAll('.remove-item').forEach(button => {
                    button.addEventListener('click', function() {
                        const valueToRemove = this.getAttribute('data-value');
                        const optionToRemove = productCategorySelect.querySelector(`option[value="${valueToRemove}"]`);
                        if (optionToRemove) {
                            optionToRemove.selected = false;
                            updateSelectedCategories();
                        }
                    });
                });
            }

            // Initialize selected categories display
            updateSelectedCategories();

            // Update display when selection changes
            productCategorySelect.addEventListener('change', updateSelectedCategories);

            // Form validation for multiple select and file uploads
            const form = document.getElementById('step2Form');
            const submitBtn = document.getElementById('submitBtn');
            
            form.addEventListener('submit', function(e) {
                // Check if at least one category is selected
                const selectedCategories = Array.from(productCategorySelect.selectedOptions)
                    .filter(option => option.value !== '')
                    .map(option => option.value);
                
                if (selectedCategories.length === 0) {
                    e.preventDefault();
                    alert('Please select at least one product category');
                    productCategorySelect.focus();
                    return false;
                }
                
                // Check if business registration file is uploaded
                const businessFileInput = document.getElementById('business_registration_file');
                if (!businessFileInput.files.length) {
                    e.preventDefault();
                    alert('Please upload your business registration file');
                    businessFileInput.closest('.file-upload').style.borderColor = '#dc3545';
                    return false;
                }
                
                // Check if terms are accepted
                const termsCheckbox = document.getElementById('terms');
                if (!termsCheckbox.checked) {
                    e.preventDefault();
                    alert('You must agree to the Terms of Service and Privacy Policy');
                    termsCheckbox.focus();
                    return false;
                }
                
                // Disable submit button to prevent multiple submissions
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Processing...';
                
                return true;
            });

            function setupFileUpload(uploadAreaId, inputId, previewId, isFile = false) {
                const uploadArea = document.getElementById(uploadAreaId);
                const input = document.getElementById(inputId);
                const preview = document.getElementById(previewId);

                // Click to upload
                uploadArea.addEventListener('click', () => input.click());

                // Drag and drop functionality
                uploadArea.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    uploadArea.classList.add('dragover');
                });

                uploadArea.addEventListener('dragleave', () => {
                    uploadArea.classList.remove('dragover');
                });

                uploadArea.addEventListener('drop', (e) => {
                    e.preventDefault();
                    uploadArea.classList.remove('dragover');
                    const files = e.dataTransfer.files;
                    if (files.length > 0) {
                        handleFile(files[0], input, preview, isFile);
                    }
                });

                // File input change
                input.addEventListener('change', (e) => {
                    if (e.target.files.length > 0) {
                        handleFile(e.target.files[0], input, preview, isFile);
                    }
                });

                function handleFile(file, inputElement, previewElement, isFile) {
                    // Clear previous preview
                    previewElement.innerHTML = '';

                    // Validate file size
                    const maxSize = isFile ? 5 * 1024 * 1024 : (inputId === 'shop_banner' ? 5 * 1024 * 1024 : 2 * 1024 * 1024);
                    if (file.size > maxSize) {
                        alert(`File size should be less than ${maxSize / (1024 * 1024)}MB`);
                        inputElement.value = '';
                        return;
                    }

                    if (isFile) {
                        // For PDF/files, show file name and icon
                        const fileItem = document.createElement('div');
                        fileItem.className = 'file-preview-item';
                        fileItem.style.width = '150px';
                        fileItem.style.height = '120px';
                        fileItem.innerHTML = `
                            <div style="width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; background: #f8f9fa; padding: 10px;">
                                <i class="fas fa-file-pdf fa-3x text-danger mb-2"></i>
                                <div style="font-size: 11px; text-align: center; word-break: break-all; max-height: 40px; overflow: hidden;">
                                    ${file.name}
                                </div>
                            </div>
                            <button type="button" class="remove-btn">
                                <i class="fas fa-times"></i>
                            </button>
                        `;
                        previewElement.appendChild(fileItem);

                        // Remove file
                        fileItem.querySelector('.remove-btn').addEventListener('click', function(e) {
                            e.stopPropagation();
                            inputElement.value = '';
                            previewElement.innerHTML = '';
                        });
                    } else {
                        // For images, show preview
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            const previewItem = document.createElement('div');
                            previewItem.className = 'file-preview-item';
                            previewItem.innerHTML = `
                                <img src="${e.target.result}" alt="Preview">
                                <button type="button" class="remove-btn">
                                    <i class="fas fa-times"></i>
                                </button>
                            `;
                            previewElement.appendChild(previewItem);

                            // Remove image
                            previewItem.querySelector('.remove-btn').addEventListener('click', function(e) {
                                e.stopPropagation();
                                inputElement.value = '';
                                previewElement.innerHTML = '';
                            });
                        };
                        reader.readAsDataURL(file);
                    }
                }
            }

            // Initialize old file values if any (for validation errors)
            const oldLogo = @json(old('shop_logo'));
            const oldBanner = @json(old('shop_banner'));
            const oldBusinessFile = @json(old('business_registration_file'));
            
            // Note: In a real application, you might need to restore file previews after validation errors
            // This would require server-side handling to preserve uploaded files temporarily
        });

        // Prevent form resubmission on page refresh
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    </script>
</body>
</html>