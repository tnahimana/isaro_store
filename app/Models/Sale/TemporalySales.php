<?php

namespace App\Models\Sale;

use App\Models\Price\Price;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TemporalySales extends Model
{
    use HasFactory;

    protected $table = 'temporaly_sales';

    protected $fillable = [
        'drug_name',
        'package_quantity',
        'package_container',
        'package_items',
        'user_id',
        'hospital_id',
        'price_id',
        'employee_id',
        'drug_status',
        'patient_id',
        'discount_box',
        'discount_pack',
        'discount_items',
        'increase_box',
        'increase_pack',
        'increase_items',
    ];

    public function price()
    {
        return $this->belongsTo(Price::class);
    }
}
