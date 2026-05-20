<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Meal;

class AdminMealController extends Controller
{
    public function index() { $items = Meal::all(); return view("admin.meals.index", compact("items")); }
    public function create() { return view("admin.meals.create"); }
    public function store(Request $request) { 
        $data = $request->validate(["name"=>"required", "phone"=>"required", "address"=>"required", "details"=>"required", "price"=>"required|numeric"]);
        if($request->hasFile("image")){ $data["image"] = $request->file("image")->store("uploads", "public"); }
        $data['user_id'] = \Auth::id();
        Meal::create($data); 
        return redirect()->route("admin.meals.index")->with("success", "تم الاضافة بنجاح"); 
    }
    public function edit($id) { $item = Meal::findOrFail($id); return view("admin.meals.edit", compact("item")); }
    public function update(Request $request, $id) { 
        $item = Meal::findOrFail($id);
        $data = $request->validate(["name"=>"required", "phone"=>"required", "address"=>"required", "details"=>"required", "price"=>"required|numeric"]);
        if($request->hasFile("image")){ $data["image"] = $request->file("image")->store("uploads", "public"); }
        $item->update($data); 
        return redirect()->route("admin.meals.index")->with("success", "تم التعديل بنجاح"); 
    }
    public function destroy($id) { Meal::findOrFail($id)->delete(); return back()->with("success", "تم الحذف"); }
}