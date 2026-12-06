<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VendorMaster extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'vendor_master';
    
    protected $fillable = ['department_id','vendor_type','name','slug','email','mobile','company_name','company_email','company_mobile','company_cin','pan_no','gst_no','adhaar_no','state','district','city','block','panchayat','multi_state','multi_district','pan_document','gst_document','adhaar_document','adhaar_document_back','rpp_document','other_document','status','created_by'];

    protected $dates = ['deleted_at'];


}
