@extends("layouts.admin")
@section("page_title", "تفاصيل الحجز والتحقق")
@section("content")
<h2 class="mb-4">تفاصيل وعمليات الحجز</h2>
<!-- Customer Details -->
<div class="grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
    <div class="card">
        <h3>بيانات العميل والحجز</h3>
        <div style="margin-top: 20px; display: grid; gap: 15px;">
            <div><strong style="opacity: 0.6; display: block; margin-bottom: 5px;">اسم العميل:</strong> {{ $booking->customer_name }}</div>
            <div><strong style="opacity: 0.6; display: block; margin-bottom: 5px;">رقم التواصل:</strong> {{ $booking->phone }}</div>
            <div><strong style="opacity: 0.6; display: block; margin-bottom: 5px;">الإيميل:</strong> {{ $booking->email }}</div>
            <div><strong style="opacity: 0.6; display: block; margin-bottom: 5px;">الخدمة المطلوبة:</strong> {{ $booking->service_type }} (ID: {{ $booking->service_id }})</div>
            <div><strong style="opacity: 0.6; display: block; margin-bottom: 5px;">تاريخ/وقت الحجز المطلوب:</strong> {{ $booking->booking_date }}</div>
            <div><strong style="opacity: 0.6; display: block; margin-bottom: 5px;">نوع المناسبة:</strong> {{ $booking->occasion_type }} - {{ $booking->gender }}</div>
            @if($booking->notes)
            <div><strong style="opacity: 0.6; display: block; margin-bottom: 5px;">ملاحظات:</strong> {{ $booking->notes }}</div>
            @endif
        </div>

        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px dashed var(--border-color);">
            <h4>التحكم بحالة تنفيذ الحجز</h4>
            <form action="{{ route('admin.bookings.update', $booking->id) }}" method="POST" style="display:flex; gap:10px; margin-top:10px;">
                @csrf
                @method('PUT')
                <select name="status" class="form-control" style="flex:1;">
                    <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>قيد الانتظار</option>
                    <option value="in_preparation" {{ $booking->status == 'in_preparation' ? 'selected' : '' }}>مقبول - قيد التحضير</option>
                    <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>جاهز - تم التنفيذ</option>
                    <option value="rejected" {{ $booking->status == 'rejected' ? 'selected' : '' }}>مرفوض / ملغى</option>
                </select>
                <button type="submit" class="btn" style="background:var(--primary);">تحديث حالة التنفيذ</button>
            </form>
        </div>
    </div>

    <!-- Payment Details -->
    <div class="card">
        <h3>بيانات الدفع</h3>
        <div style="margin-top: 20px;">
            <p><strong>المبلغ المحول:</strong> <span style="font-size: 18px; color: var(--primary); font-weight: 800;">{{ number_format($booking->paid_amount ?? 0, 0) }} ر.ي</span></p>
            <p><strong>استعراض حالة الدفع:</strong> 
                @if($booking->payment_status=="unpaid") <span style="color:#6c757d">لم يتم الدفع</span>
                @elseif($booking->payment_status=="pending_verification") <span style="color:#f39c12">بانتظار التأكيد (يرجى مراجعة الصورة)</span>
                @elseif($booking->payment_status=="verified") <span style="color:#2ecc71">تم التحقق بنجاح</span>
                @else <span style="color:#e74c3c">مرفوض</span> @endif
            </p>

            @if($booking->payment_receipt)
            <div style="margin-top: 20px;">
                <p><strong>إثبات الدفع (صورة الحوالة):</strong></p>
                <a href="{{ asset('storage/' . $booking->payment_receipt) }}" target="_blank">
                    <img src="{{ asset('storage/' . $booking->payment_receipt) }}" style="width: 100%; max-height: 250px; object-fit: contain; border: 1px solid var(--border-color); border-radius: 8px;">
                </a>
            </div>

            <div style="margin-top: 20px; padding: 20px; background: rgba(0,0,0,0.02); border-radius: 8px;">
                <h4>تأكيد إيصال الدفع</h4>
                <form action="{{ route('admin.bookings.payment', $booking->id) }}" method="POST" style="display:flex; gap:10px; margin-top:10px;">
                    @csrf
                    <select name="payment_status" class="form-control" style="flex:1;">
                        <option value="unpaid" {{ $booking->payment_status == 'unpaid' ? 'selected' : '' }}>لم يتم الدفع</option>
                        <option value="pending_verification" {{ $booking->payment_status == 'pending_verification' ? 'selected' : '' }}>قيد المراجعة</option>
                        <option value="verified" {{ $booking->payment_status == 'verified' ? 'selected' : '' }}>تأكيد استلام المبلغ (موافق)</option>
                        <option value="rejected" {{ $booking->payment_status == 'rejected' ? 'selected' : '' }}>رفض (المبلغ لم يصل / الصورة خاطئة)</option>
                    </select>
                    <button type="submit" class="btn" style="background:#2ecc71;">تأكيد الدفعة</button>
                </form>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection