<?php

namespace App\Models;
use DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;
    protected $table = 'banners';
    protected $fillable = ['id','type','image','status','video_url','created_at','updated_at','img_alt'];

    public static function getBannerData(){
        $value=DB::table('banners')->orderBy('id', 'asc')->get();
        return $value;
    }
}
