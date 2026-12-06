<?php

namespace App\Models;
use DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Session;
class Faqs extends Model
{
    use HasFactory;
    protected $table = 'faqs';
    protected $fillable = ['id','title','description','lang','status','created_at','updated_at'];

    public static function getFaqsData(){
        $value=DB::table('faqs')->where(['lang'=>Session::get('admin_lang')])->orderBy('id', 'asc')->get();
        return $value;
    }
}


/*namespace App\Models;
namespace App;
use DB;*/