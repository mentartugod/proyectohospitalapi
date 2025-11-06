<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    // GET /api/Department
    public function index()
    {
        // 🔹 Versión simple: devuelve todos los pacientes sin filtros
        // $departments = Department::all();

        $departments=Department::included()->filter()->sort()->getOrPaginate();
        // 🔹 Versión completa (si ya tienes los traits ApiScopes funcionando)
        // $departments = Department::included()->filter()->sort()->get();

        // 🔹 Envía el resultado en formato JSON
        return response()->json($departments);
    }

    // GET /api/departments/{id}
    public function show($id)
    {
        // 🔹 Busca un paciente por ID, y si no existe, lanza error 404
        $departments = Department::included()->findOrFail($id);

        return response()->json($departments);
    }

    // POST /api/departments
    public function store(Request $request)
    {
        // 🔹 Validación de datos (los campos coinciden con tu migración)
        $request->validate([
            'name' => 'required|string|max:255',
            'floor' => 'required|string|max:255',
        ]);

        // 🔹 Crea un nuevo paciente con los datos del request
        $departments = Department::create($request->all());

        // 🔹 Devuelve respuesta JSON con código 201 (creado)
        return response()->json($departments, 201);
    }
}
