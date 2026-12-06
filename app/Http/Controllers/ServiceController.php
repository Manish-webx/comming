<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use App\Models\Services;
use Session;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $bannerData = Services::getServiceData();
        return view('admin.service.index')->with("result",$bannerData);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.service.create');
    }

    public function edit($id)
    {
        $result = Services::find($id);
        return view('admin.service.update',compact('result'));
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
        $request->validate([
            'title' => 'required',
            // 'image' => 'required|mimes:png,jpg,jpeg|max:2048',
        ]);

        if($request->hasFile('image')){
            $file_name = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/service'), $file_name);
        }else{
            $file_name  = $request->old_img;
        }

        $slug = str_replace(' ', '-', strtolower($request->name));
        Services::find($id)->update([
            'image'=>$file_name,
            'title'=>$request->title,
            'description'=>$request->description,
            'status'=>$request->status,
        ]);

        return redirect()->to('service/listing')->with('success','Record Updated Successfully!');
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
            $request->image->move(public_path('uploads/service'), $file_name);
            Services::create([
                    'image'=>$file_name,
                    'title'=>$request->title,
                    'description'=>$request->description,
                    'status'=>$request->status,
                ]);
            return redirect()->to('service/listing')->with('success','Record Added Successfully !');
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
        $data = Services::destroy($id);
        return redirect()->to('service/listing')->with('success','Record Deleted successfully');
    }
}
