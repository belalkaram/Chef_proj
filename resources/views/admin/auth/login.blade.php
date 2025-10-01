<!doctype html>
<html lang="en" class="h-full scroll-smooth">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login - Chief Cook</title>
  <meta name="description" content="Login to Chief Cook Admin Panel">
  
  <!-- Favicon -->
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>⚙️</text></svg>">
  
  <!-- Fonts and Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-amber-800 via-amber-700 to-amber-900 flex items-center justify-center p-4">
  
  <!-- Animated background elements -->
  <div class="fixed inset-0 overflow-hidden pointer-events-none">
    <div class="absolute -top-40 -right-40 w-80 h-80 bg-white/10 rounded-full animate-float"></div>
    <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-white/10 rounded-full animate-float" style="animation-delay: 2s;"></div>
    <div class="absolute top-1/2 left-1/4 w-60 h-60 bg-white/5 rounded-full animate-float" style="animation-delay: 4s;"></div>
  </div>

  <!-- Login Card -->
  <div class="w-full max-w-md relative z-10">
    <div class="bg-white/95 backdrop-blur-md rounded-3xl shadow-3d p-8 border border-white/20">
      
      <!-- Header -->
      <div class="text-center mb-8">
        <div class="w-20 h-20 bg-gradient-to-r from-amber-600 to-amber-800 rounded-full flex items-center justify-center mx-auto mb-6 animate-bounce-gentle">
          <i class="fas fa-cogs text-white text-2xl"></i>
        </div>
        <h1 class="text-3xl font-bold font-serif mb-2">
          <span class="gradient-text">Admin Login</span>
        </h1>
        <p class="text-gray-600">Access the Chief Cook admin panel</p>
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

      <!-- Success Message -->
      @if(session('success'))
        <div class="mb-6 bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-2xl p-4">
          <div class="flex items-center space-x-2 text-green-700">
            <i class="fas fa-check-circle"></i>
            <span class="font-medium">{{ session('success') }}</span>
          </div>
        </div>
      @endif

      <!-- Login Form -->
      <form method="POST" action="{{ route('admin.login') }}" class="space-y-6">
        @csrf
        
        <!-- Email Field -->
        <div class="space-y-2">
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
                   placeholder="Enter your password"
                   required>
            <button type="button" 
                    onclick="togglePassword()"
                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-amber-600 transition-colors duration-300">
              <i class="fas fa-eye" id="password-toggle"></i>
            </button>
          </div>
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">
          <label class="flex items-center space-x-2 cursor-pointer">
            <input type="checkbox" 
                   name="remember" 
                   class="w-4 h-4 text-amber-600 rounded focus:ring-amber-500 border-gray-300">
            <span class="text-sm text-gray-600">Remember me</span>
          </label>
          
          
        </div>

        <!-- Login Button -->
        <button type="submit" 
                class="w-full btn-gradient px-6 py-4 rounded-2xl font-semibold text-white shadow-lg hover:shadow-xl transition-all duration-300 flex items-center justify-center space-x-2 hover:scale-105">
          <i class="fas fa-sign-in-alt"></i>
          <span>Login to Admin Panel</span>
        </button>
      </form>


      <!-- Back to Site -->
      <div class="mt-4 text-center">
        <a href="{{ route('recipes.index') }}" 
           class="inline-flex items-center space-x-2 text-gray-500 hover:text-amber-600 transition-colors duration-300 text-sm">
          <i class="fas fa-arrow-left"></i>
          <span>Back to Chief Cook</span>
        </a>
      </div>
    </div>
  </div>

  <script>
    function togglePassword() {
      const passwordField = document.getElementById('password');
      const toggleIcon = document.getElementById('password-toggle');
      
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
