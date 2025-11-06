<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    // GET /api/appointments
    public function index()
    {
        $appointments = Appointment::included()->filter()->sort()->get();
        return response()->json($appointments);
    }

    // GET /api/appointments/{id}
    public function show($id)
    {
        $appointments = Appointment::included()->findOrFail($id);
        return response()->json($appointments);
    }

    // POST /api/appointments
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|string|max:255',
            'time' => 'required|string|max:255',
            'status' => 'required|string|max:255',
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',

            // Validación de pivot
            'medicines' => 'array',
            'medicines.*.id' => 'required|exists:medicines,id',
            'medicines.*.dosage' => 'required|string|max:255',
        ]);

        // Crear cita
        $appointments = Appointment::create($request->only([
            'date',
            'time',
            'status',
            'patient_id',
            'doctor_id'
        ]));

        // Insertar medicamentos en tabla pivot
        if ($request->has('medicines')) {
            foreach ($request->medicines as $med) {
                $appointments->medicines()->attach($med['id'], [
                    'dosage' => $med['dosage']
                ]);
            }
        }

        return response()->json($appointments, 201);
    }
}
