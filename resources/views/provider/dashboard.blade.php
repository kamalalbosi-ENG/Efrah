@extends("layouts.provider")
@section("page_title", "نظرة عامة على النشاط")
@section("content")
<div class="stats-grid">
    <div class="card glass" style="position: relative; overflow: hidden;">
        <div style="position: absolute; right: -20px; top: -20px; font-size: 100px; opacity: 0.05; color: var(--primary);">
            <i class="fas fa-layer-group"></i>
        </div>
        <div style="font-size: 14px; font-weight: 700; opacity: 0.6; margin-bottom: 10px;">خدماتي النشطة</div>
        <div style="font-size: 36px; font-weight: 800; color: var(--primary);">{{ $stats['total_services'] }}</div>
        <div style="font-size: 12px; margin-top: 10px; opacity: 0.5;">إجمالي الخدمات المنشورة في المنصة</div>
    </div>

    <div class="card glass" style="position: relative; overflow: hidden;">
        <div style="position: absolute; right: -20px; top: -20px; font-size: 100px; opacity: 0.05; color: var(--success);">
            <i class="fas fa-calendar-check"></i>
        </div>
        <div style="font-size: 14px; font-weight: 700; opacity: 0.6; margin-bottom: 10px;">إجمالي الحجوزات</div>
        <div style="font-size: 36px; font-weight: 800; color: var(--success);">{{ $stats['total_bookings'] }}</div>
        <div style="font-size: 12px; margin-top: 10px; opacity: 0.5;">عدد الحجوزات التي تمت عبر المنصة</div>
    </div>

    <div class="card glass" style="position: relative; overflow: hidden;">
        <div style="position: absolute; right: -20px; top: -20px; font-size: 100px; opacity: 0.05; color: var(--warning);">
            <i class="fas fa-clock"></i>
        </div>
        <div style="font-size: 14px; font-weight: 700; opacity: 0.6; margin-bottom: 10px;">طلبات معلقة</div>
        <div style="font-size: 36px; font-weight: 800; color: var(--warning);">{{ $stats['pending_payments'] }}</div>
        <div style="font-size: 12px; margin-top: 10px; opacity: 0.5;">حجوزات بانتظار تأكيد الدفع</div>
    </div>
</div>

<div class="grid-2" style="grid-template-columns: 2fr 1fr; margin-top: 30px;">
    <div class="card">
        <div class="flex-between mb-4">
            <h3 style="margin: 0; font-weight: 800;"><i class="fas fa-rocket" style="color: var(--primary);"></i> إجراءات سريعة</h3>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px;">
            <a href="{{ route('provider.services.index') }}" class="btn" style="height: 100px; flex-direction: column; gap: 10px;">
                <i class="fas fa-plus-circle" style="font-size: 24px;"></i>
                إضافة عرض جديد
            </a>
            <a href="{{ route('provider.bookings.index') }}" class="btn btn-outline" style="height: 100px; flex-direction: column; gap: 10px;">
                <i class="fas fa-list-check" style="font-size: 24px;"></i>
                إدارة الحجوزات
            </a>
            <a href="{{ route('provider.wallets.index') }}" class="btn btn-outline" style="height: 100px; flex-direction: column; gap: 10px;">
                <i class="fas fa-wallet" style="font-size: 24px;"></i>
                المحافظ الرقمية
            </a>
        </div>
    </div>

    <div class="card" style="background: linear-gradient(135deg, var(--surface-color) 0%, rgba(37, 211, 102, 0.05) 100%);">
        <div style="text-align: center; padding: 10px 0;">
            <div style="width: 60px; height: 60px; background: rgba(37, 211, 102, 0.1); color: #25d366; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 30px; margin-bottom: 20px;">
                <i class="fab fa-whatsapp"></i>
            </div>
            <h3 style="margin: 0; font-weight: 800;">مركز المساعدة</h3>
            <p style="font-size: 13px; opacity: 0.6; margin-top: 10px; line-height: 1.8;">فريقنا متاح لمساعدتك في تنمية أعمالك وحل أي مشكلات تقنية تواجهك.</p>
            <a href="https://wa.me/967777777777" target="_blank" class="btn" style="background: #25d366; width: 100%; margin-top: 20px; box-shadow: 0 8px 20px rgba(37, 211, 102, 0.2);">
                تحدث مع الدعم الفني
            </a>
        </div>
    </div>
</div>
@endsection

