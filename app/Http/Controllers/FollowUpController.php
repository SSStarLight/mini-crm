<?php
namespace App\Http\Controllers;
use App\Models\{FollowUp,Lead}; use Illuminate\Http\Request;
class FollowUpController extends Controller {
 public function index(){ $q=FollowUp::with(['lead.contact','creator'])->latest('activity_datetime');if(auth()->user()->role==='Sales')$q->whereHas('lead',fn($x)=>$x->where('assigned_sales_id',auth()->id()));return view('followups.index',['followups'=>$q->paginate(12)]); }
 public function create(){ $leads=Lead::with('contact')->when(auth()->user()->role==='Sales',fn($q)=>$q->where('assigned_sales_id',auth()->id()))->get();return view('followups.form',['leads'=>$leads]); }
 public function store(Request $r){$d=$r->validate(['lead_id'=>'required|exists:leads,lead_id','activity_datetime'=>'required|date','channel'=>'required|in:Phone,WhatsApp,Email,Meeting','activity_summary'=>'required|string','followup_result'=>'nullable|string','next_action'=>'nullable|string','next_followup_at'=>'nullable|date']);$lead=Lead::findOrFail($d['lead_id']);if(auth()->user()->role==='Sales'&&$lead->assigned_sales_id!=auth()->id())abort(403);$d['created_by']=auth()->id();$d['created_at']=now();FollowUp::create($d);return redirect()->route('followups.index')->with('success','Aktivitas follow-up disimpan.');}
}
