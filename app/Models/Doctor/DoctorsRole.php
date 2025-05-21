<?php

namespace App\Models\Doctor;

use App\Models\Doctor\Doctor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DoctorsRole extends Model
{
    use HasFactory;

    protected $table = 'doctors_roles';

    protected $fillable = [
        'role_name',
    ];

    public function doctor()
    {
        return $this->hasMany(Doctor::class, 'doctors_role_id');
    }
}
