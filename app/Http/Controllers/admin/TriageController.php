<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Triage;
use App\Models\Patient;
class TriageController extends Controller
{
    // Listar triagens
    public function index()
    {
        $search = request('search');

        if ($search) {

            $triages = Triage::where('name', 'like', '%' . $search . '%')
                ->latest()
                ->paginate(10);
        } else {

            $triages = Triage::latest()->paginate(10);
        }

        return view('admin.triage.list.index', compact('triages', 'search'));;
    }

    // Mostrar formulário de cadastro
    public function create()
    {
        return view('admin.triage.create.index');
    }

    // Guardar nova triagem
  public function store(Request $request)
{
    $dados = $request->only([
        'name',
        'temperature',
        'bloodPressure',
        'weight',
        'height',
    ]);

    $dados['triageDate'] = now()->toDateString();
    $dados['triagetime'] = now()->format('H:i:s');

    Triage::create($dados);

    return redirect()
        ->route('triage.index')
        ->with('success', 'Triagem registada com sucesso!');
}


public function searchPatient(Request $request)
{
    $patient = Patient::where('name', $request->name)->first();

    if ($patient) {
        return redirect()
            ->back()
            ->withInput()
            ->with('success', 'Paciente encontrado: ' . $patient->name);
    }

    return redirect()
        ->back()
        ->withInput()
        ->with('error', 'Paciente não encontrado!');
}


public function edit($id)
{
    $triage = Triage::findOrFail($id);

    return view('admin.triage.edit.index', compact('triage'));
}


public function update(Request $request, $id)
{
    $triage = Triage::findOrFail($id);

    $dados = $request->only([
        'name',
        'temperature',
        'bloodPressure',
        'weight',
        'height',
    ]);

    $triage->update($dados);

    return redirect()
        ->route('triage.index')
        ->with('success', 'Triagem actualizada com sucesso!');
}


    // Mostrar detalhes da triagem
    public function show($id)
    {
        $triage = Triage::findOrFail($id);

        return view('admin.triage.detail.index', compact('triage'));
    }

    // Eliminar triagem
    public function destroy($id)
    {
        $triage = Triage::findOrFail($id);

        $triage->delete();

        return redirect()
            ->route('triage.index')
            ->with('success', 'Triagem eliminada com sucesso!');
    }
}
