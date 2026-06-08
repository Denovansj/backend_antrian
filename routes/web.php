<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\QueueController;
use App\Models\Queue;

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/login');
});

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::get('/admin', function () {

    return view('admin.dashboard');

})->middleware('auth');

/*
|--------------------------------------------------------------------------
| DOCTOR
|--------------------------------------------------------------------------
*/

Route::get('/doctor', function () {

    return view('doctor.dashboard');

})->middleware('auth');

/*
|--------------------------------------------------------------------------
| PATIENT
|--------------------------------------------------------------------------
*/

Route::get('/patient', function () {

    return view('patient.dashboard');

})->middleware('auth');

/*
|--------------------------------------------------------------------------
| DOCTORS CRUD
|--------------------------------------------------------------------------
*/

Route::resource('doctors', DoctorController::class)
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| QUEUES CRUD
|--------------------------------------------------------------------------
*/

Route::resource('queues', QueueController::class)
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| QUEUE ACTIONS
|--------------------------------------------------------------------------
*/

Route::put('/queues/{id}/call', [QueueController::class, 'call']);
Route::put('/queues/{id}/finish', [QueueController::class, 'finish']);

/*
|--------------------------------------------------------------------------
| MONITOR
|--------------------------------------------------------------------------
*/

Route::get('/monitor', function () {

    $currentQueue = Queue::where('status', 'Dipanggil')
        ->latest()
        ->first();

    return view('monitor', compact('currentQueue'));

});

require __DIR__.'/auth.php';