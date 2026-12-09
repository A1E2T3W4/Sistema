
    <?php

    use Illuminate\Support\Facades\Route;

    use App\Http\Controllers\admin\DashboardController;
    use App\Http\Controllers\admin\PatientController;
    use App\Http\Controllers\admin\TriageController;
    use App\Http\Controllers\admin\NurseController;
    use App\Http\Controllers\admin\SpecialtyController;
    use App\Http\Controllers\admin\AppointmentController;
    use App\Http\Controllers\admin\DoctorController;


    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


    // Relatório de pacientes
Route::get('/patients/report', [PatientController::class, 'report'])
    ->name('patients.report');

// Rotas dos pacientes
Route::get('/patients', [PatientController::class, 'index'])
    ->name('patients.index');

Route::get('/patients/create', [PatientController::class, 'create'])
    ->name('patients.create');

Route::post('/patients', [PatientController::class, 'store'])
    ->name('patients.store');

Route::get('/patients/{id}/edit', [PatientController::class, 'edit'])
    ->name('patients.edit');

Route::put('/patients/{id}', [PatientController::class, 'update'])
    ->name('patients.update');

Route::delete('/patients/{id}', [PatientController::class, 'destroy'])
    ->name('patients.destroy');

Route::get('/patients/{id}', [PatientController::class, 'show'])
    ->name('patients.show');


    // MÉDICOS
    Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index');
    Route::get('/doctors/create', [DoctorController::class, 'create'])->name('doctors.create');
    Route::post('/doctors', [DoctorController::class, 'store'])->name('doctors.store');
    Route::get('/doctors/{id}/edit', [DoctorController::class, 'edit']) ->name('doctors.edit');
    Route::put('/doctors/{id}', [DoctorController::class, 'update'])->name('doctors.update');
    Route::delete('/doctors/{id}', [DoctorController::class, 'destroy']) ->name('doctors.destroy');


    // ENFERMEIROS
    Route::get('/nurses', [NurseController::class, 'index']) ->name('nurses.index');
    Route::get('/nurses/create', [NurseController::class, 'create'])->name('nurses.create');
    Route::post('/nurses', [NurseController::class, 'store'])->name('nurses.store');
    Route::get('/nurses/{id}/edit', [NurseController::class, 'edit'])->name('nurses.edit');
    Route::put('/nurses/{id}', [NurseController::class, 'update'])->name('nurses.update');
    Route::delete('/nurses/{id}', [NurseController::class, 'destroy'])->name('nurses.destroy');


    // TRIAGEM
    Route::get('/triage', [TriageController::class, 'index'])->name('triage.index');
    Route::get('/triage/create', [TriageController::class, 'create'])->name('triage.create');
    Route::post('/triage', [TriageController::class, 'store'])->name('triage.store');
    Route::get('/triage/{id}', [TriageController::class, 'show'])->name('triage.show');
    Route::delete('/triage/{id}', [TriageController::class, 'destroy'])->name('triage.destroy');
    Route::get('/triage/patients/search', [TriageController::class, 'searchPatient']) ->name('triage.searchPatient');
    Route::post('/triage/patients/search', [TriageController::class, 'searchPatient']) ->name('triage.Patient.search');
    Route::get('/triage/{id}/edit', [TriageController::class, 'edit'])->name('triage.edit');
    Route::put('/triage/{id}', [TriageController::class, 'update'])->name('triage.update');



   
// CONSULTAS
Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
Route::get('/appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
Route::get('/appointments/search-patient', [AppointmentController::class, 'searchPatient'])->name('appointments.searchPatient');
Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
Route::get('/appointments/{id}', [AppointmentController::class, 'show'])->name('appointments.show');
Route::get('/appointments/{id}/edit', [AppointmentController::class, 'edit']) ->name('appointments.edit');
Route::put('/appointments/{id}', [AppointmentController::class, 'update'])->name('appointments.update');
Route::delete('/appointments/{id}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');



    // ESPECIALIDADES
    Route::get('/specialties', [SpecialtyController::class, 'index'])->name('specialties.index');
    Route::get('/specialties/create', [SpecialtyController::class, 'create'])->name('specialties.create');
    Route::post('/specialties', [SpecialtyController::class, 'store'])->name('specialties.store');
    Route::get('/specialties/{id}/edit', [SpecialtyController::class, 'edit'])->name('specialties.edit');
    Route::put('/specialties/{id}', [SpecialtyController::class, 'update'])->name('specialties.update');
    Route::delete('/specialties/{id}', [SpecialtyController::class, 'destroy'])->name('specialties.destroy');


    // DEPARTAMENTOS
    Route::post('/departments', [SpecialtyController::class, 'storeDepartment'])->name('departments.store');


    // CARGOS
    Route::post('/positions', [SpecialtyController::class, 'storePosition'])->name('positions.store');


    // QUALIFICAÇÕES
    Route::post('/qualification', [SpecialtyController::class, 'storeQualification'])->name('qualification.store');
