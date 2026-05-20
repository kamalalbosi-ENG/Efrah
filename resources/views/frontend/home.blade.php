@extends("layouts.app")
@section("content")

<!-- Hero Section -->
<div class="hero-section" style="padding: 100px 30px; text-align: center; margin-bottom: 80px; position: relative; border-radius: 40px; overflow: hidden; border: 1px solid var(--border-color);">
    <div style="position: absolute; top: 0; right: 0; width: 300px; height: 300px; background: radial-gradient(circle, rgba(186, 154, 116, 0.1) 0%, transparent 70%); filter: blur(50px);"></div>
    <div style="position: relative; z-index: 1;">
        <div style="display: flex; justify-content: center; margin-bottom: 30px;">
            <div style="padding: 10px 25px; background: var(--surface-color); border-radius: 50px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border: 1px solid var(--border-color); font-size: 14px; font-weight: 700; color: var(--primary); display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-sparkles"></i> نعتني بأدق التفاصيل لمناسباتكم
            </div>
        </div>
        <h1 style="font-size: clamp(36px, 8vw, 72px); font-weight: 900; color: var(--secondary); margin-bottom: 25px; line-height: 1.1;">أفـرح معـنا..<br><span style="color: var(--primary);">منصة الفخامة الأولى</span></h1>
        <p style="font-size: clamp(17px, 2vw, 22px); color: var(--text-secondary); max-width: 800px; margin: 0 auto 50px; line-height: 1.8; font-weight: 400;">الخيار الأول والراقي لتنظيم وإقامة أرقى حفلات الزفاف والمناسبات في اليمن. نجمع لك نخبة مزودي الخدمات في مكان واحد بلمسة من الرقي.</p>
        <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
            <a href="#categories" class="btn" style="padding: 18px 50px; font-size: 18px;">ابدأ التخطيط الآن <i class="fas fa-chevron-left" style="margin-right: 15px;"></i></a>
            <a href="{{ route('register') }}" class="btn btn-outline" style="padding: 18px 50px; font-size: 18px; border: 1px solid var(--border-color);">كن شريكاً لنا</a>
        </div>
    </div>
</div>

<div id="categories" style="margin-bottom: 120px; padding: 0 10px;">
    <div style="text-align: center; margin-bottom: 60px;">
        <span style="color: var(--primary); font-weight: 800; font-size: 14px; text-transform: uppercase; letter-spacing: 2px;">اكتشف مجموعتنا</span>
        <h2 style="font-weight: 900; font-size: 42px; margin: 10px 0; color: var(--secondary);">خدماتنا المتماشية مع ذوقك</h2>
        <div style="width: 60px; height: 3px; background: var(--primary); margin: 20px auto; border-radius: 10px;"></div>
    </div>

    <div class="grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 35px;">
        @php
        $cats = [
            ['id' => 'hall', 'name' => 'قاعات الأفراح', 'icon' => 'fa-landmark', 'img' => 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&q=80&w=800', 'desc' => 'أرقى صالات الزفاف والمؤتمرات المجهزة بأحدث التقنيات'],
            ['id' => 'kosha', 'name' => 'الكوش والإضاءة', 'icon' => 'fa-wand-magic-sparkles', 'img' => 'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&q=80&w=800', 'desc' => 'تصاميم إبداعية للكوش وتنسيقات زهور فريدة لكل مناسبة'],
            ['id' => 'artist', 'name' => 'الفنانون والفرق الموسيقية', 'icon' => 'fa-microphone-lines', 'img' => asset('images/musical_artists.png'), 'desc' => 'مجموعة من ألمع النجوم والفرق الموسيقية لإحياء ليلتكم'],
            ['id' => 'security', 'name' => 'الأمن والحراسة', 'icon' => 'fa-shield-halved', 'img' => 'https://images.unsplash.com/photo-1582139329536-e7284fece509?auto=format&fit=crop&q=80&w=800', 'desc' => 'فرق أمنية محترفة لضمان سلامة وخصوصية ضيوفكم'],
            ['id' => 'meal', 'name' => 'الوجبات والبوفيه', 'icon' => 'fa-utensils', 'img' => 'https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&q=80&w=800', 'desc' => 'أشهى المأكولات اليمنية والعالمية مقدمة بأعلى معايير الجودة'],
            ['id' => 'photography', 'name' => 'التصوير الاحترافي', 'icon' => 'fa-camera-retro', 'img' => 'https://images.unsplash.com/photo-1537633552985-df8429e8048b?auto=format&fit=crop&q=80&w=800', 'desc' => 'توثيق أجمل لحظات العمر بعدسات أفضل المصورين'],
        ];
        @endphp

        @foreach($cats as $cat)
        <a href="{{ route('service.list', $cat['id']) }}" class="card" style="padding: 0; overflow: hidden; display: flex; flex-direction: column; height: 100%; border: 1px solid var(--border-color); box-shadow: var(--card-shadow); background: var(--surface-color);">
            <div style="height: 250px; background: url('{{ $cat['img'] }}') center/cover; position: relative;">
                <div style="width: 100%; height: 100%; background: linear-gradient(to bottom, transparent 20%, rgba(18, 68, 104, 0.7)); display: flex; align-items: flex-end; padding: 30px;">
                    <div style="display: flex; align-items: center; gap: 15px; color: white;">
                        <div style="width: 50px; height: 50px; background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 22px; color: var(--primary-light);">
                            <i class="fas {{ $cat['icon'] }}"></i>
                        </div>
                        <h3 style="margin: 0; font-weight: 800; font-size: 24px; text-shadow: 0 2px 4px rgba(0,0,0,0.3);">{{ $cat['name'] }}</h3>
                    </div>
                </div>
            </div>
            <div style="padding: 30px; flex: 1; display: flex; flex-direction: column;">
                <p style="color: var(--text-secondary); font-size: 16px; line-height: 1.8; margin-bottom: 30px; flex: 1;">{{ $cat['desc'] }}</p>
                <div style="display: flex; align-items: center; justify-content: space-between; padding-top: 20px; border-top: 1px solid var(--border-color); color: var(--primary); font-weight: 800; font-size: 15px;">
                    <span>استعراض الخيارات</span>
                    <i class="fas fa-arrow-left"></i>
                </div>
            </div>
        </a>
        @endforeach

    </div>
</div>

@endsection