<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - BShop</title>
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Figtree', sans-serif;
        }
        .password-requirements {
            display: none;
            transition: all 0.3s ease;
        }
        input:focus + .password-requirements, 
        .password-field:focus-within .password-requirements {
            display: block;
        }
    </style>
    
</head>
<body class="font-sans text-gray-900 antialiased">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
        <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
            <!-- Logo -->
            <div class="flex justify-center mb-6">
                <a href="/">
                    <svg class="w-16 h-16 fill-current text-indigo-600" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3.5 3.5a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2.5l-3 3-3-3H5.5a2 2 0 0 1-2-2v-9z"/>
                        <path d="M14.5 14.5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2h-2a2 2 0 0 1-2-2v-2z" opacity=".5"/>
                    </svg>
                </a>
            </div>

            <h1 class="text-2xl font-bold text-center text-gray-800">Create Your Account</h1>
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input id="name" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-2 px-3 border" 
                           type="text" name="name" :value="old('name')" required autofocus autocomplete="name" 
                           placeholder="Enter your full name">
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <!-- Email Address -->
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <input id="email" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-2 px-3 border" 
                           type="email" name="email" :value="old('email')" required autocomplete="username" 
                           placeholder="Enter your email address">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Phone Country Code -->
                <div class="mb-4">
                    <label for="phone_country_code" class="block text-sm font-medium text-gray-700 mb-1">Country Code</label>
                    <select id="phone_country_code" name="phone_country_code" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-2 px-3 border">
                        <option value="+95" {{ old('phone_country_code', '+95') == '+95' ? 'selected' : '' }}>Myanmar (+95)</option>
                        <option value="+1" {{ old('phone_country_code') == '+1' ? 'selected' : '' }}>USA (+1)</option>
                        <option value="+44" {{ old('phone_country_code') == '+44' ? 'selected' : '' }}>UK (+44)</option>
                        <option value="+91" {{ old('phone_country_code') == '+91' ? 'selected' : '' }}>India (+91)</option>
                        <option value="+86" {{ old('phone_country_code') == '+86' ? 'selected' : '' }}>China (+86)</option>
                    </select>
                    <x-input-error :messages="$errors->get('phone_country_code')" class="mt-2" />
                </div>

                <!-- Phone -->
                <div class="mb-4">
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                    <input id="phone" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-2 px-3 border" 
                           type="text" name="phone" :value="old('phone')" required autofocus autocomplete="tel" 
                           placeholder="(eg- 9xxxxxxxxxxx)">
                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                </div>

                <!-- Address -->
                <div class="mb-4">
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                    <input id="address" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-2 px-3 border" 
                           type="text" name="address" :value="old('address')" required autofocus autocomplete="address" 
                           placeholder="Enter your full address">
                    <x-input-error :messages="$errors->get('address')" class="mt-2" />
                </div>

                <!-- Password -->
                <div class="mb-4 password-field">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input id="password" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-2 px-3 border"
                           type="password" name="password" required autocomplete="new-password" 
                           placeholder="Create a strong password"
                           pattern="^(?=.*[a-zA-Z])(?=.*\d)(?=.*[!@#$%^&*()_+\-=\[\]{};':\\|,.<>\/?]).{8,}$"
                           title="Password must be at least 8 characters long and include letters, numbers, and symbols">
                    
                    <div class="password-requirements mt-2 text-xs text-gray-600 bg-gray-50 p-2 rounded-md">
                        <p class="font-medium">Password must include:</p>
                        <ul class="list-disc pl-5 mt-1">
                            <li class="requirement-length">At least 8 characters</li>
                            <li class="requirement-letter">At least one letter</li>
                            <li class="requirement-number">At least one number</li>
                            <li class="requirement-symbol">At least one symbol</li>
                        </ul>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Confirm Password -->
                <div class="mb-4">
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                    <input id="password_confirmation" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-2 px-3 border"
                           type="password" name="password_confirmation" required autocomplete="new-password" 
                           placeholder="Confirm your password">
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <div class="flex items-center justify-between mt-6">
                    <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                        {{ __('Already registered?') }}
                    </a>

                    <button type="submit" class="ms-4 bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        {{ __('Register') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('password');
            const confirmInput = document.getElementById('password_confirmation');
            const requirements = {
                length: document.querySelector('.requirement-length'),
                letter: document.querySelector('.requirement-letter'),
                number: document.querySelector('.requirement-number'),
                symbol: document.querySelector('.requirement-symbol')
            };

            // Validate password in real-time
            passwordInput.addEventListener('input', function() {
                const password = passwordInput.value;
                
                // Check length
                if (password.length >= 8) {
                    requirements.length.style.color = 'green';
                } else {
                    requirements.length.style.color = '';
                }
                
                // Check for letters
                if (/[a-zA-Z]/.test(password)) {
                    requirements.letter.style.color = 'green';
                } else {
                    requirements.letter.style.color = '';
                }
                
                // Check for numbers
                if (/\d/.test(password)) {
                    requirements.number.style.color = 'green';
                } else {
                    requirements.number.style.color = '';
                }
                
                // Check for symbols
                if (/[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password)) {
                    requirements.symbol.style.color = 'green';
                } else {
                    requirements.symbol.style.color = '';
                }
            });

            // Form validation
            const form = document.querySelector('form');
            form.addEventListener('submit', function(event) {
                const password = passwordInput.value;
                const confirmPassword = confirmInput.value;
                
                // Check if password meets requirements
                if (!/(?=.*[a-zA-Z])(?=.*\d)(?=.*[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]).{8,}/.test(password)) {
                    event.preventDefault();
                    alert('Password must be at least 8 characters long and include letters, numbers, and symbols.');
                    passwordInput.focus();
                    return false;
                }
                
                // Check if passwords match
                if (password !== confirmPassword) {
                    event.preventDefault();
                    alert('Passwords do not match.');
                    confirmInput.focus();
                    return false;
                }
            });
        });
    </script>
</body>
</html>