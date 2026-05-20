@extends("layouts.app")
@section("content")
<div class="container" style="max-width: 900px; margin-top: 50px; margin-bottom: 100px;">
    
    <!-- Step Indicator -->
    <div class="step-indicator" style="max-width: 500px; margin: 0 auto 50px;">
        <div class="step-dot" style="background: var(--primary); color: white;"><i class="fas fa-check"></i></div>
        <div style="flex: 1; height: 2px; background: var(--primary); margin: 17px 10px 0;"></div>
        <div class="step-dot" style="background: var(--primary); color: white;"><i class="fas fa-check"></i></div>
        <div style="flex: 1; height: 2px; background: var(--border-color); margin: 17px 10px 0;"></div>
        <div class="step-dot active">3</div>
    </div>

    <div class="card glass-premium">
        <div style="text-align: center; margin-bottom: 40px;">
            <div style="width: 80px; height: 80px; background: rgba(197, 160, 89, 0.1); color: var(--primary); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 32px; margin-bottom: 20px;">
                <i class="fas fa-receipt"></i>
            </div>
            <h2 style="font-weight: 900; margin: 0;">تأكيد الدفع وإرفاق الإيصال</h2>
            <p style="opacity: 0.6; margin-top: 10px;">طلبك رقم #{{ $booking->id }} بانتظار تأكيد الدفع لإتمام الحجز</p>
        </div>
        
        @if(session("success")) <div class="alert alert-success">{{ session("success") }}</div> @endif

        <div class="grid-2">
            
            <!-- Booking Summary -->
            <div style="background: rgba(255,255,255,0.02); padding: 30px; border-radius: 20px; border: 1px solid var(--border-color);">
                <h3 style="font-weight: 800; margin-top: 0; font-size: 18px; margin-bottom: 25px; border-bottom: 1px solid var(--border-color); pb-3;">ملخص الحجز</h3>
                
                <div style="display: grid; gap: 15px;">
                    <div style="display: flex; justify-content: space-between;">
                        <span style="opacity: 0.5;">الخدمة:</span>
                        <span style="font-weight: 700;">{{ $booking->service_name }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="opacity: 0.5;">التاريخ:</span>
                        <span style="font-weight: 700; font-family: monospace;">{{ $booking->booking_date }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="opacity: 0.5;">حالة الدفع:</span>
                        <span class="badge {{ $booking->payment_status == 'verified' ? 'badge-success' : 'badge-pending' }}">
                            @if($booking->payment_status == 'unpaid') لم يتم الدفع
                            @elseif($booking->payment_status == 'pending_verification') تحت المراجعة
                            @elseif($booking->payment_status == 'verified') تم التأكيد
                            @else مرفوض @endif
                        </span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-top: 20px; padding-top: 20px; border-top: 1px dashed var(--border-color);">
                        <span style="font-weight: 800;">المبلغ المطلوب:</span>
                        <span style="font-size: 24px; font-weight: 900; color: var(--primary);">{{ number_format($booking->price ?? 0, 0) }} <small style="font-size: 12px;">ر.ي</small></span>
                    </div>
                </div>
            </div>

            <!-- Payment Methods -->
            <div>
                <h3 style="font-weight: 800; margin-top: 0; font-size: 18px; margin-bottom: 25px;">وسائل الدفع المتاحة</h3>
                <p style="font-size: 13px; opacity: 0.6; margin-bottom: 20px;">يرجى التحويل إلى أي من الحسابات التالية ورفع صورة الإشعار:</p>
                
                <div style="display: grid; gap: 15px;">
                    @forelse($wallets as $wallet)
                        <div class="wallet-card">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                                <span style="font-weight: 800; color: var(--primary);">{{ $wallet->wallet_name }}</span>
                                <i class="fas fa-wallet" style="opacity: 0.3;"></i>
                            </div>
                            <div style="font-family: monospace; font-size: 18px; font-weight: 800; letter-spacing: 1px;">{{ $wallet->phone_number }}</div>
                            @if($wallet->account_number)
                                <div style="font-size: 12px; margin-top: 5px; opacity: 0.7;">رقم الحساب: {{ $wallet->account_number }}</div>
                            @endif
                        </div>
                    @empty
                        <div style="padding: 30px; text-align: center; background: rgba(231, 76, 60, 0.05); color: var(--danger); border: 1px dashed var(--danger); border-radius: 15px;">
                            <i class="fas fa-triangle-exclamation" style="font-size: 24px; margin-bottom: 10px;"></i>
                            <p style="font-size: 13px; margin: 0;">عذراً، لم يقم المزود بإعداد وسائل الدفع الإلكتروني بعد. يرجى التواصل معه مباشرة لتنسيق عملية الدفع.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Upload Section -->
        @if($booking->payment_status != 'verified')
        <div style="margin-top: 50px; background: rgba(197, 160, 89, 0.05); padding: 40px; border-radius: 20px; border: 1px solid var(--border-color);">
            <div style="text-align: center; margin-bottom: 30px;">
                <h3 style="font-weight: 800; margin: 0;">رفع إيصال التحويل</h3>
                <p style="opacity: 0.6; font-size: 14px; margin-top: 5px;">قم برفع لقطة شاشة (Screenshot) أو صورة للإيصال الورقي لتأكيد طلبك</p>
            </div>
            
            <form action="{{ route('booking.upload', $booking->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if($errors->any())
                    <div class="alert alert-danger" style="margin-bottom: 20px;">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif
                <div style="margin-bottom: 25px; text-align: right;">
                    <label style="font-weight: 800; display: block; margin-bottom: 10px;">المبلغ المحول (عربون أو مبلغ كامل)</label>
                    <input type="number" step="0.01" name="paid_amount" required placeholder="أدخل المبلغ الذي قمت بتحويله" 
                           style="width: 100%; padding: 15px; border-radius: 10px; border: 1px solid var(--border-color); background: rgba(255,255,255,0.05); color: white; font-size: 16px;">
                    <small style="opacity: 0.5; margin-top: 8px; display: block;">الحد الأدنى للعربون هو 20% ({{ number_format($servicePrice * 0.20, 0) }} ر.ي). يتم الدفع لإتمام إجراء الحجز لدى المزود.</small>
                </div>
                <div class="custom-file-upload">
                    <input type="file" name="receipt" id="receipt" accept="image/*" required onchange="updateFileName(this)">
                    <label for="receipt">
                        <i class="fas fa-cloud-upload-alt" style="font-size: 40px; color: var(--primary); margin-bottom: 15px;"></i>
                        <span id="fileName">اضغط هنا لاختيار الصورة أو اسحبها هنا</span>
                        <small style="display: block; opacity: 0.4; margin-top: 10px;">(JPG, PNG, Max 5MB)</small>
                    </label>
                </div>
                <button type="submit" class="btn" style="width: 100%; padding: 15px; font-size: 16px; font-weight: 800; margin-top: 20px;">
                    <i class="fas fa-upload" style="margin-left: 10px;"></i> رفع الإيصال وتأكيد الطلب
                </button>
            </form>
        </div>
        @else
        <div style="margin-top: 50px; background: rgba(46, 204, 113, 0.05); padding: 40px; border-radius: 20px; border: 1px solid #2ecc71; text-align: center;">
            <i class="fas fa-circle-check" style="font-size: 50px; color: #2ecc71; margin-bottom: 15px;"></i>
            <h3 style="font-weight: 800; margin: 0;">تم تأكيد الدفع بنجاح</h3>
            <p style="opacity: 0.7; margin-top: 10px;">شكراً لك! تم التحقق من دفعتك وحجزك الآن مؤكد بشكل نهائي.</p>
            <a href="{{ route('home') }}" class="btn" style="margin-top: 20px;">العودة للرئيسية</a>
        </div>
        @endif

        @if($booking->payment_receipt && $booking->payment_status != 'verified')
        <div style="margin-top: 40px; text-align: center; border-top: 1px solid var(--border-color); padding-top: 40px;">
            <p style="font-weight: 700; margin-bottom: 15px; opacity: 0.7;">الإيصال المرفوع حالياً:</p>
            <div style="display: inline-block; padding: 10px; background: var(--surface-color); border: 1px solid var(--border-color); border-radius: 15px;">
                <img src="{{ asset('storage/' . $booking->payment_receipt) }}" style="max-width: 300px; border-radius: 10px; display: block;">
            </div>
            <p style="font-size: 12px; margin-top: 15px; color: var(--warning);">إذا قمت برفع صورة خاطئة، يمكنك إعادة الرفع أعلاه لاستبدالها.</p>
        </div>
        @endif
    </div>
</div>

<style>
    .glass-premium {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        padding: clamp(20px, 5vw, 60px);
    }
    .wallet-card {
        background: rgba(255,255,255,0.03);
        border: 1px solid var(--border-color);
        padding: 20px;
        border-radius: 15px;
        transition: 0.3s;
    }
    .wallet-card:hover {
        border-color: var(--primary);
        background: rgba(197, 160, 89, 0.05);
    }
    .custom-file-upload {
        position: relative;
        text-align: center;
    }
    .custom-file-upload input {
        position: absolute;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
        z-index: 2;
    }
    .custom-file-upload label {
        display: block;
        padding: 40px;
        background: rgba(0,0,0,0.2);
        border: 2px dashed var(--border-color);
        border-radius: 15px;
        cursor: pointer;
        transition: 0.3s;
    }
    .custom-file-upload:hover label {
        border-color: var(--primary);
        background: rgba(197, 160, 89, 0.05);
    }
</style>

<script>
    function updateFileName(input) {
        const span = document.getElementById('fileName');
        if (input.files && input.files.length > 0) {
            span.textContent = input.files[0].name;
            span.style.color = 'var(--primary)';
        }
    }
</script>
@endsection

