<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\ApiScopes;

class Patient extends Model
{

    use ApiScopes;


    protected $fillable = [
        'name',
        'age',
        'gender',
        'address',
        'phone'
    ];


    protected $allowIncluded = ['appointments'];
    protected $allowFilter   = ['name', 'age','gender','address','phone'];
    protected $allowSort     = ['name', 'age','gender','address','phone'];

    public function appointments(){
        return $this->hasMany(Appointment::class);
    }


}
