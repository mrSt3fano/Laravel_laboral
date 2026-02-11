<?php

use App\Http\Controllers\CambiarRol;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EnvioController;
use App\Http\Controllers\Postulaciones;
use App\Http\Controllers\Publicar;
use App\Http\Controllers\Formulario;
use App\Http\Controllers\JSON;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use App\Http\Middleware\SuperAdmin;
use App\Http\Middleware\Admin;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\PostulacionesController;
use App\Http\Controllers\PublicadorController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('index');
})->name('index');



//===============RUTAS PROTEGIDAS======================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/subir', function () {
        return view('view-job.SubirCV');
    })->name("subir.cv");

    //ruta para gerente
    Route::view('gerencia', 'view-job.gerencia.gerente')
        ->middleware([ /* 'verified' */SuperAdmin::class])->name('gerenciaName');
    //ruta para administrador
    Route::view('socio', 'view-job.publicador.publicar')
        ->middleware([ /* 'verified' */Admin::class])->name('administradorName');


    //Ruta para subir de rol
    Route::get('/publicar', function () {
        return view('prueba2');
    })->name('pregunta');

    //Rellenar datos de trabajos y detalles_trabajos
    Route::post('/publicar', [Publicar::class, 'store']);

    //Guardar postulacion de usuario
    Route::post('/postulaciones', [Postulaciones::class, 'store']);

    //Actualizar datos de formulario
    Route::put('/actualizar', [Formulario::class, 'store']);

    //Rellenar datos de formulario
    Route::put('/rellenar', [Formulario::class, 'store2']);

    //Obtener JSON con trabajos de la bd
    Route::get('/mostrarr', [JSON::class, 'show']);

    //Subir nivel a administrador
    Route::get('/cambiar', [CambiarRol::class, 'cambiorol'])->name('subir');

    //Actualizar datos personales
    Route::get('/actualizar-datos', [Formulario::class, 'index'])->name('actualizarDatos');

    //ACtualizar CV
    Route::get('/actualizar-CV', [Formulario::class, 'index2'])->name('actualizarCV');

    Route::get('/gerencia/exportar-usuarios', [PerfilController::class, 'exportarExcel'])
        ->name('exportar.registro')
        ->middleware('auth');

    Route::get('/gerencia/exportar-aplicacion', [PostulacionesController::class, 'exportarExcel'])
        ->name('exportar.aplicacion')
        ->middleware('auth');

    Route::get('/gerencia/exportar-publicador', [PublicadorController::class, 'exportarExcel'])
        ->name('exportar.publicador')
        ->middleware('auth');
});


//ruta para usuario
Route::get('/trabajos', function () {
    return view('view-job.jobs');
})->name('usuarioName');


Route::post('/', [EnvioController::class, 'store'])->name('contact');


Route::get('/test-gemini', function () {

    $response = Http::withHeaders([
        'Content-Type' => 'application/json',
    ])->post(
        'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=' . env('GEMINI_API_KEY'),
        [
            'contents' => [
                [
                    'parts' => [
                        ['text' => 'Responde solo con la palabra OK'],
                    ],
                ],
            ],
        ]
    );

    return $response->json();
});;






require __DIR__ . '/auth.php';
