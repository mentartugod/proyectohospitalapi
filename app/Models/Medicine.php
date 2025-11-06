<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\ApiScopes;

class Medicine extends Model
{


    use ApiScopes;


    protected $fillable = [
        'name',
        'description',
        'price'
    ];

    protected $allowIncluded = ['appointments'];
    protected $allowFilter   = ['name', 'description','price'];
    protected $allowSort     = ['name', 'description','price'];

     public function appointments(){
        return $this->belongsToMany(Appointment::class)    
            ->withPivot('dosage');
    }


}
