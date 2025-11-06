<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\ApiScopes;

class Appointment extends Model
{


    use ApiScopes;

    protected $fillable = [
        'date',
        'time',
        'status',
        'patient_id',
        'doctor_id',
    ];


    protected $allowIncluded = ['patient','doctor','medicines'];
    protected $allowFilter   = ['date', 'time','status'];
    protected $allowSort     = ['date', 'time','status'];





    public function patient(){
        return $this->belongsTo(Patient::class);
    }

    public function doctor(){
        return $this->belongsTo(Doctor::class);
    }


    public function medicines(){
        return $this->belongsToMany(Medicine::class)
        ->withPivot('dosage');
    }

}
