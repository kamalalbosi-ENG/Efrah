@extends("layouts.provider")
@section("page_title", "إضافة خدمة جديدة")
@section("content")
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <h3 class="mb-4">إضافة {{ $type == 'halls' ? 'صالة أفراح' : ($type == 'artists' ? 'فنان/فرقة' : 'خدمة جديدة') }}</h3>
    
    <form action="{{ route('provider.services.store', $type) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid">
            <div class="form-group">
                <label>اسم الخدمة</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>رقم التواصل</label>
                <input type="text" name="phone" class="form-control" required>
            </div>
            <div class="form-group">
                <label>العنوان / الموقع</label>
                <input type="text" name="address" class="form-control" required>
            </div>
            <div class="form-group">
                <label>السعر (ريال)</label>
                <input type="number" name="price" class="form-control" required>
            </div>
            
            @if($type == 'halls')
            <div class="form-group">
                <label>عدد الضيوف المتوقع</label>
                <input type="number" name="guest_count" class="form-control">
            </div>
            @endif

            @if($type == 'photographies')
            <div class="form-group">
                <label>نوع التصوير</label>
                <input type="text" name="type_of_photography" class="form-control" placeholder="مثال: فيديو، فوتوغراف، زفات" required>
            </div>
            @endif
        </div>

        <div class="form-group">
            <label>تفاصيل إضافية</label>
            <textarea name="details" class="form-control" rows="5" required></textarea>
        </div>

        <div class="form-group">
            <label>صورة الخدمة</label>
            <input type="file" name="image" class="form-control" accept="image/*" required>
        </div>

        <div style="display:flex; gap:10px; margin-top:20px;">
            <button type="submit" class="btn" style="flex:1;">نشر الخدمة</button>
            <a href="{{ route('provider.services.index') }}" class="btn" style="flex:1; background:#6c757d;">إلغاء</a>
        </div>
    </form>
</div>
@endsection
