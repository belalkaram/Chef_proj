@extends('layouts.app')

@section('title', 'نشاطي - Chief Cook')

@section('content')
<div class="max-w-4xl mx-auto py-8">
    <!-- Header -->
    <div class="text-center mb-8">
        <div class="mx-auto h-16 w-16 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg mb-4">
            <i class="fas fa-chart-line text-white text-2xl"></i>
        </div>
        <h1 class="text-3xl font-bold text-gray-900">نشاطي</h1>
        <p class="text-gray-600 mt-2">تتبع نشاطك وتفاعلك مع التطبيق</p>
    </div>

    <!-- Back to Dashboard -->
    <div class="mb-6">
        <a href="{{ route('user.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-white/50 hover:bg-white/70 rounded-xl text-sm font-medium text-gray-700 transition-all duration-300">
            <i class="fas fa-arrow-right mr-2"></i>
            العودة للوحة التحكم
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Activity Timeline -->
        <div class="lg:col-span-2">
            <div class="glass backdrop-blur-md rounded-3xl p-6 shadow-2xl border border-white/20">
                <h2 class="text-xl font-bold text-gray-900 mb-6">
                    <i class="fas fa-history text-purple-600 mr-2"></i>
                    آخر الأنشطة
                </h2>

                <div class="space-y-4">
                    @foreach($activities as $activity)
                    <div class="flex items-start space-x-4 p-4 bg-white/50 rounded-xl hover:bg-white/70 transition-all duration-300">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0 {{ $activity['color'] === 'text-green-600' ? 'bg-green-100' : 'bg-blue-100' }}">
                            <i class="{{ $activity['icon'] }} {{ $activity['color'] }}"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900">{{ $activity['description'] }}</h3>
                            <p class="text-sm text-gray-600 mt-1">
                                <i class="fas fa-clock mr-1"></i>
                                {{ $activity['date']->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Load More Button -->
                <div class="text-center mt-6">
                    <button class="px-6 py-2 bg-purple-100 hover:bg-purple-200 text-purple-700 rounded-xl font-medium transition-all duration-300">
                        <i class="fas fa-plus mr-2"></i>
                        تحميل المزيد
                    </button>
                </div>
            </div>
        </div>

        <!-- Activity Stats -->
        <div class="lg:col-span-1">
            <!-- Quick Stats -->
            <div class="glass backdrop-blur-md rounded-2xl p-6 border border-white/20 mb-6">
                <h3 class="font-semibold text-gray-900 mb-4">
                    <i class="fas fa-chart-bar text-purple-600 mr-2"></i>
                    إحصائيات سريعة
                </h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-sign-in-alt text-green-600 text-sm"></i>
                            </div>
                            <span class="text-gray-700 text-sm">مرات تسجيل الدخول</span>
                        </div>
                        <span class="font-bold text-gray-900">15</span>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-heart text-red-600 text-sm"></i>
                            </div>
                            <span class="text-gray-700 text-sm">وصفات مفضلة</span>
                        </div>
                        <span class="font-bold text-gray-900">8</span>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-eye text-blue-600 text-sm"></i>
                            </div>
                            <span class="text-gray-700 text-sm">وصفات مشاهدة</span>
                        </div>
                        <span class="font-bold text-gray-900">42</span>
                    </div>
                </div>
            </div>

            <!-- Recent Favorites -->
            <div class="glass backdrop-blur-md rounded-2xl p-6 border border-white/20 mb-6">
                <h3 class="font-semibold text-gray-900 mb-4">
                    <i class="fas fa-heart text-red-600 mr-2"></i>
                    آخر المفضلة
                </h3>
                <div class="space-y-3">
                    <div class="flex items-center space-x-3 p-3 bg-white/50 rounded-lg">
                        <div class="w-10 h-10 bg-gradient-to-r from-amber-400 to-amber-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-utensils text-white text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-medium text-gray-900 text-sm">كباب الدجاج</h4>
                            <p class="text-xs text-gray-600">منذ يومين</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-3 p-3 bg-white/50 rounded-lg">
                        <div class="w-10 h-10 bg-gradient-to-r from-amber-400 to-amber-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-utensils text-white text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-medium text-gray-900 text-sm">سلطة الفواكه</h4>
                            <p class="text-xs text-gray-600">منذ 3 أيام</p>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <a href="{{ route('favorites.list') }}" class="block text-center py-2 px-4 bg-red-100 hover:bg-red-200 text-red-700 rounded-lg text-sm font-medium transition-all duration-300">
                        عرض جميع المفضلة
                    </a>
                </div>
            </div>

            <!-- Account Info -->
            <div class="glass backdrop-blur-md rounded-2xl p-6 border border-white/20">
                <h3 class="font-semibold text-gray-900 mb-4">
                    <i class="fas fa-user-circle text-blue-600 mr-2"></i>
                    معلومات الحساب
                </h3>
                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">تاريخ الانضمام:</span>
                        <span class="font-medium text-gray-900">{{ auth()->user()->created_at->format('Y/m/d') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">آخر تحديث:</span>
                        <span class="font-medium text-gray-900">{{ auth()->user()->updated_at->diffForHumans() }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">حالة الحساب:</span>
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <i class="fas fa-check-circle mr-1"></i>
                            نشط
                        </span>
                    </div>
                </div>
                
                <div class="mt-4">
                    <a href="{{ route('profile') }}" class="block text-center py-2 px-4 bg-blue-100 hover:bg-blue-200 text-blue-700 rounded-lg text-sm font-medium transition-all duration-300">
                        تحديث الملف الشخصي
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Activity Chart Placeholder -->
    <div class="mt-8 glass backdrop-blur-md rounded-2xl p-6 border border-white/20">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">
            <i class="fas fa-chart-area text-purple-600 mr-2"></i>
            نشاطك الشهري
        </h3>
        <div class="h-64 bg-gradient-to-r from-purple-50 to-indigo-50 rounded-xl flex items-center justify-center">
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-chart-line text-white text-2xl"></i>
                </div>
                <h4 class="font-semibold text-gray-900 mb-2">الرسم البياني قريباً</h4>
                <p class="text-sm text-gray-600">سيتم إضافة رسم بياني تفاعلي لتتبع نشاطك</p>
            </div>
        </div>
    </div>
</div>
@endsection
