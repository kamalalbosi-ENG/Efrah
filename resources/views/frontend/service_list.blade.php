@extends("layouts.app")
@section("content")
<div class="container" style="margin-top: 40px; margin-bottom: 100px;">
    <div class="flex-between" style="align-items: center; margin-bottom: 50px; border-bottom: 2px solid var(--surface-2); padding-bottom: 30px; flex-wrap: wrap; gap: 20px;">
        <div>
            @php
                $titles = ['hall'=>'صالات الأفراح', 'kosha'=>'الكوش والإضاءة', 'artist'=>'الفنانون والفرق الموسيقية', 'security'=>'الأمن والحراسة', 'meal'=>'الوجبات والبوفيه', 'photography'=>'التصوير الفوتوغرافي'];
                $icons = ['hall'=>'fa-landmark', 'kosha'=>'fa-wand-magic-sparkles', 'artist'=>'fa-microphone-lines', 'security'=>'fa-shield-halved', 'meal'=>'fa-utensils', 'photography'=>'fa-camera-retro'];
            @endphp
            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 10px;">
                <div style="width: 45px; height: 45px; background: var(--primary-light); color: var(--primary); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                    <i class="fas {{ $icons[$type] ?? 'fa-briefcase' }}"></i>
                </div>
                <h1 style="font-weight: 900; font-size: clamp(28px, 5vw, 42px); color: var(--secondary); margin: 0;">
                    {{ $titles[$type] ?? 'استعراض الخدمات' }}
                </h1>
            </div>
            <p style="color: var(--text-secondary); margin-right: 60px; font-size: 16px;">مجموعة مختارة بعناية لتناسب أرقى الأذواق</p>
        </div>
        <div style="background: var(--surface-color); padding: 10px 20px; border-radius: 50px; border: 1px solid var(--border-color); font-size: 14px; font-weight: 700; color: var(--text-muted);">
            <i class="fas fa-list-ol" style="margin-left: 8px;"></i> عرض {{ count($items) }} خيارات متاحة
        </div>
    </div>

    <div class="grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 35px;">
        @foreach($items as $item)
        <div class="card" style="padding: 0; overflow: hidden; height: 100%; display: flex; flex-direction: column; border: 1px solid var(--border-color); box-shadow: var(--card-shadow); background: var(--surface-color);">
            <div style="position: relative; height: 240px; overflow: hidden;">
                @if($item->image)
                    <img src="{{ asset("storage/".$item->image) }}" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <div style="width: 100%; height: 100%; background: var(--surface-2); display: flex; align-items: center; justify-content: center; color: var(--primary); opacity: 0.4;">
                        <i class="fas fa-image" style="font-size: 50px;"></i>
                    </div>
                @endif
                <div style="position: absolute; top: 20px; left: 20px; background: var(--surface-color); backdrop-filter: blur(8px); opacity: 0.9; color: var(--secondary); padding: 8px 18px; border-radius: 50px; font-size: 13px; font-weight: 800; border: 1px solid var(--border-color); box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                    <i class="fas fa-map-marker-alt" style="color: var(--primary); margin-left: 8px;"></i> {{ $item->address ?? 'اليمن' }}
                </div>
            </div>
            
            <div style="padding: 30px; flex: 1; display: flex; flex-direction: column;">
                <h3 style="margin: 0 0 15px 0; font-weight: 900; font-size: 22px; color: var(--secondary); line-height: 1.4;">{{ $item->name }}</h3>
                <p style="color: var(--text-secondary); font-size: 15px; line-height: 1.8; margin-bottom: 30px; flex: 1;">
                    {{ Str::limit($item->description ?? 'لا يوجد وصف متاح لهذه الخدمة حالياً، يرجى التواصل مع المزود لمزيد من التفاصيل.', 120) }}
                </p>
                
                <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--surface-2); padding-top: 25px; gap: 15px;">
                    <div>
                        <span style="display: block; font-size: 12px; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">يبدأ من</span>
                        <span style="font-size: 24px; font-weight: 900; color: var(--primary);">{{ number_format($item->price, 0) }} <small style="font-size: 14px; font-weight: 400;">ر.ي</small></span>
                    </div>
                    <a href="{{ route("service.show", ["type" => $type, "id" => $item->id]) }}" class="btn" style="padding: 12px 25px; font-size: 15px;">
                        حجز الآن <i class="fas fa-arrow-left" style="margin-right: 12px; font-size: 12px;"></i>
                    </a>
                </div>
            </div>
        </div>
        @endforeach

        @if(count($items) == 0)
        <div style="grid-column: 1 / -1; padding: 120px 20px; text-align: center;">
            <div style="width: 100px; height: 100px; background: var(--surface-2); color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 30px; font-size: 40px;">
                <i class="fas fa-search"></i>
            </div>
            <h3 style="font-weight: 900; color: var(--secondary); font-size: 24px;">لا توجد خيارات متاحة حالياً</h3>
            <p style="color: var(--text-secondary); max-width: 400px; margin: 15px auto 40px;">نحن نعمل على إضافة المزيد من الخدمات الفاخرة قريباً. يرجى مراجعة تصنيفات أخرى.</p>
            <a href="{{ route('home') }}" class="btn">العودة للرئيسية</a>
        </div>
        @endif
    </div>
</div>
@endsection