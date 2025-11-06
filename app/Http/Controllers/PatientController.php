<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    // GET /api/patients
    public function index()
    {
        // 🔹 Versión simple: devuelve todos los pacientes sin filtros
        // $patients = Patient::all();

        // 🔹 Versión completa (si ya tienes los traits ApiScopes funcionando)
        // $patients = Patient::included()->filter()->sort()->get();
        $patients=Patient::included()->filter()->sort()->getOrPaginate();


        // 🔹 Envía el resultado en formato JSON
        return response()->json($patients);
    }

    // GET /api/patients/{id}
    public function show($id)
    {
        // 🔹 Busca un paciente por ID, y si no existe, lanza error 404
        $patients = Patient::included()->findOrFail($id);

        return response()->json($patients);
    }

    // POST /api/patients
    public function store(Request $request)
    {
        // 🔹 Validación de datos (los campos coinciden con tu migración)
        $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|string|max:255',
            'gender' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
        ]);

        // 🔹 Crea un nuevo paciente con los datos del request
        $patients = Patient::create($request->all());

        // 🔹 Devuelve respuesta JSON con código 201 (creado)
        return response()->json($patients, 201);
    }
}
