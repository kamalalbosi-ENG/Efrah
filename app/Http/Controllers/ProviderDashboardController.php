<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Wallet;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class ProviderDashboardController extends Controller
{
    public function dashboard()
    {
        $userId = Auth::id();
        
        // Stats for the provider
        $stats = [
            'total_services' => $this->getTotalServicesCount($userId),
            'total_bookings' => $this->getProviderBookingsCount($userId),
            'pending_payments' => $this->getPendingPaymentsCount($userId),
        ];

        return view('provider.dashboard', compact('stats'));
    }

    // Wallets Management
    public function index()
    {
        $wallets = Wallet::where('user_id', Auth::id())->get();
        return view('provider.wallets.index', compact('wallets'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'wallet_name' => 'required|string',
            'phone_number' => 'required|string',
            'account_number' => 'nullable|string',
            'point_number' => 'nullable|string',
        ]);
        $data['user_id'] = Auth::id();
        Wallet::create($data);
        return back()->with('success', 'تم إضافة المحفظة بنجاح');
    }

    public function destroy($id)
    {
        Wallet::where('id', $id)->where('user_id', Auth::id())->delete();
        return back()->with('success', 'تم حذف المحفظة');
    }

    // Services Management
    public function services()
    {
        $userId = Auth::id();
        $services = $this->getProviderServices($userId);
        return view('provider.services.index', compact('services'));
    }

    public function createService($type)
    {
        return view("provider.services.create", compact('type'));
    }

    public function storeService(Request $request, $type)
    {
        $modelClass = $this->getModelByType($type);
        if (!$modelClass) return back()->with('error', 'نوع الخدمة غير مدعوم');

        $rules = ["name"=>"required", "phone"=>"required", "address"=>"required", "details"=>"required", "price"=>"required|numeric"];
        if ($type == 'halls') $rules['guest_count'] = 'nullable|integer';
        if ($type == 'photographies') $rules['type_of_photography'] = 'required';

        $data = $request->validate($rules);
        $data['user_id'] = Auth::id();
        
        if($request->hasFile("image")){ 
            $data["image"] = $request->file("image")->store("uploads", "public"); 
        }

        $modelClass::create($data);
        return redirect()->route('provider.services.index')->with('success', 'تم إضافة الخدمة بنجاح');
    }

    // Bookings Management
    public function bookings()
    {
        $bookings = $this->getProviderBookings(Auth::id());
        return view('provider.bookings.index', compact('bookings'));
    }

    public function showBooking($id)
    {
        $booking = Booking::findOrFail($id);
        // Verify this booking is for one of the provider's services
        $type = $booking->service_type;
        $map = ["hall"=>"halls", "kosha"=>"koshas", "artist"=>"artists", "security"=>"securities", "meal"=>"meals", "photography"=>"photographies"];
        $tableName = $map[$type] ?? $type;
        if (!$this->isServiceOwnedByProvider($tableName, $booking->service_id, Auth::id())) {
            abort(403);
        }
        return view('provider.bookings.show', compact('booking'));
    }

    public function updateBookingStatus(Request $request, $id)
    {
        $booking = Booking::where('provider_id', Auth::id())->findOrFail($id);
        $booking->update(['status' => $request->status]);
        return back()->with('success', 'تم تحديث حالة الحجز');
    }

    public function updatePaymentStatus(Request $request, $id)
    {
        $booking = Booking::where('provider_id', Auth::id())->findOrFail($id);
        $booking->update(['payment_status' => $request->payment_status]);
        return back()->with('success', 'تم تحديث حالة الدفع');
    }

    public function editService($type, $id)
    {
        $modelClass = $this->getModelByType($type);
        $item = $modelClass::where('user_id', Auth::id())->findOrFail($id);
        return view("provider.services.edit", compact('item', 'type'));
    }

    public function updateService(Request $request, $type, $id)
    {
        $modelClass = $this->getModelByType($type);
        $item = $modelClass::where('user_id', Auth::id())->findOrFail($id);

        $rules = ["name"=>"required", "phone"=>"required", "address"=>"required", "details"=>"required", "price"=>"required|numeric"];
        if ($type == 'halls') $rules['guest_count'] = 'nullable|integer';
        if ($type == 'photographies') $rules['type_of_photography'] = 'required';

        $data = $request->validate($rules);
        
        if($request->hasFile("image")){ 
            $data["image"] = $request->file("image")->store("uploads", "public"); 
        }

        $item->update($data);
        return redirect()->route('provider.services.index')->with('success', 'تم تحديث الخدمة بنجاح');
    }

    public function deleteService($type, $id)
    {
        $modelClass = $this->getModelByType($type);
        $item = $modelClass::where('user_id', Auth::id())->findOrFail($id);
        $item->delete();
        return back()->with('success', 'تم حذف الخدمة بنجاح');
    }

    // Helper Functions
    private function getModelByType($type)
    {
        $map = [
            'halls' => \App\Models\Hall::class,
            'koshas' => \App\Models\Kosha::class,
            'artists' => \App\Models\Artist::class,
            'securities' => \App\Models\Security::class,
            'meals' => \App\Models\Meal::class,
            'photographies' => \App\Models\Photography::class,
        ];
        return $map[$type] ?? null;
    }

    private function getProviderServices($userId)
    {
        $tables = ['halls', 'koshas', 'artists', 'securities', 'meals', 'photographies'];
        $allServices = [];
        foreach ($tables as $table) {
            $items = DB::table($table)->where('user_id', $userId)->get();
            foreach ($items as $item) {
                $item->type = $table;
                $allServices[] = $item;
            }
        }
        return $allServices;
    }

    private function getTotalServicesCount($userId)
    {
        return count($this->getProviderServices($userId));
    }

    private function getProviderBookings($userId)
    {
        $bookings = Booking::where('provider_id', $userId)
            ->latest()
            ->get();

        // Attach service names
        foreach ($bookings as $booking) {
            $type = $booking->service_type;
            $map = ["hall"=>"halls", "kosha"=>"koshas", "artist"=>"artists", "security"=>"securities", "meal"=>"meals", "photography"=>"photographies"];
            $tableName = $map[$type] ?? $type;
            $booking->service_name = DB::table($tableName)->where('id', $booking->service_id)->value('name') ?? 'خدمة غير معروفة';
        }

        return $bookings;
    }

    private function getProviderBookingsCount($userId)
    {
        return $this->getProviderBookings($userId)->count();
    }

    private function getPendingPaymentsCount($userId)
    {
        return $this->getProviderBookings($userId)->where('payment_status', 'pending_verification')->count();
    }

    private function isServiceOwnedByProvider($type, $id, $userId)
    {
        return DB::table($type)->where('id', $id)->where('user_id', $userId)->exists();
    }
}
