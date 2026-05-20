@extends("layouts.provider")
@section("page_title", "إدارة العروض والخدمات")
@section("content")
<div class="card glass">
    <div class="flex-between mb-4">
        <div>
            <h3 style="margin:0; font-weight: 800;">قائمة الخدمات المنشورة</h3>
            <p style="font-size: 13px; opacity: 0.6; margin-top: 5px;">تحكم في عروضك، عدل الأسعار، أو أضف خدمات جديدة لزيادة مبيعاتك</p>
        </div>
        <div style="position:relative;">
            <button class="btn" onclick="toggleAddDropdown()" id="addServiceTrigger">
                <i class="fas fa-plus-circle"></i> إضافة خدمة جديدة <i class="fas fa-chevron-down" style="font-size: 10px; margin-right: 5px;"></i>
            </button>
            <div id="typeSelect" class="dropdown-popover">
                <div class="dropdown-header">اختر تصنيف الخدمة</div>
                <div class="dropdown-grid">
                    <a href="{{ route('provider.services.create', 'halls') }}" class="dropdown-item">
                        <i class="fas fa-building"></i> <span>صالة أفراح</span>
                    </a>
                    <a href="{{ route('provider.services.create', 'koshas') }}" class="dropdown-item">
                        <i class="fas fa-wand-magic-sparkles"></i> <span>كوشة وإضاءة</span>
                    </a>
                    <a href="{{ route('provider.services.create', 'artists') }}" class="dropdown-item">
                        <i class="fas fa-microphone"></i> <span>فنانون وفرق موسيقية</span>
                    </a>
                    <a href="{{ route('provider.services.create', 'securities') }}" class="dropdown-item">
                        <i class="fas fa-shield-halved"></i> <span>حراسة وأمن</span>
                    </a>
                    <a href="{{ route('provider.services.create', 'meals') }}" class="dropdown-item">
                        <i class="fas fa-utensils"></i> <span>وجبات بوفيه</span>
                    </a>
                    <a href="{{ route('provider.services.create', 'photographies') }}" class="dropdown-item">
                        <i class="fas fa-camera"></i> <span>تصوير احترافي</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>المعاينة</th>
                    <th>الخدمة والعنوان</th>
                    <th>التصنيف</th>
                    <th>السعر الحالي</th>
                    <th style="text-align: center;">إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($services as $service)
                <tr>
                    <td>
                        <div class="img-wrapper" style="width: 70px; height: 50px; border-radius: 10px; overflow: hidden; background: var(--bg-color); border: 1px solid var(--border-color);">
                            @if($service->image)
                                <img src="{{ asset('storage/' . $service->image) }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <div style="display:flex; align-items:center; justify-content:center; height:100%; opacity:0.2;"><i class="fas fa-image"></i></div>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div style="font-weight: 800; font-size: 15px;">{{ $service->name }}</div>
                        <div style="font-size: 12px; opacity: 0.6;"><i class="fas fa-map-marker-alt" style="font-size: 10px;"></i> {{ $service->address }}</div>
                    </td>
                    <td>
                        <span class="badge" style="background: rgba(197, 160, 89, 0.1); color: var(--primary);">
                            @php
                                $types = ['halls'=>'صالة', 'koshas'=>'كوشة', 'artists'=>'فنانون وفرق موسيقية', 'securities'=>'حراسة', 'meals'=>'وجبة', 'photographies'=>'تصوير'];
                            @endphp
                            {{ $types[$service->type] ?? $service->type }}
                        </span>
                    </td>
                    <td>
                        <div style="color: var(--primary); font-weight: 700;">{{ number_format($service->price, 0) }} <small>ر.ي</small></div>
                    </td>
                    <td style="text-align: center;">
                        <div style="display: flex; gap: 8px; justify-content: center;">
                            <a href="{{ route('provider.services.edit', ['type' => $service->type, 'id' => $service->id]) }}" class="btn" style="background: var(--warning); padding: 8px 12px; font-size: 13px;">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('provider.services.delete', ['type' => $service->type, 'id' => $service->id]) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذه الخدمة؟')">
                                @csrf
                                <button type="submit" class="btn" style="background: var(--danger); padding: 8px 12px; font-size: 13px;">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
                @if(empty($services) || count($services) == 0)
                <tr>
                    <td colspan="5" class="text-center" style="padding: 60px; opacity: 0.5;">
                        <i class="fas fa-wand-magic-sparkles" style="font-size: 40px; display: block; margin-bottom: 15px;"></i>
                        لم تقم بنشر أي خدمات بعد. ابدأ الآن وأضف أول عرض لك!
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

<style>
    .dropdown-popover {
        display: none;
        position: absolute;
        left: 0;
        top: calc(100% + 15px);
        background: var(--surface-color);
        border: 1px solid var(--border-color);
        border-radius: 20px;
        width: 300px;
        z-index: 1000;
        box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        animation: popoverFadeIn 0.3s ease-out;
        padding: 20px;
    }
    
    .dropdown-popover.active { display: block; }
    
    .dropdown-header {
        font-size: 12px;
        font-weight: 800;
        color: var(--primary);
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--border-color);
    }
    
    .dropdown-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }
    
    .dropdown-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        padding: 15px 10px;
        border-radius: 12px;
        background: var(--bg-color);
        border: 1px solid var(--border-color);
        transition: 0.3s;
        text-decoration: none;
        color: var(--text-primary);
    }
    
    .dropdown-item i { font-size: 18px; color: var(--primary); }
    .dropdown-item span { font-size: 13px; font-weight: 600; }
    
    .dropdown-item:hover {
        background: var(--primary);
        border-color: var(--primary);
        color: white;
        transform: translateY(-3px);
    }
    .dropdown-item:hover i { color: white; }
    
    @keyframes popoverFadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<script>
    function toggleAddDropdown() {
        document.getElementById('typeSelect').classList.toggle('active');
    }
    
    window.onclick = function(event) {
        if (!event.target.closest('#addServiceTrigger') && !event.target.closest('.dropdown-popover')) {
            document.getElementById('typeSelect').classList.remove('active');
        }
    }
</script>
@endsection


