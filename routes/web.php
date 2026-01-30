<?php

use App\Http\Controllers\ProfileController;
use App\Http\Livewire\ChatApp;
use App\Http\Controllers\EnvioController;
use Illuminate\Support\Facades\Route;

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



Route::get('/login1', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/trabajos',function(){
    return view('view-job.jobs');
})->name('jobs.index');

Route::post('/',[EnvioController::class,'store'])->name('contact');
Route::get('/LectorIA',ChatApp::class)->name("chat.app");


require __DIR__.'/auth.php';
