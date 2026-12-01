<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Contact extends Model {
 protected $primaryKey='contact_id';
 protected $fillable=['contact_code','contact_type','company_name','contact_person','job_title','email','phone','whatsapp','address','city','province','postal_code','country','website','industry','source','lifecycle_status','assigned_sales_id','notes'];
 public function sales(){return $this->belongsTo(User::class,'assigned_sales_id');}
 public function leads(){return $this->hasMany(Lead::class,'contact_id','contact_id');}
}
