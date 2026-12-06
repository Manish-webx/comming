<?php

namespace App\Models;
use DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Session;
use App\Models\Product;
use Cviebrock\EloquentSluggable\Sluggable;


class Category extends Model
{
    protected $table = 'categories';
    use HasFactory;
    use Sluggable;

    public $fillable = ['title','slug','status','created_at','updated_at'];

    public static function getCategoryData(){
       $value=DB::table('categories')->where(['status'=>'1'])->select(['categories.*',DB::raw("(SELECT count(blogs.id) FROM blogs WHERE blogs.category_id = categories.id) as blog_count")])->orderBy('id', 'asc')->get();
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
