<?php

namespace App\Http\Controllers;

use App\Mail\messageRecive;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EnvioController extends Controller
{
    public function store(Request $request)
    {


        $mensaje=request()->validate([
            'nombape'=>'required',
            'tlfFijo'=>'required',
            'telefono'=>'required',
            'email'=>'required|email',
            'empresa'=>'required',
            'rubro'=>'required',
            'ruc'=>'required',
            'cargo'=>'required',
            'cntPuestos'=>'required',
            'tipoPuesto'=>'required',
            'mensaje'=>'required'
        ]);

        

        // Envío del correo electrónico
        Mail::to('alvaro2615ta@gmail.com')->send(new messageRecive($mensaje));

        

        // Procesar el formulario
        
        // Configurar el mensaje de sesión
        $request->session()->put('alert', 'Formulario procesado exitosamente');


        // Redireccionar a la vista o a donde sea necesario
        return redirect()->route('contact'); // Asegúrate de que 'prueba' sea el nombre correcto de tu vista
    }
}
