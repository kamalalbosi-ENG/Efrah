@extends("layouts.provider")
@section("page_title", "المحافظ الإلكترونية")
@section("content")
<div class="card glass">
    <div class="flex-between mb-4">
        <div>
            <h3 style="margin:0; font-weight: 800;">إدارة وسائل استلام الأموال</h3>
            <p style="font-size: 13px; opacity: 0.6; margin-top: 5px;">أضف وسائل الدفع الخاصة بك ليتمكن العملاء من تحويل مبالغ الحجز إليك مباشرة</p>
        </div>
        <button class="btn" onclick="openModal('addWalletModal')">
            <i class="fas fa-plus-circle"></i> إضافة محفظة جديدة
        </button>
    </div>

    <div class="grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px;">
        @foreach($wallets as $wallet)
        <div class="card" style="margin-bottom: 0; background: linear-gradient(135deg, var(--surface-color) 0%, rgba(197, 160, 89, 0.05) 100%);">
            <div class="flex-between mb-4">
                <div style="background: var(--primary); color: white; padding: 5px 15px; border-radius: 50px; font-size: 12px; font-weight: 800;">
                    <i class="fas fa-wallet"></i> {{ $wallet->wallet_name }}
                </div>
                <form action="{{ route('provider.wallets.destroy', $wallet->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذه المحفظة؟')">
                    @csrf @method('DELETE')
                    <button type="submit" style="background: none; border: none; color: var(--danger); cursor: pointer; opacity: 0.6; transition: 0.2s;">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </form>
            </div>
            
            <div style="display: grid; gap: 15px;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="opacity: 0.6; font-size: 13px;">رقم الهاتف:</span>
                    <span style="font-weight: 800; font-family: monospace; font-size: 16px;">{{ $wallet->phone_number }}</span>
                </div>
                
                @if($wallet->account_number)
                <div style="display: flex; justify-content: space-between; align-items: center; background: rgba(0,0,0,0.05); padding: 10px; border-radius: 10px;">
                    <span style="opacity: 0.6; font-size: 13px;">رقم الحساب:</span>
                    <span style="font-weight: 800; color: var(--primary);">{{ $wallet->account_number }}</span>
                </div>
                @endif
                
                @if($wallet->point_number)
                <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px dashed var(--border-color); pt-3">
                    <span style="opacity: 0.6; font-size: 13px;">رقم النقطة:</span>
                    <span style="font-weight: 800;">{{ $wallet->point_number }}</span>
                </div>
                @endif
            </div>
        </div>
        @endforeach

        @if($wallets->isEmpty())
        <div style="grid-column: 1 / -1; padding: 60px; text-align: center; border: 2px dashed var(--border-color); border-radius: 20px; opacity: 0.5;">
            <i class="fas fa-wallet" style="font-size: 50px; margin-bottom: 20px;"></i>
            <h3>لا توجد محافظ مضافة حتى الآن</h3>
            <p>أضف محفظتك الأولى لتبدأ باستلام الطلبات</p>
        </div>
        @endif
    </div>
</div>

<!-- Add Wallet Modal -->
<div id="addWalletModal" class="modal">
    <div class="modal-content">
        <span class="close-modal" onclick="closeModal('addWalletModal')">&times;</span>
        <div style="text-align: center; margin-bottom: 30px;">
            <div style="width: 60px; height: 60px; background: rgba(197, 160, 89, 0.1); color: var(--primary); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 15px;">
                <i class="fas fa-plus"></i>
            </div>
            <h3 style="margin: 0; font-weight: 800;">إضافة وسيلة دفع جديدة</h3>
            <p style="font-size: 14px; opacity: 0.6; margin-top: 10px;">سيتم عرض هذه البيانات للعملاء بعد إرسال طلب الحجز</p>
        </div>
        
        <form action="{{ route('provider.wallets.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>اسم الشركة / المحفظة</label>
                <input type="text" name="wallet_name" class="form-control" placeholder="مثل: كريمي، يمن موبايل، الخ" required>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>رقم الهاتف</label>
                    <input type="text" name="phone_number" class="form-control" placeholder="777XXXXXX" required>
                </div>
                <div class="form-group">
                    <label>رقم الحساب (إن وجد)</label>
                    <input type="text" name="account_number" class="form-control" placeholder="رقم الحساب البنكي">
                </div>
            </div>

            <div class="form-group">
                <label>رقم النقطة (لمزودي خدمات الدفع)</label>
                <input type="text" name="point_number" class="form-control" placeholder="أدخل رقم النقطة إذا كنت تملكها">
            </div>
            
            <div style="display: flex; gap: 15px; margin-top: 20px;">
                <button type="button" class="btn btn-outline" onclick="closeModal('addWalletModal')" style="flex: 1;">إلغاء</button>
                <button type="submit" class="btn" style="flex: 2;">حفظ المحفظة</button>
            </div>
        </form>
    </div>
</div>
@endsection


