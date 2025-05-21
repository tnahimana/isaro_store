<?php

namespace App\Models\Loans;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loans extends Model
{
    use HasFactory;

    protected $table = 'loans';
    protected $fillable = [
        'customer_id',
        'box',
        'pack',
        'items',
        'product_name',
        'employee_id',
        'manager_id',
        'loan_amount'
    ];
}
