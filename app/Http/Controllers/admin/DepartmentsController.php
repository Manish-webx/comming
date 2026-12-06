<?php

namespace App\Http\Controllers\admin;
use App\Models\DepartmentsModel;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Facades\Session;
use RealRashid\SweetAlert\Facades\Alert;

class DepartmentsController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:departments-list|departments-create|departments-edit|departments-delete', ['only' => ['index']]);
         $this->middleware('permission:departments-create', ['only' => ['create','store']]);
         $this->middleware('permission:departments-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:departments-delete', ['only' => ['destroy']]);

        $this->middleware(function($request, $next) {
            if (session('success')) {
                Alert::success(session('success'));
            } 
            if (session('error')) {
                Alert::error(session('error'));
            }
            return $next($request);
        });
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // return view('admin/departments/index');
        $departments = DepartmentsModel::where(['deleted_at'=>0])->get();
        return view('admin.departments.index',compact('departments'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.departments.add');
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
            'name' => 'required|unique:departments,name',
            ]);
           $slug = str_replace(' ', '-', strtolower($request->name));
           $ewev=  DepartmentsModel ::create([
                    'name'=>$request->name,
                    'slug'=>$slug,
                    'created_by'=>Auth::user()->id
                ]);
            return redirect()->route('departments.index')->with('success', 'Record Added Successfully');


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
        $data = DepartmentsModel ::find($id);
        return view('admin.departments.edit',compact('data'));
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
            'name' => 'required',
        ]);

        $slug = str_replace(' ', '-', strtolower($request->name));
        DepartmentsModel ::find($id)->update([
            'name'=>$request->name,
            'slug'=>$slug,
            'created_by'=>Auth::user()->id
        ]); 
    
        return redirect()->route('departments.index')->with('success','Record Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        
        $data = DepartmentsModel::find($id)->update(['deleted_at'=>1]);
        return redirect()->route('departments.index')->with('success','Record Deleted successfully');
    }
}
