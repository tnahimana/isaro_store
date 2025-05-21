<?php

namespace App\Models\Patients;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    use HasFactory;

    protected $table = 'consultations';

    protected $fillable = [
        'patient_id',
        'reception_doctor',
        'reception_status',
        'laboratory_doctor',
        'laboratory_status',
        'laboratory_description',
        'consultation_doctor',
        'consultation_status',
        'consultation_description',
        'hospital_id',
        'drug_status',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }
}
