<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Roles extends Model
{
    use HasFactory;
    protected $table = 'roles';
    protected $fillable = ['department_id','name','slug','status','created_by','deleted_at','created_at','updated_at'];

    protected $guarded = [];
}
