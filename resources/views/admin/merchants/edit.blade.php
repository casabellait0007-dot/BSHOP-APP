@extends('admin.template.main')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <!-- Header Actions -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">Edit Merchant</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('main.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('main.merchants.index') }}">Merchants</a></li>
                            <li class="breadcrumb-item active">Edit {{ $merchant->business_name }}</li>
                        </ol>
                    </nav>
                </div>
                <div class="btn-group">
                    <a href="{{ route('main.merchants.show', $merchant) }}" class="btn btn-outline-info">
                        <i class="fas fa-eye me-1"></i> View
                    </a>
                    <a href="{{ route('main.merchants.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </a>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-edit text-primary me-2"></i>Edit Merchant Information
                    </h5>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('main.merchants.update', $merchant) }}" method="POST" enctype="multipart/form-data" id="merchantForm">
                        @csrf
                        @method('PUT')
                        
                        <!-- Personal Information -->
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="fas fa-user me-2"></i>Personal Information</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="name" class="form-label"><b>Full Name</b> <span class="text-danger">*</span></label>
                                            <input type="text" name="name" id="name" 
                                                   class="form-control @error('name') is-invalid @enderror" 
                                                   value="{{ old('name', $merchant->name) }}" 
                                                   placeholder="Enter full name" required>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="email" class="form-label"><b>Email Address</b> <span class="text-danger">*</span></label>
                                            <input type="email" name="email" id="email" 
                                                   class="form-control @error('email') is-invalid @enderror" 
                                                   value="{{ old('email', $merchant->email) }}" 
                                                   placeholder="Enter email address" required>
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="phone" class="form-label"><b>Phone Number</b> <span class="text-danger">*</span></label>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <select name="phone_country_code" class="form-control @error('phone_country_code') is-invalid @enderror" required>
                                                        <option value="+95" {{ old('phone_country_code', $merchant->phone_country_code) == '+95' ? 'selected' : '' }}>+95 (MM)</option>
                                                        <option value="+66" {{ old('phone_country_code', $merchant->phone_country_code) == '+66' ? 'selected' : '' }}>+66 (TH)</option>
                                                        <option value="+60" {{ old('phone_country_code', $merchant->phone_country_code) == '+60' ? 'selected' : '' }}>+60 (MY)</option>
                                                        <option value="+65" {{ old('phone_country_code', $merchant->phone_country_code) == '+65' ? 'selected' : '' }}>+65 (SG)</option>
                                                        <option value="+1" {{ old('phone_country_code', $merchant->phone_country_code) == '+1' ? 'selected' : '' }}>+1 (US)</option>
                                                    </select>
                                                    @error('phone_country_code')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="col-md-8">
                                                    <input type="text" name="phone" id="phone" 
                                                           class="form-control @error('phone') is-invalid @enderror" 
                                                           value="{{ old('phone', $merchant->phone) }}" 
                                                           placeholder="9xxxxxxxxxxxxx" required>
                                                    @error('phone')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="age" class="form-label"><b>Age</b> <span class="text-danger">*</span></label>
                                            <input type="number" name="age" id="age" 
                                                   class="form-control @error('age') is-invalid @enderror" 
                                                   value="{{ old('age', $merchant->age) }}" min="18" max="100" 
                                                   placeholder="Enter age" required>
                                            @error('age')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="nrc" class="form-label"><b>NRC Number</b> <span class="text-danger">*</span></label>
                                            <input type="text" name="nrc" id="nrc" 
                                                   class="form-control @error('nrc') is-invalid @enderror" 
                                                   value="{{ old('nrc', $merchant->nrc) }}" 
                                                   placeholder="e.g., 1/BAMANA(N)098876" required>
                                            @error('nrc')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="text-muted">Format: Number/Township(Type)Number (e.g., 1/BAMANA(N)098876)</small>
                                        </div>

                                        <div class="mb-3">
                                            <label for="address" class="form-label"><b>Address</b> <span class="text-danger">*</span></label>
                                            <textarea name="address" id="address" 
                                                      class="form-control @error('address') is-invalid @enderror" 
                                                      rows="3" 
                                                      placeholder="Enter complete address" required>{{ old('address', $merchant->address) }}</textarea>
                                            @error('address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- NRC Images Section -->
                                @php
                                    // Handle NRC images display
                                    $nrcImages = $merchant->nrc_images;
                                    if (is_string($nrcImages)) {
                                        $nrcImages = json_decode($nrcImages, true);
                                    }
                                    $frontImage = $nrcImages[0] ?? null;
                                    $backImage = $nrcImages[1] ?? null;
                                @endphp
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label"><b>NRC Front Side</b></label>
                                            @if($frontImage)
                                            <div class="mb-2">
                                                <div class="current-file-box p-3 border rounded mb-2">
                                                    <div class="d-flex align-items-center">
                                                        @if(is_string($frontImage) && (strpos($frontImage, 'http') === 0 || strpos($frontImage, '//') === 0))
                                                            {{-- Already a URL from accessor --}}
                                                            <img src="{{ $frontImage }}" 
                                                                 alt="NRC Front" class="rounded me-3" width="80" height="80" style="object-fit: cover;">
                                                        @else
                                                            {{-- Raw path from database --}}
                                                            <img src="{{ asset('storage_uploads/' . $frontImage) }}" 
                                                                 alt="NRC Front" class="rounded me-3" width="80" height="80" style="object-fit: cover;">
                                                        @endif
                                                        <div>
                                                            <span class="d-block">Current NRC Front</span>
                                                            <div class="form-check mt-2">
                                                                <input type="checkbox" name="remove_nrc_images" id="remove_nrc_images" value="1" 
                                                                       class="form-check-input">
                                                                <label class="form-check-label text-danger" for="remove_nrc_images">
                                                                    Remove NRC images
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endif
                                            <div class="file-upload" id="nrcFrontBox">
                                                <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-3"></i>
                                                <p class="text-muted mb-2">Click to upload new NRC front side</p>
                                                <p class="text-muted small">PNG, JPG up to 2MB</p>
                                                <input type="file" name="nrc_images[]" id="nrc_front_image" 
                                                       accept="image/*" class="d-none">
                                            </div>
                                            <div class="file-preview" id="nrcFrontPreview"></div>
                                            @error('nrc_images.0')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label"><b>NRC Back Side</b></label>
                                            @if($backImage)
                                            <div class="mb-2">
                                                <div class="current-file-box p-3 border rounded mb-2">
                                                    <div class="d-flex align-items-center">
                                                        @if(is_string($backImage) && (strpos($backImage, 'http') === 0 || strpos($backImage, '//') === 0))
                                                            {{-- Already a URL from accessor --}}
                                                            <img src="{{ $backImage }}" 
                                                                 alt="NRC Back" class="rounded me-3" width="80" height="80" style="object-fit: cover;">
                                                        @else
                                                            {{-- Raw path from database --}}
                                                            <img src="{{ asset('storage_uploads/' . $backImage) }}" 
                                                                 alt="NRC Back" class="rounded me-3" width="80" height="80" style="object-fit: cover;">
                                                        @endif
                                                        <div>
                                                            <span class="d-block">Current NRC Back</span>
                                                            <div class="form-check mt-2">
                                                                <input type="checkbox" name="remove_nrc_images" id="remove_nrc_images_back" value="1" 
                                                                       class="form-check-input" disabled>
                                                                <label class="form-check-label text-muted" for="remove_nrc_images_back">
                                                                    Remove NRC images (check above)
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endif
                                            <div class="file-upload" id="nrcBackBox">
                                                <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-3"></i>
                                                <p class="text-muted mb-2">Click to upload new NRC back side</p>
                                                <p class="text-muted small">PNG, JPG up to 2MB</p>
                                                <input type="file" name="nrc_images[]" id="nrc_back_image" 
                                                       accept="image/*" class="d-none">
                                            </div>
                                            <div class="file-preview" id="nrcBackPreview"></div>
                                            @error('nrc_images.1')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Password Section -->
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="password" class="form-label"><b>New Password</b></label>
                                            <div class="password-input-group">
                                                <input type="password" name="password" id="password" 
                                                       class="form-control @error('password') is-invalid @enderror"
                                                       placeholder="Leave blank to keep current password">
                                                <button type="button" class="password-toggle" id="togglePassword">
                                                    <i class="far fa-eye"></i>
                                                </button>
                                                @error('password')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <small class="text-muted">Leave blank to keep current password</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="password_confirmation" class="form-label"><b>Confirm New Password</b></label>
                                            <div class="password-input-group">
                                                <input type="password" name="password_confirmation" id="password_confirmation" 
                                                       class="form-control"
                                                       placeholder="Confirm new password">
                                                <button type="button" class="password-toggle" id="toggleConfirmPassword">
                                                    <i class="far fa-eye"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Business Information -->
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="fas fa-building me-2"></i>Business Information</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="business_name" class="form-label"><b>Business Name</b> <span class="text-danger">*</span></label>
                                            <input type="text" name="business_name" id="business_name" 
                                                   class="form-control @error('business_name') is-invalid @enderror" 
                                                   value="{{ old('business_name', $merchant->business_name) }}" 
                                                   placeholder="Enter business name" required>
                                            @error('business_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="registration_id" class="form-label"><b>Registration ID</b> <span class="text-danger">*</span></label>
                                            <input type="text" name="registration_id" id="registration_id" 
                                                   class="form-control @error('registration_id') is-invalid @enderror" 
                                                   value="{{ old('registration_id', $merchant->registration_id) }}" 
                                                   placeholder="Enter registration ID" required>
                                            @error('registration_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="business_owner_name" class="form-label"><b>Business Owner Name</b> <span class="text-danger">*</span></label>
                                            <input type="text" name="business_owner_name" id="business_owner_name" 
                                                   class="form-control @error('business_owner_name') is-invalid @enderror" 
                                                   value="{{ old('business_owner_name', $merchant->business_owner_name) }}" 
                                                   placeholder="Enter business owner name" required>
                                            @error('business_owner_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="business_address" class="form-label"><b>Business Address</b> <span class="text-danger">*</span></label>
                                            <textarea name="business_address" id="business_address" 
                                                      class="form-control @error('business_address') is-invalid @enderror" 
                                                      rows="3" 
                                                      placeholder="Enter business address" required>{{ old('business_address', $merchant->business_address) }}</textarea>
                                            @error('business_address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label"><b>Business Registration File</b></label>
                                            @if($merchant->business_registration_file)
                                            <div class="mb-2">
                                                <div class="current-file-box p-3 border rounded mb-2">
                                                    <div class="d-flex align-items-center">
                                                        <i class="fas fa-file-pdf text-danger fa-2x me-3"></i>
                                                        <div>
                                                            <span class="d-block">Current file: {{ basename($merchant->business_registration_file) }}</span>
                                                            <div class="form-check mt-2">
                                                                <input type="checkbox" name="remove_business_file" id="remove_business_file" value="1" 
                                                                       class="form-check-input">
                                                                <label class="form-check-label text-danger" for="remove_business_file">
                                                                    Remove business registration file
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endif
                                            <div class="file-upload" id="businessFileUploadArea">
                                                <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-3"></i>
                                                <p class="text-muted mb-2">Click to upload new business registration file</p>
                                                <p class="text-muted small">PDF, JPEG, PNG up to 5MB</p>
                                                <input type="file" name="business_registration_file" id="business_registration_file" 
                                                       accept=".pdf,.jpeg,.jpg,.png" class="d-none">
                                            </div>
                                            <div class="file-preview" id="businessFilePreview"></div>
                                            @error('business_registration_file')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Shop Information -->
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="fas fa-store me-2"></i>Shop Information</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="shop_name" class="form-label"><b>Shop Name</b> <span class="text-danger">*</span></label>
                                            <input type="text" name="shop_name" id="shop_name" 
                                                   class="form-control @error('shop_name') is-invalid @enderror" 
                                                   value="{{ old('shop_name', $merchant->shop_name) }}" 
                                                   placeholder="Enter shop name" required>
                                            @error('shop_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="shop_slug" class="form-label"><b>Shop Slug</b> <span class="text-danger">*</span></label>
                                            <input type="text" name="shop_slug" id="shop_slug" 
                                                   class="form-control @error('shop_slug') is-invalid @enderror" 
                                                   value="{{ old('shop_slug', $merchant->shop_slug) }}" 
                                                   placeholder="your-shop-name" required>
                                            <div class="slug-preview mt-2">
                                                <small>URL Preview: bshop.com/shop/<strong id="slug-preview">{{ $merchant->shop_slug }}</strong></small>
                                            </div>
                                            @error('shop_slug')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="shop_description" class="form-label"><b>Shop Description</b></label>
                                            <textarea name="shop_description" id="shop_description" 
                                                      class="form-control @error('shop_description') is-invalid @enderror" 
                                                      rows="3" 
                                                      placeholder="Describe your shop and products...">{{ old('shop_description', $merchant->shop_description) }}</textarea>
                                            @error('shop_description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Shop Contact Phone with Country Code -->
                                        <div class="mb-3">
                                            <label for="shop_phone" class="form-label"><b>Shop Contact Phone</b></label>
                                            <div class="phone-input-group">
                                                <select class="form-control country-code @error('shop_phone_country_code') is-invalid @enderror" 
                                                        name="shop_phone_country_code">
                                                    <option value="+95" {{ old('shop_phone_country_code', $merchant->shop_phone_country_code ?? '+95') == '+95' ? 'selected' : '' }}>+95 (MM)</option>
                                                    <option value="+66" {{ old('shop_phone_country_code', $merchant->shop_phone_country_code ?? '+95') == '+66' ? 'selected' : '' }}>+66 (TH)</option>
                                                    <option value="+60" {{ old('shop_phone_country_code', $merchant->shop_phone_country_code ?? '+95') == '+60' ? 'selected' : '' }}>+60 (MY)</option>
                                                    <option value="+65" {{ old('shop_phone_country_code', $merchant->shop_phone_country_code ?? '+95') == '+65' ? 'selected' : '' }}>+65 (SG)</option>
                                                    <option value="+1" {{ old('shop_phone_country_code', $merchant->shop_phone_country_code ?? '+95') == '+1' ? 'selected' : '' }}>+1 (US)</option>
                                                </select>
                                                <input type="tel" class="form-control phone-number @error('shop_phone') is-invalid @enderror" 
                                                       id="shop_phone" name="shop_phone" value="{{ old('shop_phone', $merchant->shop_phone) }}" 
                                                       placeholder="9xxxxxxxxxxxxx">
                                            </div>
                                            @error('shop_phone')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            @error('shop_phone_country_code')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="shop_email" class="form-label"><b>Shop Contact Email</b></label>
                                            <input type="email" name="shop_email" id="shop_email" 
                                                   class="form-control @error('shop_email') is-invalid @enderror" 
                                                   value="{{ old('shop_email', $merchant->shop_email) }}" 
                                                   placeholder="Enter shop contact email">
                                            @error('shop_email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <!-- Shop Logo -->
                                        <div class="mb-3">
                                            <label class="form-label"><b>Shop Logo</b></label>
                                            @if($merchant->shop_logo)
                                            <div class="mb-2">
                                                <div class="current-file-box p-3 border rounded mb-2">
                                                    <div class="d-flex align-items-center">
                                                        @if(is_string($merchant->shop_logo) && (strpos($merchant->shop_logo, 'http') === 0 || strpos($merchant->shop_logo, '//') === 0))
                                                            <img src="{{ $merchant->shop_logo }}" 
                                                                 alt="Shop Logo" class="rounded me-3" width="80" height="80" style="object-fit: cover;">
                                                        @else
                                                            <img src="{{ asset('storage_uploads/' . $merchant->shop_logo) }}" 
                                                                 alt="Shop Logo" class="rounded me-3" width="80" height="80" style="object-fit: cover;">
                                                        @endif
                                                        <div>
                                                            <span class="d-block">Current Logo</span>
                                                            <div class="form-check mt-2">
                                                                <input type="checkbox" name="remove_shop_logo" id="remove_shop_logo" value="1" 
                                                                       class="form-check-input">
                                                                <label class="form-check-label text-danger" for="remove_shop_logo">
                                                                    Remove shop logo
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endif
                                            <div class="file-upload" id="logoUploadArea">
                                                <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-3"></i>
                                                <p class="text-muted mb-2">Click to upload new shop logo</p>
                                                <p class="text-muted small">PNG, JPG, GIF up to 2MB</p>
                                                <input type="file" name="shop_logo" id="shop_logo" 
                                                       accept="image/*" class="d-none">
                                            </div>
                                            <div class="file-preview" id="logoPreview"></div>
                                            @error('shop_logo')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Shop Banner -->
                                        <div class="mb-3">
                                            <label class="form-label"><b>Shop Banner</b></label>
                                            @if($merchant->shop_banner)
                                            <div class="mb-2">
                                                <div class="current-file-box p-3 border rounded mb-2">
                                                    <div class="d-flex align-items-center">
                                                        @if(is_string($merchant->shop_banner) && (strpos($merchant->shop_banner, 'http') === 0 || strpos($merchant->shop_banner, '//') === 0))
                                                            <img src="{{ $merchant->shop_banner }}" 
                                                                 alt="Shop Banner" class="rounded me-3" width="120" height="60" style="object-fit: cover;">
                                                        @else
                                                            <img src="{{ asset('storage_uploads/' . $merchant->shop_banner) }}" 
                                                                 alt="Shop Banner" class="rounded me-3" width="120" height="60" style="object-fit: cover;">
                                                        @endif
                                                        <div>
                                                            <span class="d-block">Current Banner</span>
                                                            <div class="form-check mt-2">
                                                                <input type="checkbox" name="remove_shop_banner" id="remove_shop_banner" value="1" 
                                                                       class="form-check-input">
                                                                <label class="form-check-label text-danger" for="remove_shop_banner">
                                                                    Remove shop banner
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endif
                                            <div class="file-upload" id="bannerUploadArea">
                                                <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-3"></i>
                                                <p class="text-muted mb-2">Click to upload new shop banner</p>
                                                <p class="text-muted small">PNG, JPG, GIF up to 5MB</p>
                                                <input type="file" name="shop_banner" id="shop_banner" 
                                                       accept="image/*" class="d-none">
                                            </div>
                                            <div class="file-preview" id="bannerPreview"></div>
                                            @error('shop_banner')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Product Detail Section -->
                                        <div class="mb-3">
                                            <label for="product_type" class="form-label"><b>Product Type</b> <span class="text-danger">*</span></label>
                                            <input type="text" name="product_type" id="product_type" 
                                                   class="form-control @error('product_type') is-invalid @enderror" 
                                                   value="{{ old('product_type', $merchant->product_type) }}" 
                                                   placeholder="e.g., Electronics, Clothing, Food, etc." required>
                                            @error('product_type')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Multiple Product Categories -->
                                        @php
                                            // Handle product_category for form
                                            $productCategories = $merchant->product_category;
                                            if (is_string($productCategories)) {
                                                $productCategories = json_decode($productCategories, true);
                                            }
                                            if (!is_array($productCategories)) {
                                                $productCategories = [];
                                            }
                                        @endphp
                                        
                                        <div class="mb-3">
                                            <label for="product_category" class="form-label">Main Product Category (Multiple Select) <span class="text-danger">*</span></label>
                                            <div class="custom-multiselect">
                                                <select class="form-control @error('product_category') is-invalid @enderror" 
                                                        id="product_category" name="product_category[]" multiple required style="padding-right: 35px;">
                                                    <option value="">Select Categories (Hold Ctrl/Cmd to select multiple)</option>
                                                    @foreach(App\Models\Merchant::getProductCategories() as $value => $label)
                                                    <option value="{{ $value }}" {{ in_array($value, old('product_category', $productCategories)) ? 'selected' : '' }}>
                                                        {{ $label }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                                @error('product_category')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="selected-items" id="selectedCategories"></div>
                                            <small class="text-muted">Hold Ctrl (Windows) or Cmd (Mac) to select multiple categories</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Information -->
                        @php
                            // Handle other JSON fields for form
                            $estimatedMonthlyRevenue = $merchant->estimated_monthly_revenue;
                            if (is_string($estimatedMonthlyRevenue)) {
                                $estimatedMonthlyRevenue = json_decode($estimatedMonthlyRevenue, true);
                            }
                            if (!is_array($estimatedMonthlyRevenue)) {
                                $estimatedMonthlyRevenue = [];
                            }
                            
                            $targetAudience = $merchant->target_audience;
                            if (is_string($targetAudience)) {
                                $targetAudience = json_decode($targetAudience, true);
                            }
                            if (!is_array($targetAudience)) {
                                $targetAudience = [];
                            }
                            
                            $targetAge = $merchant->target_age;
                            if (is_string($targetAge)) {
                                $targetAge = json_decode($targetAge, true);
                            }
                            if (!is_array($targetAge)) {
                                $targetAge = [];
                            }
                        @endphp
                        
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="fas fa-chart-line me-2"></i>Additional Information</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label"><b>What is the estimated monthly sales revenue?</b> <span class="text-danger">*</span></label>
                                            <div class="checkbox-group">
                                                @foreach(App\Models\Merchant::getRevenueOptions() as $value => $label)
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="estimated_monthly_revenue[]" 
                                                           value="{{ $value }}" id="revenue_{{ $value }}"
                                                           {{ in_array($value, old('estimated_monthly_revenue', $estimatedMonthlyRevenue)) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="revenue_{{ $value }}">
                                                        {{ $label }}
                                                    </label>
                                                </div>
                                                @endforeach
                                            </div>
                                            @error('estimated_monthly_revenue')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="estimated_product_quantity" class="form-label"><b>Estimated Products to Sell per Month</b> <span class="text-danger">*</span></label>
                                            <input type="number" name="estimated_product_quantity" id="estimated_product_quantity" 
                                                   class="form-control @error('estimated_product_quantity') is-invalid @enderror" 
                                                   value="{{ old('estimated_product_quantity', $merchant->estimated_product_quantity) }}" 
                                                   placeholder="Enter estimated quantity" min="1" required>
                                            @error('estimated_product_quantity')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label"><b>Target Audience</b> <span class="text-danger">*</span></label>
                                            <div class="checkbox-group">
                                                @foreach(App\Models\Merchant::getTargetAudienceOptions() as $value => $label)
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="target_audience[]" 
                                                           value="{{ $value }}" id="audience_{{ $value }}"
                                                           {{ in_array($value, old('target_audience', $targetAudience)) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="audience_{{ $value }}">
                                                        {{ $label }}
                                                    </label>
                                                </div>
                                                @endforeach
                                            </div>
                                            @error('target_audience')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label"><b>Target Age Group</b> <span class="text-danger">*</span></label>
                                            <div class="checkbox-group">
                                                @foreach(App\Models\Merchant::getTargetAgeOptions() as $value => $label)
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="target_age[]" 
                                                           value="{{ $value }}" id="age_{{ $value }}"
                                                           {{ in_array($value, old('target_age', $targetAge)) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="age_{{ $value }}">
                                                        {{ $label }}
                                                    </label>
                                                </div>
                                                @endforeach
                                            </div>
                                            @error('target_age')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="status" class="form-label"><b>Status</b> <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <select name="status" id="status" 
                                                        class="form-select @error('status') is-invalid @enderror" required>
                                                    <option value="pending" {{ old('status', $merchant->status) == 'pending' ? 'selected' : '' }}>
                                                        Pending
                                                    </option>
                                                    <option value="approved" {{ old('status', $merchant->status) == 'approved' ? 'selected' : '' }}>
                                                        Approved
                                                    </option>
                                                    <option value="rejected" {{ old('status', $merchant->status) == 'rejected' ? 'selected' : '' }}>
                                                        Rejected
                                                    </option>
                                                    <option value="suspended" {{ old('status', $merchant->status) == 'suspended' ? 'selected' : '' }}>
                                                        Suspended
                                                    </option>
                                                </select>
                                                <span class="input-group-text">
                                                    <i class="fas fa-chevron-down"></i>
                                                </span>
                                                @error('status')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="admin_notes" class="form-label"><b>Admin Notes</b></label>
                                            <textarea name="admin_notes" id="admin_notes" 
                                                      class="form-control @error('admin_notes') is-invalid @enderror" 
                                                      rows="3" 
                                                      placeholder="Enter admin notes">{{ old('admin_notes', $merchant->admin_notes) }}</textarea>
                                            @error('admin_notes')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3 form-check">
                                            <input type="checkbox" name="is_featured" id="is_featured" value="1" 
                                                   class="form-check-input @error('is_featured') is-invalid @enderror" 
                                                   {{ old('is_featured', $merchant->is_featured) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_featured"><b>Featured Merchant</b></label>
                                            @error('is_featured')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="reset" class="btn btn-outline-secondary me-md-2">
                                <i class="fas fa-undo me-1"></i> Reset
                            </button>
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="fas fa-save me-1"></i> Update Merchant
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.form-label span.text-danger {
    font-weight: bold;
}
.input-group-text {
    background-color: #f8f9fa;
    border: 1px solid #ced4da;
}

/* File upload styles */
.file-upload {
    border: 2px dashed #ddd;
    border-radius: 8px;
    padding: 20px;
    text-align: center;
    margin-bottom: 10px;
    cursor: pointer;
    transition: border-color 0.3s;
    background-color: #f8f9fa;
}

.file-upload:hover {
    border-color: #8f0e0e;
}

.file-upload.dragover {
    border-color: #8f0e0e;
    background-color: #f0f7ff;
}

.file-preview {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 10px;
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

.current-file-box {
    background-color: #f8f9fa;
}

/* Password input with eye icon */
.password-input-group {
    position: relative;
}

.password-toggle {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #6c757d;
    cursor: pointer;
    padding: 5px;
    z-index: 10;
}

.password-toggle:hover {
    color: #8f0e0e;
}

/* Custom multiple select */
.custom-multiselect {
    position: relative;
}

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

/* Phone input group */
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

/* Checkbox group */
.checkbox-group {
    margin-bottom: 15px;
}

.checkbox-group .form-check {
    display: inline-block;
    margin-right: 15px;
    margin-bottom: 8px;
}

@media (max-width: 576px) {
    .phone-input-group {
        flex-direction: column;
    }
    
    .phone-input-group .country-code {
        width: 100%;
    }
    
    .checkbox-group .form-check {
        display: block;
        margin-right: 0;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-generate slug from shop name
    document.getElementById('shop_name').addEventListener('input', function() {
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

    // Initialize slug preview
    const shopSlug = document.getElementById('shop_slug').value;
    if (shopSlug) {
        document.getElementById('slug-preview').textContent = shopSlug;
    }

    // File upload functionality
    setupFileUpload('nrcFrontBox', 'nrc_front_image', 'nrcFrontPreview');
    setupFileUpload('nrcBackBox', 'nrc_back_image', 'nrcBackPreview');
    setupFileUpload('logoUploadArea', 'shop_logo', 'logoPreview');
    setupFileUpload('bannerUploadArea', 'shop_banner', 'bannerPreview');
    setupFileUpload('businessFileUploadArea', 'business_registration_file', 'businessFilePreview', true);

    // Password toggle functionality
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    
    if (togglePassword && password) {
        togglePassword.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="far fa-eye"></i>' : '<i class="far fa-eye-slash"></i>';
        });
    }

    const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
    const confirmPassword = document.getElementById('password_confirmation');
    
    if (toggleConfirmPassword && confirmPassword) {
        toggleConfirmPassword.addEventListener('click', function() {
            const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
            confirmPassword.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="far fa-eye"></i>' : '<i class="far fa-eye-slash"></i>';
        });
    }

    // Multiple select category functionality
    const productCategorySelect = document.getElementById('product_category');
    const selectedCategoriesDiv = document.getElementById('selectedCategories');

    if (productCategorySelect && selectedCategoriesDiv) {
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
    }

    // Form validation
    const form = document.getElementById('merchantForm');
    const submitBtn = document.getElementById('submitBtn');
    
    if (form && submitBtn) {
        form.addEventListener('submit', function(e) {
            // Check if at least one category is selected
            if (productCategorySelect) {
                const selectedCategories = Array.from(productCategorySelect.selectedOptions)
                    .filter(option => option.value !== '')
                    .map(option => option.value);
                
                if (selectedCategories.length === 0) {
                    e.preventDefault();
                    alert('Please select at least one product category');
                    productCategorySelect.focus();
                    return false;
                }
            }
            
            // Validate password if provided
            if (password && confirmPassword) {
                if (password.value && password.value !== confirmPassword.value) {
                    e.preventDefault();
                    alert('Passwords do not match');
                    password.focus();
                    return false;
                }
            }
            
            // Disable submit button to prevent multiple submissions
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Processing...';
            
            return true;
        });
    }

    function setupFileUpload(uploadAreaId, inputId, previewId, isFile = false) {
        const uploadArea = document.getElementById(uploadAreaId);
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);

        if (!uploadArea || !input || !preview) return;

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
            const maxSize = isFile ? 5 * 1024 * 1024 : (inputId.includes('banner') ? 5 * 1024 * 1024 : 2 * 1024 * 1024);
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
});
</script>
@endsection