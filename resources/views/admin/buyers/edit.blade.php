@extends('admin.template.main')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <!-- Header Actions -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">Edit Buyer</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('main.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('main.buyers.index') }}">Buyers</a></li>
                            <li class="breadcrumb-item active">Edit {{ $buyer->name }}</li>
                        </ol>
                    </nav>
                </div>
                <div class="btn-group">
                    <a href="{{ route('main.buyers.show', $buyer) }}" class="btn btn-outline-info">
                        <i class="fas fa-eye me-1"></i> View
                    </a>
                    <a href="{{ route('main.buyers.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </a>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-user-edit text-primary me-2"></i>Edit Buyer Information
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

                    <form action="{{ route('main.buyers.update', $buyer) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <!-- Left Column -->
                            <div class="col-md-6">
                                <!-- Personal Information -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0"><i class="fas fa-user me-2"></i>Personal Information</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="name" class="form-label"><b>Full Name</b> <span class="text-danger">*</span></label>
                                            <input type="text" name="name" id="name" 
                                                   class="form-control @error('name') is-invalid @enderror" 
                                                   value="{{ old('name', $buyer->name) }}" 
                                                   placeholder="Enter buyer's full name" required>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="email" class="form-label"><b>Email Address</b> <span class="text-danger">*</span></label>
                                            <input type="email" name="email" id="email" 
                                                   class="form-control @error('email') is-invalid @enderror" 
                                                   value="{{ old('email', $buyer->email) }}" 
                                                   placeholder="Enter email address" required>
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="password" class="form-label"><b>New Password</b></label>
                                                    <div class="password-input-group">
                                                        <input type="password" name="password" id="password" 
                                                               class="form-control @error('password') is-invalid @enderror" 
                                                               placeholder="Leave blank to keep current">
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
                                                    <label for="password_confirmation" class="form-label"><b>Confirm Password</b></label>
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

                                <!-- Contact Information -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0"><i class="fas fa-phone me-2"></i>Contact Information</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="phone" class="form-label"><b>Phone Number</b> <span class="text-danger">*</span></label>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <select name="phone_country_code" class="form-control @error('phone_country_code') is-invalid @enderror" required>
                                                        @foreach($countryCodes as $code => $label)
                                                            <option value="{{ $code }}" {{ old('phone_country_code', $buyer->phone_country_code) == $code ? 'selected' : '' }}>
                                                                {{ $label }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('phone_country_code')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="col-md-8">
                                                    <input type="text" name="phone" id="phone" 
                                                           class="form-control @error('phone') is-invalid @enderror" 
                                                           value="{{ old('phone', $buyer->phone) }}" 
                                                           placeholder="9xxxxxxxxxxxxx" required>
                                                    @error('phone')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="address" class="form-label"><b>Address</b></label>
                                            <textarea name="address" id="address" 
                                                      class="form-control @error('address') is-invalid @enderror" 
                                                      rows="3" 
                                                      placeholder="Enter address">{{ old('address', $buyer->address) }}</textarea>
                                            @error('address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-md-6">
                                <!-- Account Settings -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0"><i class="fas fa-cog me-2"></i>Account Settings</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="usertype" class="form-label"><b>User Type</b></label>
                                                    <select name="usertype" id="usertype" 
                                                            class="form-select @error('usertype') is-invalid @enderror">
                                                        <option value="user" {{ old('usertype', $buyer->usertype) == 'user' ? 'selected' : '' }}>Regular User</option>
                                                        <option value="seller" {{ old('usertype', $buyer->usertype) == 'seller' ? 'selected' : '' }}>Seller</option>
                                                        <option value="premium-user" {{ old('usertype', $buyer->usertype) == 'premium-user' ? 'selected' : '' }}>Premium User</option>
                                                    </select>
                                                    @error('usertype')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="role" class="form-label"><b>Role</b></label>
                                                    <select name="role" id="role" 
                                                            class="form-select @error('role') is-invalid @enderror">
                                                        @foreach($roles as $role)
                                                            <option value="{{ $role->name }}" {{ old('role', $buyer->getRoleNames()->first()) == $role->name ? 'selected' : '' }}>
                                                                {{ ucfirst($role->name) }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('role')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="status" class="form-label"><b>Status</b></label>
                                                    <select name="status" id="status" 
                                                            class="form-select @error('status') is-invalid @enderror">
                                                        <option value="active" {{ old('status', $buyer->status) == 'active' ? 'selected' : '' }}>Active</option>
                                                        <option value="inactive" {{ old('status', $buyer->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                                        <option value="suspended" {{ old('status', $buyer->status) == 'suspended' ? 'selected' : '' }}>Suspended</option>
                                                    </select>
                                                    @error('status')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="email_verified" class="form-label"><b>Email Verification</b></label>
                                                    <select name="email_verified" id="email_verified" 
                                                            class="form-select">
                                                        <option value="0" {{ !$buyer->email_verified_at ? 'selected' : '' }}>Not Verified</option>
                                                        <option value="1" {{ $buyer->email_verified_at ? 'selected' : '' }}>Verified</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Profile Image -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0"><i class="fas fa-image me-2"></i>Profile Image</h6>
                                    </div>
                                    <div class="card-body">
                                        @if($buyer->image)
                                        <div class="mb-3">
                                            <div class="current-image-box p-3 border rounded mb-3">
                                                <div class="d-flex align-items-center">
                                                    <img src="{{ $buyer->profile_image }}" 
                                                         alt="{{ $buyer->name }}" class="rounded-circle me-3" 
                                                         style="width: 80px; height: 80px; object-fit: cover;">
                                                    <div>
                                                        <span class="d-block">Current Profile Picture</span>
                                                        <div class="form-check mt-2">
                                                            <input type="checkbox" name="remove_image" id="remove_image" value="1" 
                                                                   class="form-check-input">
                                                            <label class="form-check-label text-danger" for="remove_image">
                                                                Remove current image
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                        
                                        <div class="mb-3">
                                            <label for="image" class="form-label"><b>New Profile Picture</b></label>
                                            <input type="file" name="image" id="image" 
                                                   class="form-control @error('image') is-invalid @enderror" 
                                                   accept="image/*">
                                            @error('image')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="text-muted">Accepted formats: JPG, PNG, GIF, WEBP. Max size: 2MB</small>
                                        </div>
                                        
                                        <div class="image-preview mt-3 text-center">
                                            <img id="imagePreview" 
                                                 src="{{ $buyer->image ? $buyer->profile_image : asset('admincsss/assets/img/default-user.png') }}" 
                                                 alt="Profile Preview" class="rounded-circle" 
                                                 style="width: 150px; height: 150px; object-fit: cover; border: 2px dashed #ddd;">
                                            <p class="text-muted mt-2 mb-0">Image Preview</p>
                                            <small class="text-muted">Images are stored in: /storage_uploads/buyers/</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <button type="reset" class="btn btn-outline-secondary me-md-2">
                                <i class="fas fa-undo me-1"></i> Reset
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Update Buyer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border: 1px solid #e3e6f0;
    transition: box-shadow 0.3s ease;
}

.card:hover {
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.card-header.bg-light {
    border-bottom: 1px solid #e3e6f0;
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%) !important;
}

.form-label b {
    color: #2c3e50;
}

.image-preview img {
    transition: all 0.3s ease;
}

.image-preview img:hover {
    transform: scale(1.05);
}

.current-image-box {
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
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Image preview
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');
    const removeImageCheckbox = document.getElementById('remove_image');
    
    imageInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });

    // Handle remove image checkbox
    if (removeImageCheckbox) {
        removeImageCheckbox.addEventListener('change', function() {
            if (this.checked) {
                imagePreview.src = "{{ asset('admincsss/assets/img/default-user.png') }}";
                imageInput.disabled = true;
            } else {
                imagePreview.src = "{{ $buyer->image ? $buyer->profile_image : asset('admincsss/assets/img/default-user.png') }}";
                imageInput.disabled = false;
            }
        });
    }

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

    // Password strength indicator
    const passwordInput = document.getElementById('password');
    if (passwordInput) {
        const passwordFeedback = document.createElement('div');
        passwordFeedback.className = 'mt-1 small';
        if (passwordInput.parentNode) {
            passwordInput.parentNode.appendChild(passwordFeedback);
        }

        passwordInput.addEventListener('input', function() {
            const password = this.value;
            if (password.length === 0) {
                passwordFeedback.innerHTML = 'Leave blank to keep current password';
                passwordFeedback.style.color = '#6c757d';
                return;
            }
            
            let strength = 'Weak';
            let color = '#dc3545';
            
            if (password.length >= 8) {
                strength = 'Medium';
                color = '#fd7e14';
            }
            if (password.length >= 10 && /[A-Z]/.test(password) && /[0-9]/.test(password)) {
                strength = 'Strong';
                color = '#28a745';
            }
            
            passwordFeedback.innerHTML = `Password strength: <span style="color: ${color}; font-weight: bold;">${strength}</span>`;
        });

        // Trigger initial password check
        passwordInput.dispatchEvent(new Event('input'));
    }
});
</script>
@endsection