<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Models\Nurse;
use App\Models\Specialty;
use App\Models\Load;
use App\Models\Qualification;
use App\Http\Controllers\Controller;


class NurseController extends Controller
{
    // LISTAR ENFERMEIROS
    public function index()
    {
        $nurses = Nurse::with('specialty')->latest()->paginate(10);

        return view('admin.nurses.List.index', compact('nurses'));
    }

    // FORMULÁRIO DE CADASTRO
    public function create()
    {
        $specialties = Specialty::orderBy('name')->get();
        $loads = Load::orderBy('name')->get();
        $Qualifications = Qualification::orderBy('name')->get();

        return view('admin.nurses.create.index', compact(
            'specialties',
            'loads',
            'Qualifications'
        ));
    }

    // GUARDAR ENFERMEIRO
    public function store(Request $request)
    {
        $dados = $request->only([
            'name',
            'dateOfBirth',
            'gender',
            'BI',
            'email',
            'specialty_id',
            'load_id',
            'qualification_id',
            'phone',
            'address',
            'professionalRegistration',
            'position',
        ]);

        if ($request->hasFile('photo')) {
            $dados['photo'] = $request->file('photo')->store('nurses', 'public');
        }

        Nurse::create($dados);

        return redirect()
            ->route('nurses.index')
            ->with('success', 'Enfermeiro registado com sucesso!');
    }

    // MOSTRAR PERFIL DO ENFERMEIRO
    public function show(string $id)
    {
        $nurse = Nurse::with('specialty')->findOrFail($id);

        return view('admin.nurses.show', compact('nurse'));
    }

    // FORMULÁRIO DE EDIÇÃO
    public function edit($id)
    {
        $nurse = Nurse::findOrFail($id);

        $specialties = Specialty::all();
        $loads = Load::all();
        $Qualifications = Qualification::all();

        return view('admin.nurses.edit.index', compact(
            'nurse',
            'specialties',
            'loads',
            'Qualifications'
        ));
    }

    // ATUALIZAR ENFERMEIRO
   public function update(Request $request, $id)
{
    $nurse = Nurse::findOrFail($id);

    $dados = $request->only([
        'name',
        'dateOfBirth',
        'gender',
        'BI',
        'email',
        'specialty_id',
        'load_id',
        'qualification_id',
        'phone',
        'address',
        'professionalRegistration',
        'position',
    ]);

    if ($request->hasFile('photo')) {
        $dados['photo'] = $request->file('photo')->store('nurses', 'public');
    }

    $nurse->update($dados);

    return redirect()
        ->route('nurses.index')
        ->with('success', 'Dados do enfermeiro actualizados com sucesso!');
}



    // ELIMINAR ENFERMEIRO
    public function destroy($id)
    {
        $nurse = Nurse::findOrFail($id);

        $nurse->delete();

        return redirect()
            ->route('nurses.index')
            ->with('success', 'Enfermeiro eliminado com sucesso!');
    }
}
