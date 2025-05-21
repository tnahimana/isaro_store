<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Models\Roles\Role;
use App\Models\Admin\Admin;
use Illuminate\Http\Request;
use App\Models\Roles\Document;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function __construct()
    {
        $this->middleware(['Admin']);
    }
    public function index()
    {
      $admins = Admin::orderBy('created_at')->get();  
      return view('auth.index',[
          'admins'=> $admins
      ]); 
    }

    public function create()
    {
      $role_id = Role::where('role_name', 'Admin')->first();
      return view('auth.register')->with('role_id', $role_id); 
    }

    public function store(Request $request)
    {   
        $role_id = $request->role;
        $doc_id = $request->document_type;
        $document_type = Document::where('id', $doc_id)->first('document_type');
        if($doc_id === 1)
        {
             $request->validate([
            'firstname' => 'required | min:2',
            'lastname' => 'required | min:2',
            'email' => 'required | email | unique:admins',
            'username' => 'required | min:5',
            'document_type' => 'required',
            'document_number' => 'required | numeric |digits:16 | unique:admins',
            'phone_number' => 'required|regex:/^([0-9\s\-\+\(\)]*)$/|min:10 | unique:admins',
            'password' => 'required| confirmed | min:8',
            'DOB'=> 'required|date|before: - 18 years',
            'password_confirmation'=> 'required | min:8'
            ]);
            Admin::create([
                'firstname'=> $request->firstname,
                'middlename'=> $request->middlename,
                'lastname'=> $request->lastname,
                'email'=> $request->email,
                'username'=> $request->username,
                'document_type'=> $document_type->document_type,
                'document_number'=> $request->document_number,
                'DOB'=> date('Y-m-d', strtotime($request->DOB)),
                'phone_number'=> $request->phone_number,
                'role_id'=> $role_id,
                'password'=> Hash::make($request->password)
            ]);
            $admin = Admin::where('email', $request->email)->first('id');
              User::create([
                'username'=> $request->username,
                'email'=> $request->email,
                'document_type'=> $request->document_type,
                'password'=> Hash::make($request->password),
                'role_id'=> $role_id,
                'admin_id'=> $admin->id,
            ]);
            
        return redirect('/admins')->with('success', 'Account Created Successfull!');
        }else
        {
             $request->validate([
            'firstname' => 'required | min:2',
            'lastname' => 'required | min:2',
            'email' => 'required | email | unique:admins',
            'username' => 'required | min:5',
            'document_type' => 'required',
            'document_number' => 'required | | unique:admins',
            'phone_number' => 'required|regex:/^([0-9\s\-\+\(\)]*)$/|min:10 | unique:admins',
            'password' => 'required| confirmed | min:8',
            'DOB'=> 'required|date|before: - 18 years',
            'password_confirmation'=> 'required | min:8'
            ]);
            Admin::create([
                'firstname'=> $request->firstname,
                'middlename'=> $request->middlename,
                'lastname'=> $request->lastname,
                'email'=> $request->email,
                'username'=> $request->username,
                'document_type'=> $request->document_type,
                'document_number'=> $request->document_number,
                'DOB'=> date('Y-m-d', strtotime($request->DOB)),
                'phone_number'=> $request->phone_number,
                'role_id'=> $role_id,
                'password'=> Hash::make($request->password),
                
            ]);
             $admin = Admin::where('email', $request->email)->first('id');
              user::create([
                'username'=> $request->username,
                'email'=> $request->email,
                'document_type'=> $request->document_type,
                'password'=> Hash::make($request->password),
                'role_id'=> $role_id,
                'admin_id'=> $admin->id,
            ]);
             
        return redirect('/admins')->with('success', 'Account Created Successfull!');
        }

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Admin $admin)
    {
        return view('auth.show')->with('admin', $admin);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Admin $admin)
    {
        $user = User::where('admin_id', $admin->id)->first();
        $admin->delete();
        return redirect('/admins');
    }
}
