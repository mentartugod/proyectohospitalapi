<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    // GET /api/Medicine
    public function index()
    {
        // 🔹 Versión simple: devuelve todos los pacientes sin filtros
        // $medicines = Medicine::all();

        // 🔹 Versión completa (si ya tienes los traits ApiScopes funcionando)
        $medicines = Medicine::included()->filter()->sort()->get();

        // 🔹 Envía el resultado en formato JSON
        return response()->json($medicines);
    }

    // GET /api/medicines/{id}
    public function show($id)
    {
        // 🔹 Busca un paciente por ID, y si no existe, lanza error 404
        $medicines = Medicine::included()->findOrFail($id);

        return response()->json($medicines);
    }

    // POST /api/departments
    public function store(Request $request)
    {
        // 🔹 Validación de datos (los campos coinciden con tu migración)
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'price' => 'required|string|max:255'
        ]);


        // 🔹 Crea un nuevo paciente con los datos del request
        $medicines = Medicine::create($request->all());

        // 🔹 Devuelve respuesta JSON con código 201 (creado)
        return response()->json($medicines, 201);
    }
}
