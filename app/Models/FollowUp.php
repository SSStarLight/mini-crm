<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class FollowUp extends Model {
 protected $primaryKey='followup_id'; public $timestamps=false;
 protected $fillable=['lead_id','activity_datetime','channel','activity_summary','followup_result','next_action','next_followup_at','created_by','created_at'];
 protected $casts=['activity_datetime'=>'datetime','next_followup_at'=>'datetime','created_at'=>'datetime'];
 public function lead(){return $this->belongsTo(Lead::class,'lead_id','lead_id');}
 public function creator(){return $this->belongsTo(User::class,'created_by');}
}
