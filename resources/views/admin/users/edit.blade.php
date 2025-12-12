@extends('admin.template.main')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <!-- Header Actions -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">Edit Admin User</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('main.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('main.users.index') }}">Admin Users</a></li>
                            <li class="breadcrumb-item active">{{ $user->name }}</li>
                        </ol>
                    </nav>
                </div>
                <a href="{{ route('main.users.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-user-edit text-primary me-2"></i>Edit Admin Information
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

                    <form action="{{ route('main.users.update', $user) }}" method="POST" enctype="multipart/form-data">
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
                                                   value="{{ old('name', $user->name) }}" 
                                                   placeholder="Enter admin's full name" required autofocus>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="email" class="form-label"><b>Email Address</b> <span class="text-danger">*</span></label>
                                            <input type="email" name="email" id="email" 
                                                   class="form-control @error('email') is-invalid @enderror" 
                                                   value="{{ old('email', $user->email) }}" 
                                                   placeholder="Enter email address" required>
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="password" class="form-label"><b>New Password</b></label>
                                                    <div class="input-group">
                                                        <input type="password" name="password" id="password" 
                                                               class="form-control @error('password') is-invalid @enderror" 
                                                               placeholder="Leave blank to keep current">
                                                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                    </div>
                                                    @error('password')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <div id="passwordStrength" class="form-text"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="password_confirmation" class="form-label"><b>Confirm Password</b></label>
                                                    <div class="input-group">
                                                        <input type="password" name="password_confirmation" id="password_confirmation" 
                                                               class="form-control" 
                                                               placeholder="Confirm new password">
                                                        <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                                                            <i class="fas fa-eye"></i>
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
                                            <label for="phone" class="form-label"><b>Phone Number</b></label>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <select name="phone_country_code" class="form-control @error('phone_country_code') is-invalid @enderror">
                                                        @foreach($countryCodes as $code => $label)
                                                            <option value="{{ $code }}" {{ old('phone_country_code', $user->phone_country_code) == $code ? 'selected' : '' }}>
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
                                                           value="{{ old('phone', $user->phone) }}" 
                                                           placeholder="9xxxxxxxxxxxxx">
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
                                                      placeholder="Enter address">{{ old('address', $user->address) }}</textarea>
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
                                        <div class="mb-3">
                                            <label for="roles" class="form-label"><b>Roles</b> <span class="text-danger">*</span></label>
                                            <select name="roles[]" id="roles" 
                                                    class="form-select @error('roles') is-invalid @enderror" multiple required>
                                                @foreach($roles as $name => $value)
                                                    <option value="{{ $name }}" {{ in_array($name, old('roles', $userRoles)) ? 'selected' : '' }}>
                                                        {{ ucfirst($value) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('roles')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="text-muted">Hold Ctrl (or Cmd on Mac) to select multiple roles</small>
                                        </div>
                                    </div>
                                </div>

                                <!-- Profile Image -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0"><i class="fas fa-image me-2"></i>Profile Image</h6>
                                    </div>
                                    <div class="card-body">
                                        @if($user->image)
                                        <div class="mb-3">
                                            <div class="current-image-box p-3 border rounded mb-3">
                                                <div class="d-flex align-items-center">
                                                    <img src="{{ $user->image_url }}" 
                                                         alt="{{ $user->name }}" class="rounded-circle me-3" 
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
                                                 src="{{ $user->image ? $user->image_url : asset('admincsss/assets/img/default-user.png') }}" 
                                                 alt="Profile Preview" class="rounded-circle" 
                                                 style="width: 150px; height: 150px; object-fit: cover; border: 2px dashed #ddd;">
                                            <p class="text-muted mt-2 mb-0">Image Preview</p>
                                            <small class="text-muted">Images stored in: /storage_uploads/admins/</small>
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
                                <i class="fas fa-save me-1"></i> Update Admin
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

/* Password toggle button styles */
.input-group .btn-outline-secondary {
    border-color: #ced4da;
    border-left: none;
    background-color: #f8f9fa;
}

.input-group .btn-outline-secondary:hover {
    background-color: #e9ecef;
    border-color: #ced4da;
}

.input-group:focus-within .btn-outline-secondary {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

.input-group .form-control:focus {
    box-shadow: none;
    border-color: #86b7fe;
}

/* Password strength indicator styles */
#passwordStrength {
    font-size: 0.875rem;
    margin-top: 0.25rem;
}

.strength-weak { color: #dc3545; }
.strength-medium { color: #fd7e14; }
.strength-strong { color: #28a745; }

.current-image-box {
    background-color: #f8f9fa;
    border-color: #e3e6f0 !important;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Password toggle functionality
    const togglePassword = document.getElementById('togglePassword');
    const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('password_confirmation');
    const passwordStrength = document.getElementById('passwordStrength');
    
    // Toggle main password visibility
    if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Toggle eye icon
            const icon = this.querySelector('i');
            if (type === 'text') {
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
                this.setAttribute('title', 'Hide password');
                this.setAttribute('aria-label', 'Hide password');
            } else {
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
                this.setAttribute('title', 'Show password');
                this.setAttribute('aria-label', 'Show password');
            }
        });
    }
    
    // Toggle confirm password visibility
    if (toggleConfirmPassword && confirmPasswordInput) {
        toggleConfirmPassword.addEventListener('click', function() {
            const type = confirmPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            confirmPasswordInput.setAttribute('type', type);
            
            // Toggle eye icon
            const icon = this.querySelector('i');
            if (type === 'text') {
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
                this.setAttribute('title', 'Hide password');
                this.setAttribute('aria-label', 'Hide password');
            } else {
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
                this.setAttribute('title', 'Show password');
                this.setAttribute('aria-label', 'Show password');
            }
        });
    }
    
    // Image preview and removal
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');
    const removeImageCheckbox = document.getElementById('remove_image');
    const originalImageSrc = imagePreview ? imagePreview.src : '';
    
    // Image preview
    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                // Check file size (max 2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('File size must be less than 2MB');
                    this.value = '';
                    return;
                }
                
                // Check file type
                const validTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                if (!validTypes.includes(file.type)) {
                    alert('Only JPG, PNG, GIF, and WEBP files are allowed');
                    this.value = '';
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    }
    
    // Image removal logic
    if (removeImageCheckbox) {
        removeImageCheckbox.addEventListener('change', function() {
            if (this.checked) {
                imagePreview.src = "{{ asset('admincsss/assets/img/default-user.png') }}";
                imageInput.disabled = true;
                imageInput.required = false;
            } else {
                imagePreview.src = originalImageSrc;
                imageInput.disabled = false;
            }
        });
    }

    // Password strength indicator
    if (passwordInput && passwordStrength) {
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            
            if (password.length === 0) {
                passwordStrength.textContent = 'Leave blank to keep current password';
                passwordStrength.className = 'form-text text-muted';
                return;
            }
            
            let strength = 'Weak';
            let colorClass = 'strength-weak';
            let strengthText = 'Password strength: Weak';
            
            if (password.length < 6) {
                strength = 'Very Weak';
                colorClass = 'strength-weak';
                strengthText = 'Password strength: Very Weak (at least 6 characters)';
            } else if (password.length < 8) {
                strength = 'Weak';
                colorClass = 'strength-weak';
                strengthText = 'Password strength: Weak';
            } else if (password.length >= 8 && /[A-Z]/.test(password) && /[0-9]/.test(password) && /[^A-Za-z0-9]/.test(password)) {
                strength = 'Strong';
                colorClass = 'strength-strong';
                strengthText = 'Password strength: Strong ✓';
            } else if (password.length >= 8 && (/[A-Z]/.test(password) || /[0-9]/.test(password))) {
                strength = 'Medium';
                colorClass = 'strength-medium';
                strengthText = 'Password strength: Medium (add uppercase, numbers, or symbols for stronger password)';
            }
            
            passwordStrength.textContent = strengthText;
            passwordStrength.className = 'form-text ' + colorClass;
        });
        
        // Validate password confirmation
        if (confirmPasswordInput) {
            confirmPasswordInput.addEventListener('input', function() {
                if (passwordInput.value !== this.value) {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                }
            });
            
            passwordInput.addEventListener('input', function() {
                if (passwordInput.value && passwordInput.value !== confirmPasswordInput.value) {
                    confirmPasswordInput.classList.add('is-invalid');
                } else {
                    confirmPasswordInput.classList.remove('is-invalid');
                }
            });
        }
        
        // Trigger initially to show the message
        if (passwordInput) {
            passwordInput.dispatchEvent(new Event('input'));
        }
    }
});
</script>
@endsection