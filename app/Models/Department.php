<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\ApiScopes;

class Department extends Model
{

    use ApiScopes;

    protected $fillable = [
        'name',
        'floor'
    ];

    protected $allowIncluded = ['doctors'];
    protected $allowFilter   = ['name', 'floor'];
    protected $allowSort     = ['name', 'floor'];

    public function doctors(){
        return $this->hasMany(Doctor::class);
    }

}
