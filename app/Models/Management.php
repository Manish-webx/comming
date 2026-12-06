<?php

namespace App\Models;
use DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Management extends Model
{
    use HasFactory;
    protected $table = 'managements';
    protected $fillable = ['id','title','position','image','status','sequence','created_at','updated_at'];

    public static function getManagementData(){
        $value=DB::table('managements')->orderBy('id', 'asc')->get();
        return $value;
    }
}
