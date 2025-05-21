<?php

namespace App\Http\Controllers\Stock;

use App\Models\Rules\Rule;
use App\Models\Price\Price;
use App\Models\Stock\Stock;
use Illuminate\Http\Request;
use App\Models\Stock\Instock;
use App\Models\Manager\Manager;
use App\Models\Employee\Employee;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class StockController extends Controller
{
    public function __construct()
    {
        return $this->middleware(['Manager']);
    }

    public function index()
    {
        $user = auth()->user()->manager_id;
        $emp = auth()->user()->employee_id;
        $employee = Employee::where('id', $emp)->first();
        $manager = Manager::where('id', $user)->first();

        if((int)$user > 0 && $manager->hospital->name != "")
        {

            $manager = Manager::where('id', $user)->first();
            $instock = Instock::where('manager_id', $user)
                                ->where('hospital_id', $manager->hospital_id)
                                ->get();

            return view('manager.stock.index',[
            'instocks'=> $instock,
            'name' => $manager->hospital->name,
            ]);
        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
            $instocks = Instock::where('hospital_id', $employee->hospital_id)->get();
            return view('employee.stock.index',[
            'instocks'=> $instocks,
            'name' => $employee->hospital->name,
            ]);
        }
        else
        {
            return redirect('/dashboard')->with('error', 'Your are not allowed to perform this action!');
        }

    }

    public function prices()
    {
        $user = auth()->user()->manager_id;
        $emp = auth()->user()->employee_id;
        $manager = Manager::where('id', $user)->first();
        $employee = Employee::where('id', $emp)->first();

        if((int)$user > 0 && $manager->hospital->name != "")
        {
            $instock = Instock::where('manager_id', $user)
                            ->where('hospital_id', $manager->hospital_id)
                            ->get();
            return view('manager.stock.prices',[
                'manager'=> $manager,
                'instocks'=> $instock,
            ]);
        }
        elseif(((int)$emp > 0 && $employee->hospital->name != ""))
        {
           $instock = Instock::where('hospital_id', $employee->hospital_id)->get();
            return view('employee.stock.prices',[
                'employee'=> $employee,
                'instocks'=> $instock,
            ]);
        }
        else{
            return redirect('/dashboard')->with('error', 'Your are not allowed to perform this action!');
        }

    }

    public function getPrice(Request $request)
    {
        $input = $request->drug_name;
        $user = auth()->user()->manager_id;
        $emp = auth()->user()->employee_id;
        $manager = Manager::where('id', $user)->first();
        $employee = Employee::where('id', $emp)->first();

        if((int)$user > 0 && $manager->hospital->name != "")
        {
            $instock = Instock::where('package_name', $input)->where('manager_id', $user)
                                ->where('hospital_id', $manager->hospital_id)->first();
            $price = Price::where('instock_id', $instock->id)->where('hospital_id', $manager->hospital_id)->first();
            if($price == "")
            {
                return redirect('/405');
            }else
            {
                return view('manager.stock.price',[
                'price'=> $price,
                'drug'=> $input,
                'manager'=> $manager,
                ]);
            }
        }
        elseif((int)$emp > 0 && $employee->hospital->name != "")
        {
           $instock = Instock::where('package_name', $input)
                                ->where('hospital_id', $employee->hospital_id)->first();
            $price = Price::where('instock_id', $instock->id)->where('hospital_id', $employee->hospital_id)->first();
            if($price == "")
            {
                return redirect('/dashboard');
            }else
            {
                return view('employee.stock.price',[
                'price'=> $price,
                'drug'=> $input,
                'employee'=> $employee,
                ]);
            }
        }
        else
        {
            return redirect('/dashboard')->with('error', 'Your are not allowed to perform this action!');
        }


    }


    public function create()
    {
        $user = auth()->user()->manager_id;
        $manager = Manager::where('id', $user)->first();
        if((int)$user > 0 && $manager->hospital->name != "")
        {
            return view('manager.stock.create');
        }
        else{
            return redirect('/dashboard')->with('error', 'Your are not allowed to perform this action!');
        }
    }

    public function store(Request $request)
    {
        $user = auth()->user()->manager_id;
        $manager = Manager::where('id', $user)->first();
        if((int)$user > 0 && $manager->hospital->name != "")
        {
            $request->validate([
                'package_name' => 'required',
                'package_quantity' => 'required | gt:0',
                'package_container' => 'required | gt:0',
                'pack_container' => 'required | gt:0',
            ]);
            $box_price = $request->box_price;
            $pack_price = $request->pack_price;
            $item_price = $request->item_price;
            $manager_id = auth()->user()->manager_id;
            $manager = Manager::find($manager_id);
            $package_items = $request->package_quantity * $request->package_container * $request->pack_container;
            Stock::create([
                'package_name'=> $request->package_name,
                'package_quantity'=> $request->package_quantity,
                'package_container'=> $request->package_container,
                'pack_container'=> $request->pack_container,
                'manager_id'=> $manager_id,
                'hospital_id'=> $manager->hospital_id,
            ]);
            $instock_status = Instock::where('package_name', $request->package_name)
                                    ->where('manager_id', $manager_id)
                                    ->where('hospital_id', $manager->hospital_id)->first();
            $stock_id = Stock::where('package_name', $request->package_name)->first();
            if($instock_status == "")
            {
            Instock::create([
                    'package_name'=> $request->package_name,
                    'package_quantity'=> $request->package_quantity,
                    'Remain_package_quantity'=> $request->package_quantity,
                    'package_container'=> $request->package_container * $request->package_quantity,
                    'Remain_package_container'=> $request->package_container * $request->package_quantity,
                    'package_items'=> $package_items,
                    'Remain_package_items'=> $package_items,
                    'stock_id'=> $stock_id->id,
                    'manager_id'=> $manager_id,
                    'hospital_id'=> $manager->hospital_id,
            ]);
            $instock_id = Instock::where('stock_id', $stock_id->id)
                                    ->where('hospital_id', $manager->hospital_id)->first();
                if((int)$box_price > 0 && (int)$pack_price > 0 && (int)$item_price > 0)
                {
                    Price::create([
                        'box_price'=> $request->box_price,
                        'pack_price'=> $request->pack_price,
                        'item_price'=> $request->item_price,
                        'instock_id'=> $instock_id->id,
                        'hospital_id'=> $manager->hospital_id,
                    ]);
                }
                elseif((int)$box_price > 0 && (int)$pack_price > 0)
                {
                    Price::create([
                        'box_price'=> $request->box_price,
                        'pack_price'=> $request->pack_price,
                        'instock_id'=> $instock_id->id,
                        'hospital_id'=> $manager->hospital_id,
                    ]);
                }
                elseif((int)$box_price > 0 && (int)$item_price > 0)
                {
                    Price::create([
                        'box_price'=> $request->box_price,
                        'item_price'=> $request->item_price,
                        'instock_id'=> $instock_id->id,
                        'hospital_id'=> $manager->hospital_id,
                    ]);
                }
                elseif((int)$pack_price > 0 && (int)$item_price > 0)
                {
                    Price::create([
                        'pack_price'=> $request->pack_price,
                        'item_price'=> $request->item_price,
                        'instock_id'=> $instock_id->id,
                        'hospital_id'=> $manager->hospital_id,
                    ]);
                }
                elseif((int)$box_price > 0)
                {
                    Price::create([
                        'box_price'=> $request->box_price,
                        'instock_id'=> $instock_id->id,
                        'hospital_id'=> $manager->hospital_id,
                    ]);
                }elseif((int)$pack_price > 0)
                {
                    Price::create([
                        'pack_price'=> $request->pack_price,
                        'instock_id'=> $instock_id->id,
                        'hospital_id'=> $manager->hospital_id,
                    ]);
                }elseif((int)$item_price)
                {
                    Price::create([
                        'item_price'=> $request->item_price,
                        'instock_id'=> $instock_id->id,
                        'hospital_id'=> $manager->hospital_id,
                    ]);
                }
                if($request->pack_container == 1)
                {
                    if($request->pack_container == 1 && $request->package_container == 1)
                    {
                        Rule::create([
                            'rule_name'=> 'rule_of_one',
                            'instock_id'=> $instock_id->id,
                        ]);
                    }
                    else
                    {
                    Rule::create([
                        'rule_name'=> 'rule_of_two',
                        'instock_id'=> $instock_id->id,
                    ]);
                    }
                }
                else
                {
                    Rule::create([
                        'rule_name'=> 'rule_of_three',
                        'instock_id'=> $instock_id->id,
                    ]);
                }
                return back()->with('success', $request->package_name ." ". 'added to stock successfully!');
            }
            else
            {
                $instock = Instock::where('package_name', $request->package_name)->first();
                $package_quantity = $instock->package_quantity + $request->package_quantity;
                $remain_package_quantity = $instock->Remain_package_quantity + $request->package_quantity;
                $package_container = $instock->package_container + ($request->package_container * $request->package_quantity);
                $remain_package_container = $instock->Remain_package_container + ($request->package_container * $request->package_quantity);
                $items = Instock::where('package_name', $request->package_name)
                                ->where('hospital_id', $manager->hospital_id)->first();
                $package_item = $items->package_items + $package_items;
                $remain_package_item = $instock->Remain_package_items + $package_items;
                Instock::where('stock_id', $stock_id->id)->update([
                    'package_quantity'=> $package_quantity,
                    'Remain_package_quantity'=> $remain_package_quantity,
                    'package_container'=> $package_container,
                    'Remain_package_container'=> $remain_package_container,
                    'package_items'=> $package_item,
                    'Remain_package_items'=> $remain_package_item,
                ]);
                if((int)$box_price > 0 && (int)$pack_price > 0 && (int)$item_price > 0)
                {
                    Price::create([
                        'box_price'=> $request->box_price,
                        'pack_price'=> $request->pack_price,
                        'item_price'=> $request->item_price,
                        'instock_id'=> $instock_id->id,
                        'hospital_id'=> $manager->hospital_id,
                    ]);
                }
                elseif((int)$box_price > 0 && (int)$pack_price > 0)
                {
                    Price::create([
                        'box_price'=> $request->box_price,
                        'pack_price'=> $request->pack_price,
                        'instock_id'=> $instock_id->id,
                        'hospital_id'=> $manager->hospital_id,
                    ]);
                }
                elseif((int)$box_price > 0 && (int)$item_price > 0)
                {
                    Price::create([
                        'box_price'=> $request->box_price,
                        'item_price'=> $request->item_price,
                        'instock_id'=> $instock_id->id,
                        'hospital_id'=> $manager->hospital_id,
                    ]);
                }
                elseif((int)$pack_price > 0 && (int)$item_price > 0)
                {
                    Price::create([
                        'pack_price'=> $request->pack_price,
                        'item_price'=> $request->item_price,
                        'instock_id'=> $instock_id->id,
                        'hospital_id'=> $manager->hospital_id,
                    ]);
                }
                elseif((int)$box_price > 0)
                {
                    Price::create([
                        'box_price'=> $request->box_price,
                        'instock_id'=> $instock_id->id,
                        'hospital_id'=> $manager->hospital_id,
                    ]);
                }elseif((int)$pack_price > 0)
                {
                    Price::create([
                        'pack_price'=> $request->pack_price,
                        'instock_id'=> $instock_id->id,
                        'hospital_id'=> $manager->hospital_id,
                    ]);
                }elseif((int)$item_price)
                {
                    Price::create([
                        'item_price'=> $request->item_price,
                        'instock_id'=> $instock_id->id,
                        'hospital_id'=> $manager->hospital_id,
                    ]);
                }
                return back()->with('success', 'Product added to stock successfully!');
            }
        }
        else{
            return redirect('/dashboard')->with('error', 'Your are not allowed to perform this action!');
        }
    }

    public function show($id)
    {
        //
    }

    public function updateStock()
    {
        $user = auth()->user()->manager_id;
        $manager = Manager::where('id', $user)->first();

        if ((int)$user > 0 && $manager->hospital->name != "") {

            $manager = Manager::where('id', $user)->first();
            $products = Stock::where('manager_id', $manager->id)->get();
            return view('manager.stock.stock-update', [
                'products' => $products,
            ]);

        }else{
            return back()->with('error', 'Unauthorized Access!');
        }

    }

    public function increasestock(Request $request){
        $this->validate($request, [
            'drug_name' => 'required',
            'box_qty' => 'gt:1',
        ]);
        $drug = $request->drug_name;
        $box = $request->box_qty;
        $user = auth()->user()->manager_id;
        $manager = Manager::where('id', $user)->first();
        $user = auth()->user()->manager_id;
        $current_stock = Stock::where('package_name', $drug)->first();
        $current_instock = Instock::where('package_name', $drug)->first();
        $update_stock = Stock::where('package_name', $drug)->update([
            'package_quantity' => intVal($current_stock->package_quantity) + intVal($box)
        ]);
        $update_instock = Instock::where('package_name', $drug)
            ->where('manager_id', $user)->update([
            'package_quantity' => intVal($current_instock->package_quantity) + intVal($box),
            'Remain_package_quantity' => floatval($current_instock->Remain_package_quantity) + floatval($box),
            'Remain_package_container' => floatval($current_instock->Remain_package_container) + (floatval($box) * floatval($current_instock->package_container)),
            'Remain_package_items' => floatval($current_instock->Remain_package_items) + (floatval($box) * floatval($current_instock->package_container) * floatval($current_instock->package_items)),
            ]);
        return back()->with('success', 'Product added to stock successfully!');
    }


    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}
