<?php

namespace App\Models\Price;

use App\Models\Sale\Sales;
use App\Models\Stock\Instock;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Price extends Model
{
    use HasFactory;

    protected $table = 'prices';

    protected $fillable = [
        'box_price',
        'pack_price',
        'item_price',
        'instock_id',
        'hospital_id',
    ];

    public function instock()
    {
        return $this->belongsTo(Instock::class);
    }
    public function sale()
    {
        return $this->hasMany(Sales::class);
    }
}
