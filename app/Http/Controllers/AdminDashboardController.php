<?php
namespace App\Http\Controllers;
class AdminDashboardController extends Controller
{
    public function index() {
        $recent_bookings = \App\Models\Booking::orderBy("created_at", "desc")->take(5)->get();
        foreach ($recent_bookings as $booking) {
            $type = $booking->service_type;
            $map = ["hall"=>"halls", "kosha"=>"koshas", "artist"=>"artists", "security"=>"securities", "meal"=>"meals", "photography"=>"photographies"];
            $tableName = $map[$type] ?? $type;
            $booking->service_name = \Illuminate\Support\Facades\DB::table($tableName)->where('id', $booking->service_id)->value('name') ?? 'خدمة غير معروفة';
        }

        return view("admin.dashboard", [
            "halls_count" => \App\Models\Hall::count(),
            "bookings_pending" => \App\Models\Booking::where("status", "pending")->count(),
            "bookings_total" => \App\Models\Booking::count(),
            "services_total" => \App\Models\Hall::count() + 
                               \App\Models\Kosha::count() + 
                               \App\Models\Artist::count() + 
                               \App\Models\Security::count() + 
                               \App\Models\Meal::count() + 
                               \App\Models\Photography::count(),
            "recent_bookings" => $recent_bookings
        ]);
    }

    public function indexWallets()
    {
        $admin_wallets = \App\Models\Wallet::where('user_id', \Auth::id())->get();
        // The user wants 'his own wallets', so we only show those.
        return view('admin.wallets.index', ['wallets' => $admin_wallets, 'admin_wallets' => $admin_wallets]);
    }

    public function storeWallet(\Illuminate\Http\Request $request)
    {
        $data = $request->validate([
            'wallet_name' => 'required|string',
            'phone_number' => 'required|string',
            'account_number' => 'nullable|string',
            'point_number' => 'nullable|string',
        ]);
        $data['user_id'] = \Auth::id();
        \App\Models\Wallet::create($data);
        return back()->with('success', 'تم إضافة المحفظة بنجاح');
    }

    public function destroyWallet($id)
    {
        \App\Models\Wallet::where('id', $id)->where('user_id', \Auth::id())->delete();
        return back()->with('success', 'تم حذف المحفظة');
    }
}