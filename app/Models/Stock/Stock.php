<?php

namespace App\Models\Stock;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;

    protected $table = 'stocks';

    protected $fillable = [
        'package_name',
        'package_quantity',
        'package_container',
        'pack_container',
        'manager_id',
        'hospital_id',
    ];
}
