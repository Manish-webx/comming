<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Permission;
use App\Models\Department;
use App\Models\User;
use App\Models\VendorMaster;
use App\Models\State;
use App\Models\District;
use App\Models\City;
use App\Models\Block;
use App\Models\Panchayat;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Permission\Models\Role;
use App\Mail\VendorLoginCredentials;
use Mail;
use Illuminate\Support\Facades\Hash;

class VendorMasterController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:vendor-master-list|vendor-master-add|vendor-master-edit|vendor-master-delete', ['only' => ['index','show']]);
        $this->middleware('permission:vendor-master-add', ['only' => ['create','store']]);
        $this->middleware('permission:vendor-master-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:vendor-master-delete', ['only' => ['destroy']]);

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
        //$user = User::join('vendor_master as v_m','v_m.email','=','users.email')->select('users.status','v_m.*')->get();
        $departements = Department::all();
        $vendormaster = VendorMaster::all();
        $states = State::all();
        $users = User::all();
        $logged_users = User::join('vendor_master as v_m','v_m.email','=','users.email')->select('users.*')->where('users.last_session','!=', '')->get();
        /* dd($logged_users); */
        $districts = District::all();
        return view('admin/vendors/index',compact('vendormaster','states','districts','users','logged_users'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $departments = Department::all();
        $states = State::all();
        return view('admin/vendors/add',compact('departments','states'));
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
            'vendor_type'=>'required',
            'name' => 'required|unique:vendor_master,name',
            'mobile' => 'required|unique:vendor_master,mobile',
            'email' => 'required|unique:vendor_master,email|email',
            'company_name' =>'required_if:vendor_type,==,2|nullable|unique:vendor_master,company_name',
            'company_email' =>'required_if:vendor_type,==,2|nullable|unique:vendor_master,company_email',
            'company_mobile' =>'required_if:vendor_type,==,2|nullable|unique:vendor_master,company_mobile',
            'company_cin' =>'required_if:vendor_type,==,2|nullable',
            'pan_no' =>'required|unique:vendor_master,pan_no',
            'gst_no' =>'required_if:vendor_type,==,2|nullable',
            'adhaar_no' =>'required_if:vendor_type,==,1|nullable|unique:vendor_master,adhaar_no',
            'state' => 'required',
            'district' => 'required',
            'city'=>'required',
            /* 'block'=>'required',
            'panchayat'=>'required', */
            'pan_document' => 'required',
            'gst_document' =>'required_if:vendor_type,==,2|nullable',
            'adhaar_document' => 'required',
            'adhaar_document_back' =>'required',
            'rpp_document' =>'required_if:vendor_type,==,2|nullable'
        ]);

        /* required_if:vendor_type,==,1|nullable */

        $slug = str_replace(' ', '-', strtolower($request->name));
        $data = $request->all();
        $data['slug'] = $slug;
        $data['status'] = 0;
        $data['created_by'] = Auth::user()->id;

        if ($logo = $request->file('pan_document')) {
            $destinationPath = 'uploads/vendors/pan';
            $logoImage = date('YmdHis') . "pan" . "." . $logo->getClientOriginalExtension();
            $logo->move($destinationPath, $logoImage);
            $data['pan_document'] = "$logoImage";
        }

        if ($logo = $request->file('gst_document')) {
            $destinationPath = 'uploads/vendors/gst';
            $logoImage = date('YmdHis') . "gst" . "." . $logo->getClientOriginalExtension();
            $logo->move($destinationPath, $logoImage);
            $data['gst_document'] = "$logoImage";
        }

        if ($logo = $request->file('adhaar_document')) {
            $destinationPath = 'uploads/vendors/adhaar';
            $logoImage = date('YmdHis') . "adhaar_front" . "." . $logo->getClientOriginalExtension();
            $logo->move($destinationPath, $logoImage);
            $data['adhaar_document'] = "$logoImage";
        }

        if ($logo = $request->file('adhaar_document_back')) {
            $destinationPath = 'uploads/vendors/adhaar';
            $logoImage = date('YmdHis') . "adhaar_back" . "." . $logo->getClientOriginalExtension();
            $logo->move($destinationPath, $logoImage);
            $data['adhaar_document_back'] = "$logoImage";
        }

        if ($logo = $request->file('rpp_document')) {
            $destinationPath = 'uploads/vendors/rpp';
            $logoImage = date('YmdHis') . "rpp" . "." . $logo->getClientOriginalExtension();
            $logo->move($destinationPath, $logoImage);
            $data['rpp_document'] = "$logoImage";
        }

        VendorMaster::create($data);

        return redirect()->route('vendor-master.index')->with('success','Record Added Successfully !');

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
        $departments = Department::all();
        $states = State::all();
        $district = District::all();
        
        $city = City::all();
        $block = Block::all();
        $panchayat = Panchayat::all();
        $data = VendorMaster::find($id);
        $multidistrict = json_decode($data->multi_district);
        $data['selected_state'] = $multidistrict;
        if(!empty($multidistrict)){
            $multi_district = District::whereIn('id',$multidistrict)->get();
            $data['selected_district'] = $multi_district;
        }
        return view('admin/vendors/edit',compact('departments','states','district','city','block','panchayat','data'));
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
            'vendor_type'=>'required',
            'name' => 'required',
            'mobile' => 'required',
            'email' => 'required|email',
            'company_name' =>'required_if:vendor_type,==,2|nullable',
            'company_email' =>'required_if:vendor_type,==,2|nullable',
            'company_mobile' =>'required_if:vendor_type,==,2|nullable',
            'company_cin' =>'required_if:vendor_type,==,2|nullable',
            'pan_no' =>'required',
            'gst_no' =>'required',
            'adhaar_no' =>'required_if:vendor_type,==,1|nullable',
            'state' => 'required',
            'district' => 'required',
            // 'pan_document' => 'required_if:pan_document,==,""',
            // 'gst_document' =>'required_if:gst_document,==,""',
            // 'adhaar_document' => 'required_if:adhaar_document,==,""',
            // 'adhaar_document_back' =>'required_if:adhaar_document_back,==,""',
            // 'rpp_document' =>'required_if:rpp_document,==,""'
        ]);

        $slug = str_replace(' ', '-', strtolower($request->name));
        $input = $request->all();
        $input['slug'] = $slug;
        $input['status'] = 0;
        $input['created_by'] = Auth::user()->id;
        if($request->multi_state != ''){
            $input['multi_state']=json_encode($input['multi_state']);
            $input['multi_district']=json_encode($input['multi_district']);
        }
        $data = VendorMaster::find($id);
        if ($logo = $request->file('pan_document')) {
            $destinationPath = 'uploads/vendors/pan';
            $logoImage = date('YmdHis') . "pan" . "." . $logo->getClientOriginalExtension();
            $logo->move($destinationPath, $logoImage);
            $input['pan_document'] = "$logoImage";
        }

        if ($logo = $request->file('gst_document')) {
            $destinationPath = 'uploads/vendors/gst';
            $logoImage = date('YmdHis') . "gst" . "." . $logo->getClientOriginalExtension();
            $logo->move($destinationPath, $logoImage);
            $input['gst_document'] = "$logoImage";
        }

        if ($logo = $request->file('adhaar_document')) {
            $destinationPath = 'uploads/vendors/adhaar';
            $logoImage = date('YmdHis') . "adhaar_front" . "." . $logo->getClientOriginalExtension();
            $logo->move($destinationPath, $logoImage);
            $input['adhaar_document'] = "$logoImage";
        }

        if ($logo = $request->file('adhaar_document_back')) {
            $destinationPath = 'uploads/vendors/adhaar';
            $logoImage = date('YmdHis') . "adhaar_back" . "." . $logo->getClientOriginalExtension();
            $logo->move($destinationPath, $logoImage);
            $input['adhaar_document_back'] = "$logoImage";
        }

        if ($logo = $request->file('rpp_document')) {
            $destinationPath = 'uploads/vendors/rpp';
            $logoImage = date('YmdHis') . "rpp" . "." . $logo->getClientOriginalExtension();
            $logo->move($destinationPath, $logoImage);
            $input['rpp_document'] = "$logoImage";
        }

        $data->update($input);
        return redirect()->route('vendor-master.index')->with('success','Record Updated Successfully !');
        

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = VendorMaster::find($id)->delete();
        return redirect()->route('vendor-master.index')->with('success','Record Deleted successfully');
    }

    /* public function change_status2($id)
    {
        $data1 = VendorMaster::find($id)->update(['status'=>0]);
        $data2 = User::where('vendor_master_id','=',$id)->update(['status'=>0]);
        return redirect()->route('vendor-master.index')->with('success','Status Changed successfully');
    } */

    public function change_status($id)
    {
        $vendor = VendorMaster::find($id);
        $exist_user = User::select('*')->where(['email'=>$vendor->email,'contact_no'=>$vendor->mobile,'deleted_at'=>0])->first();
        if($vendor->status == 1)
        {
            $data1 = VendorMaster::find($id)->update(['status'=>0]);
            $data2 = User::where('id','=',$exist_user->id)->update(['vendor_master_id'=>$id,'status'=>0]);
            $message = 'Status Changed Successfully !';
        }
        else
        {
            if($vendor->status == 0)
            {
                
                /* echo $exist_user; die; */
                if(empty($exist_user)){
                    $data1 = VendorMaster::find($id)->update(['status'=>1]);

                    $roles = 2;
                    $password = mt_rand();
                    $user = User ::create([
                        'name'=>$vendor->name,
                        'email'=>$vendor->email,
                        'password'=>Hash::make($password),
                        'vendor_master_id'=>$id,
                        'contact_no'=>$vendor->mobile,
                        'created_by'=>Auth::user()->id,
                    ]);
                    $user->assignRole($roles);
                
                $details = [
                    'name'=>$vendor->name,
                    'email'=>$vendor->email,
                    'password'=>$password,
                    'body' => 'Here Are Your Login Credentials Provide By Us!'
                ];
                
                $send  = \Mail::to($vendor->email)->send(new \App\Mail\VendorLoginCredentials($details));
                $message = '';
                if($send) {
                    $message = 'User Created Successfully !';
                }
            }else{
                $data1 = VendorMaster::find($id)->update(['status'=>1]);
                $data2 = User::where('id','=',$exist_user->id)->update(['vendor_master_id'=>$id,'status'=>1]);
                $message = 'Status Changed Successfully!';

            }

            }
        
        

        
        }

        return redirect()->route('vendor-master.index')->with('success', $message);
    }


}
