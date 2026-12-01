<?php
namespace App\Http\Controllers;
use App\Models\{Lead,FollowUp};
class ReportController extends Controller {public function index(){ $q=Lead::query();if(auth()->user()->role==='Sales')$q->where('assigned_sales_id',auth()->id());$summary=(clone $q)->selectRaw('pipeline_status, COUNT(*) as total, SUM(estimated_value) as value_total')->groupBy('pipeline_status')->get();$recent=FollowUp::with(['lead.contact','creator'])->whereHas('lead',function($x){if(auth()->user()->role==='Sales')$x->where('assigned_sales_id',auth()->id());})->latest('activity_datetime')->take(20)->get();return view('reports.index',compact('summary','recent'));}}
