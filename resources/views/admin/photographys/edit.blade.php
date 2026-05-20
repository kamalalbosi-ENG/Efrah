@extends("layouts.admin")
@section("content")
<h1>تعديل السجل</h1>
<div class="card mt-4">
    <form action="{{ route("admin.photographys.update", $item->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method("PUT")
        <div class="form-group"><label>الاسم</label><input type="text" name="name" value="{{ $item->name }}" class="form-control" required></div>
        <div class="form-group"><label>الصورة</label><input type="file" name="image" class="form-control"></div>
        <div class="form-group"><label>رقم التواصل</label><input type="text" name="phone" value="{{ $item->phone }}" class="form-control" required></div>
        <div class="form-group"><label>العنوان</label><input type="text" name="address" value="{{ $item->address }}" class="form-control" required></div>
        <div class="form-group"><label>التفاصيل</label><textarea name="details" class="form-control" required>{{ $item->details }}</textarea></div>
        <div class="form-group"><label>السعر</label><input type="number" name="price" value="{{ $item->price }}" class="form-control" required></div>
        
        <div class="form-group"><label>نوع التصوير</label><input type="text" name="type_of_photography" value="{{ $item->type_of_photography }}" class="form-control" required></div>
        <button type="submit" class="btn">تحديث</button>
    </form>
</div>
@endsection