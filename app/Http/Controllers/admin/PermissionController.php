<?php

namespace App\Http\Controllers\admin;
use App\Models\Permission;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Models\DepartmentsModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Session;

class PermissionController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:permissions-list|permissions-add|permissions-edit|permissions-delete', ['only' => ['index','show']]);
        $this->middleware('permission:role-create', ['only' => ['create','store']]);
        $this->middleware('permission:role-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:role-delete', ['only' => ['destroy']]);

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
      
        $data = Permission::where(['deleted_at'=>0])->get();
        return view('admin.permission.index',compact('data'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $departments = DepartmentsModel::where(['deleted_at'=>0])->get();
        return view('admin.permission.add', compact('departments'));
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
            'department_id' => 'required',
            'name' => 'required|unique:permissions,name',
            ]);

            $slug = str_replace(' ', '-', strtolower($request->name));
            Permission ::create([
                    'department_id'=>$request->department_id,
                    'name'=>$request->name,
                    'url'=>$request->url,
                    'slug'=>$slug,
                    'created_by'=>Auth::user()->id
                ]); 
            return redirect()->route('permissions.index')->with('success','Record Added Successfully !');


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
        $data = Permission ::find($id);
        $departments = DepartmentsModel::where(['deleted_at'=>0])->get();
        return view('admin.permission.edit',compact('data','departments'));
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
            'department_id' => 'required',
            'name' => 'required',
        ]);
        $slug = str_replace(' ', '-', strtolower($request->name));
        Permission ::find($id)->update([
            'department_id'=>$request->department_id,
            'name'=>$request->name,
            'url'=>$request->url,
            'slug'=>$slug,
            'created_by'=>Auth::user()->id
        ]); 
    
        return redirect()->route('permissions.index')->with('success','Record Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy( $id)
    {
        $data = Permission::find($id)->update(['deleted_at'=>1]);
        return redirect()->route('permissions.index')->with('success','Record Deleted successfully');
    }
}
