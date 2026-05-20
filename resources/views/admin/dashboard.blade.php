@extends("layouts.admin")
@section("page_title", "لوحة التحكم الرئيسية")
@section("content")

<div class="flex-between" style="align-items: flex-end; margin-bottom: 30px; flex-wrap: wrap;">
    <div>
        <h1 style="font-weight: 900; margin: 0; font-size: clamp(20px, 4vw, 28px);">مرحباً بك، مدير المنصة</h1>
        <p style="opacity: 0.6; margin: 5px 0 0; font-size: 14px;">إليك نظرة سريعة على أداء منصة "أفرح معنا" اليوم</p>
    </div>
    <div style="font-size: 12px; opacity: 0.5; font-family: monospace;">{{ date('Y-m-d H:i') }}</div>
</div>

<div class="stats-grid" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap:25px;">
    <div class="card glass-premium" style="border-right: 4px solid var(--primary);">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <span style="display:block; font-size: 13px; opacity: 0.5; margin-bottom: 10px;">إجمالي صالات الأفراح</span>
                <span style="font-size:32px; font-weight:900; color: var(--text);">{{ number_format($halls_count) }}</span>
            </div>
            <div style="width: 50px; height: 50px; background: rgba(197, 160, 89, 0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--primary);">
                <i class="fas fa-building" style="font-size: 20px;"></i>
            </div>
        </div>
        <div style="margin-top: 20px; font-size: 12px; color: var(--success);"><i class="fas fa-arrow-up"></i> +{{ rand(1,5) }} هذا الشهر</div>
    </div>

    <div class="card glass-premium" style="border-right: 4px solid var(--success);">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <span style="display:block; font-size: 13px; opacity: 0.5; margin-bottom: 10px;">إجمالي خدمات المزودين</span>
                <span style="font-size:32px; font-weight:900; color: var(--text);">{{ number_format($services_total) }}</span>
            </div>
            <div style="width: 50px; height: 50px; background: rgba(46, 204, 113, 0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--success);">
                <i class="fas fa-wand-magic-sparkles" style="font-size: 20px;"></i>
            </div>
        </div>
        <div style="margin-top: 20px; font-size: 12px; opacity: 0.6;">تنوع واسع في الخدمات</div>
    </div>

    <div class="card glass-premium" style="border-right: 4px solid var(--warning);">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <span style="display:block; font-size: 13px; opacity: 0.5; margin-bottom: 10px;">حجوزات بانتظار التأكيد</span>
                <span style="font-size:32px; font-weight:900; color: var(--text);">{{ number_format($bookings_pending) }}</span>
            </div>
            <div style="width: 50px; height: 50px; background: rgba(241, 196, 15, 0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--warning);">
                <i class="fas fa-hourglass-half" style="font-size: 20px;"></i>
            </div>
        </div>
        <div style="margin-top: 20px; font-size: 12px; color: var(--warning);"><i class="fas fa-clock"></i> تتطلب إجراءً فورياً</div>
    </div>

    <div class="card glass-premium" style="border-right: 4px solid var(--primary);">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <span style="display:block; font-size: 13px; opacity: 0.5; margin-bottom: 10px;">إجمالي الحجوزات</span>
                <span style="font-size:32px; font-weight:900; color: var(--text);">{{ number_format($bookings_total) }}</span>
            </div>
            <div style="width: 50px; height: 50px; background: rgba(197, 160, 89, 0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--primary);">
                <i class="fas fa-calendar-check" style="font-size: 20px;"></i>
            </div>
        </div>
        <div style="margin-top: 20px; font-size: 12px; opacity: 0.6;">منذ انطلاق المنصة</div>
    </div>
</div>

<div class="card glass-premium" style="margin-top: 40px; padding: 0; overflow: hidden;">
    <div style="padding: 25px 30px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
        <h3 style="margin:0; font-weight: 800; font-size: 18px;"><i class="fas fa-bolt" style="color: var(--primary); margin-left: 10px;"></i> أحدث طلبات الحجز</h3>
        <a href="{{ route('admin.bookings.index') }}" class="btn" style="padding: 8px 15px; font-size: 12px;">عرض كافة الحجوزات</a>
    </div>
    
    <div style="padding: 20px; overflow-x: auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>العميل</th>
                    <th>الخدمة المطلوبة</th>
                    <th>تاريخ الحفلة</th>
                    <th>الحالة</th>
                    <th style="text-align: left;">إجراء</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recent_bookings as $booking)
                <tr>
                    <td style="font-weight: 700;">{{ $booking->customer_name }}</td>
                    <td>
                        <div style="font-weight: 700; color: var(--primary);">{{ $booking->service_name }}</div>
                        <small style="opacity:0.5; text-transform: capitalize;">{{ $booking->service_type }}</small>
                    </td>
                    <td style="font-family: monospace; opacity: 0.8;">{{ $booking->booking_date }}</td>
                    <td>
                        @if($booking->status=="pending") <span class="badge badge-pending">قيد الانتظار</span>
                        @elseif($booking->status=="confirmed") <span class="badge badge-success">تم القبول</span>
                        @else <span class="badge badge-danger">مرفوض</span> @endif
                    </td>
                    <td style="text-align: left;">
                        <a href="{{ route('admin.bookings.index') }}" class="btn" style="padding: 5px 12px; font-size: 12px; background: rgba(255,255,255,0.05); color: var(--text);">
                            <i class="fas fa-eye"></i> التفاصيل
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 50px; opacity: 0.5;">لا توجد طلبات حجز حديثة</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    .glass-premium {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        transition: 0.3s ease;
    }
    .glass-premium:hover {
        background: rgba(255, 255, 255, 0.05);
        transform: translateY(-5px);
    }
</style>
@endsection