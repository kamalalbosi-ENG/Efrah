@extends("layouts.admin")
@section("page_title", "إدارة فريق التصوير")
@section("content")
<div class="card">
    <div class="flex-between mb-4">
        <h3 style="margin:0;">قائمة المصورين والاستوديوهات</h3>
        <a href="{{ route("admin.photographys.create") }}" class="btn">إضافة مصور جديد +</a>
    </div>
    <table class="table">
        <thead>
            <tr><th>الصورة</th><th>الاسم</th><th>النوع</th><th>السعر</th><th>رقم التواصل</th><th>إجراءات</th></tr>
        </thead>
        <tbody>
            @foreach($items as $item)
            <tr>
                <td>@if($item->image)<img src="{{ asset("storage/".$item->image) }}" style="width:50px; height:50px; border-radius:5px; object-fit:cover;">@else - @endif</td>
                <td style="font-weight:bold;">{{ $item->name }}</td>
                <td>{{ $item->type_of_photography }}</td>
                <td>{{ number_format($item->price) }} ر.ي</td>
                <td>{{ $item->phone }}</td>
                <td>
                    <a href="{{ route("admin.photographys.edit", $item->id) }}" class="btn" style="background:#f39c12; font-size:12px; padding: 5px 10px;">تعديل</a>
                    <form action="{{ route("admin.photographys.destroy", $item->id) }}" method="POST" style="display:inline;">@csrf @method("DELETE")<button class="btn" style="background:#e74c3c; font-size:12px; padding: 5px 10px;" onclick="return confirm('حذف؟')">حذف</button></form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection