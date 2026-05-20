<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index() { return view("frontend.home"); }
    
    public function service($type) {
        $models = ["hall"=>"\App\Models\Hall", "kosha"=>"\App\Models\Kosha", "artist"=>"\App\Models\Artist", "security"=>"\App\Models\Security", "meal"=>"\App\Models\Meal", "photography"=>"\App\Models\Photography"];
        $items = $models[$type]::all();
        return view("frontend.service_list", compact("items", "type"));
    }

    public function show($type, $id) {
        $models = ["hall"=>"\App\Models\Hall", "kosha"=>"\App\Models\Kosha", "artist"=>"\App\Models\Artist", "security"=>"\App\Models\Security", "meal"=>"\App\Models\Meal", "photography"=>"\App\Models\Photography"];
        $item = $models[$type]::findOrFail($id);
        
        // Fetch provider wallets
        $wallets = \App\Models\Wallet::where('user_id', $item->user_id)->get();
        
        return view("frontend.service_show", compact("item", "type", "wallets"));
    }

    public function book(Request $request, $type, $id) {
        $data = $request->validate([
            "customer_name"=>"required|string", 
            "phone"=>"required|string", 
            "email"=>"required|email", 
            "booking_date"=>"required|date", 
            "occasion_type"=>"required|string", 
            "gender"=>"required|string", 
            "notes"=>"nullable|string",
            "paid_amount"=>"required|numeric",
            "payment_receipt"=>"required|image|max:5120" // Max 5MB
        ]);
        
        $tableName = $this->translateType($type);
        $service = \DB::table($tableName)->where('id', $id)->first();
        $providerId = $service->user_id;

        // Minimum 20% check
        $minAmount = $service->price * 0.20;
        if ($request->paid_amount < $minAmount) {
            return back()->withErrors(['paid_amount' => 'عذراً، يجب أن يكون مبلغ العربون على الأقل 20% من قيمة الخدمة ('.number_format($minAmount).' ر.ي)'])->withInput();
        }

        // Upload receipt
        $path = $request->file('payment_receipt')->store('receipts', 'public');

        $data["user_id"] = \Auth::id();
        $data["provider_id"] = $providerId;
        $data["service_type"] = $tableName;
        $data["service_id"] = $id;
        $data["payment_receipt"] = $path;
        $data["payment_status"] = 'pending_verification';
        $data["status"] = 'pending';
        
        \App\Models\Booking::create($data);
        
        return redirect()->route('user.bookings')->with("success", "تم إرسال طلب الحجز وإيصال التحويل بنجاح. سيقوم المزود بمراجعته قريباً.");
    }



    public function userBookings() {
        $bookings = \App\Models\Booking::where('user_id', \Auth::id())->latest()->get();
        // Attach service names and provider info
        foreach ($bookings as $booking) {
            $type = $booking->service_type;
            $map = ["hall"=>"halls", "kosha"=>"koshas", "artist"=>"artists", "security"=>"securities", "meal"=>"meals", "photography"=>"photographies"];
            $tableName = $map[$type] ?? $type;
            
            $service = \DB::table($tableName)->where('id', $booking->service_id)->first();
            $booking->service_name = $service->name ?? 'خدمة غير معروفة';
            $booking->service_price = $service->price ?? 0;
            $booking->provider_phone = $service->phone ?? 'غير متوفر';
            $booking->provider_name = \App\Models\User::where('id', $booking->provider_id)->value('name') ?? 'مدير النظام';
        }

        return view('frontend.partials.bookings_list', compact('bookings'));
    }

    private function translateType($type) {
        $map = ["hall"=>"halls", "kosha"=>"koshas", "artist"=>"artists", "security"=>"securities", "meal"=>"meals", "photography"=>"photographies"];
        return $map[$type] ?? $type;
    }
}