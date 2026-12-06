<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;

class SitePlan extends Model
{
    use HasFactory;
    protected $table = 'site_plan';
    public $fillable = ['id','title','image','created_at','updated_at'];

    public static function getRewardData(){
        $value=DB::table('site_plan')->orderBy('id', 'asc')->get();
        return $value;
    }
}
