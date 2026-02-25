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
        try {
            // 1. Limpiamos el ID (aseguramos que sea un número o null)
            $id = $request->input('trabajo_id');
            $trabajoId = ($id && $id !== 'null') ? (int) $id : null;
            $trabajoNombre = Trabajo::all();
            $valu = '';
            foreach ($trabajoNombre as $trabajo) {
                if ($trabajo->id === $trabajoId) {
                    $valu = $trabajo->titulo;
                }
            }

            // 2. Verificar si ya existe una postulación para este usuario y trabajo
            $existe = Aplicacion::where('usuario_id', auth()->id())
                ->where('trabajo_id', $trabajoId)
                ->first();

            if ($existe) {
                return response()->json(['message' => 'Usted ya ha postulado a esta vacante anteriormente.'], 200);
            }

            // 3. Creamos el registro usando la ruta completa del modelo para evitar fallos de importación
            $aplicacion = Aplicacion::create([
                'usuario_id' => auth()->id(),
                'trabajo_id' => $trabajoId,
                'estado' => 'postulado',
                'mensaje' => 'Postulación enviada',
            ]);

            return response()->json(['message' => '¡Trabajo ' . $valu . ' enviado con éxito' . ', ¡Recuerde llenar su CV!']);

        } catch (\Exception $e) {
            // ESTO ES LO MÁS IMPORTANTE:
            // Nos devolverá el mensaje real: "Column 'años...' not found" o "Foreign key fails"
            return response()->json([
                'message' => 'Error real: ' . $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ], 500);
        }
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
