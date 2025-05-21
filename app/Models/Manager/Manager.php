<?php

namespace App\Models\Manager;

use App\Models\Hospital\Hospital;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Manager extends Model
{
    use HasFactory;

    protected $table = 'managers';

    protected $fillable = [
        'firstname',
        'middlename',
        'lastname',
        'email',
        'document_type',
        'document_number',
        'DOB',
        'phone_number',
        'username',
        'role_id',
        'hospital_id',
        'password',
    ];

    public function hospital(){
        return $this->belongsTo(Hospital::class);
    }
     public function managed(){
        return $this->hasMany(User::class);
    }
}
