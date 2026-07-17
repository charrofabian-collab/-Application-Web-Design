<?php
namespace App\Http\Controllers;
use Illuminate\Http\{RedirectResponse,Request};
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
class AuthController extends Controller
{
 public function showLogin(): View { return view('auth.login'); }
 public function login(Request $request): RedirectResponse { $data=$request->validate(['email'=>'required|email','password'=>'required']); if(Auth::attempt($data, $request->boolean('remember'))){$request->session()->regenerate(); if(!Auth::user()->is_active){Auth::logout(); return back()->withErrors(['email'=>'La cuenta está inactiva.']);} return redirect()->intended(route('dashboard'));} return back()->withErrors(['email'=>'Credenciales incorrectas.'])->onlyInput('email'); }
 public function logout(Request $request): RedirectResponse { Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); return redirect()->route('home'); }
}
