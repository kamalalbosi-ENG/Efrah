<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>افرح معنا | منصة الفخامة والمناسبات</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset("css/style.css") }}">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800;900&display=swap');
    </style>
</head>
<body>
    <!-- Desktop Header -->
    <header class="header">
        <a href="{{ route("home") }}" class="header-brand">
            <i class="fas fa-crown" style="color: var(--primary); margin-left: 10px;"></i>افرح معنا
        </a>
        <div class="nav-links">
            <a href="{{ route("home") }}" class="nav-item">الرئيسية</a>
            @auth
                <a href="javascript:void(0)" onclick="openMyBookings()" class="nav-item"><i class="fas fa-calendar-check" style="margin-left: 5px;"></i> حجوزاتي</a>
                @if(Auth::user()->user_type == "admin")
                    <a href="{{ route("admin.dashboard") }}" class="btn">لوحة التحكم</a>
                @elseif(Auth::user()->user_type == "provider")
                    <a href="{{ route("provider.dashboard") }}" class="btn">لوحة المزود</a>
                @endif
                <form action="{{ route("logout") }}" method="POST" style="display:inline;">@csrf <button type="submit" class="btn btn-outline" style="border:none; padding: 10px 15px;"><i class="fas fa-sign-out-alt"></i></button></form>
            @else
                <a href="{{ route("login") }}" class="nav-item">تسجيل دخول</a>
                <a href="{{ route("register") }}" class="btn">ابدأ الآن</a>
            @endauth
            <a href="javascript:void(0)" onclick="toggleTheme()" class="nav-item" style="padding: 10px; font-size: 18px;"><i class="fas fa-circle-half-stroke"></i></a>
        </div>
    </header>

    <!-- Mobile Bottom Navigation -->
    <nav class="mobile-nav">
        <a href="{{ route("home") }}" class="mobile-nav-item {{ Request::is('/') ? 'active' : '' }}">
            <i class="fas fa-home"></i>
            <span>الرئيسية</span>
        </a>
        <a href="{{ route("home") }}#categories" class="mobile-nav-item">
            <i class="fas fa-th-large"></i>
            <span>الخدمات</span>
        </a>
        @auth
            <a href="javascript:void(0)" onclick="openMyBookings()" class="mobile-nav-item">
                <i class="fas fa-calendar-alt"></i>
                <span>حجوزاتي</span>
            </a>
            @if(Auth::user()->user_type == 'admin' || Auth::user()->user_type == 'provider')
                <a href="{{ Auth::user()->user_type == 'admin' ? route('admin.dashboard') : route('provider.dashboard') }}" class="mobile-nav-item">
                    <i class="fas fa-user-gear"></i>
                    <span>لوحة التحكم</span>
                </a>
            @else
                <a href="javascript:void(0)" onclick="toggleTheme()" class="mobile-nav-item">
                    <i class="fas fa-moon theme-icon"></i>
                    <span>المظهر</span>
                </a>
            @endif
        @else
            <a href="javascript:void(0)" onclick="toggleTheme()" class="mobile-nav-item">
                <i class="fas fa-circle-half-stroke"></i>
                <span>المظهر</span>
            </a>
        @endauth
    </nav>

    <main class="container" style="padding-top: 40px; padding-bottom: 60px;">
        @yield("content")
    </main>

    <!-- My Bookings Drawer -->
    <div id="myBookingsDrawer" class="drawer">
        <div class="drawer-header">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 40px; height: 40px; background: var(--primary-light); color: var(--primary); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <h3 style="margin: 0; font-weight: 800; color: var(--secondary);">سجل حجوزاتي</h3>
            </div>
            <span class="close-drawer" onclick="closeMyBookings()"><i class="fas fa-times"></i></span>
        </div>
        <div id="bookingsList" class="drawer-content">
            <div style="padding: 100px 50px; text-align: center; opacity: 0.3;">
                <i class="fas fa-circle-notch fa-spin" style="font-size: 40px;"></i>
                <p style="margin-top: 20px; font-weight: 600;">جاري تحميل بياناتك...</p>
            </div>
        </div>
    </div>
    <div id="drawerOverlay" class="drawer-overlay" onclick="closeMyBookings()"></div>

    <script src="{{ asset("js/app.js") }}"></script>
    <script>
        // Theme Toggle Logic
        function initTheme() {
            const savedTheme = localStorage.getItem('theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            document.documentElement.setAttribute('data-theme', savedTheme);
        }
        function toggleTheme() {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
        }
        initTheme();

        function openMyBookings() {
            document.getElementById('myBookingsDrawer').classList.add('active');
            document.getElementById('drawerOverlay').classList.add('active');
            document.body.style.overflow = 'hidden';
            fetchBookings();
        }
        function closeMyBookings() {
            document.getElementById('myBookingsDrawer').classList.remove('active');
            document.getElementById('drawerOverlay').classList.remove('active');
            document.body.style.overflow = 'auto';
        }
        function fetchBookings() {
            fetch('{{ route("user.bookings") }}')
                .then(response => response.text())
                .then(html => {
                    document.getElementById('bookingsList').innerHTML = html;
                })
                .catch(err => {
                    document.getElementById('bookingsList').innerHTML = '<div style="padding:40px; text-align:center; opacity:0.5;"><i class="fas fa-exclamation-circle" style="font-size:30px;"></i><p style="margin-top:10px;">عذراً، حدث خطأ أثناء التحميل.</p></div>';
                });
        }
    </script>
</body>
</html>