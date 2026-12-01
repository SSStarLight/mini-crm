<?php
namespace App\Http\Controllers;
use App\Models\{Contact,User}; use Illuminate\Http\Request; use Illuminate\Support\Str;
class ContactController extends Controller {
 public function index(){ $q=Contact::with('sales')->latest(); if(auth()->user()->role==='Sales')$q->where('assigned_sales_id',auth()->id()); if(request('q'))$q->where(fn($x)=>$x->where('company_name','like','%'.request('q').'%')->orWhere('contact_person','like','%'.request('q').'%')); return view('contacts.index',['contacts'=>$q->paginate(10)->withQueryString()]); }
 public function create(){return view('contacts.form',['contact'=>new Contact,'sales'=>User::where('role','Sales')->get()]);}
 public function store(Request $r){$d=$this->validated($r);$d['contact_code']='CT-'.strtoupper(Str::random(6));$d['assigned_sales_id']=auth()->user()->role==='Sales'?auth()->id():$d['assigned_sales_id'];Contact::create($d);return redirect()->route('contacts.index')->with('success','Contact berhasil ditambahkan.');}
 public function edit(Contact $contact){$this->authorizeContact($contact);return view('contacts.form',['contact'=>$contact,'sales'=>User::where('role','Sales')->get()]);}
 public function update(Request $r,Contact $contact){$this->authorizeContact($contact);$d=$this->validated($r);if(auth()->user()->role==='Sales')$d['assigned_sales_id']=auth()->id();$contact->update($d);return redirect()->route('contacts.index')->with('success','Contact berhasil diperbarui.');}
 public function destroy(Contact $contact){$this->authorizeContact($contact);if($contact->leads()->exists())return back()->with('error','Contact tidak dapat dihapus karena sudah memiliki lead.');$contact->delete();return back()->with('success','Contact dihapus.');}
 private function authorizeContact($c){if(auth()->user()->role==='Sales'&&$c->assigned_sales_id!=auth()->id())abort(403);}
 private function validated($r){return $r->validate(['contact_type'=>'required|in:Individual,Company','company_name'=>'nullable|string|max:150','contact_person'=>'required|string|max:150','job_title'=>'nullable|string|max:100','email'=>'nullable|email|max:150','phone'=>'nullable|string|max:30','whatsapp'=>'nullable|string|max:30','address'=>'nullable|string','city'=>'nullable|string|max:100','province'=>'nullable|string|max:100','postal_code'=>'nullable|string|max:20','country'=>'nullable|string|max:100','website'=>'nullable|url|max:150','industry'=>'nullable|string|max:100','source'=>'nullable|string|max:100','lifecycle_status'=>'required|in:Prospect,Customer','assigned_sales_id'=>'nullable|exists:users,id','notes'=>'nullable|string']);}
}
