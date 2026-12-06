<?php

namespace App\Models;
use DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Session;
class Pages extends Model
{
    use HasFactory;
    protected $table = 'pages';
    protected $fillable = ['id','title','description','status','created_at','updated_at'];

    public static function getPageData(){
        $value=DB::table('pages')->orderBy('id', 'asc')->get();
        return $value;
    }
}


/*namespace App\Models;
namespace App;
use DB;*/