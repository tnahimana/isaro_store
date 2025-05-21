<?php

namespace App\Models\Patients;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeadOfFamily extends Model
{
    use HasFactory;

    protected $table = 'head_of_families';

    protected $fillable = [
        'firstname',
        'lastname',
        'middlename',
        'phone_number',
        'document_type',
        'document_number',
        'reference_number',
        'insurance',
        'doctor_id',
        'insurance_rate',
    ];
}
