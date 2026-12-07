@extends('layouts.main')

@section('title', 'Gestão de Consultas')
@section('page-title', 'Gestão de Consultas')

@section('content')

<div class="app-body">
    <div class="row gx-3">
        <div class="col-xl-12">

            <div class="card">
                <div class="card-body">

                    {{-- MENSAGEM DE SUCESSO --}}
                    @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                    @endif

                    {{-- ERROS --}}
                    @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>Verifica os seguintes erros:</strong>

                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    {{-- SEPARADORES --}}
                    <ul class="nav nav-tabs" id="appointmentTabs" role="tablist">

                        <li class="nav-item" role="presentation">
                            <button class="nav-link active"
                                id="consultation-tab"
                                data-bs-toggle="tab"
                                data-bs-target="#consultation"
                                type="button"
                                role="tab">

                                <i class="ri-stethoscope-line me-1"></i>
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

                        <li class="nav-item" role="presentation">
                            <button class="nav-link"
                                id="reschedule-tab"
                                data-bs-toggle="tab"
                                data-bs-target="#reschedule"
                                type="button"
                                role="tab">

                                <i class="ri-calendar-event-line me-1"></i>
                                Remarcar Consulta
                            </button>
                        </li>

                    </ul>

                    <div class="tab-content pt-4">

                        {{-- ================================================== --}}
                        {{-- NOVA CONSULTA --}}
                        {{-- ================================================== --}}

                        <div class="tab-pane fade show active"
                            id="consultation"
                            role="tabpanel">

                            {{-- PESQUISAR PACIENTE --}}
                            <form action="{{ route('appointments.searchPatient') }}"
                                method="GET">

                                <div class="row gx-3">

                                    <div class="col-md-6">
                                        <div class="mb-3">

                                            <label for="patient_search" class="form-label">
                                                Pesquisar Paciente
                                            </label>

                                            <div class="input-group">

                                                <input type="text"
                                                    name="name"
                                                    class="form-control"
                                                    placeholder="Digite o nome ou ID do paciente"
                                                    value="{{ request('name') }}">

                                                <button type="submit" class="btn btn-primary">
                                                    <i class="ri-search-line me-1"></i>
                                                    Pesquisar
                                                </button>

                                            </div>

                                            {{-- RESULTADO DA PESQUISA --}}
                                            @if(request()->has('name'))

                                            @if(isset($patient) && $patient)

                                            <div class="alert alert-success mt-3 mb-0">
                                                <i class="ri-checkbox-circle-line me-1"></i>

                                                Paciente encontrado:
                                                <strong>{{ $patient->name }}</strong>
                                            </div>

                                            @else

                                            <div class="alert alert-danger mt-3 mb-0">
                                                <i class="ri-close-circle-line me-1"></i>
                                                Paciente não encontrado!
                                            </div>

                                            @endif

                                            @endif

                                        </div>
                                    </div>

                                </div>

                            </form>

                            {{-- REGISTAR CONSULTA --}}
                            <form action="{{ route('appointments.store') }}"
                                method="POST">

                                @csrf

                                {{-- ID DO PACIENTE --}}
                                @if(isset($patient) && $patient)

                                <input type="hidden"
                                    name="patient_id"
                                    value="{{ $patient->id }}">

                                @endif

                                <h5 class="mb-3 mt-3">
                                    Informações da Consulta
                                </h5>

                                <div class="row gx-3">

                                    {{-- PACIENTE --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">

                                            <label class="form-label">
                                                Paciente
                                            </label>

                                            <input type="text"
                                                class="form-control"
                                                value="{{ $patient->name ?? '' }}"
                                                placeholder="Pesquise primeiro o paciente"
                                                readonly>

                                        </div>
                                    </div>

                                    {{-- MÉDICO RESPONSÁVEL --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">

                                            <label class="form-label">
                                                Médico Responsável
                                            </label>

                                            <input type="text"
                                                class="form-control"
                                                value="{{ $doctor->name ?? '' }}"
                                                placeholder="Médico não definido"
                                                readonly>

                                            @if(isset($doctor) && $doctor)
                                            <input type="hidden"
                                                name="doctor_id"
                                                value="{{ $doctor->id }}">
                                            @endif

                                        </div>
                                    </div>

                                    {{-- ESPECIALIDADE --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">

                                            <label for="specialty_id" class="form-label">
                                                Especialidade
                                            </label>

                                            <select name="specialty_id"
                                                id="specialty_id"
                                                class="form-select"
                                                required>

                                                <option value="">
                                                    Seleccionar especialidade
                                                </option>

                                                @foreach($specialties as $specialty)

                                                <option value="{{ $specialty->id }}"
                                                    {{ old('specialty_id') == $specialty->id ? 'selected' : '' }}>

                                                    {{ $specialty->name }}

                                                </option>

                                                @endforeach

                                            </select>

                                        </div>
                                    </div>

                                  

                                    

                                    {{-- OBSERVAÇÃO --}}
                                    <div class="col-12">
                                        <div class="mb-3">

                                            <label for="message" class="form-label">
                                                Observação da Consulta
                                            </label>

                                            <textarea name="message"
                                                id="message"
                                                class="form-control"
                                                rows="3"
                                                placeholder="Descreva o motivo da consulta">{{ old('message') }}</textarea>

                                        </div>
                                    </div>

                                </div>

                                <input type="hidden" name="status" value="Agendada">

                                {{-- BOTÃO REGISTAR --}}
                                <div class="d-flex justify-content-end mt-3">

                                    <button type="submit"
                                        class="btn btn-primary"
                                        {{ !isset($patient) || !$patient || !isset($doctor) || !$doctor ? 'disabled' : '' }}>

                                        <i class="ri-save-line me-1"></i>
                                        Registar Consulta

                                    </button>

                                </div>

                            </form>

                        </div>





                        {{-- ================================================== --}}
                        {{-- DADOS DA TRIAGEM --}}
                        {{-- ================================================== --}}

                        <div class="tab-pane fade"
                            id="triage"
                            role="tabpanel">

                            <h5 class="mb-3">
                                Dados da Triagem do Paciente
                            </h5>

                            @if(isset($patient) && $patient)

                            <div class="alert alert-success mb-3">
                                <i class="ri-user-line me-1"></i>
                                Paciente:
                                <strong>{{ $patient->name }}</strong>
                                <span class="ms-2">ID: {{ $patient->id }}</span>
                            </div>

                            @if(isset($triage) && $triage)

                            <div class="alert alert-info">
                                <i class="ri-heart-pulse-line me-1"></i>
                                Última triagem registada:
                                {{ $triage->triageDate ?? 'Data não disponível' }}
                            </div>

                            <div class="row gx-3">

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Temperatura (°C)</label>
                                    <input type="text"
                                        class="form-control"
                                        value="{{ $triage->temperature ?? 'Não registada' }}"
                                        readonly>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Pressão Arterial (mmHg)</label>
                                    <input type="text"
                                        class="form-control"
                                        value="{{ $triage->bloodPressure ?? 'Não registada' }}"
                                        readonly>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Altura (cm)</label>
                                    <input type="text"
                                        class="form-control"
                                        value="{{ $triage->height ?? 'Não registada' }}"
                                        readonly>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Peso (kg)</label>
                                    <input type="text"
                                        class="form-control"
                                        value="{{ $triage->weight ?? 'Não registado' }}"
                                        readonly>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Data da Triagem</label>
                                    <input type="text"
                                        class="form-control"
                                        value="{{ $triage->triageDate ?? 'Não registada' }}"
                                        readonly>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Hora da Triagem</label>
                                    <input type="text"
                                        class="form-control"
                                        value="{{ $triage->triagetime ?? 'Não registada' }}"
                                        readonly>
                                </div>

                            </div>

                            @else

                            <div class="alert alert-warning">
                                Não foi encontrada nenhuma triagem associada ao paciente
                                com ID {{ $patient->id }}.
                            </div>

                            @endif

                            @else

                            <div class="alert alert-warning">
                                Primeiro pesquisa um paciente no separador Nova Consulta
                                para visualizar os dados da respectiva triagem.
                            </div>

                            @endif

                        </div>



                        {{-- ================================================== --}}
                        {{-- REMARCAR CONSULTA --}}
                        {{-- ================================================== --}}

                        <div class="tab-pane fade"
                            id="reschedule"
                            role="tabpanel">

                            <form action="{{ route('appointments.store') }}"
                                method="POST">

                                @csrf

                                <h5 class="mb-3">
                                    Informações da Remarcação
                                </h5>

                                <div class="row gx-3">

                                    {{-- CONSULTA ANTERIOR --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">

                                            <label for="previous_appointment_id"
                                                class="form-label">
                                                Consulta Anterior
                                            </label>

                                            <select name="previous_appointment_id"
                                                id="previous_appointment_id"
                                                class="form-select"
                                                required>

                                                <option value="">
                                                    Seleccionar consulta anterior
                                                </option>

                                                @foreach($appointments as $appointment)

                                                <option value="{{ $appointment->id }}">
                                                    {{ $appointment->patient->name ?? 'Paciente' }}
                                                    - {{ $appointment->appointment_date }}
                                                </option>

                                                @endforeach

                                            </select>

                                        </div>
                                    </div>

                                    {{-- PACIENTE --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">

                                            <label for="reschedule_patient_id"
                                                class="form-label">
                                                Paciente
                                            </label>

                                            <select name="patient_id"
                                                id="reschedule_patient_id"
                                                class="form-select"
                                                required>

                                                <option value="">
                                                    Seleccionar paciente
                                                </option>

                                                @foreach($patients as $item)

                                                <option value="{{ $item->id }}">
                                                    {{ $item->name }}
                                                </option>

                                                @endforeach

                                            </select>

                                        </div>
                                    </div>

                                    {{-- ESPECIALIDADE --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">

                                            <label for="reschedule_specialty_id"
                                                class="form-label">
                                                Especialidade
                                            </label>

                                            <select name="specialty_id"
                                                id="reschedule_specialty_id"
                                                class="form-select"
                                                required>

                                                <option value="">
                                                    Seleccionar especialidade
                                                </option>

                                                @foreach($specialties as $specialty)

                                                <option value="{{ $specialty->id }}">
                                                    {{ $specialty->name }}
                                                </option>

                                                @endforeach

                                            </select>

                                        </div>
                                    </div>

                                    {{-- MÉDICO --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">

                                            <label for="reschedule_doctor_id"
                                                class="form-label">
                                                Médico Responsável
                                            </label>

                                            <select name="doctor_id"
                                                id="reschedule_doctor_id"
                                                class="form-select"
                                                required>

                                                <option value="">
                                                    Seleccionar médico
                                                </option>

                                                @foreach($doctors as $item)

                                                <option value="{{ $item->id }}">
                                                    {{ $item->name }}
                                                </option>

                                                @endforeach

                                            </select>

                                        </div>
                                    </div>

                                    {{-- NOVA DATA --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">

                                            <label for="reschedule_date"
                                                class="form-label">
                                                Nova Data
                                            </label>

                                            <input type="date"
                                                name="appointment_date"
                                                id="reschedule_date"
                                                class="form-control"
                                                required>

                                        </div>
                                    </div>

                                    {{-- NOVA HORA --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">

                                            <label for="reschedule_time"
                                                class="form-label">
                                                Nova Hora
                                            </label>

                                            <input type="time"
                                                name="appointment_time"
                                                id="reschedule_time"
                                                class="form-control"
                                                required>

                                        </div>
                                    </div>

                                    {{-- MOTIVO --}}
                                    <div class="col-12">
                                        <div class="mb-3">

                                            <label for="reschedule_message"
                                                class="form-label">
                                                Motivo da Remarcação
                                            </label>

                                            <textarea name="message"
                                                id="reschedule_message"
                                                class="form-control"
                                                rows="3"
                                                placeholder="Explique o motivo da remarcação"
                                                required></textarea>

                                        </div>
                                    </div>

                                </div>

                                <input type="hidden"
                                    name="status"
                                    value="Agendada">

                                <div class="d-flex justify-content-end mt-3">

                                    <button type="submit" class="btn btn-warning">
                                        <i class="ri-calendar-check-line me-1"></i>
                                        Remarcar Consulta
                                    </button>

                                </div>

                            </form>

                        </div>

                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection