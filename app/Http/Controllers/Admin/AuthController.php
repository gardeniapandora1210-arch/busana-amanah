<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; use App\Models\Admin; use Illuminate\Http\Request; use Illuminate\Support\Facades\Hash;
class AuthController extends Controller {
 public function showLogin(){return view('admin.login');}
 public function login(Request $r){$d=$r->validate(['email'=>'required|email','password'=>'required']);$admin=Admin::where('email',$d['email'])->first();if(!$admin||!Hash::check($d['password'],$admin->password))return back()->withErrors(['email'=>'Email atau password salah.']);$r->session()->regenerate();session(['admin_id'=>$admin->id,'admin_name'=>$admin->name]);return redirect()->route('admin.dashboard');}
 public function logout(Request $r){$r->session()->forget(['admin_id','admin_name']);$r->session()->regenerateToken();return redirect()->route('admin.login');}
}
