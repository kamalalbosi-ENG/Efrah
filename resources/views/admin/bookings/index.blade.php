@extends("layouts.admin")
@section("content")
<div class="card glass">
    <div class="flex-between mb-4">
        <div>
            <h3 style="margin:0; font-weight: 800;">السجل العام للحجوزات</h3>
            <p style="font-size: 13px; opacity: 0.6; margin-top: 5px;">مراقبة كافة عمليات الحجز والطلبات عبر المنصة وتأكيد عمليات الدفع</p>
        </div>
    </div>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>اسم العميل</th>
                    <th>الخدمة والمزود</th>
                    <th>تاريخ الحجز</th>
                    <th style="text-align: center;">الحالة</th>
                    <th style="text-align: center;">إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $b)
                <tr>
                    <td>
                        <div style="font-weight: 800;">{{ $b->customer_name }}</div>
                    </td>
                    <td>
                        <div style="font-weight: 700; color: var(--primary);">{{ $b->service_name ?? 'خدمة' }}</div>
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
                            <span class="badge badge-pending"><i class="fas fa-clock"></i> في الانتظار</span>
                        @elseif($b->status=="in_preparation")
                            <span class="badge" style="background: rgba(52, 152, 219, 0.1); color: #3498db;"><i class="fas fa-cog fa-spin"></i> قيد التحضير</span>
                        @elseif($b->status=="completed") 
                            <span class="badge badge-success"><i class="fas fa-check-double"></i> جاهز - تم التنفيذ</span>
                        @else 
                            <span class="badge badge-danger"><i class="fas fa-ban"></i> مرفوض</span> 
                        @endif
                    </td>
                    <td style="text-align: center;">
                        <a href="{{ route("admin.bookings.show", $b->id) }}" class="btn btn-outline" style="padding: 6px 12px; font-size: 12px;">
                            <i class="fas fa-envelope-open-text"></i> مراجعة
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection