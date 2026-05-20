<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Booking;

class AdminBookingController extends Controller
{
    public function index() { 
        $bookings = Booking::orderBy("created_at", "desc")->get(); 
        return view("admin.bookings.index", compact("bookings")); 
    }
    public function show($id) { 
        $booking = Booking::findOrFail($id); 
        return view("admin.bookings.show", compact("booking")); 
    }
    public function update(Request $request, $id) { 
        $booking = Booking::findOrFail($id); 
        $booking->status = $request->status; 
        $booking->save(); 
        return back()->with("success", "تم تحديث حالة التنفيذ"); 
    }
    public function updatePaymentStatus(Request $request, $id) {
        $booking = Booking::findOrFail($id);
        $booking->payment_status = $request->payment_status;
        $booking->save();
        return back()->with("success", "تم تحديث إجراء الدفع بنجاح");
    }
    public function destroy($id) { 
        Booking::findOrFail($id)->delete(); 
        return back()->with("success", "تم الحذف"); 
    }
}