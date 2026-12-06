<?php

namespace App\Models;
use DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Session;


class Metatag extends Model
{
    protected $table = 'metatag';
    use HasFactory;

    public $fillable = ['title','keyword','description','url','extra_script'];

    public static function getMetaData()
    {
       $value=DB::table('metatag')->orderBy('id', 'desc')->get();
       return $value;
    }

}
