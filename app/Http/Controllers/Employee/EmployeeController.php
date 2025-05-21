<?php

namespace App\Http\Controllers\Employee;

use App\Models\User;
use App\Models\Roles\Role;
use Illuminate\Http\Request;
use App\Models\Manager\Manager;
use App\Models\Employee\Employee;
use App\Models\Hospital\Hospital;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function __construct()
    {
        return $this->middleware(['Manager']);
    }
    public function index()
    {
    $user = auth()->user()->manager_id;
    $hospital = Manager::where('id', $user)->first('hospital_id');
    $employees = Employee::where('hospital_id', $hospital->hospital_id)
                            ->where('manager_id', $user)->get();

    return view('manager.employee.index')->with('employees', $employees);
    }

    public function create()
    {
        $email = auth()->user()->email;
        $hospital_id = Manager::where('email', $email)->first('hospital_id');
        $hospital = Hospital::where('id', $hospital_id->hospital_id)->first();
        return view('manager.employee.create')->with('hospital', $hospital);
    }

    public function store(Request $request)
    {
        $role_id = Role::where('role_name', 'Employee')->first();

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
    
       Employee::create([
           'firstname'=>$request->firstname,
           'middlename'=>$request->middlename,
           'lastname'=>$request->lastname,
           'email'=>$request->email,
           'document_type'=>$request->document_type,
           'document_number'=> $request->document_number,
           'DOB'=>date('Y-m-d', strtotime($request->DOB)),
           'phone_number'=>$request->phone,
           'username'=>$request->username,
           'role_id'=>$role_id->id,
           'hospital_id'=>$request->hospital,
           'password'=>Hash::make($request->password),
           'manager_id'=> auth()->user()->manager_id,
       ]);
       $employee = Employee::where('email', $request->email)->first('id');
       User::create([
            'username'=> $request->username,
            'email'=>$request->email,
            'role_id'=>$role_id->id,
            'password'=>Hash::make($request->password),
            'employee_id'=> $employee->id,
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
    
       Employee::create([
           'firstname'=>$request->firstname,
           'middlename'=>$request->middlename,
           'lastname'=>$request->lastname,
           'email'=>$request->email,
           'document_type'=>$request->document_type,
           'document_number'=> $request->document_number,
           'DOB'=>date('Y-m-d', strtotime($request->DOB)),
           'phone_number'=>$request->phone,
           'username'=>$request->username,
           'role_id'=>$role_id->id,
           'hospital_id'=>$request->hospital,
           'password'=>Hash::make($request->password),
           'manager_id'=> auth()->user()->manager_id,
       ]);
       $employee = Employee::where('email', $request->email)->first('id');
       User::create([
            'username'=> $request->username,
            'email'=>$request->email,
            'role_id'=>$role_id->id,
            'password'=>Hash::make($request->password),
            'employee_id'=> $employee->id,
        ]); 
       }
       return redirect('/employees')->with('success', 'Employee created successfully!'); 
    }

    public function show($id)
    {
        $user = auth()->user()->manager_id;
        $employee = Employee::where('id', $id)->where('manager_id', $user)->first();
        if($employee == ""){
            return redirect('/405');
        }
        else
        {
            $status = User::where('employee_id', $employee->id)->first('status');
            return view('manager.employee.show',[
                'employee'=> $employee,
                'status'=> $status,
            ]);
        }
       
    }

    public function edit($id)
    {
        $user = auth()->user()->manager_id;
        $employee = Employee::where('id', $id)->where('manager_id', $user)->first();
        if($employee == ""){
            return redirect('/405');
        }
        else
        {
        $employee = Employee::where('id', $id)->first();
        $hospital = Hospital::where('id', $employee->hospital_id)->first();
        return view('manager.employee.edit',[
            'employee'=> $employee,
            'hospital'=> $hospital,
        ]);
        }
    }

    public function update(Request $request, $id)
    {
        $user = auth()->user()->manager_id;
        $employee = Employee::where('id', $id)->where('manager_id', $user)->first();
        if($employee == ""){
            return redirect('/405');
        }
        else
        {
        $request->validate([
            'phone'=> 'required | numeric | regex:/^([0-9\s\-\+\(\)]*)$/|min:10',
            'username'=> 'required',
            'hospital'=> 'required'
        ]);

        Employee::where('id', $id)->update([
            'phone_number'=> $request->phone,
            'username' => $request->username,
            'hospital_id' => $request->hospital,
        ]);
        User::where('email', $request->email)->update([
            'username'=> $request->username
        ]);
        return redirect('/employees')->with('success', 'Employee account was updated successfully!');
        }
    }

    public function destroy($id)
    {
        return back()->with('warning', "Access denied! You can not perform this action.");
    }
    public function unAsign($id)
    {
        $user = auth()->user()->manager_id;
        $employee = Employee::where('id', $id)->where('manager_id', $user)->first();
        if($employee == ""){
            return redirect('/405');
        }
        else
        {
        $user = User::where('employee_id', $id)->first();
        User::where('employee_id', $user->employee_id)->update([
            'status' => 'Inactive'
        ]);
        return back();
        }
    }
     public function assign($id)
    {
        $user = auth()->user()->manager_id;
        $employee = Employee::where('id', $id)->where('manager_id', $user)->first();
        if($employee == ""){
            return redirect('/405');
        }
        else
        {
        $user = User::where('employee_id', $id)->first();
        User::where('employee_id', $user->employee_id)->update([
            'status' => 'Active'
        ]);
        return back();
        }
    }
}
