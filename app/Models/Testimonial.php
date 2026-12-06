<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;

class Testimonial extends Model
{
    use HasFactory;

    public $fillable = ['title','image','department','description','position','created_at','updated_at','type','img_alt'];

    public static function getTestimonialData(){
        $value=DB::table('testimonials')->orderBy('id', 'asc')->get();
        return $value;
    }
}
