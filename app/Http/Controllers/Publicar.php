<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Trabajo;
use App\Models\DetallesTrabajo;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class Publicar extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {}

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        // Obtener al usuario que ya existe (Breeze)
        $user = Auth::user();

        // Crear trabajo nuevo
        $trabajo = Trabajo::create([
            'usuario_id'  => $user->id, // El ID del usuario con rol(2) que publica
            'titulo'      => $request->input('titulo'),
            'empresa'      => $request->input('empresa'),
            'descripcion' => $request->input('descripcion'),
            'requisitos' => $request->input('requisitos'),
            'ubicacion'   => $request->input('ubicacion'),
            'departamento' => $request->input('departamento'),
            'salario' => $request->input('salario'),
            'area'        => $request->input('area'),
            'web'         => $request->input('web'),
            'numContacto' => $request->input('numContacto'),
            'estado'      => $request->input('estado'), // 'activo' o 'inactivo'
        ]);


        //Crear detalles-trabajo nuevo de trabajo creado
        $detalles_trabajo = DetallesTrabajo::create([
            'trabajo_id'  => $trabajo->id, // El ID del trabajo creado arriba
            'modalidad'      => $request->input('modalidad'),
            'jornada' => $request->input('jornada'),
            'fechaPublicacion'   => $request->input('fechaPublicacion'),
        ]);

        return view('view-job.jobs');
    }




    /**
     * Display the specified resource.
     */
    public function show() {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit() {}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy() {}
}
