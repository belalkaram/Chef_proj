<!doctype html>
<html lang="en" class="h-full scroll-smooth">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Chief Cook - Culinary Excellence')</title>
  <meta name="description" content="Chief Cook">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  
  <!-- Favicon -->
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>👨‍🍳</text></svg>">
  
  <!-- Fonts and Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  @vite(['resources/css/app.css','resources/js/app.js'])
  
  <!-- Additional meta tags for better SEO -->
  <meta property="og:title" content="Chief Cook - Culinary Excellence">
  <meta property="og:description" content="Discover, create, and share amazing recipes">
  <meta property="og:type" content="website">
</head>
<body class="min-h-screen bg-gradient-to-br from-amber-50 via-amber-100 to-amber-200 text-gray-900 font-sans">
  
  <!-- Animated background elements -->
  <div class="fixed inset-0 overflow-hidden pointer-events-none">
    <div class="absolute -top-40 -right-40 w-80 h-80 bg-gradient-to-r from-amber-400 to-amber-600 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-float"></div>
    <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-gradient-to-r from-amber-600 to-amber-800 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-float" style="animation-delay: 2s;"></div>
    <div class="absolute top-40 left-40 w-80 h-80 bg-gradient-to-r from-amber-500 to-amber-700 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-float" style="animation-delay: 4s;"></div>
  </div>

  <!-- Header with glass morphism -->
  <header class="relative z-50 glass backdrop-blur-md border-b border-white/20 sticky top-0">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16">
        
        <!-- Logo -->
        <a href="{{ route('recipes.index') }}" class="flex items-center space-x-3 group">
          <div class="w-10 h-10 bg-gradient-to-r from-amber-600 to-amber-800 rounded-xl flex items-center justify-center transform group-hover:scale-110 transition-all duration-300 shadow-lg">
            <i class="fas fa-utensils text-white text-lg"></i>
          </div>
          <div>
            <h1 class="text-2xl font-bold gradient-text font-serif">Chief Cook</h1>
            <p class="text-xs text-gray-500 -mt-1">Culinary Excellence</p>
          </div>
        </a>

        <!-- Navigation -->
        <nav class="hidden md:flex items-center space-x-1">
          <a href="{{ route('recipes.index') }}" class="flex items-center space-x-2 px-4 py-2 rounded-xl text-sm font-medium text-gray-700 hover:bg-white/50 hover:text-amber-700 transition-all duration-300 group">
            <i class="fas fa-home group-hover:scale-110 transition-transform duration-300 text-amber-600"></i>
            <span>Recipes</span>
          </a>
          <a href="{{ route('favorites.list') }}" class="flex items-center space-x-2 px-4 py-2 rounded-xl text-sm font-medium text-gray-700 hover:bg-white/50 hover:text-amber-700 transition-all duration-300 group">
            <i class="fas fa-heart group-hover:scale-110 transition-transform duration-300 text-amber-600"></i>
            <span>Favorites</span>
          </a>
          
          @auth
            <!-- User Menu -->
            <div class="relative group">
              <button class="flex items-center space-x-2 px-4 py-2 rounded-xl text-sm font-medium text-gray-700 hover:bg-white/50 hover:text-amber-700 transition-all duration-300">
                @if(auth()->user()->isAdmin())
                  <i class="fas fa-crown group-hover:scale-110 transition-transform duration-300 text-yellow-600"></i>
                @else
                  <i class="fas fa-user group-hover:scale-110 transition-transform duration-300 text-blue-600"></i>
                @endif
                <span>{{ auth()->user()->name }}</span>
                @if(auth()->user()->isAdmin())
                  <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full">Admin</span>
                @else
                  <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">User</span>
                @endif
                <i class="fas fa-chevron-down text-xs"></i>
              </button>
              
              <!-- Dropdown Menu -->
              <div class="absolute left-0 mt-2 w-56 bg-white/90 backdrop-blur-md rounded-xl shadow-lg border border-white/20 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                <div class="py-2">
                  @if(auth()->user()->isAdmin())
                    <!-- Admin Menu -->
                    <div class="px-4 py-2 border-b border-gray-200">
                      <p class="text-xs text-yellow-600 font-semibold flex items-center">
                        <i class="fas fa-crown mr-2"></i>
                        Admin Panel
                      </p>
                    </div>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-yellow-50 hover:text-yellow-700 transition-colors duration-300">
                      <i class="fas fa-tachometer-alt text-yellow-600 mr-3"></i>
                      Dashboard
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-yellow-50 hover:text-yellow-700 transition-colors duration-300">
                      <i class="fas fa-users text-yellow-600 mr-3"></i>
                      Manage Users
                    </a>
                    <a href="{{ route('admin.recipes.index') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-yellow-50 hover:text-yellow-700 transition-colors duration-300">
                      <i class="fas fa-utensils text-yellow-600 mr-3"></i>
                      Manage Recipes
                    </a>
                  @else
                    <!-- Regular User Menu -->
                    <div class="px-4 py-2 border-b border-gray-200">
                      <p class="text-xs text-blue-600 font-semibold flex items-center">
                        <i class="fas fa-user mr-2"></i>
                        My Account
                      </p>
                    </div>
                    <a href="{{ route('user.dashboard') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors duration-300">
                      <i class="fas fa-tachometer-alt text-blue-600 mr-3"></i>
                      Dashboard
                    </a>
                    <a href="{{ route('profile') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-colors duration-300">
                      <i class="fas fa-user-circle text-blue-600 mr-3"></i>
                      Profile
                    </a>
                  @endif
                  <hr class="my-2 border-gray-200">
                  <form action="{{ route('logout') }}" method="POST" class="block">
                    @csrf
                    <button type="submit" class="w-full flex items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors duration-300">
                      <i class="fas fa-sign-out-alt mr-3"></i>
                      Logout
                    </button>
                  </form>
                </div>
              </div>
            </div>
          @else
            <!-- Guest Menu -->
            <a href="{{ route('login') }}" class="flex items-center space-x-2 px-4 py-2 rounded-xl text-sm font-medium text-gray-700 hover:bg-white/50 hover:text-amber-700 transition-all duration-300 group">
              <i class="fas fa-sign-in-alt group-hover:scale-110 transition-transform duration-300 text-amber-600"></i>
              <span>Login</span>
            </a>
            <a href="{{ route('register') }}" class="flex items-center space-x-2 px-3 py-2 rounded-xl text-sm font-medium text-white bg-gradient-to-r from-amber-600 to-amber-800 hover:from-amber-700 hover:to-amber-900 transition-all duration-300 transform hover:scale-105 shadow-lg">
              <i class="fas fa-user-plus"></i>
              <span>Register</span>
            </a>
          @endauth
        </nav>

        <!-- Mobile menu button -->
        <button class="md:hidden p-2 rounded-lg hover:bg-white/50 transition-colors duration-300" onclick="toggleMobileMenu()">
          <i class="fas fa-bars text-gray-700"></i>
        </button>
      </div>

      <!-- Mobile Navigation -->
      <div id="mobile-menu" class="md:hidden hidden pb-4">
        <div class="flex flex-col space-y-2">
          <a href="{{ route('recipes.index') }}" class="flex items-center space-x-2 px-4 py-3 rounded-xl text-sm font-medium text-gray-700 hover:bg-white/50 transition-all duration-300">
            <i class="fas fa-home text-amber-600"></i>
            <span>Recipes</span>
          </a>
          <a href="{{ route('favorites.list') }}" class="flex items-center space-x-2 px-4 py-3 rounded-xl text-sm font-medium text-gray-700 hover:bg-white/50 transition-all duration-300">
            <i class="fas fa-heart text-amber-600"></i>
            <span>Favorites</span>
          </a>
          
          @auth
            @if(auth()->user()->isAdmin())
              <!-- Admin Mobile Menu -->
              <div class="border-t border-gray-200 pt-2 mt-2">
                <p class="px-4 py-2 text-xs text-yellow-600 font-semibold flex items-center">
                  <i class="fas fa-crown mr-2"></i>
                  {{ auth()->user()->name }} - Admin
                </p>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2 px-4 py-3 rounded-xl text-sm font-medium text-gray-700 hover:bg-yellow-50 transition-all duration-300">
                  <i class="fas fa-tachometer-alt text-yellow-600"></i>
                  <span>Admin Dashboard</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="flex items-center space-x-2 px-4 py-3 rounded-xl text-sm font-medium text-gray-700 hover:bg-yellow-50 transition-all duration-300">
                  <i class="fas fa-users text-yellow-600"></i>
                  <span>Manage Users</span>
                </a>
              </div>
            @else
              <!-- Regular User Mobile Menu -->
              <div class="border-t border-gray-200 pt-2 mt-2">
                <p class="px-4 py-2 text-xs text-blue-600 font-semibold flex items-center">
                  <i class="fas fa-user mr-2"></i>
                  {{ auth()->user()->name }} - User
                </p>
                <a href="{{ route('user.dashboard') }}" class="flex items-center space-x-2 px-4 py-3 rounded-xl text-sm font-medium text-gray-700 hover:bg-blue-50 transition-all duration-300">
                  <i class="fas fa-tachometer-alt text-blue-600"></i>
                  <span>Dashboard</span>
                </a>
                <a href="{{ route('profile') }}" class="flex items-center space-x-2 px-4 py-3 rounded-xl text-sm font-medium text-gray-700 hover:bg-blue-50 transition-all duration-300">
                  <i class="fas fa-user-circle text-blue-600"></i>
                  <span>Profile</span>
                </a>
              </div>
            @endif
            <form action="{{ route('logout') }}" method="POST" class="block mt-2">
              @csrf
              <button type="submit" class="w-full flex items-center space-x-2 px-4 py-3 rounded-xl text-sm font-medium text-red-600 hover:bg-red-50 transition-all duration-300">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
              </button>
            </form>
          @else
            <a href="{{ route('login') }}" class="flex items-center space-x-2 px-4 py-3 rounded-xl text-sm font-medium text-gray-700 hover:bg-white/50 transition-all duration-300">
              <i class="fas fa-sign-in-alt text-amber-600"></i>
              <span>Login</span>
            </a>
            <a href="{{ route('register') }}" class="flex items-center space-x-2 px-4 py-3 rounded-xl text-sm font-medium text-white bg-gradient-to-r from-amber-600 to-amber-800 hover:from-amber-700 hover:to-amber-900 transition-all duration-300">
              <i class="fas fa-user-plus"></i>
              <span>Register</span>
            </a>
          @endauth
        </div>
      </div>
    </div>
  </header>

  <!-- Main Content -->
  <main class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <!-- Success Message with enhanced styling -->
    @if(session('success'))
      <div class="mb-8 animate-fade-in-up" id="success-message">
        <div class="bg-gradient-to-r from-green-400 to-emerald-500 text-white p-4 rounded-2xl shadow-lg flex items-center justify-between">
          <div class="flex items-center space-x-3">
            <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
              <i class="fas fa-check text-sm"></i>
            </div>
            <span class="font-medium">{{ session('success') }}</span>
          </div>
          <button onclick="closeSuccessMessage()" class="text-white hover:text-gray-200 transition-colors duration-200">
            <i class="fas fa-times"></i>
          </button>
        </div>
      </div>
    @endif

    <!-- Page Content -->
    <div class="animate-fade-in-up">
      @yield('content')
    </div>
  </main>

  <!-- Enhanced Footer -->
  <footer class="relative z-10 mt-20 bg-gradient-to-r from-gray-900 to-gray-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        
        <!-- Brand -->
        <div class="col-span-1 md:col-span-2">
          <div class="flex items-center space-x-3 mb-4">
            <div class="w-10 h-10 bg-gradient-to-r from-amber-600 to-amber-800 rounded-xl flex items-center justify-center">
              <i class="fas fa-utensils text-white"></i>
            </div>
            <div>
              <h3 class="text-xl font-bold font-serif">Chief Cook</h3>
              <p class="text-gray-400 text-sm">Culinary Excellence</p>
            </div>
          </div>
          <p class="text-gray-300 mb-4 max-w-md">
            Discover, create, and share amazing recipes with our premium culinary platform. 
            Your journey to culinary excellence starts here.
          </p>
          <div class="flex space-x-4">
            <a href="#" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-white/20 transition-colors duration-300">
              <i class="fab fa-facebook-f"></i>
            </a>
            <a href="#" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-white/20 transition-colors duration-300">
              <i class="fab fa-twitter"></i>
            </a>
            <a href="#" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-white/20 transition-colors duration-300">
              <i class="fab fa-instagram"></i>
            </a>
          </div>
        </div>

        <!-- Quick Links -->
        <div>
          <h4 class="font-semibold mb-4">Quick Links</h4>
          <ul class="space-y-2 text-gray-300">
            <li><a href="{{ route('recipes.index') }}" class="hover:text-white transition-colors duration-300">All Recipes</a></li>
            <li><a href="{{ route('favorites.list') }}" class="hover:text-white transition-colors duration-300">My Favorites</a></li>
          </ul>
        </div>

        <!-- Contact -->
        <div>
          <h4 class="font-semibold mb-4">Contact</h4>
          <ul class="space-y-2 text-gray-300">
            <li class="flex items-center space-x-2">
              <i class="fas fa-envelope text-sm text-amber-600"></i>
              <span>hello@chiefcook.com</span>
            </li>
            <li class="flex items-center space-x-2">
              <i class="fas fa-phone text-sm text-amber-600"></i>
              <span>+201 012 3456 7890</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- Bottom Bar -->
      <div class="border-t border-gray-700 mt-8 pt-8 flex flex-col md:flex-row justify-between items-center">
        <p class="text-gray-400 text-sm">© 2025 Chief Cook. All rights reserved.</p>
        <p class="text-gray-400 text-sm mt-2 md:mt-0">Designed by Eng/Belal Karam</p>
      </div>
    </div>
  </footer>

  <!-- JavaScript for mobile menu -->
  <script>
    function toggleMobileMenu() {
      const menu = document.getElementById('mobile-menu');
      menu.classList.toggle('hidden');
    }

    // Add scroll effect to header
    window.addEventListener('scroll', function() {
      const header = document.querySelector('header');
      if (window.scrollY > 10) {
        header.classList.add('shadow-lg');
      } else {
        header.classList.remove('shadow-lg');
      }
    });

    // Add loading animation
    document.addEventListener('DOMContentLoaded', function() {
      document.body.classList.add('animate-fade-in-up');
    });

    // Function to close success message
    function closeSuccessMessage() {
      const message = document.getElementById('success-message');
      if (message) {
        message.style.transition = 'all 0.3s ease';
        message.style.opacity = '0';
        message.style.transform = 'translateY(-10px)';
        setTimeout(() => message.remove(), 300);
      }
    }
  </script>
</body>
</html>
