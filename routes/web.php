
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\TriageController;
use App\Http\Controllers\NurseController;
use App\Http\Controllers\SpecialtyController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\DashboardController;

Route::redirect('/', '/login');

// AUTENTICAÇÃO
Route::view('/login', 'admin.auth.login')->name('login');

Route::post('/login', function () {
    return redirect()->route('dashboard');
})->name('login.submit');

Route::view('/forgot', 'admin.auth.forgot')->name('password.forgot');
Route::view('/lock-screen', 'admin.auth.lock-screen')->name('lock-screen');

