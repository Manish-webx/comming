<?php

namespace App\Models;
use DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    use HasFactory;
    protected $table = 'partner';
    protected $fillable = ['id','image','created_at','updated_at'];

    public static function getPartnerData(){
        $value=DB::table('partner')->orderBy('id', 'asc')->get();
        return $value;
    }
}
