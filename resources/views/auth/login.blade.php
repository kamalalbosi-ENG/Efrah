@extends("layouts.app")
@section("content")
<div class="auth-wrapper">
    <div class="card auth-card glass">
        <div class="text-center" style="margin-bottom: 30px;">
            <div style="width: 70px; height: 70px; background: rgba(197, 160, 89, 0.1); color: var(--primary); border-radius: 20px; display: inline-flex; align-items: center; justify-content: center; font-size: 30px; margin-bottom: 20px;">
                <i class="fas fa-lock"></i>
            </div>
            <h2 style="font-weight: 800; margin-bottom: 10px;">تسجيل الدخول</h2>
            <p style="opacity: 0.7;">أهلاً بك مجدداً في منصة أفرح معنا</p>
        </div>

        @if($errors->any()) 
            <div class="alert alert-danger">{{ $errors->first() }}</div> 
        @endif

        <form action="{{ route("login") }}" method="POST">
            @csrf
            <div class="form-group">
                <label>البريد الإلكتروني</label>
                <div style="position: relative;">
                    <i class="fas fa-envelope" style="position: absolute; right: 20px; top: 18px; opacity: 0.3;"></i>
                    <input type="email" name="email" class="form-control" style="padding-right: 50px;" placeholder="example@email.com" required value="{{ old("email") }}">
                </div>
            </div>
            <div class="form-group">
                <label>كلمة المرور</label>
                <div style="position: relative;">
                    <i class="fas fa-key" style="position: absolute; right: 20px; top: 18px; opacity: 0.3;"></i>
                    <input type="password" name="password" class="form-control" style="padding-right: 50px;" placeholder="••••••••" required>
                </div>
            </div>
            
            <button type="submit" class="btn" style="width: 100%; margin-top: 10px; height: 55px; font-size: 18px;">
                دخول آمن <i class="fas fa-arrow-left"></i>
            </button>
            
            <div class="text-center mt-4 pt-4" style="border-top: 1px solid var(--border-color);">
                <div style="margin-bottom: 10px; opacity: 0.7;">ليس لديك حساب حتى الآن؟</div>
                <a href="{{ route("register") }}" style="font-weight: 700; color: var(--primary); font-size: 15px;">إنشاء حساب جديد مجاناً</a>
            </div>
        </form>
    </div>
</div>
@endsection