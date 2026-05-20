<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller
{
    public function showLogin() { return view("auth.login"); }
    public function login(Request $request) {
        $credentials = $request->validate(["email" => "required|email", "password" => "required"]);
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return Auth::user()->user_type == "admin" ? redirect()->intended("admin/dashboard") : redirect()->intended("/");
        }
        return back()->withErrors(["email" => "البيانات غير صحيحة"])->onlyInput("email");
    }
    public function logout(Request $request) {
        Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken();
        return redirect("/");
    }

    public function showRegister() { return view("auth.register"); }

    public function register(Request $request) {
        $rules = [
            "name" => "required|string|max:255",
            "email" => "required|email|unique:users,email",
            "password" => "required|min:6|confirmed",
            "user_type" => "required|in:user,provider"
        ];

        if ($request->user_type == 'provider') {
            $rules["business_name"] = "required|string|max:255";
            $rules["selected_services"] = "required|array";
        }

        $data = $request->validate($rules);
        
        $data["password"] = \Illuminate\Support\Facades\Hash::make($data["password"]);
        
        if (isset($data['selected_services'])) {
            $data['selected_services'] = json_encode($data['selected_services']);
        }

        $user = \App\Models\User::create($data);
        Auth::login($user);
        
        if ($user->user_type == 'admin') return redirect()->intended("admin/dashboard");
        if ($user->user_type == 'provider') return redirect()->intended("provider/dashboard");
        return redirect()->intended("/");
    }
}
