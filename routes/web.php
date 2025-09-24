<?php

use App\Http\Controllers\ApplicationController;


Route::get('/applications', [ApplicationController::class, 'webIndex'])->name('applications.index');
Route::get('/applications/create', [ApplicationController::class, 'webCreate'])->name('applications.create');
Route::post('/applications', [ApplicationController::class, 'webStore'])->name('applications.store');
Route::get('/applications/{id}/edit', [ApplicationController::class, 'webEdit'])->name('applications.edit');
Route::put('/applications/{id}', [ApplicationController::class, 'webUpdate'])->name('applications.update');
Route::delete('/applications/{id}', [ApplicationController::class, 'webDestroy'])->name('applications.destroy');
#Route::post('/applications/{id}/status', [ApplicationController::class, 'changeStatus'])->name('applications.changeStatus');


use App\Http\Controllers\RegistrationController;

Route::get('/register', [RegistrationController::class, 'showForm'])->name('register.form');
Route::post('/register', [RegistrationController::class, 'submitForm'])->name('register.submit');

use App\Http\Controllers\ApplicationStatusController;

Route::post('/applications/{id}/status', [ApplicationStatusController::class, 'update'])
    ->name('applications.status.update');
Route::post('/applications/{id}/send-reminder', [ApplicationController::class, 'sendReminder'])->name('applications.sendReminder');
Route::post('/applications/{id}/update-email', [ApplicationController::class, 'updateEmail'])->name('applications.updateEmail');

Route::get('/', function () {
    return view('welcome');
});
