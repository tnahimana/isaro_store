<?php

namespace App\Models\Sale;

use App\Models\Price\Price;
use App\Models\Customers\Customers;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sales extends Model
{
    use HasFactory;

    protected $table = 'sales';

    protected $fillable = [
        'drug_name',
        'package_quantity',
        'package_container',
        'package_items',
        'user_id',
        'hospital_id',
        'price_id',
        'employee_id',
        'patient_id',
        'discount_box',
        'discount_pack',
        'discount_items',
        'increase_box',
        'increase_pack',
        'increase_items',
        'customer_id',
        'loan_status',
    ];


    public function price()
    {
        return $this->belongsTo(Price::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customers::class);
    }
    
}
