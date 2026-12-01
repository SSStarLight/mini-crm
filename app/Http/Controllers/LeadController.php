<?php
namespace App\Http\Controllers;
use App\Models\{Lead,Contact,User}; use Illuminate\Http\Request; use Illuminate\Support\Str;
class LeadController extends Controller {
 public function index(){ $q=Lead::with(['contact','sales'])->latest();if(auth()->user()->role==='Sales')$q->where('assigned_sales_id',auth()->id());if(request('status'))$q->where('pipeline_status',request('status'));return view('leads.index',['leads'=>$q->paginate(10)->withQueryString()]); }
 public function create(){return view('leads.form',['lead'=>new Lead,'contacts'=>Contact::when(auth()->user()->role==='Sales',fn($q)=>$q->where('assigned_sales_id',auth()->id()))->get(),'sales'=>User::where('role','Sales')->get()]);}
 public function store(Request $r){$d=$this->validated($r);$d['lead_code']='LD-'.strtoupper(Str::random(6));$d['assigned_sales_id']=auth()->user()->role==='Sales'?auth()->id():$d['assigned_sales_id'];Lead::create($d);return redirect()->route('leads.index')->with('success','Lead berhasil ditambahkan.');}
 public function edit(Lead $lead){$this->authorizeLead($lead);return view('leads.form',['lead'=>$lead,'contacts'=>Contact::all(),'sales'=>User::where('role','Sales')->get()]);}
 public function update(Request $r,Lead $lead){$this->authorizeLead($lead);$d=$this->validated($r);if(auth()->user()->role==='Sales')$d['assigned_sales_id']=auth()->id();if(in_array($d['pipeline_status'],['Won','Lost'])&&!$lead->closed_at)$d['closed_at']=now();$lead->update($d);if($lead->pipeline_status==='Won')$lead->contact()->update(['lifecycle_status'=>'Customer']);return redirect()->route('leads.index')->with('success','Lead diperbarui.');}
 public function destroy(Lead $lead){$this->authorizeLead($lead);$lead->delete();return back()->with('success','Lead dihapus.');}
 private function authorizeLead($l){if(auth()->user()->role==='Sales'&&$l->assigned_sales_id!=auth()->id())abort(403);}
 private function validated($r){return $r->validate(['contact_id'=>'required|exists:contacts,contact_id','lead_title'=>'required|string|max:150','product_or_service'=>'nullable|string|max:150','requirement'=>'nullable|string','lead_source'=>'nullable|string|max:100','estimated_value'=>'nullable|numeric|min:0','priority'=>'required|in:Low,Medium,High','pipeline_status'=>'required|in:New,Contacted,Qualified,Won,Lost','assigned_sales_id'=>'nullable|exists:users,id','expected_close_date'=>'nullable|date','lost_reason'=>'nullable|string']);}
}
