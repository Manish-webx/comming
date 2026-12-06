<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DepartmentsModel extends Model
{
    use HasFactory;
    protected $table = 'departments';
    protected $fillable = ['name','slug','logo','status','created_by','deleted_at','created_at','updated_at'];
}
