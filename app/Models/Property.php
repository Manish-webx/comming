<?php

namespace App\Models;
use DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Session;
use Cviebrock\EloquentSluggable\Sluggable;

class Property extends Model
{
    protected $table = 'property';
    use HasFactory;
    use Sluggable;

    public $fillable = ['title','slug','status','created_at','updated_at','type','price','price_sqft','area','rera_reg','overview','video_url','map_url','video_url','city','location','amenities','property_status','builder','image','brochure','location_advantage','meta_title','meta_keywords','meta_description','short_overview','key_highlights','filter_price','payment_plan','img_alt'];

    public static function getPropertyData(){
       $value=DB::table('property')->select(['property.*'])->orderBy('id', 'asc')->get();
        return $value;
    }


    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title'
            ]
        ];
    }

    // public static function getCategoryData(){
    //     $value=DB::table('categories')->where(['lang'=>Session::get('admin_lang')])->select(['categories.*',DB::raw("(SELECT categories_2.title FROM categories as categories_2 WHERE categories_2.id = categories.parent_id limit 1) as parent")])->orderBy('id', 'asc')->get();
    //     return $value;
    // }

}
