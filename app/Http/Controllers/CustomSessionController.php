<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Session;

class CustomSessionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function set_admin_lang($lang)
    {
        Session::put('admin_lang', $lang);
        return redirect()->back(); 
    }

}
