<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Kosha;

class AdminKoshaController extends Controller
{
    public function index() { $items = Kosha::all(); return view("admin.koshas.index", compact("items")); }
    public function create() { return view("admin.koshas.create"); }
    public function store(Request $request) { 
        $data = $request->validate(["name"=>"required", "phone"=>"required", "address"=>"required", "details"=>"required", "price"=>"required|numeric"]);
        if($request->hasFile("image")){ $data["image"] = $request->file("image")->store("uploads", "public"); }
        $data['user_id'] = \Auth::id();
        Kosha::create($data); 
        return redirect()->route("admin.koshas.index")->with("success", "تم الاضافة بنجاح"); 
    }
    public function edit($id) { $item = Kosha::findOrFail($id); return view("admin.koshas.edit", compact("item")); }
    public function update(Request $request, $id) { 
        $item = Kosha::findOrFail($id);
        $data = $request->validate(["name"=>"required", "phone"=>"required", "address"=>"required", "details"=>"required", "price"=>"required|numeric"]);
        if($request->hasFile("image")){ $data["image"] = $request->file("image")->store("uploads", "public"); }
        $item->update($data); 
        return redirect()->route("admin.koshas.index")->with("success", "تم التعديل بنجاح"); 
    }
    public function destroy($id) { Kosha::findOrFail($id)->delete(); return back()->with("success", "تم الحذف"); }
}