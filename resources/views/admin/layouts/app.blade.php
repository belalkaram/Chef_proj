<!doctype html>
<html lang="en" class="h-full scroll-smooth">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Admin Panel - Chief Cook')</title>
  <meta name="description" content="Chief Cook Admin Panel - Manage users, recipes, and system settings.">
  
  <!-- Favicon -->
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>⚙️</text></svg>">
  
  <!-- Fonts and Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  @vite(['resources/css/app.css','resources/js/app.js'])
  
  <!-- CSRF Token -->
  <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="min-h-screen bg-gradient-to-br from-amber-50 via-amber-100 to-amber-200 text-gray-900 font-sans">
  
  <!-- Animated background elements -->
  <div class="fixed inset-0 overflow-hidden pointer-events-none">
    <div class="absolute -top-40 -right-40 w-80 h-80 bg-gradient-to-r from-amber-400 to-amber-600 rounded-full mix-blend-multiply filter blur-xl opacity-10 animate-float"></div>
    <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-gradient-to-r from-amber-600 to-amber-800 rounded-full mix-blend-multiply filter blur-xl opacity-10 animate-float" style="animation-delay: 2s;"></div>
    <div class="absolute top-40 left-40 w-80 h-80 bg-gradient-to-r from-amber-500 to-amber-700 rounded-full mix-blend-multiply filter blur-xl opacity-10 animate-float" style="animation-delay: 4s;"></div>
  </div>

  <div class="flex h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-white/90 backdrop-blur-md shadow-3d border-r border-gray-200/50 relative z-10">
      <div class="flex flex-col h-full">
        
        <!-- Logo -->
        <div class="p-6 border-b border-gray-200/50">
          <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-gradient-to-r from-amber-700 to-amber-900 rounded-xl flex items-center justify-center">
              <i class="fas fa-cogs text-white"></i>
            </div>
            <div>
              <h1 class="text-xl font-bold gradient-text font-serif">Admin Panel</h1>
              <p class="text-xs text-gray-500">Chief Cook</p>
            </div>
          </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 p-4 space-y-2">
          <a href="{{ route('admin.dashboard') }}" 
             class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-300 {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-amber-100 to-amber-200 text-amber-800 shadow-lg' : 'text-gray-700 hover:bg-amber-50' }}">
            <i class="fas fa-chart-pie {{ request()->routeIs('admin.dashboard') ? 'text-amber-700' : 'text-amber-600' }}"></i>
            <span>Dashboard</span>
          </a>

          <a href="{{ route('admin.users.index') }}" 
             class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-300 {{ request()->routeIs('admin.users.*') ? 'bg-gradient-to-r from-amber-100 to-amber-200 text-amber-800 shadow-lg' : 'text-gray-700 hover:bg-amber-50' }}">
            <i class="fas fa-user-shield {{ request()->routeIs('admin.users.*') ? 'text-amber-700' : 'text-amber-600' }}"></i>
            <span>Admins</span>
          </a>

          <a href="{{ route('admin.recipes.index') }}" 
             class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-300 {{ request()->routeIs('admin.recipes.*') ? 'bg-gradient-to-r from-amber-100 to-amber-200 text-amber-800 shadow-lg' : 'text-gray-700 hover:bg-amber-50' }}">
            <i class="fas fa-utensils {{ request()->routeIs('admin.recipes.*') ? 'text-amber-700' : 'text-amber-600' }}"></i>
            <span>Recipes</span>
          </a>

          <div class="pt-4 border-t border-gray-200/50 mt-4">
            <a href="{{ route('recipes.index') }}" 
               class="flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-medium text-gray-700 hover:bg-amber-50 transition-all duration-300">
              <i class="fas fa-external-link-alt text-amber-600"></i>
              <span>View Site</span>
            </a>
          </div>
        </nav>

        <!-- User Menu -->
        <div class="p-4 border-t border-gray-200/50">
          <div class="flex items-center space-x-3 mb-4">
            <img src="{{ auth()->user()->avatar_url }}" 
                 alt="{{ auth()->user()->name }}" 
                 class="w-10 h-10 rounded-full">
            <div class="flex-1 min-w-0">
              <p class="text-sm font-medium text-gray-900 truncate">{{ auth()->user()->name }}</p>
              <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
            </div>
          </div>
          
          <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" 
                    class="w-full flex items-center space-x-3 px-4 py-3 rounded-xl text-sm font-medium text-red-600 hover:bg-red-50 transition-all duration-300">
              <i class="fas fa-sign-out-alt"></i>
              <span>Logout</span>
            </button>
          </form>
        </div>
      </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 overflow-auto">
      <!-- Header -->
      <header class="bg-white/90 backdrop-blur-md shadow-sm border-b border-gray-200/50 sticky top-0 z-40">
        <div class="px-6 py-4">
          <div class="flex items-center justify-between">
            <div>
              <h2 class="text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h2>
              <p class="text-gray-600">@yield('page-description', 'Welcome to the admin panel')</p>
            </div>
            
            <div class="flex items-center space-x-4">
              <!-- Notifications -->
              <div class="relative">
                <button id="notifications-btn" class="relative p-2 text-gray-600 hover:text-amber-600 transition-colors duration-300">
                  <i class="fas fa-bell text-lg"></i>
                  <span id="notification-count" class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center hidden">0</span>
                </button>
                
                <!-- Notifications Dropdown -->
                <div id="notifications-dropdown" class="absolute right-0 top-full mt-2 w-80 bg-white rounded-2xl shadow-3d border border-gray-200/50 z-50 hidden">
                  <div class="p-4 border-b border-gray-200/50">
                    <div class="flex items-center justify-between">
                      <h3 class="font-semibold text-gray-800">Notifications</h3>
                      <button id="mark-all-read" class="text-xs text-amber-600 hover:text-amber-700">Mark all as read</button>
                    </div>
                  </div>
                  <div id="notifications-list" class="max-h-96 overflow-y-auto">
                    <div class="p-4 text-center text-gray-500">
                      <i class="fas fa-bell-slash text-2xl mb-2"></i>
                      <p>No notifications</p>
                    </div>
                  </div>
                </div>
              </div>
              
            </div>
          </div>
        </div>
      </header>

      <!-- Content -->
      <div class="p-6">
        <!-- Success/Error Messages -->
        @if(session('success'))
          <div class="mb-6 animate-fade-in-up">
            <div class="bg-gradient-to-r from-green-400 to-emerald-500 text-white p-4 rounded-2xl shadow-lg flex items-center space-x-3">
              <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                <i class="fas fa-check text-sm"></i>
              </div>
              <span class="font-medium">{{ session('success') }}</span>
            </div>
          </div>
        @endif

        @if(session('error'))
          <div class="mb-6 animate-fade-in-up">
            <div class="bg-gradient-to-r from-red-400 to-red-500 text-white p-4 rounded-2xl shadow-lg flex items-center space-x-3">
              <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                <i class="fas fa-exclamation-triangle text-sm"></i>
              </div>
              <span class="font-medium">{{ session('error') }}</span>
            </div>
          </div>
        @endif

        <!-- Page Content -->
        <div class="animate-fade-in-up">
          @yield('content')
        </div>
      </div>
    </main>
  </div>

  <!-- Scripts -->
  <script>
    // Auto-hide alerts after 5 seconds
    setTimeout(() => {
      const alerts = document.querySelectorAll('.animate-fade-in-up > div[class*="bg-gradient-to-r"]');
      alerts.forEach(alert => {
        alert.style.transition = 'all 0.5s ease';
        alert.style.opacity = '0';
        alert.style.transform = 'translateY(-20px)';
        setTimeout(() => alert.remove(), 500);
      });
    }, 5000);

    // Notifications functionality
    const notificationsBtn = document.getElementById('notifications-btn');
    const notificationsDropdown = document.getElementById('notifications-dropdown');
    const notificationsList = document.getElementById('notifications-list');
    const notificationCount = document.getElementById('notification-count');
    const markAllReadBtn = document.getElementById('mark-all-read');

    // Toggle notifications dropdown
    notificationsBtn.addEventListener('click', function(e) {
      e.stopPropagation();
      notificationsDropdown.classList.toggle('hidden');
      if (!notificationsDropdown.classList.contains('hidden')) {
        loadNotifications();
      }
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function() {
      notificationsDropdown.classList.add('hidden');
    });

    // Prevent dropdown from closing when clicking inside
    notificationsDropdown.addEventListener('click', function(e) {
      e.stopPropagation();
    });

    // Load notifications
    async function loadNotifications() {
      try {
        const response = await fetch('/admin/notifications');
        const data = await response.json();
        
        if (data.success) {
          displayNotifications(data.notifications);
          updateNotificationCount(data.unread_count);
        }
      } catch (error) {
        console.error('Error loading notifications:', error);
      }
    }

    // Display notifications
    function displayNotifications(notifications) {
      if (notifications.length === 0) {
        notificationsList.innerHTML = `
          <div class="p-4 text-center text-gray-500">
            <i class="fas fa-bell-slash text-2xl mb-2"></i>
            <p>No notifications</p>
          </div>
        `;
        return;
      }

      notificationsList.innerHTML = notifications.map(notification => `
        <div class="p-4 border-b border-gray-100 hover:bg-gray-50 transition-colors duration-200 ${notification.is_read ? 'opacity-60' : ''}">
          <div class="flex items-start space-x-3">
            <div class="flex-shrink-0">
              <i class="${notification.icon} ${notification.color}"></i>
            </div>
            <div class="flex-1 min-w-0">
              <p class="text-sm font-medium text-gray-900">${notification.title}</p>
              <p class="text-sm text-gray-600">${notification.message}</p>
              <p class="text-xs text-gray-500 mt-1">${formatDate(notification.created_at)}</p>
            </div>
            ${!notification.is_read ? '<div class="w-2 h-2 bg-amber-600 rounded-full flex-shrink-0"></div>' : ''}
          </div>
        </div>
      `).join('');
    }

    // Update notification count
    function updateNotificationCount(count) {
      if (count > 0) {
        notificationCount.textContent = count;
        notificationCount.classList.remove('hidden');
      } else {
        notificationCount.classList.add('hidden');
      }
    }

    // Mark all as read
    markAllReadBtn.addEventListener('click', async function() {
      try {
        const response = await fetch('/admin/notifications/mark-all-read', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          }
        });

        const data = await response.json();
        if (data.success) {
          loadNotifications();
        }
      } catch (error) {
        console.error('Error marking notifications as read:', error);
      }
    });

    // Format date
    function formatDate(dateString) {
      const date = new Date(dateString);
      const now = new Date();
      const diff = now - date;
      const minutes = Math.floor(diff / 60000);
      const hours = Math.floor(diff / 3600000);
      const days = Math.floor(diff / 86400000);

      if (minutes < 1) return 'Just now';
      if (minutes < 60) return `${minutes}m ago`;
      if (hours < 24) return `${hours}h ago`;
      if (days < 7) return `${days}d ago`;
      return date.toLocaleDateString();
    }

    // Load notifications on page load
    loadNotifications();
    
    // Auto-refresh notifications every 2 minutes (120 seconds)
    setInterval(loadNotifications, 120000);
  </script>
</body>
</html>
