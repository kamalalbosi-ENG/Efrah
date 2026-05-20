<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Hall;

class AdminHallController extends Controller
{
    public function index() { $items = Hall::all(); return view("admin.halls.index", compact("items")); }
    public function create() { return view("admin.halls.create"); }
    public function store(Request $request) { 
        $data = $request->validate(["name"=>"required", "phone"=>"required", "address"=>"required", "details"=>"required", "price"=>"required|numeric", "guest_count"=>"nullable|integer"]);
        if($request->hasFile("image")){ $data["image"] = $request->file("image")->store("uploads", "public"); }
        $data['user_id'] = \Auth::id();
        Hall::create($data); 
        return redirect()->route("admin.halls.index")->with("success", "تم الاضافة بنجاح"); 
    }
    public function edit($id) { $item = Hall::findOrFail($id); return view("admin.halls.edit", compact("item")); }
    public function update(Request $request, $id) { 
        $item = Hall::findOrFail($id);
        $data = $request->validate(["name"=>"required", "phone"=>"required", "address"=>"required", "details"=>"required", "price"=>"required|numeric", "guest_count"=>"nullable|integer"]);
        if($request->hasFile("image")){ $data["image"] = $request->file("image")->store("uploads", "public"); }
        $item->update($data); 
        return redirect()->route("admin.halls.index")->with("success", "تم التعديل بنجاح"); 
    }
    public function destroy($id) { Hall::findOrFail($id)->delete(); return back()->with("success", "تم الحذف"); }
}