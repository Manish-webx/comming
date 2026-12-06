<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Str;
use App\Models\Blogs;
use App\Models\Category;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function listing()
    {      
        $search = (isset($_GET['q']) && !empty($_GET['q']))?$_GET['q']:'';
        $category_id = (isset($_GET['category']) && !empty($_GET['category']))?$_GET['category']:'';
        $CategoryData = Category::getCategoryData();
        $BlogData = DB::table('blogs')->where(['status'=>'1'])->orderBy('id', 'DESC')->paginate(16);
        $recent_blogs = Blogs::where('status', '1')->inRandomOrder()->take(6)->get();
        //dd($BlogData); die;
        return view('front.blog.listing')->with(['BlogData'=>$BlogData,"category"=>$CategoryData,'recent_blogs'=>$recent_blogs]);
    }

    public function details($slug)
    {      
        $CategoryData = Category::getCategoryData();
        $BlogData = DB::table('blogs')->where(['slug'=>$slug])->first();
        $prev_record = Blogs::where('id', '<', $BlogData->id)->orderBy('id','desc')->first();
        $next_record = Blogs::where('id', '>', $BlogData->id)->orderBy('id')->first();
        $recent_blogs = Blogs::where('status', '1')->inRandomOrder()->take(6)->get();
        return view('front.blog.detail')->with(['blog'=>$BlogData,"category"=>$CategoryData,'recent_blogs'=>$recent_blogs,'prev_record'=>$prev_record,'next_record'=>$next_record]);
    }

}
