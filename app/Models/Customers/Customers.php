<?php

namespace App\Models\Customers;

use App\Models\Sale\Sales;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customers extends Model
{
    use HasFactory;

    protected $table = 'customers';
    protected $fillable = [
        'firstname',
        'middlename',
        'lastname',
        'phone_number',
        'manager_id',
        'employee_id',
    ];

    public function sales()
    {
        return $this->hasone(Sales::class, 'customer_id');
    }
}
