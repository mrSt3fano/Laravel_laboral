<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PostulacionController extends Controller
{
    public function exportarExcel()
    {
        // SEGURIDAD: Si no es admin, abortar con error 403
       if (Auth::user()->email !== config('app.correo_administrador')) {
        abort(403, 'No tienes permiso para realizar esta acción.');
    }

        // CONSULTA: Obtenemos los datos de las postulaciones
        $data = DB::table('aplicacion as a')
            ->join('users as u', 'a.usuario_id', '=', 'u.id')
            ->join('trabajo as t', 'a.trabajo_id', '=', 't.id')
            ->select('u.name', 'u.email', 't.titulo', 'a.fecha_postulacion', 'a.estado')
            ->get();

        $fileName = 'reporte_postulaciones_' . date('d-m-Y') . '.csv';
        
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Nombre', 'Correo', 'Puesto Trabajo', 'Fecha Postulación', 'Estado'];

        $callback = function() use($data, $columns) {
            $file = fopen('php://output', 'w');
            // Añadir compatibilidad con tildes para Excel
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); 
            fputcsv($file, $columns);

            foreach ($data as $row) {
                fputcsv($file, [
                    $row->name, 
                    $row->email, 
                    $row->titulo, 
                    $row->fecha_postulacion, 
                    $row->estado
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}