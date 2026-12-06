<?php

namespace App\Http\Controllers\admin;
/* use App\Models\Roles; */
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Auth;
use App\Models\DepartmentsModel;
use Illuminate\Support\Facades\DB;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Session;

class RolesController extends Controller
{
   public function __construct()
    {
        $this->middleware('permission:role-list|role-create|role-edit|role-delete', ['only' => ['index']]);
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
        if(Auth::user()->role_id == 1){
            $roles = Role::where(['deleted_at'=>0])->get();
        }else{
            $roles = Role::where(['deleted_at'=>0])->where('slug', '!=', 'super-admin')->get();
        }
        return view('admin.roles.index',compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $departments = DepartmentsModel::where(['deleted_at'=>0])->get();
        $permission = Permission::where(['deleted_at'=>0])->get();
        return view('admin.roles.add', compact('departments','permission'));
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
            /* 'department_id' => 'required', */
            'name' => 'required',
            'permission'=>'required'
            ]);
            $slug = str_replace(" ", "-", strtolower($request->name));
            $role = Role::create([
                    'department_id'=>$request->department_id,
                    'name'=>$request->name,
                    'slug'=>$slug,
                    'created_by'=>Auth::user()->id
                ]); 
            $role->syncPermissions($request->permission);
            return redirect()->route('roles.index')->with('success','Record Added Successfully !');

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Roles  $Roles
     * @return \Illuminate\Http\Response
     */
    public function show(Roles $Roles)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Roles  $Roles
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Role :: find($id);
        $departments = DepartmentsModel::where(['deleted_at'=>0])->get();
        $permission = Permission::where(['deleted_at'=>0])->get();
        $rolePermissions = DB::table("role_has_permissions")->where("role_has_permissions.role_id",$id)
            ->pluck('role_has_permissions.permission_id','role_has_permissions.permission_id')
            ->all();
        return view('admin.roles.edit',compact('data','departments','permission','rolePermissions'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Roles  $Roles
     * @return \Illuminate\Http\Response
     */
    public function update($id, Request $request)
    {
        
        $request->validate([
            /* 'department_id' => 'required', */
            'name' => 'required',
            'permission' => 'required',
        ]);
        $slug = str_replace(" ", "-", strtolower($request->name));
        $role = Role::findOrFail($id);
        
        $role->update([
            'department_id'=>$request->department_id,
            'name'=>$request->name,
            'slug'=>$slug,
            'created_by'=>Auth::user()->id
        ]);

        if ($request->has('permission')) {
            $role->syncPermissions($request->permission);
        }
        /* $role->syncPermissions($request->permission); */

        return redirect()->route('roles.index')->with('success','Record Updated Successfully!');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Roles  $Roles
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = Role::find($id)->update(['deleted_at'=>1]);
        return redirect()->route('roles.index')->with('success','Record Deleted successfully');
    }
}
