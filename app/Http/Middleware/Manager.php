<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\User;
use App\Models\Roles\Role;
use Illuminate\Http\Request;

class Manager
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if(auth()->user() == "")
        {
           return redirect('/');
         }
       else
       {
            $user = User::where('email', auth()->user()->email)->first();
            $role_name = Role::where('id', $user->role_id)->first();
            if($role_name->role_name == 'Manager' || $role_name->role_name == 'Employee')
            {
            return $next($request);
            }
            return redirect('/logout');
       }
    }
}
