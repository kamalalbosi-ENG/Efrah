@extends("layouts.admin")
@section("page_title", "إدارة صالات الأفراح")
@section("content")
<div class="card glass">
    <div class="flex-between mb-4">
        <div>
            <h3 style="margin:0; font-weight: 800;">قائمة الصالات المضافة</h3>
            <p style="font-size: 13px; opacity: 0.6; margin-top: 5px;">إدارة جميع صالات الأفراح المسجلة في النظام</p>
        </div>
        <a href="{{ route("admin.halls.create") }}" class="btn">
            <i class="fas fa-plus"></i> إضافة صالة جديدة
        </a>
    </div>
    
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>الصورة</th>
                    <th>الاسم والتفاصيل</th>
                    <th>السعر التقديري</th>
                    <th>سعة الضيوف</th>
                    <th>بيانات التواصل</th>
                    <th style="text-align: center;">إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                <tr>
                    <td>
                        <div class="img-wrapper" style="width: 80px; height: 60px; border-radius: 12px; overflow: hidden; background: var(--bg-color); border: 1px solid var(--border-color);">
                            @if($item->image)
                                <img src="{{ asset("storage/".$item->image) }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <div style="display:flex; align-items:center; justify-content:center; height:100%; opacity:0.2;"><i class="fas fa-image"></i></div>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div style="font-weight: 800; font-size: 16px;">{{ $item->name }}</div>
                        <div style="font-size: 12px; opacity: 0.6;">{{ Str::limit($item->details, 40) }}</div>
                    </td>
                    <td>
                        <div style="color: var(--primary); font-weight: 700;">{{ number_format($item->price) }} <small>ر.ي</small></div>
                    </td>
                    <td>
                        <span class="badge" style="background: rgba(197, 160, 89, 0.1); color: var(--primary);">
                            <i class="fas fa-users"></i> {{ $item->guest_count ?? '-' }} ضيف
                        </span>
                    </td>
                    <td>
                        <div style="font-size: 14px;"><i class="fas fa-phone-alt" style="font-size: 12px; opacity: 0.5;"></i> {{ $item->phone }}</div>
                    </td>
                    <td style="text-align: center;">
                        <div style="display: flex; gap: 8px; justify-content: center;">
                            <a href="{{ route("admin.halls.edit", $item->id) }}" class="btn" style="background: var(--warning); padding: 8px 12px; font-size: 13px;">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route("admin.halls.destroy", $item->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('هل أنت متأكد من حذف هذه الصالة؟')">
                                @csrf @method("DELETE")
                                <button class="btn" style="background: var(--danger); padding: 8px 12px; font-size: 13px;">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection