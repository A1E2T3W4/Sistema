<?php

namespace App\Http\Controllers\admin;


use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;


class PatientController extends Controller
{
    // Listar pacientes

public function index(Request $request)
{
    $patients = $this->patientQuery($request)
        ->paginate(10)
        ->withQueryString();

    return view('admin.patients.List.index', compact('patients'));
}


// Construir pesquisa e filtros dos pacientes
private function patientQuery(Request $request): Builder
{
    $query = Patient::query();

    // Pesquisa em todos os campos relevantes
    if ($request->filled('search')) {

        $search = $request->search;

        $query->where(function ($q) use ($search) {

            $q->where('id', 'like', "%{$search}%")
                ->orWhere('patient_code', 'like', "%{$search}%")
                ->orWhere('name', 'like', "%{$search}%")
                ->orWhere('BI', 'like', "%{$search}%")
                ->orWhere('gender', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('address', 'like', "%{$search}%")
                ->orWhere('birthDate', 'like', "%{$search}%")
                ->orWhere('created_at', 'like', "%{$search}%")
                ->orWhere('updated_at', 'like', "%{$search}%");

        });
    }

    // Data inicial do registo
    if ($request->filled('date_from')) {
        $query->whereDate('created_at', '>=', $request->date_from);
    }

    // Data final do registo
    if ($request->filled('date_to')) {
        $query->whereDate('created_at', '<=', $request->date_to);
    }

    return $query->latest();
}


// Relatório de pacientes
public function report(Request $request)
{
    $patients = $this->patientQuery($request)->get();

    return view('admin.patients.reports.index', compact('patients'));
}


    // Mostrar formulário de cadastro
    public function create()
    {
        return view('admin.patients.create.index');
    }

// Guardar paciente
public function store(Request $request)
{
    // Criar paciente
  $patient = Patient::create($request->only([
    'name',
    'birthDate',
    'gender',
    'phone',
    'address',
    'BI',
]));

    // Gerar código personalizado
    $year = now()->format('y');

    $patient->patient_code = ($patient->id + 98) . $year;

    $patient->save();

    // Abrir página com o modal do código
    return redirect()
        ->route('patients.create')
        ->with('patient_code', $patient->patient_code)
        ->with('patient_name', $patient->name)
        ->with('success', 'Paciente cadastrado com sucesso!');
}

    // Mostrar formulário de edição
    public function edit($id)

   {
        $patient = Patient::findOrFail($id);

        return view('admin.patients.edit.index', compact('patient'));
    }
    // Atualizar paciente
    public function update(Request $request, $id)
    {

       
        $patient = Patient::findOrFail($id);

        $patient->update($request->only([
            'name',
            'birthDate',
            'gender',
            'phone',
            'address',
            'BI',
        ]));

        return redirect()
            ->route('patients.index')
            ->with('success', 'Paciente atualizado com sucesso!');
    }
    // Eliminar paciente
 public function destroy($id)
    {
        $patient = Patient::findOrFail($id);

        $patient->delete();

        return redirect()
            ->route('patients.index')
            ->with('success', 'Paciente eliminado com sucesso!');
    }

    

       public function show($id)
    {
        $patient = Patient::findOrFail($id);

        return view('admin.patients.detail.index', compact('patient'));
    }

}
