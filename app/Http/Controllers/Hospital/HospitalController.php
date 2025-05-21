<?php

namespace App\Http\Controllers\Hospital;

use Illuminate\Http\Request;
use App\Models\Location\Cell;
use App\Models\Location\Sector;
use App\Models\Location\Village;
use App\Models\Hospital\Hospital;
use App\Models\Location\District;
use App\Models\Location\Province;
use App\Http\Controllers\Controller;

class HospitalController extends Controller
{
   public function __construct()
   {
       $this->middleware(['Admin']);
   }
    public function index()
    {
        $hospitals = Hospital::orderBy('created_at', 'DESC')->get();
        return view('admin.hospital.index',[
            'hospitals'=> $hospitals
        ]);
    }
    public function create()
    {
        $province = Province::all();
        $district = District::all();
        $sector = Sector::all();
        $cell = Cell::all();
        $village = Village::get();
        return view('admin.hospital.create',[
            'provinces'=> $province,
            'districts'=> $district,
            'sectors'=> $sector,
            'cells'=> $cell,
            'villages'=> $village,
        ]);
    }

    public function store(Request $request)
    {
            $request->validate([
            'name'=> 'required |unique:hospitals',
            'province'=> 'required',
            'district'=> 'required',
            'sector'=> 'required',
            'cell'=> 'required',
            'village'=> 'required',
            'address'=> 'required',
        ]);
        $hospital = Hospital::create([
            'name'=>$request->input('name'),
            'province'=>$request->input('province'),
            'district'=>$request->input('district'),
            'sector'=>$request->input('sector'),
            'cell'=>$request->input('cell'),
            'village'=>$request->input('village'),
            'address'=>$request->input('address'),
        ]);
        return redirect('stores')->with('success', 'Hopsital added Successfully');
    }

   public function show($id)
    {
      $hospital = Hospital::where('id', $id)->first();
      return view('admin.hospital.show')->with('hospital', $hospital);  
    }

    public function edit($id)
    {
        $provinces = Province::all();
        $districts = District::all();
        $sectors = Sector::all();
        $cells = Cell::all();
        $villages = Village::all();
        $hospital = Hospital::find($id)->first();
        return view('admin.hospital.edit',[
            'hospital'=>$hospital,
            'provinces'=> $provinces,
            'districts'=> $districts,
            'sectors'=> $sectors,
            'cells'=> $cells,
            'villages'=> $villages
        ]);
    }

    public function update(Request $request, $id)
    {
        $hospital = Hospital::where('id', $id)->where('name', $request->name)->first();
        $request->validate([
            'province'=> 'required',
            'district'=> 'required',
            'sector'=> 'required',
            'cell'=> 'required',
            'village'=> 'required',
            'address'=> 'required',
        ]);
        if($hospital = ""){
        Hospital::where('id', $id)->update([
            'name'=>$request->hospital,
            'province'=>$request->province,
            'district'=>$request->district,
            'sector'=>$request->sector,
            'cell'=>$request->cell,
            'village'=>$request->village,
            'address'=>$request->address,
        ]);
        }else{
        Hospital::where('id', $id)->update([
            'province'=>$request->province,
            'district'=>$request->district,
            'sector'=>$request->sector,
            'cell'=>$request->cell,
            'village'=>$request->village,
            'address'=>$request->address,
        ]);
        }
        return redirect('/stores')->with('success', 'Hospital Information Updated Successfully!');
    }

    public function destroy(Hospital $hospital)
    {
        $hospital->delete();
        return redirect('/stores');
    }
}
