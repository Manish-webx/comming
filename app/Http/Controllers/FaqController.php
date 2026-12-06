<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use App\Models\Faqs;
use DB;
use Session;

class FaqController extends Controller
{
    public  $lang = '';
    function __construct(){
        $this->lang = Session::get('admin_lang');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $FaqData = Faqs::getFaqsData();
        return view('admin.faq.index')->with("result",$FaqData);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.faq.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            ]);

            Faqs ::create([
                    'title'=>$request->title,
                    'lang' => $this->lang,
                    'description'=>$request->description,
                    'status'=>$request->status
                ]); 
            return redirect()->to('faq/listing')->with('success','Record Added Successfully !');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $FaqData = Faqs::where(['id'=>$id])->first();
        return view('admin.faq.update')->with("result",$FaqData);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
        ]);
        Faqs ::find($id)->update([
            'title'=>$request->title,
            'description'=>$request->description,
            'status'=>$request->status,
        ]); 
    
        return redirect()->to('faq/listing')->with('success','Record Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = Faqs::destroy($id);
        return redirect()->to('faq/listing')->with('success','Record Deleted successfully');
    }
}
