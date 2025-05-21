<?php

namespace App\Http\Controllers\Manager;

use App\Models\User;
use App\Models\Roles\Role;
use Illuminate\Http\Request;
use App\Models\Manager\Manager;
use App\Models\Hospital\Hospital;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class ManagerController extends Controller
{
    public function __construct()
    {
        $this->middleware(['Admin']);
    }
    public function index()
    {
         $managers = Manager::all();
        return view('admin.manager.index',[
            'managers'=> $managers,
        ]);
    }

    public function create()
    {
         $hospitals = Hospital::where('assignment','Not Assigned')->get();
        return view('admin.manager.create',[
            'hospitals'=> $hospitals
        ]);
    }

    public function store(Request $request)
    {
        $role_id = Role::where('role_name', 'Manager')->first();
        $doc_number = $request->document_number;
       if($doc_number == 'NID'){
           $this->validate($request,[
            'firstname'=> 'required | min:3',
            'lastname'=> 'required | min:3',
            'email'=> 'required | email | unique:managers',
            'document_type'=> 'required',
            'document_number'=> 'required | min:16 | max:17 | unique:managers',
            'DOB'=> 'required | date | before: - 18 years',
            'phone'=> 'required | numeric | regex:/^([0-9\s\-\+\(\)]*)$/|min:10',
            'username'=> 'required | unique:managers',
            'password'=> 'required | min:8 | confirmed',
            'password_confirmation'=> 'required | min:8',
            'hospital'=> 'required'
       ]);
       
       Manager::create([
           'firstname'=>$request->firstname,
           'middlename'=>$request->middlename,
           'lastname'=>$request->lastname,
           'email'=>$request->email,
           'document_type'=>$request->document_type,
           'document_number'=> $request->document_number,
           'DOB'=> date('Y-m-d', strtotime($request->DOB)),
           'phone_number'=>$request->phone,
           'username'=>$request->username,
           'role_id'=>$role_id->id,
           'hospital_id'=>$request->hospital,
           'password'=>Hash::make($request->password),
       ]);
       $manager = Manager::where('email', $request->email)->first('id');
        User::create([
            'username'=> $request->username,
            'email'=>$request->email,
            'role_id'=>$role_id->id,
            'password'=>Hash::make($request->password),
            'manager_id'=> $manager->id,
        ]);
        Hospital::where('id', $request->hospital)->update([
            'assignment'=> 'Assigned'
        ]);
       }else{
           $this->validate($request,[
            'firstname'=> 'required | min:3',
            'lastname'=> 'required | min:3',
            'email'=> 'required | email | unique:managers',
            'document_type'=> 'required',
            'document_number'=> 'required | max:17 | unique:managers',
            'DOB'=> 'required | date | before: - 18 years',
            'phone'=> 'required | numeric | regex:/^([0-9\s\-\+\(\)]*)$/|min:10',
            'username'=> 'required | unique:managers',
            'password'=> 'required | min:8 | confirmed',
            'password_confirmation'=> 'required | min:8',
            'hospital'=> 'required'
       ]);
    
       Manager::create([
           'firstname'=>$request->firstname,
           'middlename'=>$request->middlename,
           'lastname'=>$request->lastname,
           'email'=>$request->email,
           'document_type'=>$request->document_type,
           'document_number'=> $request->document_number,
           'DOB'=> date('Y-m-d', strtotime($request->DOB)),
           'phone_number'=>$request->phone,
           'username'=>$request->username,
           'role_id'=>$role_id->id,
           'hospital_id'=>$request->hospital,
           'password'=>Hash::make($request->password),
       ]);
       $manager = Manager::where('email', $request->email)->first('id');
       User::create([
            'username'=> $request->username,
            'email'=>$request->email,
            'role_id'=>$role_id->id,
            'password'=>Hash::make($request->password),
            'manager_id'=> $manager->id,
        ]);
        Hospital::where('id', $request->hospital)->update([
            'assignment'=> 'Assigned'
        ]);
       }
        alert()->success('Managers created successfully!')->persistent('Close');
       return redirect('/managers')->with('success', 'Managers created successfully!'); 
    }

    public function show(Manager $manager)
    {
        return view('admin.manager.show')->with('manager', $manager);
    }
    public function edit($id)
    {
        $manager = Manager::where('id', $id)->first();
        $hospitals = Hospital::where('assignment', 'Not Assigned')->get();
        return view('admin.manager.edit',[
            'manager'=> $manager,
            'hospitals'=>$hospitals
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'phone'=> 'required | numeric | regex:/^([0-9\s\-\+\(\)]*)$/|min:10',
            'username'=> 'required',
            'hospital'=> 'required'
        ]);
        Manager::where('id', $id)->update([
            'phone_number'=> $request->phone,
            'username' => $request->username,
            'hospital_id' => $request->hospital,
        ]);
        Hospital::where('id', $request->hospital)->update([
            'assignment' => 'Assigned'
        ]);
        Hospital::where('id', $request->old_hospital)->update([
            'assignment' => 'Not Assigned'
        ]);
        User::where('email', $request->email)->update([
            'username'=> $request->username
        ]);
        alert()->success('Manager account was updated successfully!')->persistent('Close');
        return redirect('/managers')->with('success', 'Manager account was updated successfully!');
    }

    public function destroy(Manager $manager)
    {
        $manager->delete();
        return redirect('/managers');
    }

    public function unAsign($id)
    {
        $hospital_id = Manager::where('id', $id)->first();
        Hospital::where('id', $hospital_id->hospital_id)->update([
            'assignment' => 'Not Assigned'
        ]);
        return back();
    }
}
