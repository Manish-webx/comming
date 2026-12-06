<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Models\Customer;
use Session;
use Mail;

class CustomerController extends Controller
{
    public function index()
    {
        $ItemData = Customer::orderBy('id', 'DESC')->get();
        return view('admin.customer.index')->with("result",$ItemData);
    }

    public function edit($id)
    {
        $UserData = Customer::where(['id'=>$id])->first();
        return view('admin.customer.update')->with(["result"=>$UserData]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'=>'required',
            'first_name'=>'required',
            'last_name'=>'required',
            'dob'=>'required',
            'address'=>'required',
            'city'=>'required',
            'zip_code'=>'required',
            'country'=>'required',
            'telephone'=>'required|min:10'
        ]);
        $data = $request->all();
        Customer ::find($id)->update($data);
        return redirect()->to('customer/listing')->with('success','Record Updated Successfully!');
    }
}
