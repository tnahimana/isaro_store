<?php

namespace App\Models\Stock;

use App\Models\Hospital\Hospital;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Instock extends Model
{
    use HasFactory;

    protected $table = 'instocks';

    protected $fillable = [
        'package_name',
        'package_quantity',
        'Remain_package_quantity',
        'package_container',
        'Remain_package_container',
        'package_items',
        'Remain_package_items',
        'manager_id',
        'hospital_id',
        'stock_id',
    ];

    public function hospital(){
        return $this->belongsTo(Hospital::class);
    }

    public function price()
    {
        return $this->hasMany(Price::class);
    }
}
