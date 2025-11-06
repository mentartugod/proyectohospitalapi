<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    // GET /api/doctors
    public function index()
    {
        // 🔹 Versión simple: devuelve todos los pacientes sin filtros
        // $doctors = Doctor::all();

        // 🔹 Versión completa (si ya tienes los traits ApiScopes funcionando)
        $doctors = Doctor::included()->filter()->sort()->get();

        // 🔹 Envía el resultado en formato JSON
        return response()->json($doctors);
    }

    // GET /api/doctors/{id}
    public function show($id)
    {
        // 🔹 Busca un paciente por ID, y si no existe, lanza error 404
        $doctors = Doctor::included()->findOrFail($id);

        return response()->json($doctors);
    }

    // POST /api/doctors
    public function store(Request $request)
    {
        // 🔹 Validación de datos (los campos coinciden con tu migración)
        $request->validate([
            'name' => 'required|string|max:255',
            'specialty' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'email' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id'
        ]);
        

        // 🔹 Crea un nuevo paciente con los datos del request
        $doctors = Doctor::create($request->all());

        // 🔹 Devuelve respuesta JSON con código 201 (creado)
        return response()->json($doctors, 201);
    }
}
