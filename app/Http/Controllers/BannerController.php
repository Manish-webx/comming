<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use App\Models\Banner;
use DB;

class BannerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $bannerData = banner::getBannerData();
        return view('admin.banner.index')->with("result",$bannerData);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.banner.create');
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
            'type' => 'required'
            ]);

            /*$file_name = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/banner'), $file_name);*/
            if($request->hasFile('image')){
                $file_name = time().'.'.$request->image->extension();
                $request->image->move(public_path('uploads/banner'), $file_name);
            }else{
                $file_name  = "";
            }
            banner::create([
                    'type'=>$request->type,
                    'image'=>$file_name,
                    'video_url'=>$request->video_url,
                    'status'=>$request->status,
                    'sequence'=>$request->sequence,
                    'img_alt'=>$request->img_alt,
                ]);
            return redirect()->to('banner/listing')->with('success','Record Added Successfully !');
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
        $bannerData = banner::find($id);
        return view('admin.banner.update')->with("result",$bannerData);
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
            'type' => 'required'
        ]);
        if($request->hasFile('image')){
            $file_name = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/banner'), $file_name);
        }else{
            $file_name  = $request->old_img;
        }
        banner::find($id)->update([
            'type'=>$request->type,
            'image'=>$file_name,
            'video_url'=>$request->video_url,
            'status'=>$request->status,
            'sequence'=>$request->sequence,
            'img_alt'=>$request->img_alt,
        ]);
        return redirect()->to('banner/listing')->with('success','Record Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = banner::destroy($id);
        return redirect()->to('banner/listing')->with('success','Record Deleted successfully');
    }
}
