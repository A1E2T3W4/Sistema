<?php

namespace App\Http\Controllers\admin;;

use App\Models\Department;
use App\Models\Nurse;
use Illuminate\Http\Request;
use App\Models\Specialty;
use App\Models\Load;
use App\Models\Qualification;
use App\Http\Controllers\Controller;


class SpecialtyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // LISTAR ESPECIALIDADES
    public function index()
    {
        $specialties = Specialty::latest()->paginate(10);

        return view('admin.Specialty.List.index', compact('specialties'));
    }




    // FORMULÁRIO DE CADASTRO
    public function create()
    {
        return view('admin.Specialty.create.index');
    }

    // GUARDAR ESPECIALIDADE
    public function store(Request $request)
    {
        Specialty::create($request->only([
            'name',
            'description',
        ]));


        return redirect()
            ->route('specialties.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $specialty = Specialty::findOrFail($id);

        return view('admin.specialties.edit', compact('specialty'));
    }

    /**
     * Update the specified resource in storage.
     */
    // ACTUALIZAR ESPECIALIDADE
    public function update(Request $request, string $id)
    {
        $specialty = Specialty::findOrFail($id);

        $specialty->update($request->only([
    'name',
    'description',
]));

        return redirect()
            ->route('specialties.index')
            ->with('success', 'Especialidade actualizada com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $specialty = Specialty::findOrFail($id);

        $specialty->delete();

        return redirect()
            ->route('specialties.index')
            ->with('success', 'Especialidade eliminada com sucesso!');
    }


    // FORMULÁRIO DE CADASTRO DE CARGO
public function createPosition()
{
    return view('admin.positions.create');
}

public function storePosition(Request $request)
{
 Load::create($request->only([
            'name',
            'description',
        ]));

    return redirect()->route('specialties.index')
        ->with('success', 'Cargo cadastrado com sucesso!');
}


  // FORMULÁRIO DE CADASTRO DE CARGO
public function storeDepartment(Request $request)
{
 Department::create($request->only([
            'name',
            'description',
        ]));

    return redirect()->route('specialties.index')
        ->with('success', 'Departamenro cadastrado com sucesso!');
}


 // FORMULÁRIO DE CADASTRO DE QUALIFICACAÇOES ACADEMKICA

 public function storeQualification(Request $request){
    Qualification::create($request->only([
        'name',
        'description',
    ]));

    return redirect()->route('specialties.index')->with('sucess', 'Qualificação cadastrada com sucesso');
 }

 
}
