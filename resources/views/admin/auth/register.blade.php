<!doctype html>
<html lang="en" class="h-full scroll-smooth">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Register - Chief Cook</title>
  <meta name="description" content="Create Chief Cook Admin Account">
  
  <!-- Favicon -->
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>⚙️</text></svg>">
  
  <!-- Fonts and Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-green-600 via-emerald-600 to-teal-700 flex items-center justify-center p-4">
  
  <!-- Animated background elements -->
  <div class="fixed inset-0 overflow-hidden pointer-events-none">
    <div class="absolute -top-40 -right-40 w-80 h-80 bg-white/10 rounded-full animate-float"></div>
    <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-white/10 rounded-full animate-float" style="animation-delay: 2s;"></div>
    <div class="absolute top-1/2 left-1/4 w-60 h-60 bg-white/5 rounded-full animate-float" style="animation-delay: 4s;"></div>
  </div>

  <!-- Register Card -->
  <div class="w-full max-w-2xl relative z-10">
    <div class="bg-white/95 backdrop-blur-md rounded-3xl shadow-3d p-8 border border-white/20">
      
      <!-- Header -->
      <div class="text-center mb-8">
        <div class="w-20 h-20 bg-gradient-to-r from-green-500 to-emerald-500 rounded-full flex items-center justify-center mx-auto mb-6 animate-bounce-gentle">
          <i class="fas fa-user-plus text-white text-2xl"></i>
        </div>
        <h1 class="text-3xl font-bold font-serif mb-2">
          <span class="gradient-text">Create Admin Account</span>
        </h1>
        <p class="text-gray-600">Set up your Chief Cook admin account</p>
      </div>

      <!-- Error Messages -->
      @if ($errors->any())
        <div class="mb-6 bg-gradient-to-r from-red-50 to-pink-50 border border-red-200 rounded-2xl p-4">
          <div class="flex items-center space-x-2 text-red-700">
            <i class="fas fa-exclamation-circle"></i>
            <span class="font-medium">Please fix the following errors:</span>
          </div>
          <ul class="mt-2 text-sm text-red-600 space-y-1">
            @foreach ($errors->all() as $error)
              <li>• {{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <!-- Register Form -->
      <form method="POST" action="{{ route('admin.register') }}" class="space-y-6">
        @csrf
        
        <!-- Personal Information -->
        <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-2xl p-6">
          <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center space-x-2">
            <i class="fas fa-user text-green-500"></i>
            <span>Personal Information</span>
          </h3>
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Name Field -->
            <div class="space-y-2">
              <label class="flex items-center space-x-2 text-sm font-semibold text-gray-700">
                <i class="fas fa-user text-green-500"></i>
                <span>Full Name</span>
              </label>
              <input type="text" 
                     name="name" 
                     value="{{ old('name') }}" 
                     class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-green-400 focus:ring-4 focus:ring-green-100 transition-all duration-300 bg-white shadow-sm @error('name') border-red-300 @enderror"
                     placeholder="John Doe"
                     required>
            </div>

            <!-- Phone Field -->
            <div class="space-y-2">
              <label class="flex items-center space-x-2 text-sm font-semibold text-gray-700">
                <i class="fas fa-phone text-green-500"></i>
                <span>Phone Number</span>
              </label>
              <input type="tel" 
                     name="phone" 
                     value="{{ old('phone') }}" 
                     class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-green-400 focus:ring-4 focus:ring-green-100 transition-all duration-300 bg-white shadow-sm"
                     placeholder="+201 012 3456 7890">
            </div>
          </div>

          <!-- Bio Field -->
          <div class="mt-6 space-y-2">
            <label class="flex items-center space-x-2 text-sm font-semibold text-gray-700">
              <i class="fas fa-info-circle text-green-500"></i>
              <span>Bio (Optional)</span>
            </label>
            <textarea name="bio" 
                      rows="3"
                      class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-green-400 focus:ring-4 focus:ring-green-100 transition-all duration-300 bg-white shadow-sm resize-none"
                      placeholder="Tell us about yourself...">{{ old('bio') }}</textarea>
          </div>
        </div>

        <!-- Account Information -->
        <div class="bg-gradient-to-r from-amber-50 to-amber-100 rounded-2xl p-6">
          <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center space-x-2">
            <i class="fas fa-key text-amber-600"></i>
            <span>Account Information</span>
          </h3>
          
          <!-- Email Field -->
          <div class="mb-6 space-y-2">
            <label class="flex items-center space-x-2 text-sm font-semibold text-gray-700">
              <i class="fas fa-envelope text-amber-600"></i>
              <span>Email Address</span>
            </label>
            <input type="email" 
                   name="email" 
                   value="{{ old('email') }}" 
                   class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-amber-600 focus:ring-4 focus:ring-amber-100 transition-all duration-300 bg-white shadow-sm @error('email') border-red-300 @enderror"
                   placeholder="admin@chiefcook.com"
                   required>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Password Field -->
            <div class="space-y-2">
              <label class="flex items-center space-x-2 text-sm font-semibold text-gray-700">
                <i class="fas fa-lock text-amber-600"></i>
                <span>Password</span>
              </label>
              <div class="relative">
                <input type="password" 
                       name="password" 
                       id="password"
                       class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-amber-600 focus:ring-4 focus:ring-amber-100 transition-all duration-300 bg-white shadow-sm @error('password') border-red-300 @enderror"
                       placeholder="Enter password"
                       required>
                <button type="button" 
                        onclick="togglePassword('password')"
                        class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-amber-600 transition-colors duration-300">
                  <i class="fas fa-eye" id="password-toggle"></i>
                </button>
              </div>
            </div>

            <!-- Confirm Password Field -->
            <div class="space-y-2">
              <label class="flex items-center space-x-2 text-sm font-semibold text-gray-700">
                <i class="fas fa-lock text-amber-600"></i>
                <span>Confirm Password</span>
              </label>
              <div class="relative">
                <input type="password" 
                       name="password_confirmation" 
                       id="password_confirmation"
                       class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-amber-600 focus:ring-4 focus:ring-amber-100 transition-all duration-300 bg-white shadow-sm"
                       placeholder="Confirm password"
                       required>
                <button type="button" 
                        onclick="togglePassword('password_confirmation')"
                        class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-amber-600 transition-colors duration-300">
                  <i class="fas fa-eye" id="password_confirmation-toggle"></i>
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Register Button -->
        <button type="submit" 
                class="w-full btn-gradient px-6 py-4 rounded-2xl font-semibold text-white shadow-lg hover:shadow-xl transition-all duration-300 flex items-center justify-center space-x-2 hover:scale-105"
                style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
          <i class="fas fa-user-plus"></i>
          <span>Create Admin Account</span>
        </button>
      </form>

      <!-- Login Link -->
      <div class="mt-8 pt-6 border-t border-gray-200 text-center">
        <p class="text-gray-600 text-sm">
          Already have an admin account? 
          <a href="{{ route('admin.login') }}" class="text-green-600 hover:text-green-700 font-medium transition-colors duration-300">
            Login here
          </a>
        </p>
      </div>

      <!-- Back to Site -->
      <div class="mt-4 text-center">
        <a href="{{ route('recipes.index') }}" 
           class="inline-flex items-center space-x-2 text-gray-500 hover:text-green-600 transition-colors duration-300 text-sm">
          <i class="fas fa-arrow-left"></i>
          <span>Back to Chief Cook</span>
        </a>
      </div>
    </div>
  </div>

  <script>
    function togglePassword(fieldId) {
      const passwordField = document.getElementById(fieldId);
      const toggleIcon = document.getElementById(fieldId + '-toggle');
      
      if (passwordField.type === 'password') {
        passwordField.type = 'text';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
      } else {
        passwordField.type = 'password';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
      }
    }
  </script>
</body>
</html>
