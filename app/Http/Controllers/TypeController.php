<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use DB;
use App\Models\Type;

class TypeController extends Controller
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
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.type.index');
    }

    public function listing()
    {
        $ListData = Type::all()->sortByDesc("id");
        return view('admin.type.index')->with("result",$ListData);
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.type.create');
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
                'image' => 'required|mimes:png,jpg,jpeg,webp|max:2048',
                ]);
    
            $file_name = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/type'), $file_name);
            Type::create([
                    'title'=>$request->title,
                    'slug'=> \Str::slug($request->title),
                    'image'=> $file_name,
                    'status'=>$request->status
                ]);
            return redirect()->to('property_type/listing')->with('success','Record Added Successfully !');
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
        $ResultData = Type::where(['id'=>$id])->first();
        return view('admin.type.update')->with(["result"=>$ResultData]);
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
        if($request->hasFile('image')){
            $file_name = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/type'), $file_name);
        }else{
            $file_name  = $request->old_img;
        }
        Type ::find($id)->update([
            'title'=>$request->title,
            'slug'=> \Str::slug($request->title),
            'image'=>$file_name,
            'status'=>$request->status,
        ]);
        return redirect()->to('property_type/listing')->with('success','Record Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = Type::destroy($id);
        return redirect()->to('property_type/listing')->with('success','Record Deleted successfully');
    }
}
