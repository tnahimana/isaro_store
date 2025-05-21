<?php

namespace App\Models\Funds;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Funds extends Model
{
    use HasFactory;

    protected $table = 'funds';
    protected $fillable = [
        'customer_id',
        'funds',
        'employee_id',
        'manager_id'
    ];
}
