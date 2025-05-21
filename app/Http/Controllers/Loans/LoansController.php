<?php

namespace App\Http\Controllers\Loans;

use App\Models\Drug\Drug;
use App\Models\Sale\Sales;
use App\Models\Funds\Funds;
use App\Models\Loans\Loans;
use App\Models\Price\Price;
use Illuminate\Http\Request;
use App\Models\Stock\Instock;
use App\Models\Manager\Manager;
use App\Models\Employee\Employee;
use Illuminate\Support\Facades\DB;
use App\Models\Customers\Customers;
use App\Models\Sale\TemporalySales;
use App\Http\Controllers\Controller;

class LoansController extends Controller
{
   public function __construct()
   {
       $this->middleware(['Manager']);
   }
    public function index()
    {
        $user = auth()->user()->manager_id;
        $user_id = auth()->user()->id;
        $emp = auth()->user()->employee_id;
        $manager = Manager::where('id', $user)->first();
        $employee = Employee::where('id', $emp)->first();
        if((int)$user > 0 && $manager->hospital->name != "")
        {
           $customers = Customers::where('manager_id', $user)->get();
           return view('manager.loan.index',[
            'customers'=> $customers,
            'employee'=> $manager
        ]);
        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
        $customers = Customers::where('manager_id', $employee->manager_id)->get();
        return view('employee.loan.index',[
            'customers'=> $customers,
            'employee'=> $employee
        ]);
        }
    }
    public function create()
    {
        $user = auth()->user()->manager_id;
        $user_id = auth()->user()->id;
        $emp = auth()->user()->employee_id;
        $manager = Manager::where('id', $user)->first();
        $employee = Employee::where('id', $emp)->first();
        $customers = Customers::get();
        if((int)$user > 0 && $manager->hospital->name != "")
        {
        return view('manager.loan.create');
        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
        return view('employee.loan.create');
        }

    }
    public function store(Request $request)
    {
        $request->validate([
            'firstname'=> 'required | min:3',
            'lastname'=> 'required | min:3',
            'phone_number'=> 'required | numeric | regex:/^([0-9\s\-\+\(\)]*)$/|min:10 | unique:customers',
        ]);
        $user = auth()->user()->manager_id;
        $user_id = auth()->user()->id;
        $emp = auth()->user()->employee_id;
        $employee = Employee::where('id', $emp)->first();
        $manager = Manager::where('id', $user)->first();
        if((int)$user > 0 && $manager->hospital->name != "")
        {
        Customers::create([
            'firstname'=> $request->firstname,
            'middlename'=> $request->middlename,
            'lastname'=> $request->lastname,
            'phone_number'=> $request->phone_number,
            'manager_id'=> $user,
        ]);
        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
        Customers::create([
            'firstname'=> $request->firstname,
            'middlename'=> $request->middlename,
            'lastname'=> $request->lastname,
            'phone_number'=> $request->phone_number,
            'manager_id'=> $employee->manager_id,
            'employee_id'=> $emp,
        ]);
        }
        return redirect('/customers')->with('success', 'Customer added Successfully!');
    }
    public function show($id)
    {
        $loans = Loans::where('customer_id', $id)->orderBy('created_at', 'Desc')->get();
        $customers = Customers::where('id', $id)->first();
        $funds = Funds::where('customer_id', $id)->get();
        $user = auth()->user()->manager_id;
        $user_id = auth()->user()->id;
        $emp = auth()->user()->employee_id;
        $manager = Manager::where('id', $user)->first();
        $employee = Employee::where('id', $emp)->first();
        $customers = Customers::where('id', $id)->first();
        if((int)$user > 0 && $manager->hospital->name != "")
        {
        return view('manager.loan.show',[
            'loans'=> $loans,
            'customer'=> $id,
            'customers'=> $customers,
            'funds'=> $funds,
        ]);
        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
        return view('employee.loan.show',[
            'loans'=> $loans,
            'customer'=> $id,
            'customers'=> $customers,
            'funds'=> $funds,
        ]);
        }
    }

    public function payloan($id)
    {
        return view('employee.loan.payloan',[
            'id'=> $id
        ]);
    }

    public function payment(Request $request){
        $request->validate([
            'loan'=> 'required | numeric'
        ]);
        $emp = auth()->user()->employee_id;
        $emp_id = auth()->user()->id;
        $user = auth()->user()->manager_id;
        $user_id = auth()->user()->id;
        $manager = Manager::where('id', $user)->first();
        $employee = Employee::where('id', $emp)->first();
        if((int)$user > 0 && $manager->hospital->name != "")
        {
            Funds::create([
                'customer_id'=> $request->id,
                'funds'=> $request->loan,
                'manager_id'=> $user,
            ]);
            $loans = Loans::where('customer_id', $request->id)->get();
            $loaned = 0;
            foreach($loans as $loan){
                $loaned += $loan->loan_amount;
            }
            $funds = Funds::where('customer_id', $request->id)->get();
            $funded = 0;
            foreach($funds as $fund){
                $funded += $fund->funds;
            }
            if($funded >= $loaned)
            {
            Loans::where('customer_id', $request->id)->update([
                'status'=> 'Paid'
            ]);
            }
        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
            Funds::create([
                'customer_id'=> $request->id,
                'funds'=> $request->loan,
                'employee_id'=> $emp,
            ]);
            $loans = Loans::where('customer_id', $request->id)->get();
            $loaned = 0;
            foreach($loans as $loan){
                $loaned += $loan->loan_amount;
            }
            $funds = Funds::where('customer_id', $request->id)->get();
            $funded = 0;
            foreach($funds as $fund){
                $funded += $fund->funds;
            }
            if($funded >= $loaned)
            {
            Loans::where('customer_id', $request->id)->update([
                'status'=> 'Paid'
            ]);
            }

        }
        $paid = '/customers/'. $request->id;
        return redirect($paid)->with('success', 'Laon Funds Added Successfully!');
    }

    public function customer($id)
    {
        $user = auth()->user()->manager_id;
        $user_id = auth()->user()->id;
        $emp = auth()->user()->employee_id;
        $manager = Manager::where('id', $user)->first();
        $employee = Employee::where('id', $emp)->first();
        $customer = Customers::where('id', $id)->first();
        if((int)$user > 0 && $manager->hospital->name != "")
        {
        return view('manager.loan.customerShow',[
            'customer'=>$customer
        ]);
        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
        return view('employee.loan.customerShow',[
            'customer'=>$customer
        ]);
        }
    }

    public function paymentconfirm($id)
    {
        $emp = auth()->user()->employee_id;
        $emp_id = auth()->user()->id;
        $user = auth()->user()->manager_id;
        $user_id = auth()->user()->id;
        $manager = Manager::where('id', $user)->first();
        $employee = Employee::where('id', $emp)->first();
        $loans = Loans::where('id', $id)->first();
        if((int)$user > 0 && $manager->hospital->name != "")
        {
        Loans::where('id', $id)->update([
            'status'=> 'Paid',
        ]);
        Funds::create([
            'customer_id'=> $loans->customer_id,
            'funds'=> $loans->loan_amount,
            'manager_id'=> $user,
        ]);
        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
            Loans::where('id', $id)->update([
            'status'=> 'Paid',
            ]);
            Funds::create([
                'customer_id'=> $loans->customer_id,
                'funds'=> $loans->loan_amount,
                'employee_id'=> $emp,
            ]);
        }
        $link = '/customers/'. $loans->customer_id;
        return redirect($link)->with('success', 'Payment Confirmed Successfully!');
    }

    public function confirmloan(Request $request)
    {
        $request->validate([
            'name'=> 'required'
        ]);
        $emp = auth()->user()->employee_id;
        $emp_id = auth()->user()->id;
        $user = auth()->user()->manager_id;
        $user_id = auth()->user()->id;
        $manager = Manager::where('id', $user)->first();
        $employee = Employee::where('id', $emp)->first();
        if((int)$user > 0 && $manager->hospital->name != "")
        {
            $sales = TemporalySales::where('user_id', $user_id)->where('drug_status', 'Not Filled')
                                     ->where('hospital_id', $manager->hospital->id)->get();
            foreach($sales as $sale)
            {
                Sales::create([
                    'drug_name' => $sale->drug_name,
                    'package_quantity' => $sale->package_quantity,
                    'package_container' => $sale->package_container,
                    'package_items' => $sale->package_items,
                    'user_id' => $sale->user_id,
                    'hospital_id' => $sale->hospital_id,
                    'price_id' => $sale->price_id,
                    'discount_box'=> $sale->discount_box,
                    'discount_pack'=> $sale->discount_pack,
                    'discount_items'=> $sale->discount_items,
                    'loan_status'=> 'Loaned',
                    'customer_id'=> $request->name,
                ]);
                $prices = Price::where('id', $sale->price_id)->first();
                $total_amount = (($sale->package_quantity * $prices->box_price) - ($sale->package_quantity * $sale->discount_box)) +
                                (($sale->package_container * $prices->pack_price) - ($sale->package_container * $sale->discount_pack))+
                                (($sale->package_items * $prices->item_price) - ($sale->package_items * $sale->discount_items));
                Loans::create([
                    'product_name' => $sale->drug_name,
                    'box' => $sale->package_quantity,
                    'pack' => $sale->package_container,
                    'items' => $sale->package_items,
                    'manager_id' => $user,
                    'customer_id' => $request->name,
                    'loan_amount'=> $total_amount,
                ]);
                $funds = Funds::where('customer_id', $request->name)->get();
                $loans = Loans::where('customer_id', $request->name)->get();
                $loan_amount = 0;
                $fund_amount = 0;
                foreach($funds as $fund){
                    $fund_amount += $fund->funds;
                }
                foreach($loans as $loan){
                    $loan_amount += $loan->loan_amount;
                }
                if($loan_amount <= $fund_amount || $fund_amount < 0)
                {
                    Loans::where('customer_id', $request->name)->where('status', 'Not Paid')
                           ->update([
                               'status'=> 'Paid'
                           ]);
                }
            }
            DB::table('temporaly_sales')->where('user_id', $user_id)->where('drug_status', 'Not Filled')->delete();
            return redirect('/sales')->with('success', 'Loan Order confirmed!');
        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
            $sales = TemporalySales::where('employee_id', $emp)->where('drug_status', 'Not Filled')
                                     ->where('hospital_id', $employee->hospital->id)->get();
            foreach($sales as $sale)
            {
                Sales::create([
                    'drug_name' => $sale->drug_name,
                    'package_quantity' => $sale->package_quantity,
                    'package_container' => $sale->package_container,
                    'package_items' => $sale->package_items,
                    'user_id' => $sale->user_id,
                    'hospital_id' => $sale->hospital_id,
                    'price_id' => $sale->price_id,
                    'user_id' => $emp_id,
                    'employee_id' => $emp,
                    'discount_box'=> $sale->discount_box,
                    'discount_pack'=> $sale->discount_pack,
                    'discount_items'=> $sale->discount_items,
                    'loan_status'=> 'Loaned',
                    'customer_id'=> $request->name,

                ]);
                $prices = Price::where('id', $sale->price_id)->first();
                $total_amount = (($sale->package_quantity * $prices->box_price) - ($sale->package_quantity * $sale->discount_box)) +
                                (($sale->package_container * $prices->pack_price) - ($sale->package_container * $sale->discount_pack))+
                                (($sale->package_items * $prices->item_price) - ($sale->package_items * $sale->discount_items));
                Loans::create([
                    'product_name' => $sale->drug_name,
                    'box' => $sale->package_quantity,
                    'pack' => $sale->package_container,
                    'items' => $sale->package_items,
                    'employee_id' => $emp,
                    'customer_id' => $request->name,
                    'loan_amount'=> $total_amount,
                ]);
                $funds = Funds::where('customer_id', $request->name)->get();
                $loans = Loans::where('customer_id', $request->name)->get();
                $loan_amount = 0;
                $fund_amount = 0;
                foreach($funds as $fund){
                    $fund_amount += $fund->funds;
                }
                foreach($loans as $loan){
                    $loan_amount += $loan->loan_amount;
                }
                if($loan_amount <= $fund_amount)
                {
                    Loans::where('customer_id', $request->name)->where('status', 'Not Paid')
                           ->update([
                               'status'=> 'Paid'
                           ]);
                }
            }
            DB::table('temporaly_sales')->where('employee_id', $emp)->where('drug_status', 'Not Filled')->delete();
            return redirect('/sales')->with('success', 'Loan Order confirmed!');
        }
        else
        {
            return redirect('/dashboard')->with('error', 'You are not allowed to perform this action!');
        }

    }

    public function confirmsale(Request $request)
    {
        $request->validate([
            'name'=> 'required'
        ]);
        $emp = auth()->user()->employee_id;
        $emp_id = auth()->user()->id;
        $user = auth()->user()->manager_id;
        $user_id = auth()->user()->id;
        $manager = Manager::where('id', $user)->first();
        $employee = Employee::where('id', $emp)->first();
        if((int)$user > 0 && $manager->hospital->name != "")
        {
            $sales = TemporalySales::where('user_id', $user_id)->where('drug_status', 'Not Filled')
                                     ->where('hospital_id', $manager->hospital->id)->get();
            foreach($sales as $sale)
            {
                Sales::create([
                    'drug_name' => $sale->drug_name,
                    'package_quantity' => $sale->package_quantity,
                    'package_container' => $sale->package_container,
                    'package_items' => $sale->package_items,
                    'user_id' => $sale->user_id,
                    'hospital_id' => $sale->hospital_id,
                    'price_id' => $sale->price_id,
                    'discount_box'=> $sale->discount_box,
                    'discount_pack'=> $sale->discount_pack,
                    'discount_items'=> $sale->discount_items,
                ]);
                $prices = Price::where('id', $sale->price_id)->first();
                $total_amount = (($sale->package_quantity * $prices->box_price) - ($sale->package_quantity * $sale->discount_box)) +
                                (($sale->package_container * $prices->pack_price) - ($sale->package_container * $sale->discount_pack))+
                                (($sale->package_items * $prices->item_price) - ($sale->package_items * $sale->discount_items));
                Loans::create([
                    'product_name' => $sale->drug_name,
                    'box' => $sale->package_quantity,
                    'pack' => $sale->package_container,
                    'items' => $sale->package_items,
                    'manager_id' => $user,
                    'customer_id' => $request->name,
                    'loan_amount'=> $total_amount,
                ]);
                $funds = Funds::where('customer_id', $request->name)->get();
                $loans = Loans::where('customer_id', $request->name)->get();
                $loan_amount = 0;
                $fund_amount = 0;
                foreach($funds as $fund){
                    $fund_amount += $fund->funds;
                }
                foreach($loans as $loan){
                    $loan_amount += $loan->loan_amount;
                }
                if($loan_amount <= $fund_amount || $fund_amount < 0)
                {
                    Loans::where('customer_id', $request->name)->where('status', 'Not Paid')
                           ->update([
                               'status'=> 'Paid'
                           ]);
                }
            }
            DB::table('temporaly_sales')->where('user_id', $user_id)->where('drug_status', 'Not Filled')->delete();
            return redirect('/sales')->with('success', 'Customer Order confirmed!');
        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
            $sales = TemporalySales::where('employee_id', $emp)->where('drug_status', 'Not Filled')
                                     ->where('hospital_id', $employee->hospital->id)->get();
            foreach($sales as $sale)
            {
                Sales::create([
                    'drug_name' => $sale->drug_name,
                    'package_quantity' => $sale->package_quantity,
                    'package_container' => $sale->package_container,
                    'package_items' => $sale->package_items,
                    'user_id' => $sale->user_id,
                    'hospital_id' => $sale->hospital_id,
                    'price_id' => $sale->price_id,
                    'user_id' => $emp_id,
                    'employee_id' => $emp,
                    'discount_box'=> $sale->discount_box,
                    'discount_pack'=> $sale->discount_pack,
                    'discount_items'=> $sale->discount_items,

                ]);
                $prices = Price::where('id', $sale->price_id)->first();
                $total_amount = (($sale->package_quantity * $prices->box_price) - ($sale->package_quantity * $sale->discount_box)) +
                                (($sale->package_container * $prices->pack_price) - ($sale->package_container * $sale->discount_pack))+
                                (($sale->package_items * $prices->item_price) - ($sale->package_items * $sale->discount_items));
                Loans::create([
                    'product_name' => $sale->drug_name,
                    'box' => $sale->package_quantity,
                    'pack' => $sale->package_container,
                    'items' => $sale->package_items,
                    'employee_id' => $emp,
                    'customer_id' => $request->name,
                    'loan_amount'=> $total_amount,
                ]);
                $funds = Funds::where('customer_id', $request->name)->get();
                $loans = Loans::where('customer_id', $request->name)->get();
                $loan_amount = 0;
                $fund_amount = 0;
                foreach($funds as $fund){
                    $fund_amount += $fund->funds;
                }
                foreach($loans as $loan){
                    $loan_amount += $loan->loan_amount;
                }
                if($loan_amount <= $fund_amount)
                {
                    Loans::where('customer_id', $request->name)->where('status', 'Not Paid')
                           ->update([
                               'status'=> 'Paid'
                           ]);
                }
            }
            DB::table('temporaly_sales')->where('employee_id', $emp)->where('drug_status', 'Not Filled')->delete();
            return redirect('/sales')->with('success', 'Customer Order confirmed!');
        }
        else
        {
            return redirect('/dashboard')->with('error', 'You are not allowed to perform this action!');
        }

    }

    public function customerloan()
    {
        $emp = auth()->user()->employee_id;
        $emp_id = auth()->user()->id;
        $user = auth()->user()->manager_id;
        $user_id = auth()->user()->id;
        $manager = Manager::where('id', $user)->first();
        $employee = Employee::where('id', $emp)->first();
        if((int)$user > 0 && $manager->hospital->name != "")
        {
            if ($manager) {
                $customers = Customers::where('manager_id', $manager->id)->orderBy('created_at', 'DESC')->get();
            } elseif ($employee) {
                $customers = Customers::where('manager_id', $employee->id)->orderBy('created_at', 'DESC')->get();
            }
            return view('manager.loan.loans',[
                'customers'=> $customers
            ]);
        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
            $customers = Customers::orderBy('created_at', 'DESC')->get();
            return view('employee.loan.loans',[
                'customers'=> $customers
            ]);
        }
    }

    public function solded()
    {
        $emp = auth()->user()->employee_id;
        $emp_id = auth()->user()->id;
        $user = auth()->user()->manager_id;
        $user_id = auth()->user()->id;
        $manager = Manager::where('id', $user)->first();
        $employee = Employee::where('id', $emp)->first();
        if((int)$user > 0 && $manager->hospital->name != "")
        {
            if($manager){
                $customers = Customers::where('manager_id', $manager->id)->orderBy('created_at', 'DESC')->get();
            }elseif($employee){
                $customers = Customers::where('manager_id', $employee->id)->orderBy('created_at', 'DESC')->get();
            }
            return view('manager.loan.solded',[
                'customers'=> $customers
            ]);
        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
            $customers = Customers::orderBy('created_at', 'DESC')->get();
            return view('employee.loan.solded',[
                'customers'=> $customers
            ]);
        }
    }
}
