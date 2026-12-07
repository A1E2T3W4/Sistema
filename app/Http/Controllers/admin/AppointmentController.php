<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Specialty;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Triage;
use App\Http\Controllers\Controller;



class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // Listar consultas
    public function index()
    {
        $appointments = Appointment::latest()->paginate(10);

        return view('admin.appointments.List.index', compact('appointments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    // Mostrar formulário de criação
    public function create()
    {
      

    $patients = Patient::orderBy('name')->get();

    $doctors = Doctor::orderBy('name')->get();

    $specialties = Specialty::orderBy('name')->get();

    $appointments = Appointment::with('patient')
        ->latest()
        ->get();

    return view('admin.appointments.create.index', compact(
        'patients',
        'doctors',
        'specialties',
        'appointments'
    ));
}

    


    /**
     * Store a newly created resource in storage.
     */
    // Guardar consulta
    public function store(Request $request)
    {
        Appointment::create($request->only([
            'patient_id',
            'doctor_id',
            'specialty_id',
            'nurse',
            'message',
            'appointment_date',
            'appointment_time',
            'status',
        ]));

        return redirect()
            ->route('appointments.index')
            ->with('success', 'Consulta criada com sucesso!');
    }






public function searchPatient(Request $request)
{
    $search = $request->name;

    $patient = Patient::where('name', 'LIKE', '%' . $search . '%')
        ->orWhere('id', $search)
        ->first();

    $triage = null;

    if ($patient) {
        $triage = Triage::where('patient_id', $patient->id)
            ->orderByDesc('id')
            ->first();
    }

    $patients = Patient::orderBy('name')->get();
    $doctors = Doctor::orderBy('name')->get();
    $specialties = Specialty::orderBy('name')->get();

    $appointments = Appointment::with('patient')
        ->latest()
        ->get();

    return view('admin.appointments.create.index', compact(
        'patient',
        'triage',
        'patients',
        'doctors',
        'specialties',
        'appointments'
    ));
}



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
            $appointment = Appointment::findOrFail($id);

        return view('admin.appointments.show.index', compact('appointment'));
    }

  public function edit(string $id)
{
    $appointment = Appointment::findOrFail($id);

    return view('admin.appointments.edit.index', compact('appointment'));
}

    // Actualizar consulta
    public function update(Request $request, string $id)
    {
       $appointment = Appointment::findOrFail($id);

        $appointment->update($request->only([
            'doctor_id',
            'specialty_id',
            'nurse',
            'message',
            'appointment_date',
            'appointment_time',
            'status',
        ]));

        return redirect()
            ->route('appointments.index')
            ->with('success', 'Consulta actualizada com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    // Eliminar consulta
    public function destroy(string $id)
    {
         $appointment = Appointment::findOrFail($id);

        $appointment->delete();

        return redirect()
            ->route('appointments.index')
            ->with('success', 'Consulta eliminada com sucesso!');
    }
}
