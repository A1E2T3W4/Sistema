<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Specialty;
use App\Models\Load;
use App\Models\Qualification;
use App\Http\Controllers\Controller;



class DoctorController extends Controller
{
    // LISTAR MÉDICOS
    public function index()
    {
        $doctors = Doctor::latest()->paginate(10);

        return view('admin.doctors.List.index', compact('doctors'));
    }

    // FORMULÁRIO DE CADASTRO
    public function create()
    {
        $specialties = Specialty::all();
        $loads = Load::all();
        $Qualifications = Qualification::all();

        return view('admin.doctors.create.index', compact(
            'specialties',
            'loads',
            'Qualifications'
        ));
    }

    // GUARDAR MÉDICO
    public function store(Request $request)
    {
        Doctor::create($request->only([
            'name',
            'birthDate',
            'gender',
            'BI',
            'email',
            'phone',
            'address',
            'qualification_id',
            'specialty_id',
            'position',
            'biography',
        ]));

        return redirect()
            ->route('doctors.list.index')
            ->with('success', 'Médico cadastrado com sucesso!');
    }

    // MOSTRAR PERFIL DO MÉDICO
    public function show(string $id)
    {
        $doctor = Doctor::findOrFail($id);

        return view('admin.doctors.show', compact('doctor'));
    }

    // FORMULÁRIO DE EDIÇÃO
    public function edit($id)
    {
        $doctor = Doctor::findOrFail($id);

        $specialties = Specialty::all();
        $loads = Load::all();
        $Qualifications = Qualification::all();

        return view('admin.doctors.edit.index', compact(
            'doctor',
            'specialties',
            'loads',
            'Qualifications'
        ));
    }

    // ATUALIZAR MÉDICO
    public function update(Request $request, $id)
    {
        $doctor = Doctor::findOrFail($id);

        $doctor->update($request->only([
            'name',
            'birthDate',
            'gender',
            'BI',
            'email',
            'phone',
            'address',
            'qualification_id',
            'specialty_id',
            'position',
            'biography',
        ]));

        return redirect()
            ->route('doctors.list.index')
            ->with('success', 'Dados do médico actualizados com sucesso!');
    }

    // ELIMINAR MÉDICO
    public function destroy(string $id)
    {
        $doctor = Doctor::findOrFail($id);

        $doctor->delete();

        return redirect()
            ->route('doctors.index')
            ->with('success', 'Médico eliminado com sucesso!');
    }
}