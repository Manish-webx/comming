<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;

class Services extends Model
{
    use HasFactory;
    protected $table = 'services';
    public $fillable = ['title','image','description','created_at','updated_at'];

    public static function getServiceData(){
        $value=DB::table('services')->orderBy('id', 'asc')->get();
        return $value;
    }
}
