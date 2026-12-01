<?php
namespace App\Http\Controllers;
use App\Models\User; use Illuminate\Http\Request; use Illuminate\Support\Facades\Hash;
class UserController extends Controller {
 public function index(){return view('users.index',['users'=>User::latest()->paginate(10)]);}
 public function create(){return view('users.form',['person'=>new User]);}
 public function store(Request $r){$d=$r->validate(['full_name'=>'required|string|max:150','username'=>'required|string|max:50|unique:users','email'=>'required|email|unique:users','password'=>'required|min:8','role'=>'required|in:Admin,Sales','phone'=>'nullable|string|max:30','account_status'=>'required|boolean']);$d['password']=Hash::make($d['password']);User::create($d);return redirect()->route('users.index')->with('success','Pengguna dibuat.');}
 public function edit(User $user){return view('users.form',['person'=>$user]);}
 public function update(Request $r,User $user){$d=$r->validate(['full_name'=>'required|string|max:150','username'=>'required|string|max:50|unique:users,username,'.$user->id,'email'=>'required|email|unique:users,email,'.$user->id,'password'=>'nullable|min:8','role'=>'required|in:Admin,Sales','phone'=>'nullable|string|max:30','account_status'=>'required|boolean']);if($d['password']??null)$d['password']=Hash::make($d['password']);else unset($d['password']);$user->update($d);return redirect()->route('users.index')->with('success','Pengguna diperbarui.');}
 public function destroy(User $user){if($user->id===auth()->id())return back()->with('error','Tidak dapat menghapus akun sendiri.');if($user->contacts()->exists()||$user->leads()->exists())return back()->with('error','Pengguna masih memiliki data penugasan.');$user->delete();return back()->with('success','Pengguna dihapus.');}
}
