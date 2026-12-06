<?php
namespace App\Http\Controllers\front;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Property;
use App\Models\Builder;
class SitemapController extends Controller
{
    public function index()
    {
        $PropertyData = DB::table('property')->select('slug','created_at')->where(['status'=>'1'])->get();
        $BlogData = DB::table('blogs')->select('slug','created_at')->where(['status'=>'1'])->get();
        $BuilderData = Builder::select('slug','created_at')->where(['status'=>'1'])->get();
        //print_r($PropertyData); die;
        return response()->view('front.sitemap', ['property' => $PropertyData,'blog' => $BlogData,'builder'=>$BuilderData])->header('Content-Type', 'text/xml');
    }
}








