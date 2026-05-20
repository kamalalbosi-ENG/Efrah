<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Photography;

class AdminPhotographyController extends Controller
{
    public function index() { $items = Photography::all(); return view("admin.photographys.index", compact("items")); }
    public function create() { return view("admin.photographys.create"); }
    public function store(Request $request) { 
        $data = $request->validate(["name"=>"required", "phone"=>"required", "address"=>"required", "details"=>"required", "price"=>"required|numeric", "type_of_photography"=>"required"]);
        if($request->hasFile("image")){ $data["image"] = $request->file("image")->store("uploads", "public"); }
        $data['user_id'] = \Auth::id();
        Photography::create($data); 
        return redirect()->route("admin.photographys.index")->with("success", "تم الاضافة بنجاح"); 
    }
    public function edit($id) { $item = Photography::findOrFail($id); return view("admin.photographys.edit", compact("item")); }
    public function update(Request $request, $id) { 
        $item = Photography::findOrFail($id);
        $data = $request->validate(["name"=>"required", "phone"=>"required", "address"=>"required", "details"=>"required", "price"=>"required|numeric", "type_of_photography"=>"required"]);
        if($request->hasFile("image")){ $data["image"] = $request->file("image")->store("uploads", "public"); }
        $item->update($data); 
        return redirect()->route("admin.photographys.index")->with("success", "تم التعديل بنجاح"); 
    }
    public function destroy($id) { Photography::findOrFail($id)->delete(); return back()->with("success", "تم الحذف"); }
}