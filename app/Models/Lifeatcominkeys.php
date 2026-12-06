<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;

class Lifeatcominkeys extends Model
{
    use HasFactory;
    protected $table = 'lifeatelitepro';
    public $fillable = ['title','image','description','created_at','updated_at','img_alt'];

    public static function getLifeatcominkeysData(){
        $value=DB::table('lifeatelitepro')->orderBy('id', 'asc')->get();
        return $value;
    }
}
