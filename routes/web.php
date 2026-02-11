<?php

use App\Http\Controllers\CambiarRol;
use App\Http\Controllers\ProfileController;
use App\Http\Livewire\ChatApp;
use App\Http\Controllers\EnvioController;
use App\Http\Controllers\Postulaciones;
use App\Http\Controllers\Publicar;
use App\Http\Controllers\Formulario;
use App\Http\Controllers\JSON;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use App\Http\Middleware\superAdmin;
use App\Http\Middleware\admin;
use App\Http\Middleware\normal;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\PostulacionesController;
use App\Http\Controllers\PublicadorController;
use App\Http\Controllers\SubidaArchivos;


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

Route::get('/ava',function(){
    return view('subirArchivo');
    });

//Guardar postulacion de usuario
Route::post('/postulaciones',[Postulaciones::class,'store']);

//Actualizar datos de formulario
Route::put('/reenvia',[Formulario::class,'store']);

//Rellenar datos de formulario
Route::put('/reenvia2',[Formulario::class,'store2']);

//Rellenar datos de trabajos y detalles_trabajos
Route::post('/publicar',[Publicar::class,'store']);

//Obtener JSON con trabajos de la bd
Route::get('/mostrarr',[JSON::class,'show']);

//Subir nivel a administrador
Route::get('/cambiar',[CambiarRol::class,'cambiorol'])->name('subir');

//Actualizar datos personales
Route::get('/actualizarDatos', [Formulario::class, 'index'])->name('actualizarDatos');

//ACtualizar CV
Route::get('/actualizarCV',[Formulario::class, 'index2'])->name('actualizarCV');



Route::get('/notificaciones', function () {
    return view('notificaciones');
})->middleware(['auth', 'verified'])->name('notificaciones');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/Subir',function(){return view('view-job.SubirCV');})->name("subir.cv");

    //ruta para gerente
    Route::view( 'gerencia' , 'view-job.gerencia.gerente' )
    ->middleware( [ /* 'verified' */superAdmin::class] )->name('gerenciaName');
    //ruta para administrador
    Route::view( 'publicador' , 'view-job.publicador.publicar' )
    ->middleware( [ /* 'verified' */ admin::class])->name('administradorName');


    });

//ruta para usuario
    Route::get('/trabajos', function(){
        return view('view-job.jobs');
    })->name('usuarioName');

    //ruta para usuario
    Route::get('/pregunta', function(){
        return view('prueba2');
    })->name('pregunta');



// Route::get('/trabajos',function(){
//     return view('view-job.jobs');
// })->name('jobs.index');

Route::post('/',[EnvioController::class,'store'])->name('contact');


Route::get('/test-gemini', function () {

    $response = Http::withHeaders([
        'Content-Type' => 'application/json',
    ])->post(
        'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key='.env('GEMINI_API_KEY'),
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
});


Route::post('/FormularioCV',[SubidaArchivos::class,'subirADrive'])->name('subir.archivo');


Route::get('/exportar-registro', [PerfilController::class, 'exportarExcel'])
    ->name('exportar.registro')
    ->middleware('auth');

Route::get('/exportar-aplicacion', [PostulacionesController::class, 'exportarExcel'])
    ->name('exportar.aplicacion')
    ->middleware('auth');

Route::get('/exportar-publicador', [PublicadorController::class, 'exportarExcel'])
    ->name('exportar.publicador')
    ->middleware('auth');



require __DIR__.'/auth.php';
