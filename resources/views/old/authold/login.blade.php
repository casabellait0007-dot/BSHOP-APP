<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BShop - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-image: url('/image/BT-Logo(Night).png');
            background-size: cover;
            background-size: contain;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            width: 100%;
            max-width: 450px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .password-toggle {
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .password-toggle:hover {
            color: #6366f1;
        }
        input:focus {
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.3);
        }
        .text-white-label {
            color: white !important;
        }
        .text-white {
            color: rgba(20, 20, 20, 0.411) !important;
        }
        .social-btn {
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .social-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            color: white;
            margin: 20px 0;
        }
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }
        .divider:not(:empty)::before {
            margin-right: 15px;
        }
        .divider:not(:empty)::after {
            margin-left: 15px;
        }
    </style>
</head>
<body>
    <div class="card p-8 m-4">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-white">Welcome To BShop</h2>
            <p class="text-white mt-2">Sign in to your account</p>
        </div>

        <!-- Social Login Buttons -->
        <div class="space-y-4 mb-6">
            <a href="{{ route('auth.google') }}" 
               class="social-btn w-full bg-white text-gray-700 py-3 px-4 rounded-lg font-medium flex items-center justify-center hover:bg-gray-50">
                <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTgiIGhlaWdodD0iMTgiIHZpZXdCb3g9IjAgMCAxOCAxOCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTE2LjUxIDkuMjA0NTVWOS4wOTU0NUg5LjE4VjEwLjc1SDExLjMxQzExLjE4IDExLjcgMTAuNTkgMTIuNDE1IDEwLjAxIDEyLjgyVjE0LjM0SDExLjk5QzEzLjYyIDEyLjggMTQuNCAxMC44OCAxNC40IDkuMjA0NTVaIiBmaWxsPSIjNDI4NUYzIi8+CjxwYXRoIGQ9Ik05LjE4IDE0LjVDMTEuNDIgMTQuNSAxMy4yMiAxMy41OCAxNC40IDEyLjM0TDEyLjQyIDExLjE4QzExLjggMTEuNzggMTAuODggMTIuMTUgOS4xOCAxMi4xNUM3LjA4IDEyLjE1IDUuMzggMTAuNzggNC44OSA4Ljg1SDIuODNWMTAuNDJDNC4yIDEzLjE1IDYuNDggMTQuNSA5LjE4IDE0LjVaIiBmaWxsPSIjMzRBODUzIi8+CjxwYXRoIGQ9Ik00Ljg5IDguODVDNC43NCA4LjM1IDQuNjUgNy44MyA0LjY1IDcuMzVDNC42NSA2Ljg3IDQuNzQgNi4zNSA0Ljg5IDUuODVWNC4yOEgyLjgzQzIuMzIgNS4zIDIgNi41MiAyIDcuMzVDMiA4LjE4IDIuMzIgOS4zIDIuODMgMTAuNDJaIiBmaWxsPSIjRkJCQzA0Ii8+CjxwYXRoIGQ9Ik05LjE4IDIuNkMxMC44OCAyLjYgMTEuOCAzLjA3IDEyLjQyIDMuNjVMOC4yOCAzLjY1TDE0LjQgMy42NUwxNC40IDUuODVDMTMuMjIgNC42MiAxMS40MiAzLjcgOS4xOCAzLjdDNi40OCAzLjcgNC4yIDUuMDYgMi44MyA3LjI4TDQuODkgNS44NUM1LjM4IDMuOTIgNy4wOCAyLjYgOS4xOCAyLjZaIiBmaWxsPSIjRUE0MzM1Ii8+Cjwvc3ZnPgo=" 
                     alt="Google" 
                     class="w-5 h-5 mr-3">
                Continue with Google
            </a>

            <a href="{{ route('auth.facebook') }}" 
               class="social-btn w-full bg-blue-600 text-white py-3 px-4 rounded-lg font-medium flex items-center justify-center hover:bg-blue-700">
                <i class="fab fa-facebook-f mr-3"></i>
                Continue with Facebook
            </a>
        </div>

        <div class="divider">OR</div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-sm font-medium text-white-label mb-1">Email</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-envelope text-gray-400"></i>
                    </div>
                    <input 
                        id="email" 
                        class="pl-10 w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                        type="email" 
                        name="email" 
                        :value="old('email')" 
                        required 
                        autofocus 
                        autocomplete="username" 
                        placeholder="Enter your email"
                    />
                </div>
                <div class="text-red-300 text-sm mt-1">
                    @error('email')
                        {{ $message }}
                    @enderror
                </div>
            </div>

            <!-- Password -->
            <div class="mt-4">
                <label for="password" class="block text-sm font-medium text-white-label mb-1">Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-lock text-gray-400"></i>
                    </div>
                    <input 
                        id="password" 
                        class="pl-10 pr-10 w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        type="password"
                        name="password"
                        required 
                        autocomplete="current-password"
                        placeholder="Enter your password"
                    />
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                        <i class="password-toggle fas fa-eye-slash text-gray-400" id="passwordToggle"></i>
                    </div>
                </div>
                <div class="text-red-300 text-sm mt-1">
                    @error('password')
                        {{ $message }}
                    @enderror
                </div>
            </div>

            <!-- Remember Me -->
            <div class="block mt-4">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                    <span class="ms-2 text-sm text-white-label"> {{ __('Remember me') }}</span>
                </label>
            </div>

            <div class="flex items-center justify-end mt-4">
                <a class="underline me-2 text-sm text-indigo-300 hover:text-indigo-200 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>

                <button class="ms-4 bg-indigo-600 text-white py-2 px-4 rounded-lg font-medium hover:bg-indigo-700 transition duration-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    {{ __('Log in') }}
                </button>
            </div>

            <div class="text-center text-sm text-white-label mt-6">
                Don't have an account? 
                <a href="{{ route('register') }}" class="font-medium text-indigo-300 hover:text-indigo-200">Register now</a>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('password');
            const passwordToggle = document.getElementById('passwordToggle');
            
            // Toggle password visibility
            passwordToggle.addEventListener('click', function() {
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    passwordToggle.classList.remove('fa-eye-slash');
                    passwordToggle.classList.add('fa-eye');
                } else {
                    passwordInput.type = 'password';
                    passwordToggle.classList.remove('fa-eye');
                    passwordToggle.classList.add('fa-eye-slash');
                }
            });

            // Display any flash messages
            @if(session('error'))
                alert('{{ session('error') }}');
            @endif
        });
    </script>
</body>
</html>