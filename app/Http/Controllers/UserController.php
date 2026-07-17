<?php
namespace App\Http\Controllers;
use App\Models\{Department,Role,User};
use Illuminate\Http\{RedirectResponse,Request};
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
class UserController extends Controller
{
 public function index(): View { return view('users.index',['users'=>User::with(['role','department'])->latest()->get()]); }
 public function create(): View { return view('users.create',$this->catalogs()); }
 public function store(Request $r): RedirectResponse { $d=$this->validated($r); $d['password']=Hash::make($d['password']); $d['is_active']=$r->boolean('is_active'); User::create($d); return redirect()->route('users.index')->with('success','Usuario creado.'); }
 public function edit(User $user): View { return view('users.edit',array_merge($this->catalogs(),compact('user'))); }
 public function update(Request $r,User $user): RedirectResponse { $d=$this->validated($r,$user); if(empty($d['password']))unset($d['password']); else $d['password']=Hash::make($d['password']); $d['is_active']=$r->boolean('is_active'); $user->update($d); return redirect()->route('users.index')->with('success','Usuario actualizado.'); }
 private function catalogs(): array { return ['roles'=>Role::all(),'departments'=>Department::all()]; }
 private function validated(Request $r,?User $u=null): array { return $r->validate(['name'=>'required|max:255','email'=>'required|email|unique:users,email,'.($u?->id??'NULL'),'password'=>$u?'nullable|min:8':'required|min:8','role_id'=>'required|exists:roles,id','department_id'=>'required|exists:departments,id']); }
}
