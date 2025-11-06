<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\ApiScopes;

class Doctor extends Model
{

    use ApiScopes;


    protected $fillable = [
        'name',
        'specialty',
        'phone',
        'email',
        'department_id'
    ];


    protected $allowIncluded = ['appointments','department'];
    protected $allowFilter   = ['name', 'specialty','phone','email'];
    protected $allowSort     = ['name', 'specialty','phone','email'];





    public function appointments(){
        return $this->hasMany(Appointment::class);
    }

    public function department(){
        return $this->belongsTo(Department::class);
    }

    
}
