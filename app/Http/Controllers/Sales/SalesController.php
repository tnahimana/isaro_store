<?php

namespace App\Http\Controllers\Sales;

use App\Models\Drug\Drug;
use App\Models\Rules\Rule;
use App\Models\Sale\Sales;
use App\Models\Price\Price;
use Illuminate\Http\Request;
use App\Models\Stock\Instock;
use Illuminate\Support\Carbon;
use App\Models\Manager\Manager;
use App\Models\Employee\Employee;
use App\Models\Hospital\Hospital;
use Illuminate\Support\Facades\DB;
use App\Models\Sale\TemporalySales;
use App\Http\Controllers\Controller;
use App\Models\Patients\Consultation;

class SalesController extends Controller
{
   public function __construct()
   {
       return $this->middleware(['Manager']);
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
            $instock = Instock::where('manager_id', $user)
                        ->where('hospital_id', $manager->hospital->id)
                        ->where('package_items', '>', 0)->get();
            $sales = TemporalySales::where('user_id',$user_id)->where('drug_status', 'Not Filled')->get();
            return view('manager.sales.index',[
                'instocks'=> $instock,
                'drugs'=> $sales,
            ]);
        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
            $instock = Instock::where('hospital_id', $employee->hospital->id)
                                ->where('package_items', '>', 0)->get();
            $sales = TemporalySales::where('employee_id',$emp)->where('drug_status', 'Not Filled')->get();
            return view('employee.sales.index',[
                'instocks'=> $instock,
                'drugs'=> $sales,
            ]);
        }
        else
        {
            return redirect('/dashboard')->with('error', 'You are not allowed to perform this action!');
        }

    }

    public function sale($id)
    {
        $user = auth()->user()->manager_id;
        $user_id = auth()->user()->id;
        $emp = auth()->user()->employee_id;
        $emp_id = auth()->user()->id;
        $manager = Manager::where('id', $user)->first();
        $employee = Employee::where('id', $emp)->first();
        if((int)$user > 0 && $manager->hospital->name != "")
        {
            $instock = Instock::where('manager_id', $user)
                        ->where('hospital_id', $manager->hospital->id)
                        ->where('package_items', '>', 0)->get();
            $filled = TemporalySales::where('user_id',$user_id)->where('patient_id', $id)->where('drug_status', '!=','Not Filled')->get();
            $sales = TemporalySales::where('user_id',$user_id)->where('patient_id', $id)->where('drug_status', '!=','Not Filled')->get();
            $patient = Consultation::where('id', $id)->where('drug_status', 'Not Filled')->first();

            return view('manager.sales.pharmacy',[
                'instocks'=> $instock,
                'drugs'=> $sales,
                'id'=> $id,
                'patient'=> $patient,
                'filled'=> $filled,
            ]);
        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
            $instock = Instock::where('hospital_id', $employee->hospital->id)
                                ->where('package_items', '>', 0)->get();
            $filled = TemporalySales::where('employee_id',$emp)->where('patient_id', $id)->where('drug_status', '!=','Not Filled')->get();
            $sales = TemporalySales::where('employee_id',$emp)->where('patient_id', $id)->where('drug_status', '!=','Not Filled')->get();
            $patient = Consultation::where('id', $id)->where('drug_status', 'Not Filled')->first();

            return view('employee.sales.pharmacy',[
                'instocks'=> $instock,
                'drugs'=> $sales,
                'id'=> $id,
                'patient'=> $patient,
                'filled'=> $filled,
            ]);
        }
        else
        {
            return redirect('/dashboard')->with('error', 'You are not allowed to perform this action!');
        }

    }

    public function create()
    {
        $user = auth()->user()->manager_id;
        $user_id = auth()->user()->id;
        $emp = auth()->user()->employee_id;
        $emp_id = auth()->user()->id;
        $manager = Manager::where('id', $user)->first();
        $employee = Employee::where('id', $emp)->first();
        if((int)$user > 0 && $manager->hospital->name != "")
        {
            $drugs = Drug::where('user_id', $user_id)->get();
            $name = Drug::where('user_id', $user_id)->first();
            $box = Instock::where('package_quantity', '>', 0)->where('hospital_id', $manager->hospital->id)
                            ->where('package_name', $name->drug_name)->first('Remain_package_quantity');
            $packs = Instock::where('package_container', '>', 0)->where('hospital_id', $manager->hospital->id)
                            ->where('package_name', $name->drug_name)->first('Remain_package_container');
            $pills = Instock::where('package_items', '>', 0)->where('hospital_id', $manager->hospital->id)
                            ->where('package_name', $name->drug_name)->first('Remain_package_items');
            $id = Instock::where('package_name', $name->drug_name)->first();
            $rule = Rule::where('instock_id', $id->id)->first();
            return view('manager.sales.create',[
                'drugs' => $drugs,
                'boxes' => $box->Remain_package_quantity,
                'packs' => $packs->Remain_package_container,
                'pills' => $pills->Remain_package_items,
                'rule'=> $rule->rule_name,
            ]);
        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
            $drugs = Drug::where('user_id', $emp_id)->get();
            $name = Drug::where('user_id', $emp_id)->first();
            $box = Instock::where('package_quantity', '>', 0)->where('hospital_id', $employee->hospital->id)
                            ->where('package_name', $name->drug_name)->first('Remain_package_quantity');
            $packs = Instock::where('package_container', '>', 0)->where('hospital_id', $employee->hospital->id)
                            ->where('package_name', $name->drug_name)->first('Remain_package_container');
            $pills = Instock::where('package_items', '>', 0)->where('hospital_id', $employee->hospital->id)
                            ->where('package_name', $name->drug_name)->first('Remain_package_items');
            $id = Instock::where('package_name', $name->drug_name)->first();
            $rule = Rule::where('instock_id', $id->id)->first();
            return view('employee.sales.create',[
                'drugs' => $drugs,
                'boxes' => $box->Remain_package_quantity,
                'packs' => $packs->Remain_package_container,
                'pills' => $pills->Remain_package_items,
                'rule'=> $rule->rule_name,
            ]);
        }
        else
        {
            return redirect('/dashboard')->with('error', 'You are not allowed to perform this action!');
        }

    }

    public function drug(Request $request)
    {
        $request->validate([
         'drug_name' => 'required',
     ]);
     $user = auth()->user()->manager_id;
     $user_id = auth()->user()->id;
     $emp = auth()->user()->employee_id;
     $emp_id = auth()->user()->id;
     $manager = Manager::where('id', $user)->first();
     $employee = Employee::where('id', $emp)->first();
     if((int)$user > 0 && $manager->hospital->name != "")
     {
        if(Drug::where('drug_name', $request->drug_name)->first() == ""){
         if(Drug::where('user_id', $user_id)->first() == ""){
             Drug::create([
            'drug_name'=> $request->drug_name,
            'user_id'=> $user_id,
            'hospital_id'=> $manager->hospital->id,
            ]);
            }
            else{
                return redirect('/sales/create');
            }
        }
        else{
            return redirect('/sales/create');
        }

            return redirect('/sales/create');
     }
     elseif((int)$emp > 0 && $employee->hospital->name != "")
     {
        if(Drug::where('drug_name', $request->drug_name)->first() == ""){
         if(Drug::where('user_id', $emp_id)->first() == ""){
             Drug::create([
            'drug_name'=> $request->drug_name,
            'user_id'=> $emp_id,
            'hospital_id'=> $employee->hospital->id,
            ]);
            }
            else{
                return redirect('/sales/create');
            }
        }
        else{
            return redirect('/sales/create');
        }

            return redirect('/sales/create');
     }
     else
     {
        return redirect('/dashboard')->with('error', 'You are not allowed to perform this action!');
     }


    }

    public function drugg(Request $request)
    {
        $request->validate([
         'drug_name' => 'required',
     ]);
     $user = auth()->user()->manager_id;
     $user_id = auth()->user()->id;
     $emp = auth()->user()->employee_id;
     $emp_id = auth()->user()->id;
     $manager = Manager::where('id', $user)->first();
     $employee = Employee::where('id', $emp)->first();
     if((int)$user > 0 && $manager->hospital->name != "")
     {
        if(Drug::where('drug_name', $request->drug_name)->first() == ""){
         if(Drug::where('user_id', $user_id)->first() == ""){
             Drug::create([
            'drug_name'=> $request->drug_name,
            'user_id'=> $user_id,
            'hospital_id'=> $manager->hospital->id,
            'drug_status'=> 'Filled',
            'patient_id'=> $request->id,
            ]);
            }
            else{
                return redirect('/sales/create');
            }
        }
        else{
            return redirect('/sales/create');
        }

            return redirect('/sales/create');
     }
     elseif((int)$emp > 0 && $employee->hospital->name != "")
     {
        if(Drug::where('drug_name', $request->drug_name)->first() == ""){
         if(Drug::where('user_id', $emp_id)->first() == ""){
             Drug::create([
            'drug_name'=> $request->drug_name,
            'user_id'=> $emp_id,
            'hospital_id'=> $employee->hospital->id,
            'drug_status'=> 'Filled',
            'patient_id'=> $request->id,
            ]);
            }
            else{
                return redirect('/sales/create');
            }
        }
        else{
            return redirect('/sales/create');
        }

            return redirect('/sales/create');
     }
     else
     {
        return redirect('/dashboard')->with('error', 'You are not allowed to perform this action!');
     }


    }

    public function drugs()
    {
        $emp = auth()->user()->employee_id;
        $emp_id = auth()->user()->id;
        $user = auth()->user()->manager_id;
        $user_id = auth()->user()->id;
        $manager = Manager::where('id', $user)->first();
        $employee = Employee::where('id', $emp)->first();
        $customer_id = 1;
        if((int)$user > 0 && $manager->hospital->name != "")
        {
            $drug_status = TemporalySales::where('user_id', $user_id)->where('drug_status', '!=', 'Not Filled')->first();
            if($drug_status != ""){

            $sales = TemporalySales::where('user_id', $user_id)->where('patient_id', $drug_status->patient_id)
                                     ->where('drug_status', 'Filled')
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
                    'patient_id' => $drug_status->patient_id,
                    'discount_box'=> $sale->discount_box,
                    'discount_pack'=> $sale->discount_pack,
                    'discount_items'=> $sale->discount_items,
                    'customer_id'=> $customer_id,
                ]);
            }
            Consultation::where('id', $drug_status->patient_id)->update([
                'drug_status'=> 'Filled',
            ]);
            DB::table('temporaly_sales')->where('user_id', $user_id)->where('drug_status', '!=','Not Filled')
                                        ->where('patient_id', $drug_status->patient_id)->delete();
            return redirect('/pharmacy')->with('success', 'All Drugs Order confirmed!');
            }
            else{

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
                    'customer_id'=> $customer_id,
                ]);
            }
            DB::table('temporaly_sales')->where('user_id', $user_id)->where('drug_status', 'Not Filled')->delete();
            return back()->with('success', 'All Goods Order confirmed!');
            }
        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
            $drug_status = TemporalySales::where('employee_id', $emp)->where('drug_status', '!=', 'Not Filled')->first();
            if($drug_status != ""){
            if((int)$drug_status->patient_id > 0){

            $sales = TemporalySales::where('employee_id', $emp)->where('patient_id', $drug_status->patient_id)
                                     ->where('drug_status', '!=','Not Filled')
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
                    'patient_id' => $drug_status->patient_id,
                    'user_id' => $emp_id,
                    'employee_id' => $emp,
                    'customer_id'=> $customer_id,
                ]);
            }
            Consultation::where('id', $drug_status->patient_id)->update([
                'drug_status'=> 'Filled',
            ]);
            DB::table('temporaly_sales')->where('employee_id', $emp)->where('drug_status', '!=','Not Filled')
                                        ->where('patient_id', $drug_status->patient_id)->delete();
            return redirect('/pharmacy')->with('success', 'All Drugs Order confirmed!');
            }
            }
            else{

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
                    'customer_id'=> $customer_id,
                ]);
            }
            DB::table('temporaly_sales')->where('employee_id', $emp)->where('drug_status', 'Not Filled')->delete();
            return back()->with('success', 'All Goods Order confirmed!');
            }
        }
        else
        {
            return redirect('/dashboard')->with('error', 'You are not allowed to perform this action!');
        }

    }

    public function store(Request $request)
    {
        $box = $request->box;
        $pack = $request->pack;
        $pills = $request->pills;
        $drug  = $request->drug;
        $user = auth()->user()->manager_id;
        $user_id = auth()->user()->id;
        $drug_user_status = Drug::where('drug_name', $drug)->where('user_id', $user_id)->first();
        $emp = auth()->user()->employee_id;
        $emp_id = auth()->user()->id;
        $drug_emp_status = Drug::where('drug_name', $drug)->where('user_id', $emp_id)->first();
        $manager = Manager::where('id', $user)->first();
        $employee = Employee::where('id', $emp)->first();
        if((int)$user > 0 && $manager->hospital->name != "")
        {
            $id = Drug::where('drug_status', 'Filled')->first();
            $instock = Instock::where('manager_id', $user)->where('package_name', $drug)
                                ->where('hospital_id', $manager->hospital_id)->first();
            $price = Price::where('hospital_id', $manager->hospital_id)->where('instock_id', $instock->id)->first();
            if((int)$box > 0 && (int)$pack > 0 && (int)$pills > 0)
            {
                $remain_quantity = $instock->Remain_package_quantity;
                $remain_pack = $instock->Remain_package_container;
                $remain_items = $instock->Remain_package_items;
                $pack_per_box = ($instock->package_container/$instock->package_quantity);
                $items_per_box = ($instock->package_items/$instock->package_quantity);
                $items_per_pack = ($instock->package_items/$instock->package_container);
                $pack_per_box = ($instock->package_container/$instock->package_quantity);
                $items_per_pack = ($instock->package_items/$instock->package_container);

                $reduce_box = $remain_quantity  - $box - ($pack/$pack_per_box)- ($pills/$items_per_box);
                $reduce_pack = $remain_pack - $pack - ($pack_per_box * $box) - ($pills/$items_per_pack);
                $reduce_items = $remain_items - ($items_per_box * $box) - ($items_per_pack * $pack)- $pills;
                if($reduce_box < 0 || $reduce_pack < 0 || $reduce_items < 0)
                {
                    return back()->with('error', 'You can not sale more than what is available in stock');
                }else
                {
                Instock::where('package_name', $drug)
                                        ->where('manager_id', $user)
                                        ->where('hospital_id', $manager->hospital_id)->update([
                    'Remain_package_quantity'=> $reduce_box,
                    'Remain_package_container'=> $reduce_pack,
                    'Remain_package_items'=> $reduce_items,
                ]);
                if($drug_user_status->drug_status == 'Filled'){
                    TemporalySales::create([
                    'drug_name' => $drug,
                    'package_quantity' => $box,
                    'package_container' => $pack,
                    'package_items' => $pills,
                    'user_id' => $user_id,
                    'hospital_id' => $manager->hospital_id,
                    'price_id' => $price->id,
                    'drug_status'=> 'Filled',
                    'patient_id'=> $id->patient_id,
                ]);
                $patient_id = $id->patient_id;
                $delete = Drug::where('user_id',$user_id)->where('patient_id', $id->patient_id)->first();
                $delete->delete();
                return redirect()->route('sale', $patient_id)->with('success',  $drug." ".'Added Successfully!');
                }else{
                    TemporalySales::create([
                    'drug_name' => $drug,
                    'package_quantity' => $box,
                    'package_container' => $pack,
                    'package_items' => $pills,
                    'user_id' => $user_id,
                    'hospital_id' => $manager->hospital_id,
                    'price_id' => $price->id,
                    'drug_status'=> 'Not Filled'
                ]);
                $delete = Drug::where('user_id',$user_id)->first();
                $delete->delete();
                return redirect('/sales')->with('success', $drug." ".' Successfully!');
                }
                }
            }elseif((int)$box > 0 && (int)$pack > 0)
            {
                $remain_quantity = $instock->Remain_package_quantity;
                $remain_pack = $instock->Remain_package_container;
                $remain_items = $instock->Remain_package_items;
                $pack_per_box = ($instock->package_container/$instock->package_quantity);
                $items_per_box = ($instock->package_items/$instock->package_quantity);
                $items_per_pack = ($instock->package_items/$instock->package_container);
                $pack_per_box = ($instock->package_container/$instock->package_quantity);
                $items_per_pack = ($instock->package_items/$instock->package_container);

                $reduce_box = $remain_quantity  - $box - ($pack/$pack_per_box);
                $reduce_pack = $remain_pack - $pack - ($pack_per_box * $box);
                $reduce_items = $remain_items - ($items_per_box * $box) - ($items_per_pack * $pack);

                if($reduce_box < 0 || $reduce_pack < 0 || $reduce_items < 0)
                {
                    return back()->with('error', 'You can not sale more than what is available in stock');
                }else
                {
                Instock::where('package_name', $drug)->where('package_name', $drug)
                                        ->where('manager_id', $user)
                                        ->where('hospital_id', $manager->hospital_id)->update([
                    'Remain_package_quantity'=> $reduce_box,
                    'Remain_package_container'=> $reduce_pack,
                    'Remain_package_items'=> $reduce_items,
                ]);
                if($drug_user_status->drug_status == 'Filled'){
                TemporalySales::create([
                    'drug_name' => $drug,
                    'package_quantity' => $box,
                    'package_container' => $pack,
                    'user_id' => $user_id,
                    'hospital_id' => $manager->hospital_id,
                    'price_id' => $price->id,
                    'drug_status'=> 'Filled',
                    'patient_id'=> $id->patient_id,
                ]);
                $patient_id = $id->patient_id;
                $delete = Drug::where('user_id',$user_id)->where('patient_id', $id->patient_id)->first();
                $delete->delete();
                return redirect()->route('sale', $patient_id)->with('success', $drug." ".' Added Successfully!');
                }else{
                TemporalySales::create([
                    'drug_name' => $drug,
                    'package_quantity' => $box,
                    'package_container' => $pack,
                    'user_id' => $user_id,
                    'hospital_id' => $manager->hospital_id,
                    'price_id' => $price->id,
                    'drug_status'=> 'Not Filled',
                ]);
                $delete = Drug::where('user_id',$user_id)->first();
                $delete->delete();
                return redirect('/sales')->with('success', $drug." ".' Added Successfully!');
                }
                }
            }elseif((int)$box > 0 && (int)$pills > 0)
            {
                $remain_quantity = $instock->Remain_package_quantity;
                $remain_pack = $instock->Remain_package_container;
                $remain_items = $instock->Remain_package_items;
                $pack_per_box = ($instock->package_container/$instock->package_quantity);
                $items_per_box = ($instock->package_items/$instock->package_quantity);
                $items_per_pack = ($instock->package_items/$instock->package_container);
                $pack_per_box = ($instock->package_container/$instock->package_quantity);
                $items_per_pack = ($instock->package_items/$instock->package_container);

                $reduce_box = $remain_quantity  - $box - ($pills/$items_per_box);
                $reduce_pack = $remain_pack - ($pack_per_box * $box) - ($pills/$items_per_pack);
                $reduce_items = $remain_items - ($items_per_box * $box) - $pills;

                if($reduce_box < 0 || $reduce_pack < 0 || $reduce_items < 0)
                {
                    return back()->with('error', 'You can not sale more than what is available in stock');
                }else
                {
                Instock::where('package_name', $drug)
                                        ->where('manager_id', $user)
                                        ->where('hospital_id', $manager->hospital_id)->update([
                    'Remain_package_quantity'=> $reduce_box,
                    'Remain_package_container'=> $reduce_pack,
                    'Remain_package_items'=> $reduce_items,
                ]);
                if($drug_user_status->drug_status == 'Filled'){
                TemporalySales::create([
                    'drug_name' => $drug,
                    'package_quantity' => $box,
                    'package_items' => $pills,
                    'user_id' => $user_id,
                    'hospital_id' => $manager->hospital_id,
                    'price_id' => $price->id,
                    'drug_status'=> 'Filled',
                    'patient_id'=> $id->patient_id,
                ]);
                $patient_id = $id->patient_id;
                $delete = Drug::where('user_id',$user_id)->where('patient_id', $id->patient_id)->first();
                $delete->delete();
                return redirect()->route('sale', $patient_id)->with('success', $drug." ".' Added Successfully!');
                }else{
                TemporalySales::create([
                    'drug_name' => $drug,
                    'package_quantity' => $box,
                    'package_items' => $pills,
                    'user_id' => $user_id,
                    'hospital_id' => $manager->hospital_id,
                    'price_id' => $price->id,
                    'drug_status'=> 'Not Filled',
                ]);
                $delete = Drug::where('user_id',$user_id)->first();
                $delete->delete();
                return redirect('/sales')->with('success', $drug." ".' Added Successfully!');
                }
                }
            }elseif((int)$pack > 0 && (int)$pills > 0)
            {
                $remain_quantity = $instock->Remain_package_quantity;
                $remain_pack = $instock->Remain_package_container;
                $remain_items = $instock->Remain_package_items;
                $pack_per_box = ($instock->package_container/$instock->package_quantity);
                $items_per_box = ($instock->package_items/$instock->package_quantity);
                $items_per_pack = ($instock->package_items/$instock->package_container);
                $pack_per_box = ($instock->package_container/$instock->package_quantity);
                $items_per_pack = ($instock->package_items/$instock->package_container);

                $reduce_box = $remain_quantity - ($pack/$pack_per_box)- ($pills/$items_per_box);
                $reduce_pack = $remain_pack - $pack - ($pills/$items_per_pack);
                $reduce_items = $remain_items - ($items_per_pack * $pack)- $pills;

                if($reduce_box < 0 || $reduce_pack < 0 || $reduce_items < 0)
                {
                    return back()->with('error', 'You can not sale more than what is available in stock');
                }else
                {
                Instock::where('package_name', $drug)
                                        ->where('manager_id', $user)
                                        ->where('hospital_id', $manager->hospital_id)->update([
                    'Remain_package_quantity'=> $reduce_box,
                    'Remain_package_container'=> $reduce_pack,
                    'Remain_package_items'=> $reduce_items,
                ]);
                if($drug_user_status->drug_status == 'Filled'){
                TemporalySales::create([
                    'drug_name' => $drug,
                    'package_container' => $pack,
                    'package_items' => $pills,
                    'user_id' => $user_id,
                    'hospital_id' => $manager->hospital_id,
                    'price_id' => $price->id,
                    'drug_status'=> 'Filled',
                    'patient_id'=> $id->patient_id,
                ]);
                $patient_id = $id->patient_id;
                $delete = Drug::where('user_id',$user_id)->where('patient_id', $id->patient_id)->first();
                $delete->delete();
                return redirect()->route('sale', $patient_id)->with('success', $drug." ".' Added Successfully!');
                }else{
                TemporalySales::create([
                    'drug_name' => $drug,
                    'package_container' => $pack,
                    'package_items' => $pills,
                    'user_id' => $user_id,
                    'hospital_id' => $manager->hospital_id,
                    'price_id' => $price->id,
                    'drug_status'=> 'Not Filled',
                ]);
                $delete = Drug::where('user_id',$user_id)->first();
                $delete->delete();
                return redirect('/sales')->with('success', 'Drug Added Successfully!');
                }
                }
            }elseif((int)$box > 0)
            {
                $remain_quantity = $instock->Remain_package_quantity;
                $remain_pack = $instock->Remain_package_container;
                $remain_items = $instock->Remain_package_items;
                $pack_per_box = ($instock->package_container/$instock->package_quantity);
                $items_per_box = ($instock->package_items/$instock->package_quantity);
                $reduce_box = $remain_quantity - $box;
                $reduce_pack = $remain_pack - ($pack_per_box * $box);
                $reduce_items = $remain_items - ($items_per_box * $box);
                if($reduce_box < 0 || $reduce_pack < 0 || $reduce_items < 0)
                {
                    return back()->with('error', 'You can not sale more than what is available in stock');
                }else
                {
                Instock::where('package_name', $drug)
                                        ->where('manager_id', $user)
                                        ->where('hospital_id', $manager->hospital->id)->update([
                    'Remain_package_quantity'=> $reduce_box,
                    'Remain_package_container'=> $reduce_pack,
                    'Remain_package_items'=> $reduce_items,
                ]);
                if($drug_user_status->drug_status == 'Filled'){
                TemporalySales::create([
                    'drug_name' => $drug,
                    'package_quantity' => $box,
                    'user_id' => $user_id,
                    'hospital_id' => $manager->hospital_id,
                    'price_id' => $price->id,
                    'drug_status'=> 'Filled',
                    'patient_id'=> $id->patient_id,
                ]);
                $patient_id = $id->patient_id;
                $delete = Drug::where('user_id',$user_id)->where('patient_id', $id->patient_id)->first();
                $delete->delete();
                return redirect()->route('sale', $patient_id)->with('success', $drug." ".' Added Successfully!');
                }else{
                TemporalySales::create([
                    'drug_name' => $drug,
                    'package_quantity' => $box,
                    'user_id' => $user_id,
                    'hospital_id' => $manager->hospital_id,
                    'price_id' => $price->id,
                    'drug_status'=> 'Not Filled',
                ]);
                $delete = Drug::where('user_id',$user_id)->first();
                $delete->delete();
                return redirect('/sales')->with('success', $drug." ".' Added Successfully!');
                }
                }
            }elseif((int)$pack > 0)
            {
                $remain_quantity = $instock->Remain_package_quantity;
                $remain_pack = $instock->Remain_package_container;
                $remain_items = $instock->Remain_package_items;
                $pack_per_box = ($instock->package_container/$instock->package_quantity);
                $items_per_pack = ($instock->package_items/$instock->package_container);
                $reduce_box = $remain_quantity - ($pack/$pack_per_box);
                $reduce_pack = $remain_pack - $pack;
                $reduce_items = $remain_items - ($items_per_pack * $pack);
                if($reduce_box < 0 || $reduce_pack < 0 || $reduce_items < 0)
                {
                    return back()->with('error', 'You can not sale more than what is available in stock');
                }else
                {
                Instock::where('package_name', $drug)
                                        ->where('manager_id', $user)
                                        ->where('hospital_id', $manager->hospital_id)->update([
                    'Remain_package_quantity'=> $reduce_box,
                    'Remain_package_container'=> $reduce_pack,
                    'Remain_package_items'=> $reduce_items,
                ]);
                if($drug_user_status->drug_status == 'Filled'){
                TemporalySales::create([
                    'drug_name' => $drug,
                    'package_container' => $pack,
                    'user_id' => $user_id,
                    'hospital_id' => $manager->hospital_id,
                    'price_id' => $price->id,
                    'drug_status'=> 'Filled',
                    'patient_id'=> $id->patient_id,
                ]);
                $patient_id = $id->patient_id;
                $delete = Drug::where('user_id',$user_id)->where('patient_id', $id->patient_id)->first();
                $delete->delete();
                return redirect()->route('sale', $patient_id)->with('success', $drug." ".' Added Successfully!');
                }else{
                TemporalySales::create([
                    'drug_name' => $drug,
                    'package_container' => $pack,
                    'user_id' => $user_id,
                    'hospital_id' => $manager->hospital_id,
                    'price_id' => $price->id,
                    'drug_status'=> 'Not Filled',
                ]);
                $delete = Drug::where('user_id',$user_id)->first();
                $delete->delete();
                return redirect('/sales')->with('success', $drug." ".' Added Successfully!');
                }
                }
            }elseif((int)$pills > 0)
            {
                $remain_quantity = $instock->Remain_package_quantity;
                $remain_pack = $instock->Remain_package_container;
                $remain_items = $instock->Remain_package_items;
                $items_per_box = ($instock->package_items/$instock->package_quantity);
                $items_per_pack = ($instock->package_items/$instock->package_container);
                $reduce_box = $remain_quantity - ($pills/$items_per_box);
                $items_per_pack = $instock->package_items/$instock->package_container;
                $reduce_pack = $remain_pack - ($pills/$items_per_pack) ;
                $reduce_items = $remain_items - $pills;
                if($reduce_box < 0 || $reduce_pack < 0 || $reduce_items < 0)
                {
                    return back()->with('error', 'You can not sale more than what is available in stock');
                }else
                {
                Instock::where('package_name', $drug)
                                        ->where('manager_id', $user)
                                        ->where('hospital_id', $manager->hospital_id)->update([
                    'Remain_package_quantity'=> $reduce_box,
                    'Remain_package_container'=> $reduce_pack,
                    'Remain_package_items'=> $reduce_items,
                ]);
                if($drug_user_status->drug_status == 'Filled'){
                TemporalySales::create([
                    'drug_name' => $drug,
                    'package_items' => $pills,
                    'user_id' => $user_id,
                    'hospital_id' => $manager->hospital_id,
                    'price_id' => $price->id,
                    'drug_status'=> 'Filled',
                    'patient_id'=> $id->patient_id,
                ]);
                $patient_id = $id->patient_id;
                $delete = Drug::where('user_id',$user_id)->where('patient_id', $id->patient_id)->first();
                $delete->delete();
                return redirect()->route('sale', $patient_id)->with('success', $drug." ".' Added Successfully!');
                }else{
                TemporalySales::create([
                    'drug_name' => $drug,
                    'package_items' => $pills,
                    'user_id' => $user_id,
                    'hospital_id' => $manager->hospital_id,
                    'price_id' => $price->id,
                    'drug_status'=> 'Not Filled',
                ]);
                $delete = Drug::where('user_id',$user_id)->first();
                $delete->delete();
                return redirect('/sales')->with('success', $drug." ".'Added Successfully!');
                }
                }
                }
                else{
                    return redirect('/405');
                }
        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
            $id = Drug::where('drug_status', 'Filled')->first();
            $instock = Instock::where('hospital_id', $employee->hospital_id)->where('package_name', $drug)->first();
            $price = Price::where('hospital_id', $employee->hospital_id)->where('instock_id', $instock->id)->first();
            if((int)$box > 0 && (int)$pack > 0 && (int)$pills > 0)
            {
                $remain_quantity = $instock->Remain_package_quantity;
                $remain_pack = $instock->Remain_package_container;
                $remain_items = $instock->Remain_package_items;
                $pack_per_box = ($instock->package_container/$instock->package_quantity);
                $items_per_box = ($instock->package_items/$instock->package_quantity);
                $items_per_pack = ($instock->package_items/$instock->package_container);
                $pack_per_box = ($instock->package_container/$instock->package_quantity);
                $items_per_pack = ($instock->package_items/$instock->package_container);

                $reduce_box = $remain_quantity  - $box - ($pack/$pack_per_box)- ($pills/$items_per_box);
                $reduce_pack = $remain_pack - $pack - ($pack_per_box * $box) - ($pills/$items_per_pack);
                $reduce_items = $remain_items - ($items_per_box * $box) - ($items_per_pack * $pack)- $pills;
                if($reduce_box < 0 || $reduce_pack < 0 || $reduce_items < 0)
                {
                    return back()->with('error', 'You can not sale more than what is available in stock');
                }else
                {
                Instock::where('package_name', $drug)
                         ->where('hospital_id', $employee->hospital_id)->update([
                    'Remain_package_quantity'=> $reduce_box,
                    'Remain_package_container'=> $reduce_pack,
                    'Remain_package_items'=> $reduce_items,
                ]);
                if($drug_emp_status->drug_status == 'Filled'){
                TemporalySales::create([
                    'drug_name' => $drug,
                    'package_quantity' => $box,
                    'package_container' => $pack,
                    'package_items' => $pills,
                    'employee_id' => $emp,
                    'user_id' => $emp_id,
                    'hospital_id' => $employee->hospital_id,
                    'price_id' => $price->id,
                    'drug_status'=> 'Filled',
                    'patient_id'=> $id->patient_id,
                ]);
                $patient_id = $id->patient_id;
                $delete = Drug::where('user_id',$emp_id)->where('patient_id', $id->patient_id)->first();
                $delete->delete();
                return redirect()->route('sale', $patient_id)->with('success', $drug." ".' Added Successfully!');
                }else{
                TemporalySales::create([
                    'drug_name' => $drug,
                    'package_quantity' => $box,
                    'package_container' => $pack,
                    'package_items' => $pills,
                    'employee_id' => $emp,
                    'user_id' => $emp_id,
                    'hospital_id' => $employee->hospital_id,
                    'price_id' => $price->id,
                    'drug_status'=> 'Not Filled',
                ]);
                $delete = Drug::where('user_id',$emp_id)->first();
                $delete->delete();
                return redirect('/sales')->with('success', $drug." ".' Added Successfully!');
                }
                }
            }elseif((int)$box > 0 && (int)$pack > 0)
            {
                $remain_quantity = $instock->Remain_package_quantity;
                $remain_pack = $instock->Remain_package_container;
                $remain_items = $instock->Remain_package_items;
                $pack_per_box = ($instock->package_container/$instock->package_quantity);
                $items_per_box = ($instock->package_items/$instock->package_quantity);
                $items_per_pack = ($instock->package_items/$instock->package_container);
                $pack_per_box = ($instock->package_container/$instock->package_quantity);
                $items_per_pack = ($instock->package_items/$instock->package_container);

                $reduce_box = $remain_quantity  - $box - ($pack/$pack_per_box);
                $reduce_pack = $remain_pack - $pack - ($pack_per_box * $box);
                $reduce_items = $remain_items - ($items_per_box * $box) - ($items_per_pack * $pack);

                if($reduce_box < 0 || $reduce_pack < 0 || $reduce_items < 0)
                {
                    return back()->with('error', 'You can not sale more than what is available in stock');
                }else
                {
                Instock::where('package_name', $drug)
                         ->where('hospital_id', $employee->hospital_id)->update([
                    'Remain_package_quantity'=> $reduce_box,
                    'Remain_package_container'=> $reduce_pack,
                    'Remain_package_items'=> $reduce_items,
                ]);
                if($drug_emp_status->drug_status == 'Filled'){
                TemporalySales::create([
                    'drug_name' => $drug,
                    'package_quantity' => $box,
                    'package_container' => $pack,
                    'employee_id' => $emp,
                    'user_id' => $emp_id,
                    'hospital_id' => $employee->hospital_id,
                    'price_id' => $price->id,
                    'drug_status'=> 'Filled',
                    'patient_id'=> $id->patient_id,
                ]);
                $patient_id = $id->patient_id;
                $delete = Drug::where('user_id',$emp_id)->where('patient_id', $id->patient_id)->first();
                $delete->delete();
                return redirect()->route('sale', $patient_id)->with('success', $drug." ".' Added Successfully!');
                }else{
                TemporalySales::create([
                    'drug_name' => $drug,
                    'package_quantity' => $box,
                    'package_container' => $pack,
                    'employee_id' => $emp,
                    'user_id' => $emp_id,
                    'hospital_id' => $employee->hospital_id,
                    'price_id' => $price->id,
                    'drug_status'=> 'Not Filled',
                ]);
                $delete = Drug::where('user_id',$emp_id)->first();
                $delete->delete();
                return redirect('/sales')->with('success', $drug." ".' Added Successfully!');
                }
                }
            }elseif((int)$box > 0 && (int)$pills > 0)
            {
                $remain_quantity = $instock->Remain_package_quantity;
                $remain_pack = $instock->Remain_package_container;
                $remain_items = $instock->Remain_package_items;
                $pack_per_box = ($instock->package_container/$instock->package_quantity);
                $items_per_box = ($instock->package_items/$instock->package_quantity);
                $items_per_pack = ($instock->package_items/$instock->package_container);
                $pack_per_box = ($instock->package_container/$instock->package_quantity);
                $items_per_pack = ($instock->package_items/$instock->package_container);

                $reduce_box = $remain_quantity  - $box - ($pills/$items_per_box);
                $reduce_pack = $remain_pack - ($pack_per_box * $box) - ($pills/$items_per_pack);
                $reduce_items = $remain_items - ($items_per_box * $box) - $pills;

                if($reduce_box < 0 || $reduce_pack < 0 || $reduce_items < 0)
                {
                    return back()->with('error', 'You can not sale more than what is available in stock');
                }else
                {
                Instock::where('package_name', $drug)
                         ->where('hospital_id', $employee->hospital_id)->update([
                    'Remain_package_quantity'=> $reduce_box,
                    'Remain_package_container'=> $reduce_pack,
                    'Remain_package_items'=> $reduce_items,
                ]);
                if($drug_emp_status->drug_status == 'Filled'){
                TemporalySales::create([
                    'drug_name' => $drug,
                    'package_quantity' => $box,
                    'package_items' => $pills,
                    'employee_id' => $emp,
                    'user_id' => $emp_id,
                    'hospital_id' => $employee->hospital_id,
                    'price_id' => $price->id,
                    'drug_status'=> 'Filled',
                    'patient_id'=> $id->patient_id,
                ]);
                $patient_id = $id->patient_id;
                $delete = Drug::where('user_id',$emp_id)->where('patient_id', $id->patient_id)->first();
                $delete->delete();
                return redirect()->route('sale', $patient_id)->with('success', $drug." ".' Added Successfully!');
                }else{
                TemporalySales::create([
                    'drug_name' => $drug,
                    'package_quantity' => $box,
                    'package_items' => $pills,
                    'employee_id' => $emp,
                    'user_id' => $emp_id,
                    'hospital_id' => $employee->hospital_id,
                    'price_id' => $price->id,
                    'drug_status'=> 'Not Filled',
                ]);
                $delete = Drug::where('user_id',$emp_id)->first();
                $delete->delete();
                return redirect('/sales')->with('success', $drug." ".'Added Successfully!');
                }
                }
            }elseif((int)$pack > 0 && (int)$pills > 0)
            {
                $remain_quantity = $instock->Remain_package_quantity;
                $remain_pack = $instock->Remain_package_container;
                $remain_items = $instock->Remain_package_items;
                $pack_per_box = ($instock->package_container/$instock->package_quantity);
                $items_per_box = ($instock->package_items/$instock->package_quantity);
                $items_per_pack = ($instock->package_items/$instock->package_container);
                $pack_per_box = ($instock->package_container/$instock->package_quantity);
                $items_per_pack = ($instock->package_items/$instock->package_container);

                $reduce_box = $remain_quantity - ($pack/$pack_per_box)- ($pills/$items_per_box);
                $reduce_pack = $remain_pack - $pack - ($pills/$items_per_pack);
                $reduce_items = $remain_items - ($items_per_pack * $pack)- $pills;

                if($reduce_box < 0 || $reduce_pack < 0 || $reduce_items < 0)
                {
                    return back()->with('error', 'You can not sale more than what is available in stock');
                }else
                {
                Instock::where('package_name', $drug)
                         ->where('hospital_id', $employee->hospital_id)->update([
                    'Remain_package_quantity'=> $reduce_box,
                    'Remain_package_container'=> $reduce_pack,
                    'Remain_package_items'=> $reduce_items,
                ]);
                if($drug_emp_status->drug_status == 'Filled'){
                TemporalySales::create([
                    'drug_name' => $drug,
                    'package_container' => $pack,
                    'package_items' => $pills,
                    'employee_id' => $emp,
                    'user_id' => $emp_id,
                    'hospital_id' => $employee->hospital_id,
                    'price_id' => $price->id,
                    'drug_status'=> 'Fillled',
                    'patient_id'=> $id->patient_id,
                ]);
                $patient_id = $id->patient_id;
                $delete = Drug::where('user_id',$emp_id)->where('patient_id', $id->patient_id)->first();
                $delete->delete();
                return redirect()->route('sale', $patient_id)->with('success', $drug." ".' Added Successfully!');
                }else{
                TemporalySales::create([
                    'drug_name' => $drug,
                    'package_container' => $pack,
                    'package_items' => $pills,
                    'employee_id' => $emp,
                    'user_id' => $emp_id,
                    'hospital_id' => $employee->hospital_id,
                    'price_id' => $price->id,
                    'drug_status'=> 'Not Filled',
                ]);
                $delete = Drug::where('user_id',$emp_id)->first();
                $delete->delete();
                return redirect('/sales')->with('success', $drug." ".' Added Successfully!');
                }
                }
            }elseif((int)$box > 0)
            {
                $remain_quantity = $instock->Remain_package_quantity;
                $remain_pack = $instock->Remain_package_container;
                $remain_items = $instock->Remain_package_items;
                $pack_per_box = ($instock->package_container/$instock->package_quantity);
                $items_per_box = ($instock->package_items/$instock->package_quantity);
                $reduce_box = $remain_quantity - $box;
                $reduce_pack = $remain_pack - ($pack_per_box * $box);
                $reduce_items = $remain_items - ($items_per_box * $box);
                if($reduce_box < 0 || $reduce_pack < 0 || $reduce_items < 0)
                {
                    return back()->with('error', 'You can not sale more than what is available in stock');
                }else
                {
                Instock::where('package_name', $drug)
                         ->where('hospital_id', $employee->hospital_id)->update([
                    'Remain_package_quantity'=> $reduce_box,
                    'Remain_package_container'=> $reduce_pack,
                    'Remain_package_items'=> $reduce_items,
                ]);
                if($drug_emp_status->drug_status == 'Filled'){
                TemporalySales::create([
                    'drug_name' => $drug,
                    'package_quantity' => $box,
                    'employee_id' => $emp,
                    'user_id' => $emp_id,
                    'hospital_id' => $employee->hospital_id,
                    'price_id' => $price->id,
                    'drug_status'=> 'Filled',
                    'patient_id'=> $id->patient_id,
                ]);
                $patient_id = $id->patient_id;
                $delete = Drug::where('user_id',$emp_id)->where('patient_id', $id->patient_id)->first();
                $delete->delete();
                return redirect()->route('sale', $patient_id)->with('success', $drug." ".' Added Successfully!');
                }else{
                TemporalySales::create([
                    'drug_name' => $drug,
                    'package_quantity' => $box,
                    'employee_id' => $emp,
                    'user_id' => $emp_id,
                    'hospital_id' => $employee->hospital_id,
                    'price_id' => $price->id,
                    'drug_status'=> 'Not Filled',
                ]);
                $delete = Drug::where('user_id',$emp_id)->first();
                $delete->delete();
                return redirect('/sales')->with('success', $drug." ".' Added Successfully!');
                }
                }
            }elseif((int)$pack > 0)
            {
                $remain_quantity = $instock->Remain_package_quantity;
                $remain_pack = $instock->Remain_package_container;
                $remain_items = $instock->Remain_package_items;
                $pack_per_box = ($instock->package_container/$instock->package_quantity);
                $items_per_pack = ($instock->package_items/$instock->package_container);
                $reduce_box = $remain_quantity - ($pack/$pack_per_box);
                $reduce_pack = $remain_pack - $pack;
                $reduce_items = $remain_items - ($items_per_pack * $pack);
                if($reduce_box < 0 || $reduce_pack < 0 || $reduce_items < 0)
                {
                    return back()->with('error', 'You can not sale more than what is available in stock');
                }else
                {
                Instock::where('package_name', $drug)
                         ->where('hospital_id', $employee->hospital_id)->update([
                    'Remain_package_quantity'=> $reduce_box,
                    'Remain_package_container'=> $reduce_pack,
                    'Remain_package_items'=> $reduce_items,
                ]);
                if($drug_emp_status->drug_status == 'Filled'){
                TemporalySales::create([
                    'drug_name' => $drug,
                    'package_container' => $pack,
                    'employee_id' => $emp,
                    'user_id' => $emp_id,
                    'hospital_id' => $employee->hospital_id,
                    'price_id' => $price->id,
                    'drug_status'=> 'Filled',
                    'patient_id'=> $id->patient_id,
                ]);
                $patient_id = $id->patient_id;
                $delete = Drug::where('user_id',$emp_id)->where('patient_id', $id->patient_id)->first();
                $delete->delete();
                return redirect()->route('sale', $patient_id)->with('success', $drug." ".' Added Successfully!');
                }else{
                TemporalySales::create([
                    'drug_name' => $drug,
                    'package_container' => $pack,
                    'employee_id' => $emp,
                    'user_id' => $emp_id,
                    'hospital_id' => $employee->hospital_id,
                    'price_id' => $price->id,
                    'drug_status'=> 'Not Filled',
                ]);
                $delete = Drug::where('user_id',$emp_id)->first();
                $delete->delete();
                return redirect('/sales')->with('success', $drug." ".' Added Successfully!');
                }
                }
            }elseif((int)$pills > 0)
            {
                $remain_quantity = $instock->Remain_package_quantity;
                $remain_pack = $instock->Remain_package_container;
                $remain_items = $instock->Remain_package_items;
                $items_per_box = ($instock->package_items/$instock->package_quantity);
                $items_per_pack = ($instock->package_items/$instock->package_container);
                $reduce_box = $remain_quantity - ($pills/$items_per_box);
                $items_per_pack = $instock->package_items/$instock->package_container;
                $reduce_pack = $remain_pack - ($pills/$items_per_pack) ;
                $reduce_items = $remain_items - $pills;
                if($reduce_box < 0 || $reduce_pack < 0 || $reduce_items < 0)
                {
                    return back()->with('error', 'You can not sale more than what is available in stock');
                }else
                {
                Instock::where('package_name', $drug)
                         ->where('hospital_id', $employee->hospital_id)->update([
                    'Remain_package_quantity'=> $reduce_box,
                    'Remain_package_container'=> $reduce_pack,
                    'Remain_package_items'=> $reduce_items,
                ]);
                if($drug_emp_status->drug_status == 'Filled'){
                TemporalySales::create([
                    'drug_name' => $drug,
                    'package_items' => $pills,
                    'employee_id' => $emp,
                    'user_id' => $emp_id,
                    'hospital_id' => $employee->hospital_id,
                    'price_id' => $price->id,
                    'drug_status'=> 'Filled',
                    'patient_id'=> $id->patient_id,
                ]);
                $patient_id = $id->patient_id;
                $delete = Drug::where('user_id',$emp_id)->where('patient_id', $id->patient_id)->first();
                $delete->delete();
                return redirect()->route('sale', $patient_id)->with('success', $drug." ".' Added Successfully!');
                }else{
                TemporalySales::create([
                    'drug_name' => $drug,
                    'package_items' => $pills,
                    'employee_id' => $emp,
                    'user_id' => $emp_id,
                    'hospital_id' => $employee->hospital_id,
                    'price_id' => $price->id,
                    'drug_status'=> 'Not Filled',
                ]);
                    $delete = Drug::where('user_id',$emp_id)->first();
                    $delete->delete();
                    return redirect('/sales')->with('success', $drug." ".' Added Successfully!');
                }
                }
                }
                else{
                    return redirect('/dashboard')->with('error', 'You are not permited to perform this action!');
                }
        }
        else{
            return redirect('/dashboard')->with('error', 'You are not permited to perform this action!');
        }
    }

    public function clear($id)
    {
        $emp = auth()->user()->employee_id;
        $user = auth()->user()->manager_id;
        $manager = Manager::where('id', $user)->first();
        $employee = Employee::where('id', $emp)->first();
        if((int)$user > 0 && $manager->hospital->name != "")
        {
            $sale = TemporalySales::where('id', $id)->get();
            return view('manager.sales.clear')->with('sales', $sale);
        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
            $sale = TemporalySales::where('id', $id)->get();
            return view('employee.sales.clear')->with('sales', $sale);
        }
        else{
            return redirect('/dashboard')->with('error', 'You are not allowed to perform this action!');
        }

    }

    public function discount($id)
    {
        $emp = auth()->user()->employee_id;
        $user = auth()->user()->manager_id;
        $manager = Manager::where('id', $user)->first();
        $employee = Employee::where('id', $emp)->first();
        if((int)$user > 0 && $manager->hospital->name != "")
        {
            $sale = TemporalySales::where('id', $id)->first();
            $instock_id = Instock::where('package_name', $sale->drug_name)->first();
            $rules = Rule::where('instock_id', $instock_id->id)->first();
            return view('manager.sales.discount',[
                'sales'=> $sale,
                'rule'=> $rules
            ]);
        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
            $sale = TemporalySales::where('id', $id)->first();
            $instock_id = Instock::where('package_name', $sale->drug_name)->first();
            $rules = Rule::where('instock_id', $instock_id->id)->first();
            return view('employee.sales.discount',[
                'sales'=> $sale,
                'rule'=> $rules
            ]);
        }
        else{
            return redirect('/dashboard')->with('error', 'You are not allowed to perform this action!');
        }

    }

    public function increase($id)
    {
        $emp = auth()->user()->employee_id;
        $user = auth()->user()->manager_id;
        $manager = Manager::where('id', $user)->first();
        $employee = Employee::where('id', $emp)->first();
        if((int)$user > 0 && $manager->hospital->name != "")
        {
            $sale = TemporalySales::where('id', $id)->first();
            $instock_id = Instock::where('package_name', $sale->drug_name)->first();
            $rules = Rule::where('instock_id', $instock_id->id)->first();
            return view('manager.sales.increase',[
                'sales'=> $sale,
                'rule'=> $rules
            ]);
        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
            $sale = TemporalySales::where('id', $id)->first();
            $instock_id = Instock::where('package_name', $sale->drug_name)->first();
            $rules = Rule::where('instock_id', $instock_id->id)->first();
            return view('employee.sales.increase',[
                'sales'=> $sale,
                'rule'=> $rules
            ]);
        }
        else{
            return redirect('/dashboard')->with('error', 'You are not allowed to perform this action!');
        }

    }

    public function discounted(Request $request)
    {
        $emp = auth()->user()->employee_id;
        $user = auth()->user()->manager_id;
        $manager = Manager::where('id', $user)->first();
        $employee = Employee::where('id', $emp)->first();
        if((int)$user > 0 && $manager->hospital->name != "")
        {
            $sale = TemporalySales::where('id', $request->id)->update([
                'discount_box'=> $request->discount_box,
                'discount_pack'=> $request->discount_pack,
                'discount_items'=> $request->discount_items,
            ]);
            return redirect('sales')->with('success', 'Discount on '. " ". $request->drug . " " . 'added successfully!');
        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
            $sale = TemporalySales::where('id', $request->id)->update([
                'discount_box'=> $request->discount_box,
                'discount_pack'=> $request->discount_pack,
                'discount_items'=> $request->discount_items,
            ]);
            return redirect('sales')->with('success', 'Discount on '. " ". $request->drug . " " . 'added successfully!');
        }
        else{
            return redirect('/dashboard')->with('error', 'You are not allowed to perform this action!');
        }
    }

    public function increased(Request $request)
    {
        $emp = auth()->user()->employee_id;
        $user = auth()->user()->manager_id;
        $manager = Manager::where('id', $user)->first();
        $employee = Employee::where('id', $emp)->first();
        if((int)$user > 0 && $manager->hospital->name != "")
        {
            $sale = TemporalySales::where('id', $request->id)->update([
                'increase_box'=> $request->increase_box,
                'increase_pack'=> $request->increase_pack,
                'increase_items'=> $request->increase_items,
            ]);
            return redirect('sales')->with('success', 'Price ncrease on '. " ". $request->drug . " " . 'added successfully!');
        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
            $sale = TemporalySales::where('id', $request->id)->update([
                'increase_box'=> $request->increase_box,
                'increase_pack'=> $request->increase_pack,
                'increase_items'=> $request->increase_items,
            ]);
            return redirect('sales')->with('success', 'Price increase on '. " ". $request->drug . " " . 'added successfully!');
        }
        else{
            return redirect('/dashboard')->with('error', 'You are not allowed to perform this action!');
        }
    }

    public function clean(Request $request)
    {
        $id = $request->id;
        $drug = $request->drug;
        $box = $request->box;
        $pack = $request->pack;
        $pills = $request->pills;
        $user = auth()->user()->manager_id;
        $user_id = auth()->user()->id;
        $hospital = $request->hospital;
        $emp = auth()->user()->employee_id;
        $emp_id = auth()->user()->id;
        $employee = Employee::where('id', $emp)->first();
        $manager = Manager::where('id', $user)->first();
        $drug_status = TemporalySales::where('id', $id)->first();
        if((int)$user > 0 && $manager->hospital->name != "")
        {
                $instock = Instock::where('manager_id', $user)
                                    ->where('hospital_id', $hospital)->first();

                if((int)$box > 0 && (int)$pack > 0 && (int)$pills > 0)
                {
                    $remain_quantity = $instock->Remain_package_quantity;
                    $remain_pack = $instock->Remain_package_container;
                    $remain_items = $instock->Remain_package_items;
                    $pack_per_box = ($instock->package_container/$instock->package_quantity);
                    $items_per_box = ($instock->package_items/$instock->package_quantity);
                    $items_per_pack = ($instock->package_items/$instock->package_container);
                    $pack_per_box = ($instock->package_container/$instock->package_quantity);
                    $items_per_pack = ($instock->package_items/$instock->package_container);

                    $reduce_box = $remain_quantity  + $box + ($pack/$pack_per_box) + ($pills/$items_per_box);
                    $reduce_pack = $remain_pack + $pack + ($pack_per_box * $box) + ($pills/$items_per_pack);
                    $reduce_items = $remain_items + ($items_per_box * $box) + ($items_per_pack * $pack) + $pills;

                    Instock::where('package_name', $drug)
                                            ->where('manager_id', $user)
                                            ->where('hospital_id', $hospital)->update([
                        'Remain_package_quantity'=> $reduce_box,
                        'Remain_package_container'=> $reduce_pack,
                        'Remain_package_items'=> $reduce_items,
                    ]);
                if((int)$drug_status->patient_id > 0)
                {
                    $temp = TemporalySales::where('drug_name', $drug)->where('patient_id', $drug_status->patient_id)
                                            ->where('user_id', $user_id)
                                            ->where('id', $id)->where('hospital_id', $hospital)->first();
                    $temp->delete();
                    return redirect()->route('sale', $drug_status->patient_id)->with('success', 'Order Canceled Successfully!');
                }else{
                    $temp = TemporalySales::where('drug_name', $drug)->where('user_id', $user_id)
                                            ->where('id', $id)->where('hospital_id', $hospital)->first();
                    $temp->delete();
                    return redirect('/sales')->with('success', 'Order Canceled Successfully!');
                }

                }elseif((int)$box > 0 && (int)$pack > 0)
                {
                    $remain_quantity = $instock->Remain_package_quantity;
                    $remain_pack = $instock->Remain_package_container;
                    $remain_items = $instock->Remain_package_items;
                    $pack_per_box = ($instock->package_container/$instock->package_quantity);
                    $items_per_box = ($instock->package_items/$instock->package_quantity);
                    $items_per_pack = ($instock->package_items/$instock->package_container);
                    $pack_per_box = ($instock->package_container/$instock->package_quantity);
                    $items_per_pack = ($instock->package_items/$instock->package_container);

                    $reduce_box = $remain_quantity  + $box + ($pack/$pack_per_box);
                    $reduce_pack = $remain_pack + $pack + ($pack_per_box * $box);
                    $reduce_items = $remain_items + ($items_per_box * $box) + ($items_per_pack * $pack);


                    Instock::where('package_name', $drug)
                                            ->where('manager_id', $user)
                                            ->where('hospital_id', $hospital)->update([
                        'Remain_package_quantity'=> $reduce_box,
                        'Remain_package_container'=> $reduce_pack,
                        'Remain_package_items'=> $reduce_items,
                    ]);
                if((int)$drug_status->patient_id > 0)
                {
                    $temp = TemporalySales::where('drug_name', $drug)->where('patient_id', $drug_status->patient_id)
                                            ->where('user_id', $user_id)
                                            ->where('id', $id)->where('hospital_id', $hospital)->first();
                    $temp->delete();
                    return redirect()->route('sale', $drug_status->patient_id)->with('success', 'Order Canceled Successfully!');
                }else{
                    $temp = TemporalySales::where('drug_name', $drug)->where('user_id', $user_id)
                                            ->where('id', $id)->where('hospital_id', $hospital)->first();
                    $temp->delete();
                    return redirect('/sales')->with('success', 'Order Canceled Successfully!');
                }
                }elseif((int)$box > 0 && (int)$pills > 0)
                {
                    $remain_quantity = $instock->Remain_package_quantity;
                    $remain_pack = $instock->Remain_package_container;
                    $remain_items = $instock->Remain_package_items;
                    $pack_per_box = ($instock->package_container/$instock->package_quantity);
                    $items_per_box = ($instock->package_items/$instock->package_quantity);
                    $items_per_pack = ($instock->package_items/$instock->package_container);
                    $pack_per_box = ($instock->package_container/$instock->package_quantity);
                    $items_per_pack = ($instock->package_items/$instock->package_container);

                    $reduce_box = $remain_quantity  + $box + ($pills/$items_per_box);
                    $reduce_pack = $remain_pack + ($pack_per_box * $box) + ($pills/$items_per_pack);
                    $reduce_items = $remain_items + ($items_per_box * $box) + $pills;


                    Instock::where('package_name', $drug)
                                            ->where('manager_id', $user)
                                            ->where('hospital_id', $hospital)->update([
                        'Remain_package_quantity'=> $reduce_box,
                        'Remain_package_container'=> $reduce_pack,
                        'Remain_package_items'=> $reduce_items,
                    ]);
                if((int)$drug_status->patient_id > 0)
                {
                    $temp = TemporalySales::where('drug_name', $drug)->where('patient_id', $drug_status->patient_id)
                                            ->where('user_id', $user_id)
                                            ->where('id', $id)->where('hospital_id', $hospital)->first();
                    $temp->delete();
                    return redirect()->route('sale', $drug_status->patient_id)->with('success', 'Order Canceled Successfully!');
                }else{
                    $temp = TemporalySales::where('drug_name', $drug)->where('user_id', $user_id)
                                            ->where('id', $id)->where('hospital_id', $hospital)->first();
                    $temp->delete();
                    return redirect('/sales')->with('success', 'Order Canceled Successfully!');
                }
                }elseif((int)$pack > 0 && (int)$pills > 0)
                {
                    $remain_quantity = $instock->Remain_package_quantity;
                    $remain_pack = $instock->Remain_package_container;
                    $remain_items = $instock->Remain_package_items;
                    $pack_per_box = ($instock->package_container/$instock->package_quantity);
                    $items_per_box = ($instock->package_items/$instock->package_quantity);
                    $items_per_pack = ($instock->package_items/$instock->package_container);
                    $pack_per_box = ($instock->package_container/$instock->package_quantity);
                    $items_per_pack = ($instock->package_items/$instock->package_container);

                    $reduce_box = $remain_quantity + ($pack/$pack_per_box) + ($pills/$items_per_box);
                    $reduce_pack = $remain_pack + $pack + ($pills/$items_per_pack);
                    $reduce_items = $remain_items + ($items_per_pack * $pack) + $pills;


                    Instock::where('package_name', $drug)
                                            ->where('manager_id', $user)
                                            ->where('hospital_id', $hospital)->update([
                        'Remain_package_quantity'=> $reduce_box,
                        'Remain_package_container'=> $reduce_pack,
                        'Remain_package_items'=> $reduce_items,
                    ]);
                if((int)$drug_status->patient_id > 0)
                {
                    $temp = TemporalySales::where('drug_name', $drug)->where('patient_id', $drug_status->patient_id)
                                            ->where('user_id', $user_id)
                                            ->where('id', $id)->where('hospital_id', $hospital)->first();
                    $temp->delete();
                    return redirect()->route('sale', $drug_status->patient_id)->with('success', 'Order Canceled Successfully!');
                }else{
                    $temp = TemporalySales::where('drug_name', $drug)->where('user_id', $user_id)
                                            ->where('id', $id)->where('hospital_id', $hospital)->first();
                    $temp->delete();
                    return redirect('/sales')->with('success', 'Order Canceled Successfully!');
                }
                }elseif((int)$box > 0){

                    $remain_quantity = $instock->Remain_package_quantity;
                    $remain_pack = $instock->Remain_package_container;
                    $remain_items = $instock->Remain_package_items;
                    $pack_per_box = ($instock->package_container/$instock->package_quantity);
                    $items_per_box = ($instock->package_items/$instock->package_quantity);
                    $reduce_box = $remain_quantity + $box;
                    $reduce_pack = $remain_pack + ($pack_per_box * $box);
                    $reduce_items = $remain_items + ($items_per_box * $box);

                    Instock::where('package_name', $drug)
                                            ->where('manager_id', $user)
                                            ->where('hospital_id', $hospital)->update([
                        'Remain_package_quantity'=> $reduce_box,
                        'Remain_package_container'=> $reduce_pack,
                        'Remain_package_items'=> $reduce_items,
                    ]);
                if((int)$drug_status->patient_id > 0)
                {
                    $temp = TemporalySales::where('drug_name', $drug)->where('patient_id', $drug_status->patient_id)
                                            ->where('user_id', $user_id)
                                            ->where('id', $id)->where('hospital_id', $hospital)->first();
                    $temp->delete();
                    return redirect()->route('sale', $drug_status->patient_id)->with('success', 'Order Canceled Successfully!');
                }else{
                    $temp = TemporalySales::where('drug_name', $drug)->where('user_id', $user_id)
                                            ->where('id', $id)->where('hospital_id', $hospital)->first();
                    $temp->delete();
                    return redirect('/sales')->with('success', 'Order Canceled Successfully!');
                }
                }elseif((int)$pack > 0)
                {
                    $remain_quantity = $instock->Remain_package_quantity;
                    $remain_pack = $instock->Remain_package_container;
                    $remain_items = $instock->Remain_package_items;
                    $pack_per_box = ($instock->package_container/$instock->package_quantity);
                    $items_per_pack = ($instock->package_items/$instock->package_container);
                    $reduce_box = $remain_quantity + ($pack/$pack_per_box);
                    $reduce_pack = $remain_pack + $pack;
                    $reduce_items = $remain_items + ($items_per_pack * $pack);
                    Instock::where('package_name', $drug)
                                            ->where('manager_id', $user)
                                            ->where('hospital_id', $hospital)->update([
                        'Remain_package_quantity'=> $reduce_box,
                        'Remain_package_container'=> $reduce_pack,
                        'Remain_package_items'=> $reduce_items,
                    ]);
                if((int)$drug_status->patient_id > 0)
                {
                    $temp = TemporalySales::where('drug_name', $drug)->where('patient_id', $drug_status->patient_id)
                                            ->where('user_id', $user_id)
                                            ->where('id', $id)->where('hospital_id', $hospital)->first();
                    $temp->delete();
                    return redirect()->route('sale', $drug_status->patient_id)->with('success', 'Order Canceled Successfully!');
                }else{
                    $temp = TemporalySales::where('drug_name', $drug)->where('user_id', $user_id)
                                            ->where('id', $id)->where('hospital_id', $hospital)->first();
                    $temp->delete();
                    return redirect('/sales')->with('success', 'Order Canceled Successfully!');
                }
                }elseif((int)$pills > 0)
                {
                    $remain_quantity = $instock->Remain_package_quantity;
                    $remain_pack = $instock->Remain_package_container;
                    $remain_items = $instock->Remain_package_items;
                    $items_per_box = ($instock->package_items/$instock->package_quantity);
                    $items_per_pack = ($instock->package_items/$instock->package_container);
                    $reduce_box = $remain_quantity + ($pills/$items_per_box);
                    $items_per_pack = $instock->package_items/$instock->package_container;
                    $reduce_pack = $remain_pack + ($pills/$items_per_pack) ;
                    $reduce_items = $remain_items + $pills;

                    Instock::where('package_name', $drug)
                                            ->where('manager_id', $user)
                                            ->where('hospital_id', $hospital)->update([
                        'Remain_package_quantity'=> $reduce_box,
                        'Remain_package_container'=> $reduce_pack,
                        'Remain_package_items'=> $reduce_items,
                    ]);
                if((int)$drug_status->patient_id > 0)
                {
                    $temp = TemporalySales::where('drug_name', $drug)->where('patient_id', $drug_status->patient_id)
                                            ->where('user_id', $user_id)
                                            ->where('id', $id)->where('hospital_id', $hospital)->first();
                    $temp->delete();
                    return redirect()->route('sale', $drug_status->patient_id)->with('success', 'Order Canceled Successfully!');
                }else{
                    $temp = TemporalySales::where('drug_name', $drug)->where('user_id', $user_id)
                                            ->where('id', $id)->where('hospital_id', $hospital)->first();
                    $temp->delete();
                    return redirect('/sales')->with('success', 'Order Canceled Successfully!');
                }
                }
                else{
                    return redirect('/405');
                }
        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
                $instock = Instock::where('hospital_id', $employee->hospital->id)->first();

                if((int)$box > 0 && (int)$pack > 0 && (int)$pills > 0)
                {
                    $remain_quantity = $instock->Remain_package_quantity;
                    $remain_pack = $instock->Remain_package_container;
                    $remain_items = $instock->Remain_package_items;
                    $pack_per_box = ($instock->package_container/$instock->package_quantity);
                    $items_per_box = ($instock->package_items/$instock->package_quantity);
                    $items_per_pack = ($instock->package_items/$instock->package_container);
                    $pack_per_box = ($instock->package_container/$instock->package_quantity);
                    $items_per_pack = ($instock->package_items/$instock->package_container);

                    $reduce_box = $remain_quantity  + $box + ($pack/$pack_per_box) + ($pills/$items_per_box);
                    $reduce_pack = $remain_pack + $pack + ($pack_per_box * $box) + ($pills/$items_per_pack);
                    $reduce_items = $remain_items + ($items_per_box * $box) + ($items_per_pack * $pack) + $pills;

                    Instock::where('package_name', $drug)
                             ->where('hospital_id', $employee->hospital->id)->update([
                        'Remain_package_quantity'=> $reduce_box,
                        'Remain_package_container'=> $reduce_pack,
                        'Remain_package_items'=> $reduce_items,
                    ]);
                if((int)$drug_status->patient_id > 0)
                {
                    $temp = TemporalySales::where('drug_name', $drug)->where('patient_id', $drug_status->patient_id)
                                            ->where('employee_id', $emp)
                                            ->where('id', $id)->where('hospital_id', $hospital)->first();
                    $temp->delete();
                    return redirect()->route('sale', $drug_status->patient_id)->with('success', 'Order Canceled Successfully!');
                }else{
                    $temp = TemporalySales::where('drug_name', $drug)->where('employee_id', $emp)
                                            ->where('id', $id)->where('hospital_id', $hospital)->first();
                    $temp->delete();
                    return redirect('/sales')->with('success', 'Order Canceled Successfully!');
                }
                }elseif((int)$box > 0 && (int)$pack > 0)
                {
                    $remain_quantity = $instock->Remain_package_quantity;
                    $remain_pack = $instock->Remain_package_container;
                    $remain_items = $instock->Remain_package_items;
                    $pack_per_box = ($instock->package_container/$instock->package_quantity);
                    $items_per_box = ($instock->package_items/$instock->package_quantity);
                    $items_per_pack = ($instock->package_items/$instock->package_container);
                    $pack_per_box = ($instock->package_container/$instock->package_quantity);
                    $items_per_pack = ($instock->package_items/$instock->package_container);

                    $reduce_box = $remain_quantity  + $box + ($pack/$pack_per_box);
                    $reduce_pack = $remain_pack + $pack + ($pack_per_box * $box);
                    $reduce_items = $remain_items + ($items_per_box * $box) + ($items_per_pack * $pack);


                    Instock::where('package_name', $drug)
                             ->where('hospital_id', $employee->hospital->idl)->update([
                        'Remain_package_quantity'=> $reduce_box,
                        'Remain_package_container'=> $reduce_pack,
                        'Remain_package_items'=> $reduce_items,
                    ]);
                if((int)$drug_status->patient_id > 0)
                {
                    $temp = TemporalySales::where('drug_name', $drug)->where('patient_id', $drug_status->patient_id)
                                            ->where('employee_id', $emp)
                                            ->where('id', $id)->where('hospital_id', $hospital)->first();
                    $temp->delete();
                    return redirect()->route('sale', $drug_status->patient_id)->with('success', 'Order Canceled Successfully!');
                }else{
                    $temp = TemporalySales::where('drug_name', $drug)->where('employee_id', $emp)
                                            ->where('id', $id)->where('hospital_id', $hospital)->first();
                    $temp->delete();
                    return redirect('/sales')->with('success', 'Order Canceled Successfully!');
                }
                }elseif((int)$box > 0 && (int)$pills > 0)
                {
                    $remain_quantity = $instock->Remain_package_quantity;
                    $remain_pack = $instock->Remain_package_container;
                    $remain_items = $instock->Remain_package_items;
                    $pack_per_box = ($instock->package_container/$instock->package_quantity);
                    $items_per_box = ($instock->package_items/$instock->package_quantity);
                    $items_per_pack = ($instock->package_items/$instock->package_container);
                    $pack_per_box = ($instock->package_container/$instock->package_quantity);
                    $items_per_pack = ($instock->package_items/$instock->package_container);

                    $reduce_box = $remain_quantity  + $box + ($pills/$items_per_box);
                    $reduce_pack = $remain_pack + ($pack_per_box * $box) + ($pills/$items_per_pack);
                    $reduce_items = $remain_items + ($items_per_box * $box) + $pills;


                    Instock::where('package_name', $drug)
                             ->where('hospital_id', $employee->hospital->id)->update([
                        'Remain_package_quantity'=> $reduce_box,
                        'Remain_package_container'=> $reduce_pack,
                        'Remain_package_items'=> $reduce_items,
                    ]);
                if((int)$drug_status->patient_id > 0)
                {
                    $temp = TemporalySales::where('drug_name', $drug)->where('patient_id', $drug_status->patient_id)
                                            ->where('employee_id', $emp)
                                            ->where('id', $id)->where('hospital_id', $hospital)->first();
                    $temp->delete();
                    return redirect()->route('sale', $drug_status->patient_id)->with('success', 'Order Canceled Successfully!');
                }else{
                    $temp = TemporalySales::where('drug_name', $drug)->where('employee_id', $emp)
                                            ->where('id', $id)->where('hospital_id', $hospital)->first();
                    $temp->delete();
                    return redirect('/sales')->with('success', 'Order Canceled Successfully!');
                }
                }elseif((int)$pack > 0 && (int)$pills > 0)
                {
                    $remain_quantity = $instock->Remain_package_quantity;
                    $remain_pack = $instock->Remain_package_container;
                    $remain_items = $instock->Remain_package_items;
                    $pack_per_box = ($instock->package_container/$instock->package_quantity);
                    $items_per_box = ($instock->package_items/$instock->package_quantity);
                    $items_per_pack = ($instock->package_items/$instock->package_container);
                    $pack_per_box = ($instock->package_container/$instock->package_quantity);
                    $items_per_pack = ($instock->package_items/$instock->package_container);

                    $reduce_box = $remain_quantity + ($pack/$pack_per_box) + ($pills/$items_per_box);
                    $reduce_pack = $remain_pack + $pack + ($pills/$items_per_pack);
                    $reduce_items = $remain_items + ($items_per_pack * $pack) + $pills;


                    Instock::where('package_name', $drug)
                             ->where('hospital_id', $employee->hospital->id)->update([
                        'Remain_package_quantity'=> $reduce_box,
                        'Remain_package_container'=> $reduce_pack,
                        'Remain_package_items'=> $reduce_items,
                    ]);
                if((int)$drug_status->patient_id > 0)
                {
                    $temp = TemporalySales::where('drug_name', $drug)->where('patient_id', $drug_status->patient_id)
                                            ->where('employee_id', $emp)
                                            ->where('id', $id)->where('hospital_id', $hospital)->first();
                    $temp->delete();
                    return redirect()->route('sale', $drug_status->patient_id)->with('success', 'Order Canceled Successfully!');
                }else{
                    $temp = TemporalySales::where('drug_name', $drug)->where('employee_id', $emp)
                                            ->where('id', $id)->where('hospital_id', $hospital)->first();
                    $temp->delete();
                    return redirect('/sales')->with('success', 'Order Canceled Successfully!');
                }
                }elseif((int)$box > 0){

                    $remain_quantity = $instock->Remain_package_quantity;
                    $remain_pack = $instock->Remain_package_container;
                    $remain_items = $instock->Remain_package_items;
                    $pack_per_box = ($instock->package_container/$instock->package_quantity);
                    $items_per_box = ($instock->package_items/$instock->package_quantity);
                    $reduce_box = $remain_quantity + $box;
                    $reduce_pack = $remain_pack + ($pack_per_box * $box);
                    $reduce_items = $remain_items + ($items_per_box * $box);

                    Instock::where('package_name', $drug)
                             ->where('hospital_id', $employee->hospital->id)->update([
                        'Remain_package_quantity'=> $reduce_box,
                        'Remain_package_container'=> $reduce_pack,
                        'Remain_package_items'=> $reduce_items,
                    ]);
                if((int)$drug_status->patient_id > 0)
                {
                    $temp = TemporalySales::where('drug_name', $drug)->where('patient_id', $drug_status->patient_id)
                                            ->where('employee_id', $emp)
                                            ->where('id', $id)->where('hospital_id', $hospital)->first();
                    $temp->delete();
                    return redirect()->route('sale', $drug_status->patient_id)->with('success', 'Order Canceled Successfully!');
                }else{
                    $temp = TemporalySales::where('drug_name', $drug)->where('employee_id', $emp)
                                            ->where('id', $id)->where('hospital_id', $hospital)->first();
                    $temp->delete();
                    return redirect('/sales')->with('success', 'Order Canceled Successfully!');
                }
                }elseif((int)$pack > 0)
                {
                    $remain_quantity = $instock->Remain_package_quantity;
                    $remain_pack = $instock->Remain_package_container;
                    $remain_items = $instock->Remain_package_items;
                    $pack_per_box = ($instock->package_container/$instock->package_quantity);
                    $items_per_pack = ($instock->package_items/$instock->package_container);
                    $reduce_box = $remain_quantity + ($pack/$pack_per_box);
                    $reduce_pack = $remain_pack + $pack;
                    $reduce_items = $remain_items + ($items_per_pack * $pack);
                    Instock::where('package_name', $drug)
                             ->where('hospital_id', $employee->hospital->id)->update([
                        'Remain_package_quantity'=> $reduce_box,
                        'Remain_package_container'=> $reduce_pack,
                        'Remain_package_items'=> $reduce_items,
                    ]);
                if((int)$drug_status->patient_id > 0)
                {
                    $temp = TemporalySales::where('drug_name', $drug)->where('patient_id', $drug_status->patient_id)
                                            ->where('employee_id', $emp)
                                            ->where('id', $id)->where('hospital_id', $hospital)->first();
                    $temp->delete();
                    return redirect()->route('sale', $drug_status->patient_id)->with('success', 'Order Canceled Successfully!');
                }else{
                    $temp = TemporalySales::where('drug_name', $drug)->where('employee_id', $emp)
                                            ->where('id', $id)->where('hospital_id', $hospital)->first();
                    $temp->delete();
                    return redirect('/sales')->with('success', 'Order Canceled Successfully!');
                }
                }elseif((int)$pills > 0)
                {
                    $remain_quantity = $instock->Remain_package_quantity;
                    $remain_pack = $instock->Remain_package_container;
                    $remain_items = $instock->Remain_package_items;
                    $items_per_box = ($instock->package_items/$instock->package_quantity);
                    $items_per_pack = ($instock->package_items/$instock->package_container);
                    $reduce_box = $remain_quantity + ($pills/$items_per_box);
                    $items_per_pack = $instock->package_items/$instock->package_container;
                    $reduce_pack = $remain_pack + ($pills/$items_per_pack) ;
                    $reduce_items = $remain_items + $pills;

                    Instock::where('package_name', $drug)
                                            ->where('manager_id', $user)
                                            ->where('hospital_id', $$employee->hospital->id)->update([
                        'Remain_package_quantity'=> $reduce_box,
                        'Remain_package_container'=> $reduce_pack,
                        'Remain_package_items'=> $reduce_items,
                    ]);
                if((int)$drug_status->patient_id > 0)
                {
                    $temp = TemporalySales::where('drug_name', $drug)->where('patient_id', $drug_status->patient_id)
                                            ->where('employee_id', $emp)
                                            ->where('id', $id)->where('hospital_id', $hospital)->first();
                    $temp->delete();
                    return redirect()->route('sale', $drug_status->patient_id)->with('success', 'Order Canceled Successfully!');
                }else{
                    $temp = TemporalySales::where('drug_name', $drug)->where('employee_id', $emp)
                                            ->where('id', $id)->where('hospital_id', $hospital)->first();
                    $temp->delete();
                    return redirect('/sales')->with('success', 'Order Canceled Successfully!');
                }
                }
                else{
                    return redirect('/405');
                }
        }
        else{
            return redirect('/dashboard')->with('error', 'You are not allowed to perform this action!');
        }

    }

    public function pharmacy()
    {
        $user = auth()->user()->manager_id;
        $emp = auth()->user()->employee_id;
        $manager = DB::table('managers')->where('id', $user)->first();
        $employee = DB::table('employees')->where('id', $emp)->first();

        if((int)$user > 0)
        {
            $hospital_manager = Hospital::where('id', $manager->hospital_id)->first();
            if($hospital_manager->name != "")
            {
            $patients = Consultation::where('drug_status', 'Not Filled')->where('reception_status', 'Received')
                                      ->where('consultation_status', 'Diagnosed')->where('drug_prescription', '!=','Waits for Laboratory Results')
                                      ->where('drug_prescription', '!=', 'Results Available')
                                      ->where('drug_prescription', '!=', 'Laboratory Results Available')
                                      ->where('hospital_id', $manager->hospital_id)->get();
            return view('manager.sales.patientdrugs',[
                'consults'=> $patients,
            ]);
            }
        }
        elseif((int)$emp > 0)
        {
            $hospital_employee = Hospital::where('id', $employee->hospital_id)->first();
            if($hospital_employee->name != "")
            {
            $patients = Consultation::where('drug_status', 'Not Filled')->where('reception_status', 'Received')
                                      ->where('consultation_status', 'Diagnosed')->where('drug_prescription', '!=','Waits for Laboratory Results')
                                      ->where('drug_prescription', '!=', 'Results Available')
                                      ->where('drug_prescription', '!=', 'Laboratory Results Available')
                                      ->where('hospital_id', $employee->hospital_id)->get();
            return view('employee.sales.patientdrugs',[
                'consults'=> $patients,
            ]);
            }
        }else{
            return redirect('/dashboard')->with('error', 'You are not allowed to peform this action!');
        }
    }

    public function saleview($id)
    {
        $user = auth()->user()->manager_id;
        $emp = auth()->user()->employee_id;
        $manager = DB::table('managers')->where('id', $user)->first();
        $employee = DB::table('employees')->where('id', $emp)->first();

        if((int)$user > 0)
        {
            $hospital_manager = Hospital::where('id', $manager->hospital_id)->first();
            if($hospital_manager->name != "")
            {
            $patient = Consultation::where('patient_id', $id)->first();
            return view('manager.sales.saleview',[
                'patient'=> $patient,
            ]);
            }
        }
        elseif((int)$emp > 0)
        {
            $hospital_employee = Hospital::where('id', $employee->hospital_id)->first();
            if($hospital_employee->name != "")
            {
            $patient = Consultation::where('patient_id', $id)->first();
            return view('employee.sales.empview',[
                'patient'=> $patient,
            ]);
            }
        }else{
            return redirect('/dashboard')->with('error', 'You are not allowed to peform this action!');
        }
    }

    public function dailysinglereports()
    {
        $emp = auth()->user()->employee_id;
        $user = auth()->user()->manager_id;
        $manager = Manager::where('id', $user)->first();
        $employee = Employee::where('id', $emp)->first();
        $result = Sales::select(DB::raw('YEAR(created_at) as year'))->distinct()->get();
        $years = $result->pluck('year');
        $sales = Sales::where('drug_name', 'marijuana')->get();
        if((int)$user > 0 && $manager->hospital->name != "")
        {
            $instocks = Instock::where('manager_id', $user)->get();

            return view('manager.sales.dailysinglereports',[
                'years'=> $years,
                'instocks'=> $instocks,
                'sales'=> $sales,
            ]);

        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {

            $instocks = Instock::where('hospital_id', $employee->hospital->id)->get();

            return view('manager.sales.dailysinglereports',[
                'years'=> $years,
                'instocks'=> $instocks,
                'sales'=> $sales,
            ]);

        }
        else{
            return redirect('/dashboard')->with('error', 'You are not allowed to perform this action!');
        }
    }

    public function dailysinglereport(Request $request)
    {
        $emp = auth()->user()->employee_id;
        $user = auth()->user()->manager_id;
        $user_id = auth()->user()->id;
        $manager = Manager::where('id', $user)->first();
        $employee = Employee::where('id', $emp)->first();
        $result = Sales::select(DB::raw('YEAR(created_at) as year'))->distinct()->get();
        $years = $result->pluck('year');
        if($request->day < 10){
            $day = '0'. $request->day;
        }
        else{
            $day = $request->day;
        }
        $date = $request->year . "-" . $request->month . "-" . $day;
        $date = strtotime($date);
        if((int)$user > 0 && $manager->hospital->name != "")
        {
            $sales = Sales::where('drug_name', $request->drug_name)
                            ->whereYear('created_at', $request->year)
                            ->whereMonth('created_at', $request->month)
                            ->whereDay('created_at', $request->day)
                            ->where('user_id', $user_id)->get();
            $instocks = Instock::where('manager_id', $user)->get();
            $total = 0;
            foreach($sales as $sale){
                $total += ($sale->price->box_price * $sale->package_quantity) - ($sale->package_quantity * $sale->discount_box)
                            +
                          ($sale->price->pack_price * $sale->package_container) - ($sale->package_container * $sale->discount_pack)
                            +
                          ($sale->price->item_price * $sale->package_items) - ($sale->package_items * $sale->discount_items);
            }
            if(count($sales) != 0)
            {
            return view('manager.sales.dailysinglereports',[
                'sales'=> $sales,
                'instocks'=> $instocks,
                'years'=> $years,
                'total'=> $total,
                'drug'=> $request->drug_name,
                'date'=> date('d-M-Y', $date),
            ]);
            }
            else{
                return redirect('/dailysinglereports')->with('error', 'No record found!');
            }
        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
                        $sales = Sales::where('drug_name', $request->drug_name)
                            ->whereYear('created_at', $request->year)
                            ->whereMonth('created_at', $request->month)
                            ->whereDay('created_at', $request->day)
                            ->where('user_id', $user_id)->get();
            $instocks = Instock::where('employee_id', $emp)->get();
            $total = 0;
            foreach($sales as $sale){
                $total += ($sale->price->box_price * $sale->package_quantity) - ($sale->package_quantity * $sale->discount_box)
                            +
                          ($sale->price->pack_price * $sale->package_container) - ($sale->package_container * $sale->discount_pack)
                            +
                          ($sale->price->item_price * $sale->package_items) - ($sale->package_items * $sale->discount_items);
            }
            if(count($sales) != 0)
            {
            return view('employee.sales.dailysinglereports',[
                'sales'=> $sales,
                'instocks'=> $instocks,
                'years'=> $years,
                'total'=> $total,
                'drug'=> $request->drug_name,
                'date'=> date('d-M-Y', $date),
            ]);
            }
            else{
                return redirect('/dailysinglereports')->with('error', 'No record found!');
            }
        }
        else{
            return redirect('/dashboard')->with('error', 'You are not allowed to perform this action!');
        }
    }

    public function dailyallreports()
    {
        $emp = auth()->user()->employee_id;
        $user = auth()->user()->manager_id;
        $manager = Manager::where('id', $user)->first();
        $employee = Employee::where('id', $emp)->first();
        $result = Sales::select(DB::raw('YEAR(created_at) as year'))->distinct()->get();
        $years = $result->pluck('year');
        $sales = Sales::where('drug_name', 'marijuana')->get();
        if((int)$user > 0 && $manager->hospital->name != "")
        {
            return view('manager.sales.dailyallreports',[
                'years'=> $years,
                'sales'=> $sales,
            ]);

        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
            return view('manager.sales.dailyallreports',[
                'years'=> $years,
                'sales'=> $sales,
            ]);

        }
        else{
            return redirect('/dashboard')->with('error', 'You are not allowed to perform this action!');
        }
    }

    public function dailyallreport(Request $request)
    {
        $emp = auth()->user()->employee_id;
        $user = auth()->user()->manager_id;
        $user_id = auth()->user()->id;
        $manager = Manager::where('id', $user)->first();
        $employee = Employee::where('id', $emp)->first();
        $result = Sales::select(DB::raw('YEAR(created_at) as year'))->distinct()->get();
        $years = $result->pluck('year');
        if($request->day < 10){
            $day = '0'. $request->day;
        }
        else{
            $day = $request->day;
        }
        $date = $request->year . "-" . $request->month . "-" . $day;
        $date = strtotime($date);
        if((int)$user > 0 && $manager->hospital->name != "")
        {
            $sales = Sales::whereYear('created_at', $request->year)
                            ->whereMonth('created_at', $request->month)
                            ->whereDay('created_at', $request->day)
                            ->where('user_id', $user_id)->get();
            $instocks = Instock::where('manager_id', $user)->get();
            $total = 0;
            $store = $manager->hospital->name;
            foreach($sales as $sale){
                $total += ($sale->price->box_price * $sale->package_quantity) - ($sale->package_quantity * $sale->discount_box)
                            +
                          ($sale->price->pack_price * $sale->package_container) - ($sale->package_container * $sale->discount_pack)
                            +
                          ($sale->price->item_price * $sale->package_items) - ($sale->package_items * $sale->discount_items);
            }
            if(count($sales) != 0)
            {
            return view('manager.sales.dailyallreports',[
                'sales'=> $sales,
                'instocks'=> $instocks,
                'years'=> $years,
                'total'=> $total,
                'drug'=> $request->drug_name,
                'date'=> date('d-M-Y', $date),
                'store'=> $store,
            ]);
            }
            else{
                return redirect('/dailyallreports')->with('error', 'No record found!');
            }
        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
            $sales = Sales::whereYear('created_at', $request->year)
                            ->whereMonth('created_at', $request->month)
                            ->whereDay('created_at', $request->day)
                            ->where('user_id', $user_id)->get();
            $instocks = Instock::where('employee_id', $emp)->get();
            $total = 0;
            foreach($sales as $sale){
                $total += ($sale->price->box_price * $sale->package_quantity) - ($sale->package_quantity * $sale->discount_box)
                            +
                          ($sale->price->pack_price * $sale->package_container) - ($sale->package_container * $sale->discount_pack)
                            +
                          ($sale->price->item_price * $sale->package_items) - ($sale->package_items * $sale->discount_items);
            }
            $manager = Manager::where('id', $employee->manager_id)->first();
            $store = $manager->hospital->name;
            if(count($sales) != 0)
            {
            return view('employee.sales.dailyallreports',[
                'sales'=> $sales,
                'instocks'=> $instocks,
                'years'=> $years,
                'total'=> $total,
                'drug'=> $request->drug_name,
                'date'=> date('d-M-Y', $date),
                'store'=> $store,
            ]);
            }
            else{
                return redirect('/dailyallreports')->with('error', 'No record found!');
            }
        }
        else{
            return redirect('/dashboard')->with('error', 'You are not allowed to perform this action!');
        }
    }

    public function monthlysinglereports()
    {
        $emp = auth()->user()->employee_id;
        $user = auth()->user()->manager_id;
        $manager = Manager::where('id', $user)->first();
        $employee = Employee::where('id', $emp)->first();
        $result = Sales::select(DB::raw('YEAR(created_at) as year'))->distinct()->get();
        $years = $result->pluck('year');
        $sales = Sales::where('drug_name', 'marijuana')->get();
        if((int)$user > 0 && $manager->hospital->name != "")
        {
            $instocks = Instock::where('manager_id', $user)->get();

            return view('manager.sales.monthlysinglereports',[
                'years'=> $years,
                'instocks'=> $instocks,
                'sales'=> $sales,
            ]);

        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
            $instocks = Instock::where('hospital_id', $employee->hospital->id)->get();

            return view('manager.sales.monthlysinglereports',[
                'years'=> $years,
                'instocks'=> $instocks,
                'sales'=> $sales,
            ]);

        }
        else{
            return redirect('/dashboard')->with('error', 'You are not allowed to perform this action!');
        }
    }

    public function monthlysinglereport(Request $request)
    {
        $emp = auth()->user()->employee_id;
        $user = auth()->user()->manager_id;
        $user_id = auth()->user()->id;
        $manager = Manager::where('id', $user)->first();
        $employee = Employee::where('id', $emp)->first();
        $result = Sales::select(DB::raw('YEAR(created_at) as year'))->distinct()->get();
        $years = $result->pluck('year');
        if($request->day < 10){
            $day = '0'. $request->day;
        }
        else{
            $day = $request->day;
        }
        $date = $request->year . "-" . $request->month;
        $date = strtotime($date);

        if((int)$user > 0 && $manager->hospital->name != "")
        {
            $sales = Sales::where('drug_name', $request->drug_name)
                            ->whereYear('created_at', $request->year)
                            ->whereMonth('created_at', $request->month)
                            ->where('user_id', $user_id)->get();
            $instocks = Instock::where('manager_id', $user)->get();
            $total = 0;
            foreach($sales as $sale){
                $total += ($sale->price->box_price * $sale->package_quantity) - ($sale->package_quantity * $sale->discount_box)
                            +
                          ($sale->price->pack_price * $sale->package_container) - ($sale->package_container * $sale->discount_pack)
                            +
                          ($sale->price->item_price * $sale->package_items) - ($sale->package_items * $sale->discount_items);
            }
            if(count($sales) != 0)
            {
            return view('manager.sales.monthlysinglereports',[
                'sales'=> $sales,
                'instocks'=> $instocks,
                'years'=> $years,
                'total'=> $total,
                'drug'=> $request->drug_name,
                'date'=> date('M-Y', $date),
            ]);
            }
            else{
                return redirect('/monthlysinglereports')->with('error', 'No record found!');
            }
        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
                        $sales = Sales::where('drug_name', $request->drug_name)
                            ->whereYear('created_at', $request->year)
                            ->whereMonth('created_at', $request->month)
                            ->where('user_id', $user_id)->get();
            $instocks = Instock::where('employee_id', $emp)->get();
            $total = 0;
            foreach($sales as $sale){
                $total += ($sale->price->box_price * $sale->package_quantity) - ($sale->package_quantity * $sale->discount_box)
                            +
                          ($sale->price->pack_price * $sale->package_container) - ($sale->package_container * $sale->discount_pack)
                            +
                          ($sale->price->item_price * $sale->package_items) - ($sale->package_items * $sale->discount_items);
            }
            if(count($sales) != 0)
            {
            return view('employee.sales.monthlysinglereports',[
                'sales'=> $sales,
                'instocks'=> $instocks,
                'years'=> $years,
                'total'=> $total,
                'drug'=> $request->drug_name,
                'date'=> date('M-Y', $date),
            ]);
            }
            else{
                return redirect('/monthlysinglereports')->with('error', 'No record found!');
            }
        }
        else{
            return redirect('/dashboard')->with('error', 'You are not allowed to perform this action!');
        }
    }

     public function monthlyallreports()
    {
        $emp = auth()->user()->employee_id;
        $user = auth()->user()->manager_id;
        $manager = Manager::where('id', $user)->first();
        $employee = Employee::where('id', $emp)->first();
        $result = Sales::select(DB::raw('YEAR(created_at) as year'))->distinct()->get();
        $years = $result->pluck('year');
        $sales = Sales::where('drug_name', 'marijuana')->get();
        if((int)$user > 0 && $manager->hospital->name != "")
        {
            return view('manager.sales.monthlyallreports',[
                'years'=> $years,
                'sales'=> $sales,
            ]);

        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
            return view('manager.sales.monthlyallreports',[
                'years'=> $years,
                'sales'=> $sales,
            ]);

        }
        else{
            return redirect('/dashboard')->with('error', 'You are not allowed to perform this action!');
        }
    }

    public function monthlyallreport(Request $request)
    {
        $emp = auth()->user()->employee_id;
        $user = auth()->user()->manager_id;
        $user_id = auth()->user()->id;
        $manager = Manager::where('id', $user)->first();
        $employee = Employee::where('id', $emp)->first();
        $result = Sales::select(DB::raw('YEAR(created_at) as year'))->distinct()->get();
        $years = $result->pluck('year');
        if($request->day < 10){
            $day = '0'. $request->day;
        }
        else{
            $day = $request->day;
        }
        $date = $request->year . "-" . $request->month;
        $date = strtotime($date);
        if((int)$user > 0 && $manager->hospital->name != "")
        {
            $sales = Sales::whereYear('created_at', $request->year)
                            ->whereMonth('created_at', $request->month)
                            ->where('user_id', $user_id)->get();
            $instocks = Instock::where('manager_id', $user)->get();
            $total = 0;
            $store = $manager->hospital->name;
            foreach($sales as $sale){
                $total += ($sale->price->box_price * $sale->package_quantity) - ($sale->package_quantity * $sale->discount_box)
                            +
                          ($sale->price->pack_price * $sale->package_container) - ($sale->package_container * $sale->discount_pack)
                            +
                          ($sale->price->item_price * $sale->package_items) - ($sale->package_items * $sale->discount_items);
            }
            if(count($sales) != 0)
            {
            return view('manager.sales.monthlyallreports',[
                'sales'=> $sales,
                'instocks'=> $instocks,
                'years'=> $years,
                'total'=> $total,
                'drug'=> $request->drug_name,
                'date'=> date('M-Y', $date),
                'store'=> $store,
            ]);
            }
            else{
                return redirect('/monthlyallreports')->with('error', 'No record found!');
            }
        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
            $sales = Sales::whereYear('created_at', $request->year)
                            ->whereMonth('created_at', $request->month)
                            ->where('user_id', $user_id)->get();
            $instocks = Instock::where('employee_id', $emp)->get();
            $total = 0;
            foreach($sales as $sale){
                $total += ($sale->price->box_price * $sale->package_quantity) - ($sale->package_quantity * $sale->discount_box)
                            +
                          ($sale->price->pack_price * $sale->package_container) - ($sale->package_container * $sale->discount_pack)
                            +
                          ($sale->price->item_price * $sale->package_items) - ($sale->package_items * $sale->discount_items);
            }
            $manager = Manager::where('id', $employee->manager_id)->first();
            $store = $manager->hospital->name;
            if(count($sales) != 0)
            {
            return view('employee.sales.monthlyallreports',[
                'sales'=> $sales,
                'instocks'=> $instocks,
                'years'=> $years,
                'total'=> $total,
                'drug'=> $request->drug_name,
                'date'=> date('M-Y', $date),
                'store'=> $store,
            ]);
            }
            else{
                return redirect('/monthlyallreports')->with('error', 'No record found!');
            }
        }
        else{
            return redirect('/dashboard')->with('error', 'You are not allowed to perform this action!');
        }
    }
}