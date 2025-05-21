<?php

namespace App\Http\Controllers\Sales;

use App\Models\Price\Price;
use Illuminate\Http\Request;
use App\Models\Stock\Instock;
use App\Models\Manager\Manager;
use App\Http\Controllers\Controller;

class PriceController extends Controller
{
   public function __construct()
   {
        return $this->middleware(['Manager']);
   }

    public function index()
    {
        $user = auth()->user()->manager_id;
        if((int)$user > 0)
        {
            $manager = Manager::where('id', $user)->first();
            $instock = Instock::where('manager_id', $user)
                                ->where('hospital_id', $manager->hospital_id)->get();
            return view('manager.stock.edit',[
                'instocks'=> $instock,
            ]);
        }else{
            return redirect('/dashboard')->with('error', 'You are not allowed to perform this action!');
        }

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'drug_name'=> 'required',
            'box_price'=> 'gt:1000',
            'pack_price'=> 'gt:100',
            'item_price'=> 'gt:0',
        ]);
        $drug = $request->drug_name;
        $box = $request->box_price;
        $pack = $request->pack_price;
        $item = $request->item_price;
        $user = auth()->user()->manager_id;
        $manager = Manager::where('id', $user)->first();
        $instock = Instock::where('package_name', $drug)
                            ->where('manager_id', $user)
                            ->where('hospital_id', $manager->hospital_id)->first();
        $price = Price::where('instock_id', $instock->id)->first();
        $user = auth()->user()->manager_id;
        if((int)$user > 0)
        {
        if($price == "")
        {
            Price::create([
                    'box_price'=> $box,
                    'pack_price'=> $pack,
                    'item_price'=> $item,
                    'instock_id'=> $instock->id,
                    'hospital_id'=> $instock->hospital_id,
                ]);
            return redirect("/dashboard")->with('success', $drug." ".'Price Added successfully!');
        }else
        {
            Price::where('instock_id', $instock->id)
                ->where('hospital_id', $instock->hospital_id)
                ->update([
                    'box_price'=> $box,
                    'pack_price'=> $pack,
                    'item_price'=> $item,
                ]);

            return back()->with('success', $drug." ".'Updated Successfully!');
        }
        }else{
            return back()->with('error', 'You are not allowed to perform this action!');
        }

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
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
    public function destroy($id)
    {
        //
    }
}
