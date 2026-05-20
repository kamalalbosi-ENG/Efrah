@extends("layouts.provider")
@section("page_title", "تعديل خدمة")
@section("content")
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <h3 class="mb-4">تعديل التخزين لـ: {{ $item->name }}</h3>
    
    <form action="{{ route('provider.services.update', ['type' => $type, 'id' => $item->id]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid">
            <div class="form-group">
                <label>اسم الخدمة</label>
                <input type="text" name="name" class="form-control" value="{{ $item->name }}" required>
            </div>
            <div class="form-group">
                <label>رقم التواصل</label>
                <input type="text" name="phone" class="form-control" value="{{ $item->phone }}" required>
            </div>
            <div class="form-group">
                <label>العنوان / الموقع</label>
                <input type="text" name="address" class="form-control" value="{{ $item->address }}" required>
            </div>
            <div class="form-group">
                <label>السعر (ريال)</label>
                <input type="number" name="price" class="form-control" value="{{ $item->price }}" required>
            </div>
            
            @if($type == 'halls')
            <div class="form-group">
                <label>عدد الضيوف المتوقع</label>
                <input type="number" name="guest_count" class="form-control" value="{{ $item->guest_count }}">
            </div>
            @endif

            @if($type == 'photographies')
            <div class="form-group">
                <label>نوع التصوير</label>
                <input type="text" name="type_of_photography" class="form-control" value="{{ $item->type_of_photography }}" placeholder="مثال: فيديو، فوتوغراف، زفات" required>
            </div>
            @endif
        </div>

        <div class="form-group">
            <label>تفاصيل إضافية</label>
            <textarea name="details" class="form-control" rows="5" required>{{ $item->details }}</textarea>
        </div>

        <div class="form-group">
            <label>صورة الخدمة (اختياري - اترك فارغاً إذا لم ترغب بالتغيير)</label>
            <input type="file" name="image" class="form-control" accept="image/*">
            @if($item->image)
            <div style="margin-top: 10px;">
                <p style="font-size: 12px; opacity: 0.6;">الصورة الحالية:</p>
                <img src="{{ asset('storage/' . $item->image) }}" style="width: 150px; border-radius: 10px;">
            </div>
            @endif
        </div>

        <div style="display:flex; gap:10px; margin-top:20px;">
            <button type="submit" class="btn" style="flex:1;">حفظ التعديلات</button>
            <a href="{{ route('provider.services.index') }}" class="btn" style="flex:1; background:#6c757d;">إلغاء</a>
        </div>
    </form>
</div>
@endsection
