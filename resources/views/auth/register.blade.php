@extends("layouts.app")
@section("content")
<div class="auth-wrapper">
    <div class="card auth-card glass">
        <h2 class="text-center mb-4">انضم إلى أفرح معنا</h2>
        <div style="text-align:center; margin-bottom: 30px; opacity:0.7;">ابدأ رحلتك في تنظيم وإدارة المناسبات بأفضل الأدوات</div>
        
        <div class="step-indicator">
            <div class="step-dot active" id="dot1">1</div>
            <div style="flex-grow:1; height:2px; background:var(--border-color); margin: 17px 10px;"></div>
            <div class="step-dot" id="dot2">2</div>
            <div style="flex-grow:1; height:2px; background:var(--border-color); margin: 17px 10px;"></div>
            <div class="step-dot" id="dot3">3</div>
        </div>

        @if($errors->any())
            <div class="alert alert-danger" style="background: rgba(220, 38, 38, 0.1); color: #dc2626; padding: 15px; border-radius: 12px; margin-bottom: 20px; border: 1px solid rgba(220, 38, 38, 0.2); font-size: 14px;">
                <ul style="margin: 0; padding-right: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="multiStepForm" action="{{ route("register") }}" method="POST">
            @csrf
            
            <div id="step1" class="step-content">
                <div class="form-group">
                    <label>نوع الحساب</label>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
                        <label class="selectable-card" id="label-user">
                            <input type="radio" name="user_type" value="user" checked onchange="handleTypeChange('user')"> 
                            <i class="fas fa-user"></i>
                            <span>مستخدم عادي</span>
                        </label>
                        <label class="selectable-card" id="label-provider">
                            <input type="radio" name="user_type" value="provider" onchange="handleTypeChange('provider')"> 
                            <i class="fas fa-handshake"></i>
                            <span>مزود خدمة</span>
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label>الاسم الكامل</label>
                    <input type="text" name="name" class="form-control" placeholder="أدخل اسمك بالكامل" value="{{ old('name') }}" required>
                </div>
                <div class="form-group">
                    <label>البريد الإلكتروني</label>
                    <input type="email" name="email" class="form-control" placeholder="example@email.com" value="{{ old('email') }}" required>
                </div>
                <div class="form-group">
                    <label>كلمة المرور</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <div class="form-group">
                    <label>تأكيد كلمة المرور</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
                </div>
                
                <button type="button" class="btn" onclick="nextStep()" style="width: 100%;" id="nextBtn">المتابعة</button>
                <button type="submit" class="btn" style="width: 100%; display: none;" id="submitBtn">إنشاء الحساب</button>
            </div>

            <div id="step2" class="step-content" style="display: none;">
                <h4 class="mb-4 text-center">ما هي الخدمات التي تقدمها؟</h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    @php
                        $availableServices = [
                            'halls' => ['label' => 'الصالات', 'icon' => 'fa-building'],
                            'koshas' => ['label' => 'الكوشات', 'icon' => 'fa-wand-magic-sparkles'],
                            'artists' => ['label' => 'الفنانون والفرق الموسيقية', 'icon' => 'fa-microphone'],
                            'securities' => ['label' => 'الأمن والحراسة', 'icon' => 'fa-shield-halved'],
                            'meals' => ['label' => 'الوجبات', 'icon' => 'fa-utensils'],
                            'photographies' => ['label' => 'التصوير', 'icon' => 'fa-camera']
                        ];
                    @endphp
                    @foreach($availableServices as $key => $data)
                        <label class="selection-item">
                            <input type="checkbox" name="selected_services[]" value="{{ $key }}">
                            <i class="fas {{ $data['icon'] }}"></i>
                            <span>{{ $data['label'] }}</span>
                        </label>
                    @endforeach
                </div>
                <div style="display: flex; gap: 15px; margin-top: 30px;">
                    <button type="button" class="btn btn-outline" onclick="prevStep()" style="flex: 1;">السابق</button>
                    <button type="button" class="btn" onclick="nextStep()" style="flex: 1;">التالي</button>
                </div>
            </div>

            <div id="step3" class="step-content" style="display: none;">
                <h4 class="mb-4 text-center">الهوية التجارية</h4>
                <div class="form-group">
                    <label>اسم العلامة التجارية / المشروع</label>
                    <input type="text" name="business_name" class="form-control" placeholder="مثال: قاعة النخبة للمناسبات" value="{{ old('business_name') }}">
                </div>
                <div class="form-group" style="background: rgba(197, 160, 89, 0.05); padding: 15px; border-radius: 12px; border: 1px dashed var(--primary);">
                    <div style="font-size: 13px; opacity: 0.8;">
                        <i class="fas fa-info-circle"></i> بمجرد التسجيل، ستتمكن من إضافة عروضك وإدارة حجوزاتك من لوحة التحكم الخاصة بك.
                    </div>
                </div>
                <div style="display: flex; gap: 15px; margin-top: 30px;">
                    <button type="button" class="btn btn-outline" onclick="prevStep()" style="flex: 1;">السابق</button>
                    <button type="submit" class="btn" style="flex: 1;">إكمال التسجيل</button>
                </div>
            </div>

            <div class="text-center mt-4 pt-3" style="border-top:1px solid var(--border-color);">
                <a href="{{ route("login") }}" style="font-weight:700; color:var(--primary);">لديك حساب بالفعل؟ سجل دخولك الآن</a>
            </div>
        </form>
    </div>
</div>

<style>
    .selectable-card {
        border: 2px solid var(--border-color);
        padding: 20px;
        border-radius: 16px;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        transition: 0.3s;
    }
    .selectable-card:has(input:checked) {
        border-color: var(--primary);
        background: rgba(197, 160, 89, 0.05);
    }
    .selectable-card input { display: none; }
    .selectable-card i { font-size: 24px; color: var(--text-secondary); }
    .selectable-card:has(input:checked) i { color: var(--primary); }

    .selection-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 15px;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        cursor: pointer;
        transition: 0.2s;
        font-size: 14px;
        font-weight: 600;
    }
    .selection-item:has(input:checked) {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }
    .selection-item input { display: none; }
</style>

<script>
    let currentStep = 1;
    const steps = ['step1', 'step2', 'step3'];

    function handleTypeChange(type) {
        const nextBtn = document.getElementById('nextBtn');
        const submitBtn = document.getElementById('submitBtn');
        const dots = document.querySelectorAll('.step-dot');
        
        if (type === 'user') {
            nextBtn.style.display = 'none';
            submitBtn.style.display = 'block';
        } else {
            nextBtn.style.display = 'block';
            submitBtn.style.display = 'none';
        }
    }

    function updateDots() {
        document.querySelectorAll('.step-dot').forEach((dot, index) => {
            if (index + 1 <= currentStep) {
                dot.classList.add('active');
            } else {
                dot.classList.remove('active');
            }
        });
    }

    function nextStep() {
        if (currentStep < 3) {
            document.getElementById(steps[currentStep-1]).style.display = 'none';
            currentStep++;
            document.getElementById(steps[currentStep-1]).style.display = 'block';
            updateDots();
        }
    }

    function prevStep() {
        if (currentStep > 1) {
            document.getElementById(steps[currentStep-1]).style.display = 'none';
            currentStep--;
            document.getElementById(steps[currentStep-1]).style.display = 'block';
            updateDots();
        }
    }
    
    document.addEventListener('DOMContentLoaded', () => handleTypeChange('user'));
</script>
@endsection

