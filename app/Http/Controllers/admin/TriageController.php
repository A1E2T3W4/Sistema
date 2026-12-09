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

        return view('admin.triage.list.index', compact('triages', 'search'));
    }

    // Mostrar formulário de cadastro
    public function create()
    {
        $patient = null;

        return view('admin.triage.create.index', compact('patient'));
    }

    // Pesquisar paciente
    public function searchPatient(Request $request)
    {
        $search = $request->name;

        $patient = Patient::where('name', 'LIKE', '%' . $search . '%')
            ->orWhere('id', $search)
            ->first();

        if (!$patient) {
            return view('admin.triage.create.index', [
                'patient' => null,
                'error' => 'Paciente não encontrado!'
            ]);
        }

        return view('admin.triage.create.index', compact('patient'));
    }

    // Guardar nova triagem
    public function store(Request $request)
    {
        $patient = Patient::findOrFail($request->patient_id);

        $dados = $request->only([
            'temperature',
            'bloodPressure',
            'weight',
            'height',
            'professional_name',
        ]);

        // Associar a triagem ao paciente encontrado
        $dados['patient_id'] = $patient->id;
        $dados['name'] = $patient->name;

        // Data e hora automáticas
        $dados['triageDate'] = now()->toDateString();
        $dados['triagetime'] = now()->format('H:i:s');

        Triage::create($dados);

        return redirect()
            ->route('triage.index')
            ->with('success', 'Triagem registada com sucesso!');
    }

    // Editar triagem
    public function edit($id)
    {
        $triage = Triage::findOrFail($id);

        return view('admin.triage.edit.index', compact('triage'));
    }

    // Actualizar triagem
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