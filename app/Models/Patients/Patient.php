<?php

namespace App\Models\Patients;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $table = 'patients';

    protected $fillable = [
        'firstname',
        'lastname',
        'middlename',
        'status',
        'status',
        'document_number',
        'phone_number',
        'document_type',
        'DOB',
        'head_of_family_id',
        'doctor_id',
    ];

    public function family(){
        return $this->belongsTo(HeadOfFamily::class, 'head_of_family_id');
    }
}
