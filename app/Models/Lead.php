<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Lead extends Model {
 protected $primaryKey='lead_id';
 protected $fillable=['lead_code','contact_id','lead_title','product_or_service','requirement','lead_source','estimated_value','priority','pipeline_status','assigned_sales_id','expected_close_date','lost_reason','closed_at'];
 protected $casts=['expected_close_date'=>'date','closed_at'=>'datetime','estimated_value'=>'decimal:2'];
 public function contact(){return $this->belongsTo(Contact::class,'contact_id','contact_id');}
 public function sales(){return $this->belongsTo(User::class,'assigned_sales_id');}
 public function followups(){return $this->hasMany(FollowUp::class,'lead_id','lead_id')->latest('activity_datetime');}
}
