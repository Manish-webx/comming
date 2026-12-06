<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use DB;
use App\Models\Projectstatus;
use Session;
use Cviebrock\EloquentSluggable\Services\SlugService;

class ProjectstatusController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $FaqData = Projectstatus::getProjectstatusData();
        return view('admin.projectstatus.index')->with("result",$FaqData);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.projectstatus.create')->with("projectstatus");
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

            Projectstatus::create([
                    'title'=>$request->title,
                    'slug'=> SlugService::createSlug(Projectstatus::class, 'slug', $request->title),
                    'status'=>$request->status
                ]);
            return redirect()->to('projectstatus/listing')->with('success','Record Added Successfully !');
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
        $ProjectstatusData = Projectstatus::where(['id'=>$id])->first();
        return view('admin.projectstatus.update')->with(["result"=>$ProjectstatusData]);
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
        Projectstatus ::find($id)->update([
            'title'=>$request->title,
            'status'=>$request->status,
        ]);
        return redirect()->to('projectstatus/listing')->with('success','Record Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = Projectstatus::destroy($id);
        return redirect()->to('projectstatus/listing')->with('success','Record Deleted successfully');
    }
}
