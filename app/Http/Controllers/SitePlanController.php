<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use App\Models\SitePlan;
use Session;
use Illuminate\Support\Str;

class SitePlanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $rewardData = SitePlan::getRewardData();
        return view('admin.site_plan.index')->with("result",$rewardData);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.site_plan.create');
    }

    public function edit($id)
    {
        $result = SitePlan::find($id);
        return view('admin.site_plan.update',compact('result'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update($id , Request $request)
    {
       /* $request->validate([
             'image' => 'required|mimes:png,jpg,jpeg|max:2048',
        ]);*/

        if($request->hasFile('image')){
            $file_name = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/site_plan'), $file_name);
        }else{
            $file_name  = $request->old_img;
        }

        SitePlan::find($id)->update([
            'title'=>$request->title,
            'image'=>$file_name,
        ]);

        return redirect()->to('site_plan/listing')->with('success','Record Updated Successfully!');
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
            'image' => 'required|mimes:png,jpg,jpeg|max:2048',
            ]);

            $file_name = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/site_plan'), $file_name);
            SitePlan::create([
                    'title'=>$request->title,
                    'image'=>$file_name,
                ]);
            return redirect()->to('site_plan/listing')->with('success','Record Added Successfully !');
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
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = SitePlan::destroy($id);
        return redirect()->to('site_plan/listing')->with('success','Record Deleted successfully');
    }
}
