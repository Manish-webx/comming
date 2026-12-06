<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $property_count = DB::table('property')->count();
        $blog_count = DB::table('blogs')->count();
        $builder_count = DB::table('builders')->count();
        return view('admin/dashboard')->with(['property'=>$property_count,'blog'=>$blog_count,'builder'=>$builder_count]);
    }
}
