<?php

namespace App\Models;
use DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Session;
use Cviebrock\EloquentSluggable\Sluggable;
class Blogs extends Model
{
    protected $table = 'blogs';
    use HasFactory;
    use Sluggable;
    public $fillable = ['title','status','category_id','slug','description','image','created_at','updated_at','meta_title','meta_keywords','meta_description','tags','img_alt'];

    public static function getBlogsData(){
        $value=DB::table('news')->orderBy('id', 'asc')->get();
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
}




