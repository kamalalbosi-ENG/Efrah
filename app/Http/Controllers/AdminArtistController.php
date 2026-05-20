<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Artist;

class AdminArtistController extends Controller
{
    public function index() { $items = Artist::all(); return view("admin.artists.index", compact("items")); }
    public function create() { return view("admin.artists.create"); }
    public function store(Request $request) { 
        $data = $request->validate(["name"=>"required", "phone"=>"required", "address"=>"required", "details"=>"required", "price"=>"required|numeric"]);
        if($request->hasFile("image")){ $data["image"] = $request->file("image")->store("uploads", "public"); }
        $data['user_id'] = \Auth::id();
        Artist::create($data); 
        return redirect()->route("admin.artists.index")->with("success", "تم الاضافة بنجاح"); 
    }
    public function edit($id) { $item = Artist::findOrFail($id); return view("admin.artists.edit", compact("item")); }
    public function update(Request $request, $id) { 
        $item = Artist::findOrFail($id);
        $data = $request->validate(["name"=>"required", "phone"=>"required", "address"=>"required", "details"=>"required", "price"=>"required|numeric"]);
        if($request->hasFile("image")){ $data["image"] = $request->file("image")->store("uploads", "public"); }
        $item->update($data); 
        return redirect()->route("admin.artists.index")->with("success", "تم التعديل بنجاح"); 
    }
    public function destroy($id) { Artist::findOrFail($id)->delete(); return back()->with("success", "تم الحذف"); }
}