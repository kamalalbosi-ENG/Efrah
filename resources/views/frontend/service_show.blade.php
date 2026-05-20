@extends("layouts.app")
@section("content")
<div class="container" style="margin-top: 40px; margin-bottom: 120px;">
    @if(session("success")) <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session("success") }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> {{ $errors->first() }}</div> @endif

    <div class="grid-2" style="align-items: start; grid-template-columns: 1.6fr 1.1fr; gap: 40px;">
        
        <!-- Left Column: Service Details -->
        <div style="display: flex; flex-direction: column; gap: 30px;">
            <div class="card" style="padding: 0; overflow: hidden; border: 1px solid var(--border-color); box-shadow: var(--luxury-shadow);">
                <div style="position: relative; height: 500px;">
                    @if($item->image)
                        <img src="{{ asset("storage/".$item->image) }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <div style="width: 100%; height: 100%; background: var(--surface-2); display: flex; align-items: center; justify-content: center; color: var(--primary); opacity: 0.3;">
                            <i class="fas fa-image" style="font-size: 80px;"></i>
                        </div>
                    @endif
                    <div style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(18, 68, 104, 0.95), transparent 60%); display: flex; align-items: flex-end; padding: 50px;">
                        <div style="width: 100%;">
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px;">
                                <span style="background: var(--primary); color: white; padding: 6px 16px; border-radius: 50px; font-size: 13px; font-weight: 800;">
                                    @php $types = ['hall'=>'صالة أفراح', 'kosha'=>'كوشة وإضاءة', 'artist'=>'فنان / فرقة', 'security'=>'أمن وحراسة', 'meal'=>'وجبات بوفيه', 'photography'=>'تصوير']; @endphp
                                    {{ $types[$type] ?? $type }}
                                </span>
                                <span style="background: rgba(255,255,255,0.2); backdrop-filter: blur(5px); color: white; padding: 6px 16px; border-radius: 50px; font-size: 13px; font-weight: 700;">
                                    <i class="fas fa-star" style="color: gold; margin-left: 5px;"></i> خدمات مميزة
                                </span>
                            </div>
                            <h1 style="font-size: 42px; font-weight: 900; color: white; margin: 0 0 15px 0; line-height: 1.2;">{{ $item->name }}</h1>
                            <div style="display: flex; gap: 30px; color: rgba(255,255,255,0.8); font-size: 15px;">
                                <span><i class="fas fa-map-marker-alt" style="color: var(--primary); margin-left: 10px;"></i> {{ $item->address }}</span>
                                <span><i class="fas fa-phone" style="color: var(--primary); margin-left: 10px;"></i> {{ $item->phone }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div style="padding: 40px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; background: var(--bg-color); padding: 25px 35px; border-radius: 20px; border: 1px solid var(--border-color);">
                        <div>
                            <span style="display:block; font-size: 13px; color: var(--text-muted); font-weight: 700; text-transform: uppercase; margin-bottom: 5px;">السعر الأساسي يبدأ من</span>
                            <span style="font-size: 36px; font-weight: 900; color: var(--secondary);">{{ number_format($item->price, 0) }} <small style="font-size: 16px; font-weight: 400;">ر.ي</small></span>
                        </div>
                        @if($type == "photography")
                        <div style="text-align: left; padding-right: 35px; border-right: 2px solid var(--border-color);">
                            <span style="display:block; font-size: 13px; color: var(--text-muted); font-weight: 700; text-transform: uppercase; margin-bottom: 5px;">نوع التغطية</span>
                            <span style="font-size: 22px; font-weight: 800; color: var(--primary);">{{ $item->type_of_photography }}</span>
                        </div>
                        @endif
                    </div>

                    <div style="margin-bottom: 45px;">
                        <h3 style="font-weight: 900; margin-bottom: 20px; font-size: 22px; color: var(--secondary); display: flex; align-items: center; gap: 15px;">
                            <span style="width: 30px; height: 3px; background: var(--primary); border-radius: 5px;"></span> تفاصيل الخدمة
                        </h3>
                        <p style="font-size: 17px; line-height: 2; color: var(--text-primary); opacity: 0.9;">
                            {{ $item->details ?? $item->description ?? 'لا يوجد وصف تفصيلي متاح حالياً. يرجى التواصل مع المزود لمزيد من المعلومات حول هذه الخدمة والعروض المتاحة.' }}
                        </p>
                    </div>

                    @php $provider = \App\Models\User::find($item->user_id); @endphp
                    <div style="background: var(--surface-2); padding: 30px; border-radius: 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 20px;">
                        <div style="display: flex; align-items: center; gap: 20px;">
                            <div style="width: 65px; height: 65px; background: var(--surface-color); border: 1px solid var(--border-color); color: var(--primary); border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 26px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                                <i class="fas fa-user-tie"></i>
                            </div>
                            <div>
                                <div style="font-size: 13px; color: var(--text-muted); font-weight: 600;">بواسطة المزود المعتمد</div>
                                <div style="font-weight: 900; font-size: 18px; color: var(--secondary);">{{ $provider ? $provider->name : 'إدارة النظام' }}</div>
                            </div>
                        </div>
                        <div style="background: rgba(186, 154, 116, 0.1); padding: 8px 20px; border-radius: 50px; font-size: 13px; font-weight: 700; color: var(--primary);">
                            <i class="fas fa-check-decagram"></i> مزود موثوق
                        </div>
                    </div>
                </div>
            </div>

            <!-- Important Info -->
            <div class="card" style="padding: 35px; background: var(--secondary); border: none; color: var(--primary-light);">
                <div style="display: flex; align-items: flex-start; gap: 25px;">
                    <div style="font-size: 35px; color: var(--primary-light);">
                        <i class="fas fa-circle-info"></i>
                    </div>
                    <div>
                        <h4 style="font-weight: 900; font-size: 20px; margin: 0 0 10px 0; color: var(--primary-light);">ملاحظات هامة حول الحجز</h4>
                        <p style="font-size: 15px; line-height: 1.8; opacity: 0.8; margin: 0;">يتم تأكيد الحجز فوراً بعد مراجعة إيصال الحوالة من قبل المزود. القيمة المعروضة هي "سعر ابتدائي" وقد تختلف بناءً على طلبات التخصيص الإضافية التي ستتم مناقشتها لاحقاً.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Booking Form and Wallets -->
        <div style="display: flex; flex-direction: column; gap: 30px; position: sticky; top: 120px;">
            
            <!-- Booking Form Card -->
            <div class="card" style="padding: 40px; box-shadow: var(--luxury-shadow); border: 2px solid var(--primary-light); background: var(--surface-color);">
                <div style="text-align: center; margin-bottom: 40px;">
                    <div style="width: 70px; height: 70px; background: var(--primary-light); color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 30px;">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h2 style="font-weight: 900; font-size: 26px; color: var(--secondary); margin: 0;">تفاصيل طلب الحجز</h2>
                    <p style="color: var(--text-muted); font-size: 14px; margin-top: 5px;">يرجى تزويدنا بالبيانات بدقة لخدمتكم بشكل أفضل</p>
                </div>

                @auth
                    <form action="{{ route("service.book", ["type"=>$type, "id"=>$item->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label><i class="fas fa-user-edit"></i> الاسم الكامل لصاحب المناسبة</label>
                            <input type="text" name="customer_name" class="form-control" required value="{{ Auth::user()->name }}" placeholder="أدخل الاسم">
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-phone-volume"></i> رقم التواصل (واتساب)</label>
                            <input type="text" name="phone" class="form-control" required placeholder="777XXXXXX">
                        </div>

                        <div class="grid" style="display: grid; grid-template-columns: 1fr; gap: 0;">
                            <div class="form-group">
                                <label><i class="fas fa-envelope-open-text"></i> البريد الإلكتروني</label>
                                <input type="email" name="email" class="form-control" required value="{{ Auth::user()->email }}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label><i class="fas fa-calendar-day"></i> موعد المناسبة المطلوب</label>
                            <input type="date" name="booking_date" class="form-control" required min="{{ date('Y-m-d') }}">
                        </div>

                        <div class="grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <div class="form-group">
                                <label><i class="fas fa-cake-candles"></i> النوع</label>
                                <input type="text" name="occasion_type" class="form-control" required placeholder="عرس، ملكة..">
                            </div>
                            <div class="form-group">
                                <label><i class="fas fa-users-viewfinder"></i> الفئة</label>
                                <select name="gender" class="form-control" required>
                                    <option value="male">رجال</option>
                                    <option value="female">نساء</option>
                                    <option value="mixed">عائلي</option>
                                </select>
                            </div>
                        </div>

                        <div style="margin: 30px 0; padding: 30px; background: var(--surface-2); border: 2px dashed var(--primary); border-radius: 20px;">
                            <h4 style="margin: 0 0 20px 0; color: var(--secondary); font-weight: 900; font-size: 16px; display: flex; align-items: center; gap: 10px;">
                                <i class="fas fa-receipt" style="color: var(--primary);"></i> تأكيد العربون المالي
                            </h4>
                            
                            <div class="form-group">
                                <label style="font-size: 13px;">المبلغ المحول (ر.ي)</label>
                                <input type="number" name="paid_amount" class="form-control" required placeholder="0.00" style="font-size: 20px; font-weight: 800; border-color: var(--primary-light);">
                                <div style="display: flex; justify-content: space-between; margin-top: 8px;">
                                    <small style="color: var(--text-muted);">عربون الحجز (20%):</small>
                                    <strong style="color: var(--secondary); font-size: 13px;">{{ number_format($item->price * 0.2, 0) }} ر.ي</strong>
                                </div>
                            </div>

                            <div class="form-group" style="margin-bottom: 0;">
                                <label style="font-size: 13px;">تحميل صورة الإيصال</label>
                                <div style="position: relative;">
                                    <input type="file" name="payment_receipt" class="form-control" required accept="image/*" style="opacity: 0; position: absolute; inset: 0; z-index: 2; cursor: pointer;">
                                    <div style="background: var(--surface-color); border: 1px solid var(--border-color); padding: 15px; border-radius: 12px; text-align: center; color: var(--text-muted); font-size: 14px; display: flex; align-items: center; justify-content: center; gap: 10px;">
                                        <i class="fas fa-cloud-upload-alt" style="font-size: 20px; color: var(--primary);"></i> انقر لاختيار الصورة
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label><i class="fas fa-pen-nib"></i> ملاحظات أو إضافات خاصة</label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="أدخل تفاصيل إضافية.."></textarea>
                        </div>

                        <button type="submit" class="btn" style="width: 100%; padding: 18px; font-size: 18px; margin-top: 15px;">
                            إرسال الطلب الآن <i class="fas fa-paper-plane" style="margin-right: 15px;"></i>
                        </button>
                    </form>
                @else
                    <div style="text-align: center; padding: 40px 0; background: var(--surface-2); border-radius: 20px; border: 1px solid var(--border-color);">
                        <i class="fas fa-lock" style="font-size: 45px; color: var(--primary); margin-bottom: 25px;"></i>
                        <h4 style="font-weight: 900; color: var(--secondary);">تسجيل الدخول مطلوب</h4>
                        <p style="color: var(--text-muted); font-size: 14px; max-width: 250px; margin: 10px auto 30px;">يرجى تسجيل الدخول لتتمكن من إتمام عملية الحجز ومتابعة حالة طلبكم</p>
                        <div style="display: grid; gap: 12px; padding: 0 40px;">
                            <a href="{{ route("login") }}" class="btn">دخول</a>
                            <a href="{{ route("register") }}" class="btn btn-outline">إنشاء حساب</a>
                        </div>
                    </div>
                @endauth
            </div>

            <!-- Wallets Info Card -->
            <div class="card" style="padding: 30px; background: white; border: 1px solid var(--border-color); border-top: 4px solid var(--primary);">
                <h3 style="font-weight: 900; font-size: 18px; color: var(--secondary); margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-money-bill-transfer" style="color: var(--primary);"></i> قنوات التحويل المتاحة
                </h3>
                <div style="display: grid; gap: 15px;">
                    @forelse($wallets as $wallet)
                        <div style="padding: 18px; border-radius: 16px; border: 1px solid var(--surface-2); background: var(--bg-color); position: relative; overflow: hidden;">
                            <div style="position: absolute; left: 0; top: 0; width: 4px; height: 100%; background: var(--primary);"></div>
                            <div style="font-size: 11px; color: var(--text-muted); font-weight: 800; text-transform: uppercase;">{{ $wallet->wallet_name }}</div>
                            <div style="font-weight: 900; font-size: 18px; color: var(--secondary); margin: 6px 0; letter-spacing: 1px;">{{ $wallet->account_number ?? $wallet->phone_number }}</div>
                            @if($wallet->point_number)
                                <div style="font-size: 12px; color: var(--primary); font-weight: 700;">رقم النقطة: <span style="font-family: monospace;">{{ $wallet->point_number }}</span></div>
                            @endif
                        </div>
                    @empty
                        <div style="text-align: center; padding: 30px; color: var(--text-muted); border: 2px dashed var(--border-color); border-radius: 16px;">
                            <i class="fas fa-info-circle" style="font-size: 25px; margin-bottom: 10px;"></i>
                            <p style="font-size: 13px; margin: 0;">تواصل معنا للحصول على تفاصيل التحويل</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</div>
@endsection