<?php

use App\Http\Controllers\ProfileController;
use App\Http\Livewire\ChatApp;
use App\Http\Controllers\EnvioController;
use App\Http\Controllers\Postulaciones;
use App\Http\Controllers\Formulario;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\PostulacionController;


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

//Guardar postulacion de usuario
Route::post('/postulaciones',[Postulaciones::class,'store']);

//Actualizar datos de formulario
Route::put('/reenvia',[Formulario::class,'store']);

//Rellenar datos de formulario
Route::put('/reenvia2',[Formulario::class,'store2']);


Route::get('/login1', function () {
    return view('notificaciones');
})->middleware(['auth', 'verified'])->name('notificaciones');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/Subir',function(){return view('view-job.SubirCV');})->name("subir.cv");
});

Route::get('/trabajos',function(){
    return view('view-job.jobs');
})->name('jobs.index');

Route::post('/',[EnvioController::class,'store'])->name('contact');
Route::get('/LectorIA',ChatApp::class)->name("chat.app");

Route::get('/Subir',function(){
    return view('view-job.SubirCV');
})->name("subir.cv");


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
;


Route::get('/exportar-postulaciones', [PostulacionController::class, 'exportarExcel'])
    ->name('exportar.postulaciones')
    ->middleware('auth');

//Route::get('/exportar-postulaciones', [PostulacionController::class, 'exportarExcel'])
   // ->name('exportar.postulaciones');


require __DIR__.'/auth.php';
