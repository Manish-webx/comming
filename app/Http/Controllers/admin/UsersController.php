<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Users;
use Spatie\Permission\Models\Role;
use Auth;
use Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;
use RealRashid\SweetAlert\Facades\Alert;
use Spatie\Permission\Traits\HasRoles;
use App\Models\VendorMaster;
use Mail;
use App\Mail\VendorLoginCredentials;
use Session;

class UsersController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:users-list|users-add|users-edit|users-delete', ['only' => ['index','show']]);
        $this->middleware('permission:users-add', ['only' => ['create','store']]);
        $this->middleware('permission:users-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:users-delete', ['only' => ['destroy']]);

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
    public function auth_user()
    {
        if(Auth::user()->role_id == 1){ //for super admin
            $users['users'] = User::where(['deleted_at'=>0])->orderBy('id','DESC')->get();
            $users['roles'] = Role::where(['deleted_at' => 0])->get();
            
        }else{
            $users['users'] = User::where('deleted_at', '=', 0)->orwhere('role_id', '=', 0)->whereNull('role_id')->orderBy('id','DESC')->get();
            $users['roles'] = Role::where(['deleted_at' => 0])->where('slug','!=','super-admin')->get();
        }
        return $users;
    }

    public function index()
    {
        $users_1 = UsersController::auth_user();
        $users = $users_1['users'];
        return view('admin.users.index',compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $roles_1 = UsersController::auth_user();
        $roles = $roles_1['roles'];
        /* $roles = Role::where('deleted_at', '=', 0)->pluck('name','name'); */
        return view('admin.users.add',compact('roles'));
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
            'roles'=>'required',
            'name'=>'required',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|min:8',
            'contact_no'=>'required|numeric|unique:users,contact_no'
        ]);
        
        $user = User ::create([
            /* 'role_id'=>$request->role_id, */
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
            'contact_no'=>$request->contact_no,
            'created_by'=>Auth::user()->id,
        ]);
        $user->assignRole($request->roles);

        return redirect()->route('users.index')->with('success', 'Record Added Successfully');
        

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Users  $users
     * @return \Illuminate\Http\Response
     */
    public function show(Users $users)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Users  $users
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        /* $roles = Role::pluck('name','name')->all(); */
        $data = User ::find($id);
        $roles_1 = UsersController::auth_user();
        $roles = $roles_1['roles'];
        $userRole = $data->roles->all();
        if(!empty($userRole)){
            $data['role_id']=$userRole[0]->id;
        }
        return view('admin.users.edit',compact('data','roles'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Users  $users
     * @return \Illuminate\Http\Response
     */
    public function update($id, Request $request)
    {
        $request->validate([
            'roles'=>'required',
            'name'=>'required',
            'email'=>'required|email',
            'contact_no'=>'required|numeric|min:10'
        ]);

        $user = User :: findOrFail($id);
        
        $user->update([
            // 'role_id'=>$request->role_id,
            'name'=>$request->name,
            'email'=>$request->email,
            'contact_no'=>$request->contact_no,
            'created_by'=>Auth::user()->id,
        ]);
        DB::table('model_has_roles')->where('model_id',$id)->delete();
        $user->assignRole($request->roles);

        return redirect()->route('users.index')->with('success', 'Record Updated Successfully');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Users  $users
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = User::find($id)->update(['deleted_at'=>1]);
        return redirect()->route('users.index')->with('success','Record Deleted successfully');
    }

    
    public function vendor_register()
    {
        return view('auth/register');
    }

    public function vendor_store(Request $request)
    {
        
        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:vendor_master,email',
            'password'=>'required|min:8',
            'mobile'=>'required|numeric|min:10|unique:vendor_master,mobile'
        ]);
        

        $slug = str_replace(' ', '-', strtolower($request->name));
        $data = $request->all();
        $data['slug'] = $slug;
        
        $data['status'] = 1;
        /* $data['created_by'] = Auth::user()->id; */
        
        VendorMaster::create($data);

        $roles = 2;
        $password = mt_rand();

        $user = User ::create([
            'name'=>$data['name'],
            'email'=>$data['email'],
            'password'=>Hash::make($password),
            'contact_no'=>$data['mobile'],
            'status'=>$data['status']
        ]);
        $user->assignRole($roles);

        $details = [
            'name'=>$data['name'],
            'email'=>$data['email'],
            'password'=>$password,
            'body' => 'Dear Customer Here Are Your Login Credentials Provide By Us!'
        ];
        
        $send  = \Mail::to($data['email'])->send(new \App\Mail\VendorLoginCredentials($details));
        $message = '';
        if($send) {
            $message = 'Customer Created Please Check Your Mail !';
        }

        return redirect()->back()->with('message', $message);

    }


     /* for simple user */
    public function logout_user($id)
    {
         
         /* dd(Auth::user()->last_session); */
         $offline = User::where('email',$id)->update(['last_session'=>null]);
         /* dd($offline); */
         //  Session::flush();
         /* Auth::logout(); */
         return redirect()->back()->with('success', 'User Logout Successfully');
    }
     /* end user */
}
