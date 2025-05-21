<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\User;
use App\Models\Roles\Role;
use App\Models\Sale\Sales;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Doctor\Doctor;
use App\Models\Stock\Instock;
use Illuminate\Support\Carbon;
use App\Models\Manager\Manager;
use App\Models\Employee\Employee;
use App\Models\Hospital\Hospital;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Patients\Consultation;

class DashboardController extends Controller
{
    public $suffix;
    public function __construct()
    {
        $this->middleware(['auth']);
    }
    public function index()
    {
        $user = User::where('email', auth()->user()->email)->first();
        $role_name = Role::where('id', $user->role_id)->first();

        if($role_name->role_name == 'Admin')
        {
            $hospitals = Hospital::all();
            $year = date('Y');
            $month = date('m');
            $now = Hospital::whereYear('created_at', '=', $year)
                            ->whereMonth('created_at', '=', $month)->get();
            $date = \Carbon\Carbon::now();
            $lastMonth =  $date->subMonth()->format('m');
            $last = Hospital::whereYear('created_at', '=', $year)
                            ->whereMonth('created_at', '=', $lastMonth)->get();
            $last_records = count($last);
            $now_records = count($now);
            if($last_records == 0){ $last_records = 1; }
            if($now_records == 0){ $now_records = 1; }
            $users = count(User::all());
            $last_users = count(User::whereYear('created_at', '=', $year)->whereMonth('created_at', '=', $lastMonth)->get());
            $now_users = count(User::whereYear('created_at', '=', $year)->whereMonth('created_at', '=', $month)->get());
            if($last_users == 0){ $last_users = 1; }
            if($now_users == 0){ $now_users = 1; }
            $sales = Sales::whereYear('updated_at', $year)->get();
            $total_box = 0;
            $total_pack = 0;
            $total_items = 0;
            $total_box_now = 0;
            $total_pack_now = 0;
            $total_items_now = 0;
            $total_box_last = 0;
            $total_pack_last = 0;
            $total_items_last = 0;
            foreach($sales as $sale)
            {
                $total_box += $sale->package_quantity * $sale->price->box_price;
                $total_pack += $sale->package_container * $sale->price->pack_price;
                $total_items += $sale->package_items * $sale->price->item_price;
            }
            $total = $total_box + $total_pack + $total_items;
            $now_sales = Sales::whereYear('created_at', '=', $year)->whereMonth('created_at', '=', $month)->get();
            foreach($now_sales as $now_sale)
            {
                $total_box_now += $now_sale->package_quantity * $now_sale->price->box_price;
                $total_pack_now += $now_sale->package_container * $now_sale->price->pack_price;
                $total_items_now += $now_sale->package_items * $now_sale->price->item_price;
            }
            $total_now1 = $total_box_now + $total_pack_now + $total_items_now;
            if($total_now1 == 0){ $total_now = 1; }else{ $total_now = $total_now1; }
            $last_sales = Sales::whereYear('created_at', '=', $year)->whereMonth('created_at', '=', $lastMonth)->get();
            foreach($last_sales as $last_sale)
            {
                $total_box_last += $last_sale->package_quantity * $last_sale->price->box_price;
                $total_pack_last += $last_sale->package_container * $last_sale->price->pack_price;
                $total_items_last += $last_sale->package_items * $last_sale->price->item_price;
            }
            $total_last1 = $total_box_last + $total_pack_last + $total_items_last;
            if($total_last1 == 0){ $total_last = 1; }else{ $total_last = $total_last1; }
            $login = DB::table('logs')->where('log_type', 'login')->count('user_id');
            $login_now = DB::table('logs')->where('log_type', 'login')->whereYear('log_date', '=', $year)->whereMonth('log_date', '=', $month)->count('user_id');
            $login_last = DB::table('logs')->where('log_type', 'login')->whereYear('log_date', '=', $year)->whereMonth('log_date', '=', $lastMonth)->count('user_id');
            if($login_now == 0){ $login_now = 1; }
            if($login_last == 0){ $login_last = 1; }

             $jan = "01";
             $jan_sales  = DB::table('sales')
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $jan)->whereYear('sales.updated_at', $year)->first();
               $jan_sale =  $jan_sales->box_price + $jan_sales->pack_price + $jan_sales->item_price;
                if($jan_sale != 0){
                   if($jan_sale > 10^3 && $jan_sale < 10^6){
                        $jan_sale = $jan_sale/10^3;
                        $this->suffix = "K";
                    }elseif($jan_sale > 10^6 && $jan_sale < 10^9){
                        $jan_sale = $jan_sale/10^6;
                        $this->suffix = "M";
                    }else{
                        $jan_sale = $jan_sale/10^9;
                        $this->suffix = "B";
                    }
                }
             $feb = "02";
             $feb_sales  = DB::table('sales')
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $feb)->whereYear('sales.updated_at', $year)->first();
               $feb_sale =  $feb_sales->box_price + $feb_sales->pack_price + $feb_sales->item_price;
                if($feb_sale != 0){
                    if($feb_sale > 10^3 && $feb_sale < 10^6){
                        $feb_sale = $feb_sale/10^3;
                        $this->suffix = "K";
                    }elseif($feb_sale > 10^6 && $feb_sale < 10^9){
                        $feb_sale = $feb_sale/10^6;
                        $this->suffix = "M";
                    }else{
                        $feb_sale = $feb_sale/10^9;
                        $this->suffix = "B";
                    }
                }
             $mar = "03";
             $mar_sales  = DB::table('sales')
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $mar)->whereYear('sales.updated_at', $year)->first();
               $mar_sale =  $mar_sales->box_price + $mar_sales->pack_price + $mar_sales->item_price;
                if($mar_sale != 0){
                    if($mar_sale > 10^3 && $mar_sale < 10^6){
                        $mar_sale = $mar_sale/10^3;
                        $this->suffix = "K";
                    }elseif($mar_sale > 10^6 && $mar_sale < 10^9){
                        $mar_sale = $mar_sale/10^6;
                        $this->suffix = "M";
                    }else{
                        $mar_sale = $mar_sale/10^9;
                        $this->suffix = "B";
                    }
                }
            $apr = "04";
             $apr_sales  = DB::table('sales')
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $apr)->whereYear('sales.updated_at', $year)->first();
               $apr_sale =  $apr_sales->box_price + $apr_sales->pack_price + $apr_sales->item_price;
                if($apr_sale != 0){
                    if($apr_sale > 10^3 && $apr_sale < 10^6){
                        $apr_sale = $apr_sale/10^3;
                        $this->suffix = "K";
                    }elseif($apr_sale > 10^6 && $apr_sale < 10^9){
                        $apr_sale = $apr_sale/10^6;
                        $this->suffix = "M";
                    }else{
                        $apr_sale = $apr_sale/10^9;
                        $this->suffix = "B";
                    }
                }
            $may = "05";
             $may_sales  = DB::table('sales')
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $may)->whereYear('sales.updated_at', $year)->first();
               $may_sale =  $may_sales->box_price + $may_sales->pack_price + $may_sales->item_price;
                if($may_sale != 0){
                    if($may_sale > 10^3 && $may_sale < 10^6){
                        $may_sale = $may_sale/10^3;
                        $this->suffix = "K";
                    }elseif($may_sale > 10^6 && $may_sale < 10^9){
                        $may_sale = $may_sale/10^6;
                        $this->suffix = "M";
                    }else{
                        $may_sale = $may_sale/10^9;
                        $this->suffix = "B";
                    }
                }
            $jun = "06";
             $jun_sales  = DB::table('sales')
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $jun)->whereYear('sales.updated_at', $year)->first();
               $jun_sale =  $jun_sales->box_price + $jun_sales->pack_price + $jun_sales->item_price;
                if($jun_sale != 0){
                    if($jun_sale > 10^3 && $jun_sale < 10^6){
                        $jun_sale = $jun_sale/10^3;
                        $this->suffix = "K";
                    }elseif($jun_sale > 10^6 && $jun_sale < 10^9){
                        $jun_sale = $jun_sale/10^6;
                        $this->suffix = "M";
                    }else{
                        $jun_sale = $jun_sale/10^9;
                        $this->suffix = "B";
                    }
                }
             $jul = "07";
             $jul_sales  = DB::table('sales')
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $jul)->whereYear('sales.updated_at', $year)->first();
               $jul_sale =  $jul_sales->box_price + $jul_sales->pack_price + $jul_sales->item_price;
                if($jul_sale != 0){
                    if($jul_sale > 10^3 && $jul_sale < 10^6){
                        $jul_sale = $jul_sale/10^3;
                        $this->suffix = "K";
                    }elseif($jul_sale > 10^6 && $jul_sale < 10^9){
                        $jul_sale = $jul_sale/10^6;
                        $this->suffix = "M";
                    }else{
                        $jul_sale = $jul_sale/10^9;
                        $this->suffix = "B";
                    }
                }
             $aug = "08";
             $aug_sales  = DB::table('sales')
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $aug)->whereYear('sales.updated_at', $year)->first();
               $aug_sale =  $aug_sales->box_price + $aug_sales->pack_price + $aug_sales->item_price;
                if($aug_sale != 0){
                    if($aug_sale > 10^3 && $aug_sale < 10^6){
                        $aug_sale = $aug_sale/10^3;
                        $this->suffix = "K";
                    }elseif($aug_sale > 10^6 && $aug_sale < 10^9){
                        $aug_sale = $aug_sale/10^6;
                        $this->suffix = "M";
                    }else{
                        $aug_sale = $aug_sale/10^9;
                        $this->suffix = "B";
                    }
                }
             $sept = "09";
             $sept_sales  = DB::table('sales')
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $sept)->whereYear('sales.updated_at', $year)->first();
               $sept_sale =  $sept_sales->box_price + $sept_sales->pack_price + $sept_sales->item_price;
                if($sept_sale != 0){
                    if($sept_sale > 10^3 && $sept_sale < 10^6){
                        $sept_sale = $sept_sale/10^3;
                        $this->suffix = "K";
                    }elseif($sept_sale > 10^6 && $sept_sale < 10^9){
                        $sept_sale = $sept_sale/10^6;
                        $this->suffix = "M";
                    }else{
                        $sept_sale = $sept_sale/10^9;
                        $this->suffix = "B";
                    }
                }
             $oct = "10";
             $oct_sales  = DB::table('sales')
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $oct)->whereYear('sales.updated_at', $year)->first();
               $oct_sale =  $oct_sales->box_price + $oct_sales->pack_price + $oct_sales->item_price;
                if($oct_sale != 0){
                    if($oct_sale > 10^3 && $oct_sale < 10^6){
                        $oct_sale = $oct_sale/10^3;
                        $this->suffix = "K";
                    }elseif($oct_sale > 10^6 && $oct_sale < 10^9){
                        $oct_sale = $oct_sale/10^6;
                        $this->suffix = "M";
                    }else{
                        $oct_sale = $oct_sale/10^9;
                        $this->suffix = "B";
                    }
                }
             $nov = "11";
             $nov_sales  = DB::table('sales')
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $nov)->whereYear('sales.updated_at', $year)->first();
               $nov_sale =  $nov_sales->box_price + $nov_sales->pack_price + $nov_sales->item_price;
                if($nov_sale != 0){
                    if($nov_sale > 10^3 && $nov_sale < 10^6){
                        $nov_sale = $nov_sale/10^3;
                        $this->suffix = "K";
                    }elseif($nov_sale > 10^6 && $nov_sale < 10^9){
                        $nov_sale = $nov_sale/10^6;
                        $this->suffix = "M";
                    }else{
                        $nov_sale = $nov_sale/10^9;
                        $this->suffix = "B";
                    }
                }
             $dec = "12";
             $dec_sales  = DB::table('sales')
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $dec)->whereYear('sales.updated_at', $year)->first();
               $dec_sale =  $dec_sales->box_price + $dec_sales->pack_price + $dec_sales->item_price;
                if($dec_sale != 0){
                    if($dec_sale > 10^3 && $dec_sale < 10^6){
                        $dec_sale = $dec_sale/10^3;
                        $this->suffix = "K";
                    }elseif($dec_sale > 10^6 && $dec_sale < 10^9){
                        $dec_sale = $dec_sale/10^6;
                        $this->suffix = "M";
                    }else{
                        $dec_sale = $dec_sale/10^9;
                        $this->suffix = "B";
                    }
                }
               $max = array(
                   $jan_sale,
                   $feb_sale,
                   $mar_sale,
                   $apr_sale,
                   $may_sale,
                   $jun_sale,
                   $jul_sale,
                   $aug_sale,
                   $sept_sale,
                   $oct_sale,
                   $nov_sale,
                   $dec_sale,
               );
               $suffixes = max($max);
               if($suffixes != 0){
                   if($suffixes > 10^3 && $suffixes < 10^6){
                       $suffixes = "K";
                   }elseif($suffixes > 10^6 && $suffixes < 10^9){
                       $suffixes = "M";
                   }else{
                       $suffixes = "B";
                   }
               }

               $linux = DB::table('logs')->where('data', 'LIKE', '%linux%')->get();
               $windows = DB::table('logs')->where('data', 'LIKE', '%windows%')->get();
               $mac = DB::table('logs')->where('data', 'LIKE', '%mac%')->get();
               $android = DB::table('logs')->where('data', 'LIKE', '%android%')->get();

               return view('admin.dashboard.index',[
                'hospitals'=> $hospitals,
                'now'=> $now_records,
                'last'=> $last_records,
                'users'=> $users,
                'now_users'=> $now_users,
                'last_users'=> $last_users,
                'total'=> $total,
                'total_now'=> $total_now,
                'total_last'=> $total_last,
                'login'=> $login,
                'login_now'=> $login,
                'login_last'=> $login_last,
                'suffix'=> $this->suffix,
                'suffixes'=> $suffixes,
                'jan'=> $jan_sale,
                'feb'=> $feb_sale,
                'mar'=> $mar_sale,
                'apr'=> $apr_sale,
                'may'=> $may_sale,
                'jun'=> $jun_sale,
                'jul'=> $jul_sale,
                'aug'=> $aug_sale,
                'sept'=> $sept_sale,
                'oct'=> $oct_sale,
                'nov'=> $nov_sale,
                'dec'=> $dec_sale,
                'linux'=> count($linux),
                'windows'=> count($windows),
                'android'=> count($android),
                'mac'=> count($mac),
            ]);
        }
        else if($role_name->role_name == 'Manager')
        {
            $manager_id = auth()->user()->manager_id;
            $manager = Manager::where('id', $manager_id)->first();
            $employees = Employee::where('manager_id', $manager_id)->get();
            $drugs = Instock::where('hospital_id', $manager->hospital_id)->get();
            $year = date('Y');
            $month = date('m');
            $now = Employee::whereYear('created_at', '=', $year)
                            ->whereMonth('created_at', '=', $month)->get();
            $date = \Carbon\Carbon::now();
            $lastMonth =  $date->subMonth()->format('m');
            $last = Employee::whereYear('created_at', '=', $year)
                            ->whereMonth('created_at', '=', $lastMonth)->get();
            $last_records = count($last);
            if($last_records == 0){ $last_records = 1;}
            $now_records = count($now);
            if($now_records == 0){ $now_records = 1;}
            $sales = Sales::where('hospital_id', $manager->hospital_id)->whereYear('updated_at', $year)->get();
            $total_box = 0;
            $total_pack = 0;
            $total_items = 0;
            $total_box_now = 0;
            $total_pack_now = 0;
            $total_items_now = 0;
            $total_box_last = 0;
            $total_pack_last = 0;
            $total_items_last = 0;
            foreach($sales as $sale)
            {
                $total_box += $sale->package_quantity * $sale->price->box_price;
                $total_pack += $sale->package_container * $sale->price->pack_price;
                $total_items += $sale->package_items * $sale->price->item_price;
            }
            $total = $total_box + $total_pack + $total_items;
            $now_sales = Sales::where('hospital_id', $manager->hospital_id)->whereYear('created_at', '=', $year)->whereMonth('created_at', '=', $month)->get();
            foreach($now_sales as $now_sale)
            {
                $total_box_now += $now_sale->package_quantity * $now_sale->price->box_price;
                $total_pack_now += $now_sale->package_container * $now_sale->price->pack_price;
                $total_items_now += $now_sale->package_items * $now_sale->price->item_price;
            }
            $total_now1 = $total_box_now + $total_pack_now + $total_items_now;
            if($total_now1 == 0){ $total_now = 1; }else{ $total_now = $total_now1; }
            $last_sales = Sales::where('hospital_id', $manager->hospital_id)->whereYear('created_at', '=', $year)->whereMonth('created_at', '=', $lastMonth)->get();
            foreach($last_sales as $last_sale)
            {
                $total_box_last += $last_sale->package_quantity * $last_sale->price->box_price;
                $total_pack_last += $last_sale->package_container * $last_sale->price->pack_price;
                $total_items_last += $last_sale->package_items * $last_sale->price->item_price;
            }
            $total_last1 = $total_box_last + $total_pack_last + $total_items_last;
            if($total_last1 == 0){ $total_last = 1; }else{ $total_last = $total_last1; }
            $drugs_now = DB::table('instocks')->where('hospital_id', $manager->hospital_id)->whereYear('created_at', '=', $year)->whereMonth('created_at', '=', $month)->count('id');
            $drugs_last = DB::table('instocks')->where('hospital_id', $manager->hospital_id)->whereYear('updated_at', '=', $year)->whereMonth('updated_at', '=', $lastMonth)->count('id');
            if($drugs_now == 0){ $drugs_now = 1; }
            if($drugs_last == 0){ $drugs_last = 1; }

             $jan = "01";
             $jan_sales  = DB::table('sales')->where('sales.hospital_id', $manager->hospital_id)
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $jan)->whereYear('sales.updated_at', $year)->first();
               $jan_sale =  $jan_sales->box_price + $jan_sales->pack_price + $jan_sales->item_price;
                if($jan_sale != 0){
                   if($jan_sale > 10^3 && $jan_sale < 10^6){
                        $jan_sale = $jan_sale/10^3;
                        $suffix = "K";
                    }elseif($jan_sale > 10^6 && $jan_sale < 10^9){
                        $jan_sale = $jan_sale/10^6;
                        $suffix = "M";
                    }else{
                        $jan_sale = $jan_sale/10^9;
                        $suffix = "B";
                    }
                }else{
                    $suffix = "K";
                }
             $feb = "02";
             $feb_sales  = DB::table('sales')->where('sales.hospital_id', $manager->hospital_id)
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $feb)->whereYear('sales.updated_at', $year)->first();
               $feb_sale =  $feb_sales->box_price + $feb_sales->pack_price + $feb_sales->item_price;
                if($feb_sale != 0){
                    if($feb_sale > 10^3 && $feb_sale < 10^6){
                        $feb_sale = $feb_sale/10^3;
                        $suffix = "K";
                    }elseif($feb_sale > 10^6 && $feb_sale < 10^9){
                        $feb_sale = $feb_sale/10^6;
                        $suffix = "M";
                    }else{
                        $feb_sale = $feb_sale/10^9;
                        $suffix = "B";
                    }
                }else{
                    $suffix = "K";
                }
             $mar = "03";
             $mar_sales  = DB::table('sales')->where('sales.hospital_id', $manager->hospital_id)
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $mar)->whereYear('sales.updated_at', $year)->first();
               $mar_sale =  $mar_sales->box_price + $mar_sales->pack_price + $mar_sales->item_price;
                if($mar_sale != 0){
                    if($mar_sale > 10^3 && $mar_sale < 10^6){
                        $mar_sale = $mar_sale/10^3;
                        $suffix = "K";
                    }elseif($mar_sale > 10^6 && $mar_sale < 10^9){
                        $mar_sale = $mar_sale/10^6;
                        $suffix = "M";
                    }else{
                        $mar_sale = $mar_sale/10^9;
                        $suffix = "B";
                    }
                }else{
                    $suffix = "K";
                }
            $apr = "04";
             $apr_sales  = DB::table('sales')->where('sales.hospital_id', $manager->hospital_id)
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $apr)->whereYear('sales.updated_at', $year)->first();
               $apr_sale =  $apr_sales->box_price + $apr_sales->pack_price + $apr_sales->item_price;
                if($apr_sale != 0){
                    if($apr_sale > 10^3 && $apr_sale < 10^6){
                        $apr_sale = $apr_sale/10^3;
                        $suffix = "K";
                    }elseif($apr_sale > 10^6 && $apr_sale < 10^9){
                        $apr_sale = $apr_sale/10^6;
                        $suffix = "M";
                    }else{
                        $apr_sale = $apr_sale/10^9;
                        $suffix = "B";
                    }
                }else{
                    $suffix = "K";
                }
            $may = "05";
             $may_sales  = DB::table('sales')->where('sales.hospital_id', $manager->hospital_id)
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $may)->whereYear('sales.updated_at', $year)->first();
               $may_sale =  $may_sales->box_price + $may_sales->pack_price + $may_sales->item_price;
                if($may_sale != 0){
                    if($may_sale > 10^3 && $may_sale < 10^6){
                        $may_sale = $may_sale/10^3;
                        $suffix = "K";
                    }elseif($may_sale > 10^6 && $may_sale < 10^9){
                        $may_sale = $may_sale/10^6;
                        $suffix = "M";
                    }else{
                        $may_sale = $may_sale/10^9;
                        $suffix = "B";
                    }
                }else{
                    $suffix = "K";
                }
            $jun = "06";
             $jun_sales  = DB::table('sales')->where('sales.hospital_id', $manager->hospital_id)
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $jun)->whereYear('sales.updated_at', $year)->first();
               $jun_sale =  $jun_sales->box_price + $jun_sales->pack_price + $jun_sales->item_price;
                if($jun_sale != 0){
                    if($jun_sale > 10^3 && $jun_sale < 10^6){
                        $jun_sale = $jun_sale/10^3;
                        $suffix = "K";
                    }elseif($jun_sale > 10^6 && $jun_sale < 10^9){
                        $jun_sale = $jun_sale/10^6;
                        $suffix = "M";
                    }else{
                        $jun_sale = $jun_sale/10^9;
                        $suffix = "B";
                    }
                }else{
                    $suffix = "K";
                }
             $jul = "07";
             $jul_sales  = DB::table('sales')->where('sales.hospital_id', $manager->hospital_id)
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $jul)->whereYear('sales.updated_at', $year)->first();
               $jul_sale =  $jul_sales->box_price + $jul_sales->pack_price + $jul_sales->item_price;
                if($jul_sale != 0){
                    if($jul_sale > 10^3 && $jul_sale < 10^6){
                        $jul_sale = $jul_sale/10^3;
                        $suffix = "K";
                    }elseif($jul_sale > 10^6 && $jul_sale < 10^9){
                        $jul_sale = $jul_sale/10^6;
                        $suffix = "M";
                    }else{
                        $jul_sale = $jul_sale/10^9;
                        $suffix = "B";
                    }
                }else{
                    $suffix = "K";
                }
             $aug = "08";
             $aug_sales  = DB::table('sales')->where('sales.hospital_id', $manager->hospital_id)
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $aug)->whereYear('sales.updated_at', $year)->first();
               $aug_sale =  $aug_sales->box_price + $aug_sales->pack_price + $aug_sales->item_price;
                if($aug_sale != 0){
                    if($aug_sale > 10^3 && $aug_sale < 10^6){
                        $aug_sale = $aug_sale/10^3;
                        $suffix = "K";
                    }elseif($aug_sale > 10^6 && $aug_sale < 10^9){
                        $aug_sale = $aug_sale/10^6;
                        $suffix = "M";
                    }else{
                        $aug_sale = $aug_sale/10^9;
                        $suffix = "B";
                    }
                }else{
                    $suffix = "K";
                }
             $sept = "09";
             $sept_sales  = DB::table('sales')->where('sales.hospital_id', $manager->hospital_id)
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $sept)->whereYear('sales.updated_at', $year)->first();
               $sept_sale =  $sept_sales->box_price + $sept_sales->pack_price + $sept_sales->item_price;
                if($sept_sale != 0){
                    if($sept_sale > 10^3 && $sept_sale < 10^6){
                        $sept_sale = $sept_sale/10^3;
                        $suffix = "K";
                    }elseif($sept_sale > 10^6 && $sept_sale < 10^9){
                        $sept_sale = $sept_sale/10^6;
                        $suffix = "M";
                    }else{
                        $sept_sale = $sept_sale/10^9;
                        $suffix = "B";
                    }
                }
             $oct = "10";
             $oct_sales  = DB::table('sales')->where('sales.hospital_id', $manager->hospital_id)
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $oct)->whereYear('sales.updated_at', $year)->first();
               $oct_sale =  $oct_sales->box_price + $oct_sales->pack_price + $oct_sales->item_price;
                if($oct_sale != 0){
                    if($oct_sale > 10^3 && $oct_sale < 10^6){
                        $oct_sale = $oct_sale/10^3;
                        $suffix = "K";
                    }elseif($oct_sale > 10^6 && $oct_sale < 10^9){
                        $oct_sale = $oct_sale/10^6;
                        $suffix = "M";
                    }else{
                        $oct_sale = $oct_sale/10^9;
                        $suffix = "B";
                    }
                }else{
                    $suffix = "K";
                }
             $nov = "11";
             $nov_sales  = DB::table('sales')->where('sales.hospital_id', $manager->hospital_id)
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $nov)->whereYear('sales.updated_at', $year)->first();
               $nov_sale =  $nov_sales->box_price + $nov_sales->pack_price + $nov_sales->item_price;
                if($nov_sale != 0){
                    if($nov_sale > 10^3 && $nov_sale < 10^6){
                        $nov_sale = $nov_sale/10^3;
                        $suffix = "K";
                    }elseif($nov_sale > 10^6 && $nov_sale < 10^9){
                        $nov_sale = $nov_sale/10^6;
                        $suffix = "M";
                    }else{
                        $nov_sale = $nov_sale/10^9;
                        $suffix = "B";
                    }
                }else{
                    $suffix = "K";
                }
             $dec = "12";
             $dec_sales  = DB::table('sales')->where('sales.hospital_id', $manager->hospital_id)
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $dec)->whereYear('sales.updated_at', $year)->first();
               $dec_sale =  $dec_sales->box_price + $dec_sales->pack_price + $dec_sales->item_price;
                if($dec_sale != 0){
                    if($dec_sale > 10^3 && $dec_sale < 10^6){
                        $dec_sale = $dec_sale/10^3;
                        $suffix = "K";
                    }elseif($dec_sale > 10^6 && $dec_sale < 10^9){
                        $dec_sale = $dec_sale/10^6;
                        $suffix = "M";
                    }else{
                        $dec_sale = $dec_sale/10^9;
                        $suffix = "B";
                    }
                }else{
                    $suffix = "K";
                }
               $max = array(
                   $jan_sale,
                   $feb_sale,
                   $mar_sale,
                   $apr_sale,
                   $may_sale,
                   $jun_sale,
                   $jul_sale,
                   $aug_sale,
                   $sept_sale,
                   $oct_sale,
                   $nov_sale,
                   $dec_sale,
               );
               $suffixes = max($max);
               if($suffixes != 0){
                   if($suffixes > 10^3 && $suffixes < 10^6){
                       $suffixes = "K";
                   }elseif($suffixes > 10^6 && $suffixes < 10^9){
                       $suffixes = "M";
                   }else{
                       $suffixes = "B";
                   }
               }elseif($suffixes == 0){
                   $suffixes = "K";
               }

            $solded_drugs = DB::table('sales')->where('hospital_id', $manager->hospital_id)
                            ->select('drug_name', DB::raw('count(*) as max'))
                            ->groupBy('drug_name')->limit(5)
                            ->get();
            if(count($solded_drugs) < 5){

              $solded_drugs = DB::table('random_drugs')
                            ->select('drug_name', DB::raw('count(*) as max'))
                            ->groupBy('drug_name')->limit(5)
                            ->get();
            }
            foreach($solded_drugs as $solded_drug)
            {
                $array[] = array($solded_drug->drug_name , $solded_drug->max);
            }


            return view('manager.dashboard.index',[
                'Employees'=> $employees,
                'manager'=> $manager,
                'now'=> $now_records,
                'last'=> $last_records,
                'total'=> $total,
                'total_now'=> $total_now,
                'total_last'=> $total_last,
                'drugs'=> $drugs,
                'drugs_now'=> $drugs_now,
                'drugs_last'=> $drugs_last,
                'suffix'=> $suffix,
                'suffixes'=> $suffixes,
                'jan'=> $jan_sale,
                'feb'=> $feb_sale,
                'mar'=> $mar_sale,
                'apr'=> $apr_sale,
                'may'=> $may_sale,
                'jun'=> $jun_sale,
                'jul'=> $jul_sale,
                'aug'=> $aug_sale,
                'sept'=> $sept_sale,
                'oct'=> $oct_sale,
                'nov'=> $nov_sale,
                'dec'=> $dec_sale,
                'solded_drugs'=> $solded_drugs,
                'array'=> $array,
            ]);
        }
         else if($role_name->role_name == 'Employee')
        {
            $employee_id = auth()->user()->employee_id;
            $Employee = Employee::where('id', $employee_id)->first();
            $employees = Employee::where('hospital_id', $employee_id)->get();
            $drugs = Instock::where('hospital_id', $Employee->hospital_id)->get();
            $year = date('Y');
            $month = date('m');
            $now = Employee::whereYear('created_at', '=', $year)
                            ->whereMonth('created_at', '=', $month)->get();
            $date = \Carbon\Carbon::now();
            $lastMonth =  $date->subMonth()->format('m');
            $last = Employee::whereYear('created_at', '=', $year)
                            ->whereMonth('created_at', '=', $lastMonth)->get();
            $last_records = count($last);
            if($last_records == 0){ $last_records = 1;}
            $now_records = count($now);
            if($now_records == 0){ $now_records = 1;}
            $sales = Sales::where('hospital_id', $Employee->hospital_id)->whereYear('updated_at', $year)->get();
            $total_box = 0;
            $total_pack = 0;
            $total_items = 0;
            $total_box_now = 0;
            $total_pack_now = 0;
            $total_items_now = 0;
            $total_box_last = 0;
            $total_pack_last = 0;
            $total_items_last = 0;
            foreach($sales as $sale)
            {
                $total_box += $sale->package_quantity * $sale->price->box_price;
                $total_pack += $sale->package_container * $sale->price->pack_price;
                $total_items += $sale->package_items * $sale->price->item_price;
            }
            $total = $total_box + $total_pack + $total_items;
            $now_sales = Sales::where('hospital_id', $Employee->hospital_id)->whereYear('created_at', '=', $year)->whereMonth('created_at', '=', $month)->get();
            foreach($now_sales as $now_sale)
            {
                $total_box_now += $now_sale->package_quantity * $now_sale->price->box_price;
                $total_pack_now += $now_sale->package_container * $now_sale->price->pack_price;
                $total_items_now += $now_sale->package_items * $now_sale->price->item_price;
            }
            $total_now1 = $total_box_now + $total_pack_now + $total_items_now;
            if($total_now1 == 0){ $total_now = 1; }else{ $total_now = $total_now1; }
            $last_sales = Sales::where('hospital_id', $Employee->hospital_id)->whereYear('created_at', '=', $year)->whereMonth('created_at', '=', $lastMonth)->get();
            foreach($last_sales as $last_sale)
            {
                $total_box_last += $last_sale->package_quantity * $last_sale->price->box_price;
                $total_pack_last += $last_sale->package_container * $last_sale->price->pack_price;
                $total_items_last += $last_sale->package_items * $last_sale->price->item_price;
            }
            $total_last1 = $total_box_last + $total_pack_last + $total_items_last;
            if($total_last1 == 0){ $total_last = 1; }else{ $total_last = $total_last1; }
            $drugs_now = DB::table('instocks')->where('hospital_id', $Employee->hospital_id)->whereYear('created_at', '=', $year)->whereMonth('created_at', '=', $month)->count('id');
            $drugs_last = DB::table('instocks')->where('hospital_id', $Employee->hospital_id)->whereYear('updated_at', '=', $year)->whereMonth('updated_at', '=', $lastMonth)->count('id');
            if($drugs_now == 0){ $drugs_now = 1; }
            if($drugs_last == 0){ $drugs_last = 1; }

             $jan = "01";
             $jan_sales  = DB::table('sales')->where('sales.hospital_id', $Employee->hospital_id)
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $jan)->whereYear('sales.updated_at', $year)->first();
               $jan_sale =  $jan_sales->box_price + $jan_sales->pack_price + $jan_sales->item_price;
                if($jan_sale != 0){
                   if($jan_sale > 10^3 && $jan_sale < 10^6){
                        $jan_sale = $jan_sale/10^3;
                        $suffix = "K";
                    }elseif($jan_sale > 10^6 && $jan_sale < 10^9){
                        $jan_sale = $jan_sale/10^6;
                        $suffix = "M";
                    }else{
                        $jan_sale = $jan_sale/10^9;
                        $suffix = "B";
                    }
                }else{
                    $suffix = "K";
                }
             $feb = "02";
             $feb_sales  = DB::table('sales')->where('sales.hospital_id', $Employee->hospital_id)
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $feb)->whereYear('sales.updated_at', $year)->first();
               $feb_sale =  $feb_sales->box_price + $feb_sales->pack_price + $feb_sales->item_price;
                if($feb_sale != 0){
                    if($feb_sale > 10^3 && $feb_sale < 10^6){
                        $feb_sale = $feb_sale/10^3;
                        $suffix = "K";
                    }elseif($feb_sale > 10^6 && $feb_sale < 10^9){
                        $feb_sale = $feb_sale/10^6;
                        $suffix = "M";
                    }else{
                        $feb_sale = $feb_sale/10^9;
                        $suffix = "B";
                    }
                }else{
                    $suffix = "K";
                }
             $mar = "03";
             $mar_sales  = DB::table('sales')->where('sales.hospital_id', $Employee->hospital_id)
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $mar)->whereYear('sales.updated_at', $year)->first();
               $mar_sale =  $mar_sales->box_price + $mar_sales->pack_price + $mar_sales->item_price;
                if($mar_sale != 0){
                    if($mar_sale > 10^3 && $mar_sale < 10^6){
                        $mar_sale = $mar_sale/10^3;
                        $suffix = "K";
                    }elseif($mar_sale > 10^6 && $mar_sale < 10^9){
                        $mar_sale = $mar_sale/10^6;
                        $suffix = "M";
                    }else{
                        $mar_sale = $mar_sale/10^9;
                        $suffix = "B";
                    }
                }else{
                    $suffix = "K";
                }
            $apr = "04";
             $apr_sales  = DB::table('sales')->where('sales.hospital_id', $Employee->hospital_id)
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $apr)->whereYear('sales.updated_at', $year)->first();
               $apr_sale =  $apr_sales->box_price + $apr_sales->pack_price + $apr_sales->item_price;
                if($apr_sale != 0){
                    if($apr_sale > 10^3 && $apr_sale < 10^6){
                        $apr_sale = $apr_sale/10^3;
                        $suffix = "K";
                    }elseif($apr_sale > 10^6 && $apr_sale < 10^9){
                        $apr_sale = $apr_sale/10^6;
                        $suffix = "M";
                    }else{
                        $apr_sale = $apr_sale/10^9;
                        $suffix = "B";
                    }
                }else{
                    $suffix = "K";
                }
            $may = "05";
             $may_sales  = DB::table('sales')->where('sales.hospital_id', $Employee->hospital_id)
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $may)->whereYear('sales.updated_at', $year)->first();
               $may_sale =  $may_sales->box_price + $may_sales->pack_price + $may_sales->item_price;
                if($may_sale != 0){
                    if($may_sale > 10^3 && $may_sale < 10^6){
                        $may_sale = $may_sale/10^3;
                        $suffix = "K";
                    }elseif($may_sale > 10^6 && $may_sale < 10^9){
                        $may_sale = $may_sale/10^6;
                        $suffix = "M";
                    }else{
                        $may_sale = $may_sale/10^9;
                        $suffix = "B";
                    }
                }else{
                    $suffix = "K";
                }
            $jun = "06";
             $jun_sales  = DB::table('sales')->where('sales.hospital_id', $Employee->hospital_id)
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $jun)->whereYear('sales.updated_at', $year)->first();
               $jun_sale =  $jun_sales->box_price + $jun_sales->pack_price + $jun_sales->item_price;
                if($jun_sale != 0){
                    if($jun_sale > 10^3 && $jun_sale < 10^6){
                        $jun_sale = $jun_sale/10^3;
                        $suffix = "K";
                    }elseif($jun_sale > 10^6 && $jun_sale < 10^9){
                        $jun_sale = $jun_sale/10^6;
                        $suffix = "M";
                    }else{
                        $jun_sale = $jun_sale/10^9;
                        $suffix = "B";
                    }
                }else{
                    $suffix = "K";
                }
             $jul = "07";
             $jul_sales  = DB::table('sales')->where('sales.hospital_id', $Employee->hospital_id)
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $jul)->whereYear('sales.updated_at', $year)->first();
               $jul_sale =  $jul_sales->box_price + $jul_sales->pack_price + $jul_sales->item_price;
                if($jul_sale != 0){
                    if($jul_sale > 10^3 && $jul_sale < 10^6){
                        $jul_sale = $jul_sale/10^3;
                        $suffix = "K";
                    }elseif($jul_sale > 10^6 && $jul_sale < 10^9){
                        $jul_sale = $jul_sale/10^6;
                        $suffix = "M";
                    }else{
                        $jul_sale = $jul_sale/10^9;
                        $suffix = "B";
                    }
                }else{
                    $suffix = "K";
                }
             $aug = "08";
             $aug_sales  = DB::table('sales')->where('sales.hospital_id', $Employee->hospital_id)
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $aug)->whereYear('sales.updated_at', $year)->first();
               $aug_sale =  $aug_sales->box_price + $aug_sales->pack_price + $aug_sales->item_price;
                if($aug_sale != 0){
                    if($aug_sale > 10^3 && $aug_sale < 10^6){
                        $aug_sale = $aug_sale/10^3;
                        $suffix = "K";
                    }elseif($aug_sale > 10^6 && $aug_sale < 10^9){
                        $aug_sale = $aug_sale/10^6;
                        $suffix = "M";
                    }else{
                        $aug_sale = $aug_sale/10^9;
                        $suffix = "B";
                    }
                }else{
                    $suffix = "K";
                }
             $sept = "09";
             $sept_sales  = DB::table('sales')->where('sales.hospital_id', $Employee->hospital_id)
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $sept)->whereYear('sales.updated_at', $year)->first();
               $sept_sale =  $sept_sales->box_price + $sept_sales->pack_price + $sept_sales->item_price;
                if($sept_sale != 0){
                    if($sept_sale > 10^3 && $sept_sale < 10^6){
                        $sept_sale = $sept_sale/10^3;
                        $suffix = "K";
                    }elseif($sept_sale > 10^6 && $sept_sale < 10^9){
                        $sept_sale = $sept_sale/10^6;
                        $suffix = "M";
                    }else{
                        $sept_sale = $sept_sale/10^9;
                        $suffix = "B";
                    }
                }else{
                    $suffix = "K";
                }
             $oct = "10";
             $oct_sales  = DB::table('sales')->where('sales.hospital_id', $Employee->hospital_id)
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $oct)->whereYear('sales.updated_at', $year)->first();
               $oct_sale =  $oct_sales->box_price + $oct_sales->pack_price + $oct_sales->item_price;
                if($oct_sale != 0){
                    if($oct_sale > 10^3 && $oct_sale < 10^6){
                        $oct_sale = $oct_sale/10^3;
                        $suffix = "K";
                    }elseif($oct_sale > 10^6 && $oct_sale < 10^9){
                        $oct_sale = $oct_sale/10^6;
                        $suffix = "M";
                    }else{
                        $oct_sale = $oct_sale/10^9;
                        $suffix = "B";
                    }
                }else{
                    $suffix = "K";
                }
             $nov = "11";
             $nov_sales  = DB::table('sales')->where('sales.hospital_id', $Employee->hospital_id)
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $nov)->whereYear('sales.updated_at', $year)->first();
               $nov_sale =  $nov_sales->box_price + $nov_sales->pack_price + $nov_sales->item_price;
                if($nov_sale != 0){
                    if($nov_sale > 10^3 && $nov_sale < 10^6){
                        $nov_sale = $nov_sale/10^3;
                        $suffix = "K";
                    }elseif($nov_sale > 10^6 && $nov_sale < 10^9){
                        $nov_sale = $nov_sale/10^6;
                        $suffix = "M";
                    }else{
                        $nov_sale = $nov_sale/10^9;
                        $suffix = "B";
                    }
                }else{
                    $suffix = "K";
                }
             $dec = "12";
             $dec_sales  = DB::table('sales')->where('sales.hospital_id', $Employee->hospital_id)
                ->join('prices','prices.id','=','sales.price_id')
                ->select(DB::raw('SUM(sales.package_quantity * prices.box_price) AS box_price'),
                DB::raw('SUM(sales.package_container * prices.pack_price) AS pack_price'),
                DB::raw('SUM(sales.package_items * prices.item_price) AS item_price'))
                ->whereMonth('sales.updated_at', $dec)->whereYear('sales.updated_at', $year)->first();
               $dec_sale =  $dec_sales->box_price + $dec_sales->pack_price + $dec_sales->item_price;
                if($dec_sale != 0){
                    if($dec_sale > 10^3 && $dec_sale < 10^6){
                        $dec_sale = $dec_sale/10^3;
                        $suffix = "K";
                    }elseif($dec_sale > 10^6 && $dec_sale < 10^9){
                        $dec_sale = $dec_sale/10^6;
                        $suffix = "M";
                    }else{
                        $dec_sale = $dec_sale/10^9;
                        $suffix = "B";
                    }
                }else{
                    $suffix = "K";
                }
               $max = array(
                   $jan_sale,
                   $feb_sale,
                   $mar_sale,
                   $apr_sale,
                   $may_sale,
                   $jun_sale,
                   $jul_sale,
                   $aug_sale,
                   $sept_sale,
                   $oct_sale,
                   $nov_sale,
                   $dec_sale,
               );
               $suffixes = max($max);
               if($suffixes != 0){
                   if($suffixes > 10^3 && $suffixes < 10^6){
                       $suffixes = "K";
                   }elseif($suffixes > 10^6 && $suffixes < 10^9){
                       $suffixes = "M";
                   }else{
                       $suffixes = "B";
                   }
               }else{
                    $suffixes = "K";
               }

            $solded_drugs = DB::table('sales')->where('hospital_id', $Employee->hospital_id)
                            ->select('drug_name', DB::raw('count(*) as max'))
                            ->groupBy('drug_name')->limit(5)
                            ->get();
            if(count($solded_drugs) < 5){

              $solded_drugs = DB::table('random_drugs')
                            ->select('drug_name', DB::raw('count(*) as max'))
                            ->groupBy('drug_name')->limit(5)
                            ->get();
            }
            foreach($solded_drugs as $solded_drug)
            {
                $array[] = array($solded_drug->drug_name , $solded_drug->max);
            }

            return view('employee.dashboard.index',[
                'Employees'=> $employees,
                'manager'=> $Employee,
                'now'=> $now_records,
                'last'=> $last_records,
                'total'=> $total,
                'total_now'=> $total_now,
                'total_last'=> $total_last,
                'drugs'=> $drugs,
                'drugs_now'=> $drugs_now,
                'drugs_last'=> $drugs_last,
                'suffix'=> $suffix,
                'suffixes'=> $suffixes,
                'jan'=> $jan_sale,
                'feb'=> $feb_sale,
                'mar'=> $mar_sale,
                'apr'=> $apr_sale,
                'may'=> $may_sale,
                'jun'=> $jun_sale,
                'jul'=> $jul_sale,
                'aug'=> $aug_sale,
                'sept'=> $sept_sale,
                'oct'=> $oct_sale,
                'nov'=> $nov_sale,
                'dec'=> $dec_sale,
                'solded_drugs'=> $solded_drugs,
                'array'=> $array,
            ]);
        }
        elseif($role_name->role_name == 'Doctor')
        {
            $user = auth()->user()->doctor_id;
            $id = User::where('doctor_id', $user)->first();
            $doctor = Doctor::where('id', $user)->first();
            $month = date('m');
            $year = date('Y');
            $day = date('d');
            $login = DB::table('logs')->where('log_type', 'login')->whereYear('log_date', '=', $year)->whereMonth('log_date', '=', $month)
                        ->where('user_id', $id->id)->whereDay('log_date', '=', $day)->orderBy('log_date', 'DESC')->first();
            $log = \Carbon\Carbon::parse($login->log_date)->diffForHumans();
            $consult = Consultation::where('consultation_doctor', $user)
                                     ->whereMonth('created_at', '=', $month)->whereYear('created_at', '=', $year)->get();
            $reception = Consultation::where('reception_doctor', $user)
                                     ->whereMonth('created_at', '=', $month)->whereYear('created_at', '=', $year)->get();
            $labo = Consultation::where('laboratory_doctor', $user)
                                     ->whereMonth('created_at', '=', $month)->whereYear('created_at', '=', $year)->get();
            return view('doctor.dashboard.index',[
                'doctor'=> $doctor,
                'consult'=> $consult,
                'reception'=> $reception,
                'labo'=> $labo,
                'login'=> $log,
            ]);
        }
    }

}
