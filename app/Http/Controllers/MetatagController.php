<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use DB;
use App\Models\Metatag;
use Session;

class MetatagController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $FaqData = Metatag::getMetaData();
        return view('admin.metatag.index')->with("result",$FaqData);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.metatag.create')->with("metatag");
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

            Metatag::create([
                    'title'=>$request->title,
                    'keyword'=>$request->keyword,
                    'url'=>trim((string) $request->url),
                    'description'=>$request->description,
                    'extra_script'=> $request->extra_script,
                ]);
            return redirect()->to('metatag/listing')->with('success','Record Added Successfully !');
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
        $CategoryData = Metatag::where(['id'=>$id])->first();
        return view('admin.metatag.update')->with(["result"=>$CategoryData]);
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
        Metatag ::find($id)->update([
            'title'=>$request->title,
            'keyword'=>$request->keyword,
            'url'=>trim((string) $request->url),
            'description'=>$request->description,
            'extra_script'=> $request->extra_script,
        ]);
        return redirect()->to('metatag/listing')->with('success','Record Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = Metatag::destroy($id);
        return redirect()->to('metatag/listing')->with('success','Record Deleted successfully');
    }
}
