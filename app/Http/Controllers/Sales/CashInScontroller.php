<?php

namespace App\Http\Controllers\Sales;

use App\Models\Sale\Sales;
use Illuminate\Http\Request;
use App\Models\Manager\Manager;
use App\Models\Employee\Employee;
use App\Http\Controllers\Controller;

class CashInScontroller extends Controller
{
    public function __construct()
    {
        return $this->middleware(['Manager']);
    }
    public function index()
    {

        $user = auth()->user()->manager_id;
        $emp = auth()->user()->employee_id;
        $manager = Manager::where('id', $user)->first();
        $employee = Employee::where('id', $emp)->first();

        if((int)$user > 0 && $manager->hospital->name != "")
        {
            $sales = Sales::where('hospital_id', $manager->hospital_id)->orderBy('updated_at', 'DESC')->get();
            return view('manager.sales.cashin',[
                'manager'=> $manager,
                'sales'=> $sales,
            ]);
        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
            $sales = Sales::where('hospital_id', $employee->hospital_id)
                            ->where('employee_id', $employee->id)->orderBy('updated_at', 'DESC')->get();
            return view('employee.sales.cashin',[
                'manager'=> $employee,
                'sales'=> $sales,
            ]);
        }
        else{
            return redirect('/dashboard')->with('error', 'You are not allowed to perform this action!');
        }

    }
}
