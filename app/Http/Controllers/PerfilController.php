<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PerfilController extends Controller
{
    public function exportarExcel()
{
    $data = DB::table('historial as h')
        ->join('perfil as p', 'h.perfil_id', '=', 'p.id')
        ->join('users as u', 'p.usuario_id', '=', 'u.id')
        ->leftJoin('ubicacion as ub', 'u.id_ubicacion', '=', 'ub.id')
        ->leftJoin('contacto as c', 'u.id', '=', 'c.usuario_id')
        ->select(
            'u.codigo', 'u.name as nombre', 'u.rol', 'ub.distrito', 'ub.departamento',
            'p.carrera', 'p.grado', 'p.añosExperienciaGeneral', 'c.correo',
            'c.celular', 'h.empresa', 'h.cargo', 'h.sector', 'h.fecha_inicio',
            'h.fecha_fin', 'h.añosExperienciaEspecifica as Experiencia'
        )
        ->orderBy('u.codigo', 'asc')
        ->orderBy('h.fecha_inicio', 'desc')
        ->get();

    $fileName = 'reporte_usuarios_' . date('d-m-Y') . '.xls';

    $headers = [
        "Content-Type"        => "application/vnd.ms-excel; charset=utf-8",
        "Content-Disposition" => "attachment; filename=$fileName",
        "Pragma"              => "no-cache",
        "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
        "Expires"             => "0"
    ];

    $callback = function() use($data) {
        $file = fopen('php://output', 'w');

        // Estilo básico para que Excel reconozca bordes y formato
        echo "<table border='1'>";

        // 1. ENCABEZADOS
        echo "<tr style='background-color: #cccccc;'>
                <th>Codigo</th><th>Nombre</th><th>Rol</th><th>Distrito</th><th>Departamento</th>
                <th>Carrera</th><th>Grado</th><th>Exp. General</th><th>Correo</th><th>Celular</th>
                <th>Empresa</th><th>Cargo</th><th>Sector</th><th>Inicio</th><th>Fin</th><th>Experiencia</th>
              </tr>";

        // 2. DATOS
        foreach ($data as $row) {
            echo "<tr>";
            echo "<td>" . $row->codigo . "</td>";
            echo "<td>" . htmlspecialchars($row->nombre) . "</td>";
            echo "<td>" . $row->rol . "</td>";
            echo "<td>" . $row->distrito . "</td>";
            echo "<td>" . $row->departamento . "</td>";
            echo "<td>" . htmlspecialchars($row->carrera) . "</td>";
            echo "<td>" . $row->grado . "</td>";
            echo "<td>" . $row->añosExperienciaGeneral . "</td>";
            echo "<td>" . $row->correo . "</td>";
            echo "<td>" . $row->celular . "</td>";
            echo "<td>" . htmlspecialchars($row->empresa) . "</td>";
            echo "<td>" . htmlspecialchars($row->cargo) . "</td>";
            echo "<td>" . $row->sector . "</td>";
            echo "<td>" . $row->fecha_inicio . "</td>";
            echo "<td>" . $row->fecha_fin . "</td>";
            echo "<td>" . $row->Experiencia . "</td>";
            echo "</tr>";
        }

        echo "</table>";
        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}
}
