<!DOCTYPE html>
<html lang="ar" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم | افرح معنا</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset("css/style.css") }}">
</head>
<body>
    <div class="admin-layout">
        <aside class="sidebar">
            <div class="header-brand">
                <i class="fas fa-star" style="color: var(--primary);"></i> افرح معنا
                <div style="font-size: 11px; font-weight: 400; opacity: 0.6; margin-top: 5px;">لوحة الإدارة العملاقة</div>
            </div>
            <ul class="sidebar-menu">
                <li><a href="{{ route("admin.dashboard") }}" class="{{ Route::is('admin.dashboard') ? 'active' : '' }}"><i class="fas fa-chart-pie"></i> الإحصائيات</a></li>
                <li><a href="{{ route("admin.wallets.index") }}" class="{{ Route::is('admin.wallets.*') ? 'active' : '' }}"><i class="fas fa-wallet"></i> المحافظ الإلكترونية</a></li>
                <li><a href="{{ route("admin.bookings.index") }}" class="{{ Route::is('admin.bookings.*') ? 'active' : '' }}"><i class="fas fa-calendar-check"></i> إدارة الحجوزات</a></li>
                
                <li style="padding: 20px 18px 10px; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; font-weight: 800; color: var(--primary);">إدارة الخدمات</li>
                
                <li><a href="{{ route("admin.halls.index") }}" class="{{ Route::is('admin.halls.*') ? 'active' : '' }}"><i class="fas fa-building"></i> صالات الأفراح</a></li>
                <li><a href="{{ route("admin.koshas.index") }}" class="{{ Route::is('admin.koshas.*') ? 'active' : '' }}"><i class="fas fa-wand-magic-sparkles"></i> الكوشة والإضاءة</a></li>
                <li><a href="{{ route("admin.artists.index") }}" class="{{ Route::is('admin.artists.*') ? 'active' : '' }}"><i class="fas fa-microphone"></i> الفنانون والفرق الموسيقية</a></li>
                <li><a href="{{ route("admin.securitys.index") }}" class="{{ Route::is('admin.securitys.*') ? 'active' : '' }}"><i class="fas fa-shield-halved"></i> الحراسة والأمن</a></li>
                <li><a href="{{ route("admin.meals.index") }}" class="{{ Route::is('admin.meals.*') ? 'active' : '' }}"><i class="fas fa-utensils"></i> الوجبات والمشروبات</a></li>
                <li><a href="{{ route("admin.photographys.index") }}" class="{{ Route::is('admin.photographys.*') ? 'active' : '' }}"><i class="fas fa-camera"></i> فريق التصوير</a></li>
                
                <li style="margin-top: auto; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 10px;">
                    <a href="#" onclick="toggleTheme()"><i class="fas fa-circle-half-stroke"></i> تغيير المظهر</a>
                    <a href="{{ route("home") }}" target="_blank"><i class="fas fa-external-link-alt"></i> زيارة الموقع</a>
                    <form action="{{ route("logout") }}" method="POST" id="admin-logout-form">
                        @csrf 
                        <a href="#" onclick="document.getElementById('admin-logout-form').submit()" style="color: var(--danger);"><i class="fas fa-power-off"></i> تسجيل الخروج</a>
                    </form>
                </li>
            </ul>
        </aside>

        <main class="main-content">
            <header class="content-header">
                <div>
                    <h2 style="margin:0;">@yield('page_title', 'لوحة التحكم')</h2>
                    <div class="desktop-only" style="font-size: 14px; opacity: 0.6; margin-top: 5px;">نظام إدارة منصة أفرح معنا</div>
                </div>
                <div class="user-profile" style="display: flex; align-items: center; gap: 15px; background: var(--surface-color); padding: 10px 20px; border-radius: 50px; border: 1px solid var(--border-color);">
                    <i class="fas fa-user-shield" style="color: var(--primary); font-size: 20px;"></i>
                    <span style="font-weight: bold;">مدير النظام</span>
                </div>
            </header>

            @if(session("success")) <div class="alert alert-success">{{ session("success") }}</div> @endif
            @if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
            
            @yield("content")
        </main>
    </div>
    <script src="{{ asset("js/app.js") }}"></script>
</body>
</html>