<!DOCTYPE html>
<html lang="ar" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة المزود | افرح معنا</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset("css/style.css") }}">
</head>
<body>
    <div class="provider-layout">
        <aside class="sidebar">
            <div class="header-brand">
                <i class="fas fa-gem" style="color: var(--primary);"></i> افرح معنا
                <div style="font-size: 11px; font-weight: 400; opacity: 0.6; margin-top: 5px;">لوحة شركاء النجاح</div>
            </div>
            <ul class="sidebar-menu">
                <li><a href="{{ route("provider.dashboard") }}" class="{{ Route::is('provider.dashboard') ? 'active' : '' }}"><i class="fas fa-house-chimney"></i> الملخص العام</a></li>
                <li><a href="{{ route("provider.bookings.index") }}" class="{{ Route::is('provider.bookings.*') ? 'active' : '' }}"><i class="fas fa-calendar-check"></i> طلبات الحجز</a></li>
                <li><a href="{{ route("provider.services.index") }}" class="{{ Route::is('provider.services.*') ? 'active' : '' }}"><i class="fas fa-layer-group"></i> خدماتي المنشورة</a></li>
                <li><a href="{{ route("provider.wallets.index") }}" class="{{ Route::is('provider.wallets.*') ? 'active' : '' }}"><i class="fas fa-wallet"></i> محافظي الإلكترونية</a></li>
                
                <li style="margin-top: auto; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 10px;">
                    <a href="#" onclick="toggleTheme()"><i class="fas fa-circle-half-stroke"></i> تغيير المظهر</a>
                    <a href="{{ route("home") }}" target="_blank"><i class="fas fa-external-link-alt"></i> زيارة الموقع</a>
                    <form action="{{ route("logout") }}" method="POST" id="provider-logout-form">
                        @csrf 
                        <a href="#" onclick="document.getElementById('provider-logout-form').submit()" style="color: var(--danger);"><i class="fas fa-power-off"></i> تسجيل الخروج</a>
                    </form>
                </li>
            </ul>
        </aside>

        <main class="main-content">
            <header class="content-header">
                <div>
                    <h2 style="margin:0;">@yield('page_title', 'لوحة التحكم')</h2>
                    <div class="desktop-only" style="font-size: 14px; opacity: 0.6; margin-top: 5px;">مرحباً بك مجدداً في مساحة عملك</div>
                </div>
                <div class="user-profile" style="display: flex; align-items: center; gap: 15px; background: var(--surface-color); padding: 10px 20px; border-radius: 50px; border: 1px solid var(--border-color);">
                    <div style="width: 35px; height: 35px; background: var(--primary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800;">
                        {{ mb_substr(Auth::user()->business_name ?? Auth::user()->name, 0, 1) }}
                    </div>
                    <span style="font-weight: bold;">{{ Auth::user()->business_name ?? Auth::user()->name }}</span>
                </div>
            </header>

            @if(session("success")) <div class="alert alert-success">{{ session("success") }}</div> @endif
            @if(session("error")) <div class="alert alert-danger">{{ session("error") }}</div> @endif
            @if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
            
            @yield("content")
        </main>
    </div>
    <script src="{{ asset("js/app.js") }}"></script>
</body>
</html>
