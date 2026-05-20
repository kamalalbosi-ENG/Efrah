@extends("layouts.provider")
@section("page_title", "إدارة طلبات الحجز")
@section("content")
<div class="card glass">
    <div class="flex-between mb-4">
        <div>
            <h3 style="margin:0; font-weight: 800;">طلبات الحجز الواردة</h3>
            <p style="font-size: 13px; opacity: 0.6; margin-top: 5px;">متابعة حالة الحجوزات والطلبات التي قام العملاء بإرسالها لخدماتك</p>
        </div>
    </div>
    
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>العميل والمعلومات</th>
                    <th>الخدمة المطلوبة</th>
                    <th>تاريخ الحجز</th>
                    <th style="text-align: center;">الحالة</th>
                    <th style="text-align: center;">الإجراء</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $b)
                <tr>
                    <td>
                        <div style="font-weight: 800; font-size: 15px;">{{ $b->customer_name }}</div>
                        <div style="font-size: 12px; opacity: 0.6;"><i class="fas fa-phone-alt" style="font-size: 10px;"></i> {{ $b->phone }}</div>
                    </td>
                    <td>
                        <div style="font-weight: 700; color: var(--primary);">{{ $b->service_name }}</div>
                        <div style="font-size: 11px; opacity: 0.5; text-transform: uppercase;">
                            @php
                                $types = ['halls'=>'صالة', 'koshas'=>'كوشة', 'artists'=>'فنان', 'securities'=>'حراسة', 'meals'=>'وجبة', 'photographies'=>'تصوير'];
                            @endphp
                            {{ $types[$b->service_type] ?? $b->service_type }}
                        </div>
                    </td>
                    <td style="font-family: monospace; font-weight: 600;">{{ $b->booking_date }}</td>
                    <td style="text-align: center;">
                        @if($b->status=="pending") 
                            <span class="badge badge-pending"><i class="fas fa-hourglass-half"></i> قيد المراجعة</span>
                        @elseif($b->status=="confirmed") 
                            <span class="badge badge-success"><i class="fas fa-check-circle"></i> مؤكد</span>
                        @else 
                            <span class="badge badge-danger"><i class="fas fa-times-circle"></i> مرفوض</span> 
                        @endif
                    </td>
                    <td style="text-align: center;">
                        <a href="{{ route('provider.bookings.show', $b->id) }}" class="btn btn-outline" style="padding: 8px 15px; font-size: 13px; border-radius: 10px;">
                            <i class="fas fa-search-plus"></i> عرض الطلب
                        </a>
                    </td>
                </tr>
                @endforeach
                @if($bookings->isEmpty())
                <tr>
                    <td colspan="5" class="text-center" style="padding: 60px; opacity: 0.5;">
                        <i class="fas fa-calendar-xmark" style="font-size: 40px; display: block; margin-bottom: 15px;"></i>
                        لا توجد طلبات حجز مسجلة في الوقت الحالي
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
