<?php

namespace App\Models\Doctor;

use App\Models\User;
use App\Models\Hospital\Hospital;
use App\Models\Doctor\DoctorsRole;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Doctor extends Model
{
    use HasFactory;

    protected $table = 'doctors';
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
        'doctor_id',
        'role_id',
    ];

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }
    public function user()
    {
        return $this->hasMany(User::class);
    }
    public function role()
    {
        return $this->belongsTo(DoctorsRole::class, 'doctors_role_id');
    }
}
