<?php

namespace App\Models\Employee;

use App\Models\User;
use App\Models\Hospital\Hospital;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory;

    protected $table = 'employees';

    protected $fillable = [
        'firstname',
        'middlename',
        'lastname',
        'email',
        'password',
        'document_number',
        'document_type',
        'DOB',
        'username',
        'phone_number',
        'role_id',
        'hospital_id',
        'manager_id',
    ];

    public function hospital(){
        return $this->belongsTo(Hospital::class);
    }
     public function user(){
        return $this->hasMany(User::class);
    }
}
