@extends("layouts.admin")
@section("content")
<h1>إضافة جديد</h1>
<div class="card mt-4">
    <form action="{{ route("admin.halls.store") }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group"><label>الاسم</label><input type="text" name="name" class="form-control" required></div>
        <div class="form-group"><label>الصورة</label><input type="file" name="image" class="form-control"></div>
        <div class="form-group"><label>رقم التواصل</label><input type="text" name="phone" class="form-control" required></div>
        <div class="form-group"><label>العنوان</label><input type="text" name="address" class="form-control" required></div>
        <div class="form-group"><label>التفاصيل</label><textarea name="details" class="form-control" required></textarea></div>
        <div class="form-group"><label>السعر</label><input type="number" name="price" class="form-control" required></div>
        <div class="form-group"><label>عدد الضيوف</label><input type="number" name="guest_count" class="form-control"></div>
        
        <button type="submit" class="btn">حفظ</button>
    </form>
</div>
@endsection