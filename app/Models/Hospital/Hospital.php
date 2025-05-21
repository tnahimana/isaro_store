<?php

namespace App\Models\Hospital;

use App\Models\Doctor\Doctor;
use App\Models\Manager\Manager;
use App\Models\Employee\Employee;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Hospital extends Model
{
    use HasFactory;

    protected $table = 'hospitals';

    protected $fillable = [
        'name',
        'province',
        'district',
        'sector',
        'cell',
        'village',
        'address',
    ];

    public function manager(){
        return $this->hasMany(Manager::class);
    }
    public function employee(){
        return $this->hasMany(Employee::class);
    }
    public function doctor(){
        return $this->hasMany(Doctor::class);
    }
}
