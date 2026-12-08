
@extends('layouts.main')

@section('title', 'Editar Triagem')
@section('page-title', 'Editar Triagem')

@section('content')

<div class="app-body">
    <div class="row gx-3">
        <div class="col-sm-12">

            <div class="card">

                <div class="card-header">
                    <h5 class="card-title mb-0">Editar Triagem</h5>
                </div>

                <div class="card-body p-4">

                    {{-- Erros --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Verifica os seguintes campos:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Mensagens --}}
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Formulário de actualização --}}
                    <form action="{{ route('triage.update', $triage->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="patient_id"
                               value="{{ old('patient_id', $triage->patient_id) }}">

                        <input type="hidden" name="name"
                               value="{{ old('name', $triage->name) }}">

                        {{-- Dados do paciente --}}
                        <div class="mb-4">
                            <h6 class="mb-3">Dados do Paciente</h6>

                            <div class="mb-3">
                                <label class="form-label">Nome do Paciente</label>

                                <input type="text"
                                       class="form-control"
                                       value="{{ $triage->name }}"
                                       readonly>
                            </div>
                        </div>

                        <hr>

                        {{-- Sinais Vitais --}}
                        <div class="mb-4">
                            <h6 class="mb-3">Sinais Vitais</h6>

                            <div class="row gx-3">

                                {{-- Temperatura --}}
                                <div class="col-xxl-3 col-lg-4 col-sm-6">
                                    <div class="mb-3">
                                        <label for="temperature" class="form-label">
                                            Temperatura (°C)
                                        </label>

                                        <input type="number"
                                               step="0.1"
                                               name="temperature"
                                               id="temperature"
                                               class="form-control"
                                               placeholder="Ex.: 36.5"
                                               value="{{ old('temperature', $triage->temperature) }}">
                                    </div>
                                </div>

                                {{-- Pressão arterial --}}
                                <div class="col-xxl-3 col-lg-4 col-sm-6">
                                    <div class="mb-3">
                                        <label for="bloodPressure" class="form-label">
                                            Pressão Arterial (mmHg)
                                        </label>

                                        <input type="text"
                                               name="bloodPressure"
                                               id="bloodPressure"
                                               class="form-control"
                                               placeholder="Ex.: 120/80"
                                               value="{{ old('bloodPressure', $triage->bloodPressure) }}">
                                    </div>
                                </div>

                                {{-- Altura --}}
                                <div class="col-xxl-3 col-lg-4 col-sm-6">
                                    <div class="mb-3">
                                        <label for="height" class="form-label">
                                            Altura (cm)
                                        </label>

                                        <input type="number"
                                               step="0.1"
                                               name="height"
                                               id="height"
                                               class="form-control"
                                               placeholder="Ex.: 170"
                                               value="{{ old('height', $triage->height) }}">
                                    </div>
                                </div>

                                {{-- Peso --}}
                                <div class="col-xxl-3 col-lg-4 col-sm-6">
                                    <div class="mb-3">
                                        <label for="weight" class="form-label">
                                            Peso (kg)
                                        </label>

                                        <input type="number"
                                               step="0.1"
                                               name="weight"
                                               id="weight"
                                               class="form-control"
                                               placeholder="Ex.: 70"
                                               value="{{ old('weight', $triage->weight) }}">
                                    </div>
                                </div>

                            </div>
                        </div>

                        {{-- Botões --}}
                        <div class="d-flex gap-2 justify-content-end">

                            <a href="{{ route('triage.index') }}"
                               class="btn btn-light">
                                <i class="ri-arrow-left-line me-1"></i>
                                Cancelar
                            </a>

                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i>
                                Actualizar Triagem
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
