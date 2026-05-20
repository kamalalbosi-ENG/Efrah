@extends("layouts.admin")
@section("page_title", "المحافظ الإلكترونية")
@section("content")
<div class="card glass">
    <div class="flex-between mb-4">
        <div>
            <h3 style="margin:0; font-weight: 800;">إدارة وسائل الدفع للمزودين</h3>
            <p style="font-size: 13px; opacity: 0.6; margin-top: 5px;">مراقبة ومراجعة المحافظ الإلكترونية المضافة من قبل مزودي الخدمة</p>
        </div>
        <button class="btn" onclick="openModal('addWalletModal')">
            <i class="fas fa-plus-circle"></i> إضافة محفظة لي
        </button>
    </div>

    @if($admin_wallets->isNotEmpty())
    <div style="margin-bottom: 30px; padding: 20px; background: rgba(197, 160, 89, 0.05); border-radius: 15px; border: 1px dashed var(--primary);">
        <h4 style="margin-top: 0; margin-bottom: 15px; font-weight: 800; color: var(--primary);">محافظي الخاصة (منشوراتي)</h4>
        <div class="grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 15px;">
            @foreach($admin_wallets as $wallet)
            <div class="card" style="margin: 0; padding: 15px; background: var(--surface-color);">
                <div class="flex-between">
                    <span style="font-weight: 800;">{{ $wallet->wallet_name }}</span>
                    <form action="{{ route('admin.wallets.destroy', $wallet->id) }}" method="POST" onsubmit="return confirm('حذف؟')">
                        @csrf @method('DELETE')
                        <button type="submit" style="background:none; border:none; color:var(--danger); cursor:pointer;"><i class="fas fa-trash-alt"></i></button>
                    </form>
                </div>
                <div style="font-family: monospace; margin-top: 10px; font-size: 15px;">{{ $wallet->phone_number }}</div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>مزود الخدمة</th>
                    <th>نوع المحفظة</th>
                    <th>رقم التواصل</th>
                    <th>رقم الحساب / النقطة</th>
                    <th>تاريخ التسجيل</th>
                    <th style="text-align: center;">الحالة</th>
                </tr>
            </thead>
            <tbody>
                @foreach($wallets as $wallet)
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 40px; height: 40px; background: rgba(197, 160, 89, 0.1); color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800;">
                                {{ mb_substr($wallet->user->business_name ?? $wallet->user->name, 0, 1) }}
                            </div>
                            <div>
                                <div style="font-weight: 700;">{{ $wallet->user->business_name ?? $wallet->user->name }}</div>
                                <div style="font-size: 12px; opacity: 0.6;">{{ $wallet->user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge" style="background: rgba(197, 160, 89, 0.1); color: var(--primary); font-weight: 700;">
                            <i class="fas fa-wallet"></i> {{ $wallet->wallet_name }}
                        </span>
                    </td>
                    <td style="font-family: monospace; font-size: 15px;">{{ $wallet->phone_number }}</td>
                    <td>
                        @if($wallet->account_number)
                            <div style="font-size: 14px;">حساب: <span style="font-weight: 700;">{{ $wallet->account_number }}</span></div>
                        @endif
                        @if($wallet->point_number)
                            <div style="font-size: 14px;">نقطة: <span style="font-weight: 700;">{{ $wallet->point_number }}</span></div>
                        @endif
                        @if(!$wallet->account_number && !$wallet->point_number)
                            <span style="opacity: 0.3;">غير متوفر</span>
                        @endif
                    </td>
                    <td style="font-size: 13px; opacity: 0.7;">{{ $wallet->created_at->format('Y-m-d') }}</td>
                    <td style="text-align: center;">
                        <span class="badge badge-success">نشط</span>
                    </td>
                </tr>
                @endforeach
                @if($wallets->isEmpty())
                <tr>
                    <td colspan="6" class="text-center" style="padding: 50px; opacity: 0.5;">
                        <i class="fas fa-folder-open" style="font-size: 40px; display: block; margin-bottom: 10px;"></i>
                        لا توجد محافظ مضافة حالياً
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

<!-- Add Wallet Modal -->
<div id="addWalletModal" class="modal">
    <div class="modal-content" style="max-width: 500px;">
        <span class="close-modal" onclick="closeModal('addWalletModal')">&times;</span>
        <div style="text-align: center; margin-bottom: 30px;">
            <h3 style="margin: 0; font-weight: 800;">إضافة محفظة إلكترونية جديدة</h3>
            <p style="font-size: 14px; opacity: 0.6; margin-top: 10px;">أضف محفظتك الخاصة لتتمكن من استلام مبالغ الحجز لخدماتك</p>
        </div>
        
        <form action="{{ route('admin.wallets.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>اسم المحفظة / الشركة</label>
                <input type="text" name="wallet_name" class="form-control" placeholder="مثل: كريمي، يمن موبايل" required>
            </div>
            <div class="form-group">
                <label>رقم الهاتف</label>
                <input type="text" name="phone_number" class="form-control" placeholder="777XXXXXX" required>
            </div>
            <div class="form-group">
                <label>رقم الحساب (اختياري)</label>
                <input type="text" name="account_number" class="form-control">
            </div>
            <button type="submit" class="btn" style="width: 100%; margin-top: 10px;">حفظ المحفظة</button>
        </form>
    </div>
</div>
@endsection
