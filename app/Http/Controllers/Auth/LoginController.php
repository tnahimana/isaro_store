<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Models\Roles\Role;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    
    // public function __construct()
    // {
    //     $this->middleware('guest')->except('logout');
    // }

    public function index()
    {
        if(auth()->user() != "")
        {
            return redirect('/dashboard');
        }
        return view('auth.login');
    }
    public function store(Request $request)
    {

        $request->validate([
            'email'=> 'required | email',
            'password'=> 'required',
        ]);

        $user = User::where('email', $request->email)->first();
        if($user == "")
        {
            return back()->with('status', 'Invalid login details'); 
        }
        elseif($user->status == 'Active')
        {
            $role_name = Role::where('id', $user->role_id)->first();
            $token = $user->createToken('myapptoken')->plainTextToken;

            if($role_name->role_name == 'Admin')
            {
               if(!auth()->guard('web')->attempt($request->only('email','password'),$request->remember))
               {
                    return back()->with('status','Invalid login details');
               }
               elseif(auth()->guard('web')->attempt($request->only('email','password'),$request->remember))
               {
               $new_session_id = \Session::getId(); //get new session_id after user sign in

                if ($user->session_id != '') {
                    $last_session = \Session::getHandler()->read($user->session_id);

                    if ($last_session) {
                        if (\Session::getHandler()->destroy($user->session_id)) {

                        }
                    }
                }
                User::where('id', $user->id)->update(['session_id' => $new_session_id]);
                $user = auth()->guard('web')->user();
                  
                return redirect('/dashboard');  
                }
            }
            else if($role_name->role_name == 'Manager')
            {
               if(!auth()->guard('web')->attempt($request->only('email','password'),$request->remember))
               {
                    return back()->with('status','Invalid login details');
               }
               elseif(auth()->guard('web')->attempt($request->only('email','password'),$request->remember))
               {
               $new_session_id = \Session::getId(); //get new session_id after user sign in

                if ($user->session_id != '') {
                    $last_session = \Session::getHandler()->read($user->session_id);

                    if ($last_session) {
                        if (\Session::getHandler()->destroy($user->session_id)) {

                        }
                    }
                }
                User::where('id', $user->id)->update(['session_id' => $new_session_id]);
                $user = auth()->guard('web')->user();
                  
                return redirect('/dashboard');  
                }
            }
             else if($role_name->role_name == 'Employee')
            {
               if(!auth()->guard('web')->attempt($request->only('email','password'),$request->remember))
               {
                    return back()->with('status','Invalid login details');
               }elseif(auth()->guard('web')->attempt($request->only('email','password'),$request->remember))
               {
               $new_session_id = \Session::getId(); //get new session_id after user sign in

                if ($user->session_id != '') {
                    $last_session = \Session::getHandler()->read($user->session_id);

                    if ($last_session) {
                        if (\Session::getHandler()->destroy($user->session_id)) {

                        }
                    }
                }
                User::where('id', $user->id)->update(['session_id' => $new_session_id]);
                $user = auth()->guard('web')->user();
                  
                return redirect('/dashboard');  
                }
            }
            else if($role_name->role_name == 'Doctor')
            {
               if(!auth()->guard('web')->attempt($request->only('email','password'),$request->remember))
               {
                    return back()->with('status','Invalid login details');
               }elseif(auth()->guard('web')->attempt($request->only('email','password'),$request->remember))
               {
               $new_session_id = \Session::getId(); //get new session_id after user sign in

                if ($user->session_id != '') {
                    $last_session = \Session::getHandler()->read($user->session_id);

                    if ($last_session) {
                        if (\Session::getHandler()->destroy($user->session_id)) {

                        }
                    }
                }
                User::where('id', $user->id)->update(['session_id' => $new_session_id]);
                $user = auth()->guard('web')->user();
                  
                return redirect('/dashboard');  
                }  
            }
            }
            else
            {
                return back()->with('status', 'Your account is inactive, 
                Contact your employer for further assistance');
            }
        
        }
    public function logout(Request $request)
    {
        \Session::flush();
        \Session::put('success', 'Logout Successful!');
        return redirect()->to('/');
    }

}
