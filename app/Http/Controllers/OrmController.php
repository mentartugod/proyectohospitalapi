<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Medicine;  
use App\Models\Patient; 

use Illuminate\Http\Request;

class OrmController extends Controller
{
    public function consultas(){

        $Medicine= Patient::find(1);
        return $Medicine->appointments;

       // $book=Book::find(1);
       // return $book->author;
    }    


    //'phone' => 'required|exists:statuses,id'  <?php
}
