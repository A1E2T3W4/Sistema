
@extends('layouts.main')

@section('title', 'Gestão de Consultas')
@section('page-title', 'Gestão de Consultas')

@section('content')

<div class="app-body">
    <div class="row gx-3">
        <div class="col-12">

            <div class="card">

                {{-- CABEÇALHO --}}
                <div class="card-header">
                    <h5 class="card-title mb-1">
                        <i class="ri-stethoscope-line me-2"></i>
                        Gestão de Consultas
                    </h5>
                    <p class="text-muted mb-0">
                        Pesquise um paciente, registe uma consulta e consulte os dados da triagem.
                    </p>
                </div>

                <div class="card-body">

                    {{-- MENSAGEM DE SUCESSO --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="ri-checkbox-circle-line me-2"></i>
                            {{ session('success') }}

                            <button type="button" class="btn-close"
                                data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    {{-- ERROS --}}
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <strong>Não foi possível realizar a operação.</strong>

                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- SEPARADORES --}}
                    <ul class="nav nav-tabs mb-4" role="tablist">

                        <li class="nav-item" role="presentation">
                            <button class="nav-link active"
                                id="consultation-tab"
                                data-bs-toggle="tab"
                                data-bs-target="#consultation"
                                type="button"
                                role="tab">

                                <i class="ri-file-add-line me-1"></i>
                                Nova Consulta
                            </button>
                        </li>

                        <li class="nav-item" role="presentation">
                            <button class="nav-link"
                                id="triage-tab"
                                data-bs-toggle="tab"
                                data-bs-target="#triage"
                                type="button"
                                role="tab">

                                <i class="ri-heart-pulse-line me-1"></i>
                                Dados da Triagem
                            </button>
                        </li>

                    </ul>

                    <div class="tab-content">

                        {{-- ========================================= --}}
                        {{-- ABA: NOVA CONSULTA --}}
                        {{-- ========================================= --}}

                        <div class="tab-pane fade show active"
                            id="consultation"
                            role="tabpanel">

                            {{-- PESQUISA DO PACIENTE --}}
                            <div class="mb-4">

                                <h6 class="mb-3">
                                    <i class="ri-user-search-line me-2"></i>
                                    Identificação do Paciente
                                </h6>

                                <form action="{{ route('appointments.searchPatient') }}"
                                    method="GET">

                                    <div class="row align-items-end">

                                        <div class="col-md-8">
                                            <label for="patient_search" class="form-label">
                                                Nome ou número de identificação
                                            </label>

                                            <input type="text"
                                                name="name"
                                                id="patient_search"
                                                class="form-control"
                                                value="{{ request('name') }}"
                                                placeholder="Digite o nome ou ID do paciente"
                                                required>
                                        </div>

                                        <div class="col-md-4">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="ri-search-line me-1"></i>
                                                Pesquisar Paciente
                                            </button>
                                        </div>

                                    </div>

                                </form>

                                {{-- RESULTADO DA PESQUISA --}}
                                @if(request()->has('name'))

                                    @if(isset($patient) && $patient)

                                        <div class="alert alert-success mt-3 mb-0">
                                            <i class="ri-checkbox-circle-line me-2"></i>
                                            Paciente encontrado:
                                            <strong>{{ $patient->name }}</strong>
                                        </div>

                                    @else

                                        <div class="alert alert-danger mt-3 mb-0">
                                            <i class="ri-error-warning-line me-2"></i>
                                            Nenhum paciente encontrado com os dados informados.
                                        </div>

                                    @endif

                                @endif

                            </div>

                            <hr>

                            {{-- FORMULÁRIO DE REGISTO --}}
                            <form action="{{ route('appointments.store') }}"
                                method="POST">

                                @csrf

                                @if(isset($patient) && $patient)

                                    <input type="hidden"
                                        name="patient_id"
                                        value="{{ $patient->id }}">

                                @endif

                                <h6 class="mb-3">
                                    <i class="ri-clipboard-line me-2"></i>
                                    Informações da Consulta
                                </h6>

                                <div class="row gx-3">

                                    {{-- PACIENTE --}}
                                    <div class="col-md-6 mb-3">

                                        <label class="form-label">
                                            Paciente
                                        </label>

                                        <input type="text"
                                            class="form-control"
                                            value="{{ $patient->name ?? '' }}"
                                            placeholder="Pesquise primeiro o paciente"
                                            readonly>

                                    </div>

                                    {{-- ESPECIALIDADE --}}
                                    <div class="col-md-6 mb-3">

                                        <label for="specialty_id" class="form-label">
                                            Especialidade
                                        </label>

                                        <select name="specialty_id"
                                            id="specialty_id"
                                            class="form-select"
                                            required>

                                            <option value="">
                                                Seleccione a especialidade
                                            </option>

                                            @foreach($specialties as $specialty)

                                                <option value="{{ $specialty->id }}"
                                                    {{ old('specialty_id') == $specialty->id ? 'selected' : '' }}>

                                                    {{ $specialty->name }}

                                                </option>

                                            @endforeach

                                        </select>

                                    </div>

                                    {{-- OBSERVAÇÃO --}}
                                    <div class="col-12 mb-3">

                                        <label for="message" class="form-label">
                                            Observação da Consulta
                                        </label>

                                        <textarea name="message"
                                            id="message"
                                            class="form-control"
                                            rows="4"
                                            placeholder="Descreva o motivo ou as informações relevantes da consulta">{{ old('message') }}</textarea>

                                    </div>

                                </div>

                                {{-- BOTÃO --}}
                                <div class="d-flex justify-content-end mt-3">

                                    <button type="submit"
                                        class="btn btn-primary"
                                        {{ !isset($patient) || !$patient ? 'disabled' : '' }}>

                                        <i class="ri-save-line me-1"></i>
                                        Registar Consulta

                                    </button>

                                </div>

                            </form>

                        </div>


                        {{-- ========================================= --}}
                        {{-- ABA: DADOS DA TRIAGEM --}}
                        {{-- ========================================= --}}

                        <div class="tab-pane fade"
                            id="triage"
                            role="tabpanel">

                            <h6 class="mb-3">
                                <i class="ri-heart-pulse-line me-2"></i>
                                Dados Clínicos da Triagem
                            </h6>

                            @if(isset($patient) && $patient)

                                {{-- IDENTIFICAÇÃO --}}
                                <div class="alert alert-light border mb-4">

                                    <div class="d-flex align-items-center">
                                        <i class="ri-user-line fs-4 me-3"></i>

                                        <div>
                                            <strong>{{ $patient->name }}</strong>
                                            <div class="text-muted small">
                                                Identificação: {{ $patient->id }}
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                @if(isset($triage) && $triage)

                                    <div class="alert alert-info">
                                        <i class="ri-information-line me-2"></i>
                                        Última triagem registada para este paciente.
                                    </div>

                                    <div class="row gx-3">

                                        {{-- TEMPERATURA --}}
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <label class="form-label">
                                                Temperatura (°C)
                                            </label>

                                            <input type="text"
                                                class="form-control"
                                                value="{{ $triage->temperature ?? 'Não registada' }}"
                                                readonly>
                                        </div>

                                        {{-- PRESSÃO ARTERIAL --}}
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <label class="form-label">
                                                Pressão Arterial (mmHg)
                                            </label>

                                            <input type="text"
                                                class="form-control"
                                                value="{{ $triage->bloodPressure ?? 'Não registada' }}"
                                                readonly>
                                        </div>

                                        {{-- ALTURA --}}
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <label class="form-label">
                                                Altura (cm)
                                            </label>

                                            <input type="text"
                                                class="form-control"
                                                value="{{ $triage->height ?? 'Não registada' }}"
                                                readonly>
                                        </div>

                                        {{-- PESO --}}
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <label class="form-label">
                                                Peso (kg)
                                            </label>

                                            <input type="text"
                                                class="form-control"
                                                value="{{ $triage->weight ?? 'Não registado' }}"
                                                readonly>
                                        </div>

                                        {{-- DATA --}}
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <label class="form-label">
                                                Data da Triagem
                                            </label>

                                            <input type="text"
                                                class="form-control"
                                                value="{{ $triage->triageDate ?? 'Não registada' }}"
                                                readonly>
                                        </div>

                                        {{-- HORA --}}
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <label class="form-label">
                                                Hora da Triagem
                                            </label>

                                            <input type="text"
                                                class="form-control"
                                                value="{{ $triage->triagetime ?? 'Não registada' }}"
                                                readonly>
                                        </div>

                                    </div>

                                @else

                                    <div class="alert alert-warning">
                                        <i class="ri-alert-line me-2"></i>
                                        Não foi encontrada nenhuma triagem associada
                                        ao paciente com ID {{ $patient->id }}.
                                    </div>

                                @endif

                            @else

                                <div class="text-center py-5">

                                    <i class="ri-user-search-line display-4 text-muted"></i>

                                    <h6 class="mt-3">
                                        Nenhum paciente seleccionado
                                    </h6>

                                    <p class="text-muted mb-0">
                                        Pesquise primeiro um paciente na aba
                                        "Nova Consulta" para visualizar os seus dados da triagem.
                                    </p>

                                </div>

                            @endif

                        </div>

                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
