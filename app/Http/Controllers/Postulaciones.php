<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Aplicacion;
use App\Models\Trabajo;
use Illuminate\Support\Facades\Auth;

class Postulaciones extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */

public function store(Request $request)
{
    // 1. Validamos los datos igual que antes
    $request->validate([
        'trabajo_id' => 'nullable|exists:trabajos,id',
        'experiencia' => 'nullable|integer|min:0',
    ]);

    // 2. CREACIÓN DIRECTA
    // Aquí hidratamos manualmente las dos llaves foráneas
    $aplicacion=Aplicacion::create([
        'usuario_id' => Auth::id(), // Obtenemos el ID del usuario logueado
        'trabajo_id' => $request->input('trabajo_id'),
        'añosExperienciaEspecifica' => $request->input('experiencia'),
        'mensaje'    => $request->input('mensaje') ?? 'Postulación a base general',
        'estado'     => 'postulado',
    ]);
    $user = Auth::user();

    return response()->json(['message' => '¡Registrado con éxito!'], 200);
    // return view('prueba2',compact('aplicacion','user'));
    // return redirect('/ofertas')->with('info', 'Postulación registrada.');
}


    /**
     * Display the specified resource.
     */
    public function show()
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {

    }
}
