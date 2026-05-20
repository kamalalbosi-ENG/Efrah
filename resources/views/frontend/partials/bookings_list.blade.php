@forelse($bookings as $booking)
<div class="booking-item card" style="margin-bottom: 25px; border-top: 4px solid @if($booking->status=='in_preparation') var(--primary) @elseif($booking->status=='completed') var(--success) @else var(--border-color) @endif; padding: 25px; background: var(--surface-color);">
    <div style="display: flex; justify-content: space-between; margin-bottom: 20px; align-items: flex-start; flex-wrap: wrap; gap: 15px;">
        <div style="flex: 1; min-width: 200px;">
            <div style="font-weight: 900; font-size: 20px; color: var(--secondary); margin-bottom: 5px;">{{ $booking->service_name }}</div>
            <div style="font-size: 14px; color: var(--primary); font-weight: 700;"><i class="fas fa-calendar-day" style="margin-left: 8px;"></i> موعد الحجز: <span style="font-family: monospace;">{{ $booking->booking_date }}</span></div>
        </div>
        <div>
            @if($booking->status == 'pending')
                <span class="badge" style="background: rgba(192, 132, 18, 0.1); color: var(--warning); border: 1px solid rgba(192, 132, 18, 0.2);"><i class="fas fa-hourglass-start" style="margin-left: 5px;"></i> قيد المراجعة</span>
            @elseif($booking->status == 'in_preparation')
                <span class="badge" style="background: rgba(18, 68, 104, 0.05); color: var(--secondary); border: 1px solid rgba(18, 68, 104, 0.1);"><i class="fas fa-wand-magic-sparkles fa-spin" style="margin-left: 5px;"></i> جاري التحضير</span>
            @elseif($booking->status == 'completed')
                <span class="badge" style="background: rgba(14, 109, 91, 0.1); color: var(--success); border: 1px solid rgba(14, 109, 91, 0.2);"><i class="fas fa-check-circle" style="margin-left: 5px;"></i> تم التنفيذ</span>
            @else
                <span class="badge" style="background: rgba(155, 44, 44, 0.1); color: var(--danger); border: 1px solid rgba(155, 44, 44, 0.2);"><i class="fas fa-times-circle" style="margin-left: 5px;"></i> ملغي / مرفوض</span>
            @endif
        </div>
    </div>

    <div style="background: var(--bg-color); padding: 20px; border-radius: 15px; border: 1px solid var(--border-color); margin-bottom: 20px;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; font-size: 13px;">
            <div>
                <div style="color: var(--text-muted); margin-bottom: 4px;">مزود الخدمة:</div>
                <div style="font-weight: 800; color: var(--secondary);">{{ $booking->provider_name }}</div>
            </div>
            <div>
                <div style="color: var(--text-muted); margin-bottom: 4px;">رقم التواصل:</div>
                <div style="font-weight: 800;"><a href="tel:{{ $booking->provider_phone }}" style="color: var(--primary);">{{ $booking->provider_phone }}</a></div>
            </div>
        </div>
    </div>

    @if($booking->status == 'in_preparation')
    <div style="margin: 20px 0; padding: 20px; background: var(--secondary); border-radius: 15px; text-align: center; color: white;">
        <div style="font-size: 13px; opacity: 0.8; margin-bottom: 10px; font-weight: 700;">الوقت المتبقي حتى موعد مناسبتك:</div>
        <div id="countdown-{{ $booking->id }}" data-date="{{ $booking->booking_date }}" style="font-family: monospace; font-size: 22px; font-weight: 900; letter-spacing: 2px; color: var(--primary-light);">
            جاري المزامنة...
        </div>
    </div>
    @endif

    <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px dashed var(--border-color); padding-top: 20px; flex-wrap: wrap; gap: 15px;">
        <div>
            <div style="font-size: 11px; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">إجمالي التكلفة</div>
            <div style="font-size: 22px; font-weight: 900; color: var(--secondary);">{{ number_format($booking->service_price, 0) }} <small style="font-size: 12px; font-weight: 400;">ر.ي</small></div>
        </div>
        
        <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 5px;">
            @if($booking->paid_amount > 0)
                <div style="font-size: 14px; font-weight: 800; color: var(--success); background: rgba(14, 109, 91, 0.05); padding: 5px 12px; border-radius: 50px;">
                    <i class="fas fa-wallet"></i> المدفوع: {{ number_format($booking->paid_amount, 0) }} ر.ي
                </div>
            @endif
            <div style="font-size: 12px; font-weight: 700;">
                @if($booking->payment_status == 'unpaid')
                    <span style="color: var(--danger);"><i class="fas fa-circle-exclamation"></i> بانتظار إرفاق الإيصال</span>
                @elseif($booking->payment_status == 'pending_verification')
                    <span style="color: var(--warning);"><i class="fas fa-shield-halved"></i> جاري التحقق من الدفعة</span>
                @elseif($booking->payment_status == 'verified')
                    <span style="color: var(--success);"><i class="fas fa-circle-check"></i> تم تأكيد الدفعة بنجاح</span>
                @endif
            </div>
        </div>
    </div>
</div>
@empty
<div style="text-align: center; padding: 100px 30px;">
    <div style="width: 80px; height: 80px; background: var(--surface-2); color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; font-size: 35px;">
        <i class="fas fa-calendar-xmark"></i>
    </div>
    <h4 style="font-weight: 900; color: var(--secondary); font-size: 20px;">لا يوجد حجوزات نشطة</h4>
    <p style="color: var(--text-secondary); font-size: 14px; margin-top: 10px;">لم تقم بأي حجوزات حتى الآن. ابدأ بتصفح أرقى قاعات وخدمات المناسبات.</p>
    <a href="{{ route('home') }}" class="btn" style="margin-top: 30px; font-size: 14px;">تصفح الخدمات الآن</a>
</div>
@endforelse

<script>
    (function() {
        const countdowns = document.querySelectorAll('[id^="countdown-"]');
        countdowns.forEach(el => {
            const targetDateStr = el.getAttribute('data-date');
            const targetDate = new Date(targetDateStr).getTime();
            if (isNaN(targetDate)) return;

            const update = () => {
                const now = new Date().getTime();
                const distance = targetDate - now;

                if (distance < 0) {
                    el.innerHTML = "حان موعد المناسبة!";
                    return;
                }

                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                el.innerHTML = `${days} <small>يوم</small> و ${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            };
            
            update();
            setInterval(update, 1000);
        });
    })();
</script>

