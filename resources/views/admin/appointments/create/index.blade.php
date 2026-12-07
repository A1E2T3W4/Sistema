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



                        <div class="tab-pane fade show active"
                            id="consultation"
                            role="tabpanel">




                            <div class="tab-pane fade show active"
                                id="consultation"
                                role="tabpanel">

                                {{-- FORMULÁRIO DE PESQUISA --}}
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
                                                        id="patient_search"
                                                        class="form-control"
                                                        placeholder="Digite o nome do paciente..."
                                                        value="{{ request('name') }}"
                                                        required >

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


                                {{-- FORMULÁRIO DE REGISTO DA CONSULTA --}}
                                <form action="{{ route('appointments.store') }}"
                                    method="POST">

                                    @csrf

                                    {{-- ID DO PACIENTE ENCONTRADO --}}
                                    @if(isset($patient) && $patient)

                                    <input type="hidden"
                                        name="patient_id"
                                        value="{{ $patient->id }}">

                                    @endif

                                    <h5 class="mb-3 mt-3">Informações da Consulta</h5>

                                    <div class="row gx-3">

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


                                        {{-- MÉDICO --}}
                                        <div class="col-md-6">
                                            <div class="mb-3">

                                                <label for="doctor_id" class="form-label">
                                                    Médico Responsável
                                                </label>

                                                <select name="doctor_id"
                                                    id="doctor_id"
                                                    class="form-select"
                                                    required>

                                                    <option value="">
                                                        Seleccionar médico
                                                    </option>

                                                    @foreach($doctors as $doctor)

                                                    <option value="{{ $doctor->id }}"
                                                        {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>

                                                        {{ $doctor->name }}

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


                                    {{-- BOTÃO REGISTAR --}}
                                    <div class="d-flex justify-content-end mt-3">

                                        <button type="submit"
                                            class="btn btn-primary"
                                            @if(!isset($patient) || !$patient) disabled @endif>

                                            <i class="ri-save-line me-1"></i>
                                            Registar Consulta

                                        </button>

                                    </div>

                                </form>

                            </div>


                        </div>




                        <div class="tab-pane fade"
                            id="triage"
                            role="tabpanel">

                            <form action="{{ route('triage.store') }}"
                                method="POST">

                                @csrf

                                <h5 class="mb-3">Registo dos Sinais Vitais</h5>

                                <div class="row gx-3">

                                    {{-- PACIENTE --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">

                                            <label for="triage_patient" class="form-label">
                                                Paciente
                                            </label>

                                            <select name="name"
                                                id="triage_patient"
                                                class="form-select"
                                                required>

                                                <option value="">
                                                    Seleccionar paciente
                                                </option>

                                                @foreach($patients as $patient)
                                                <option value="{{ $patient->name }}"
                                                    {{ old('name') == $patient->name ? 'selected' : '' }}>

                                                    {{ $patient->name }}

                                                </option>
                                                @endforeach

                                            </select>

                                        </div>
                                    </div>

                                    {{-- TEMPERATURA --}}
                                    <div class="col-md-6">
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
                                                value="{{ old('temperature') }}">

                                        </div>
                                    </div>

                                    {{-- PRESSÃO ARTERIAL --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">

                                            <label for="bloodPressure" class="form-label">
                                                Pressão Arterial (mmHg)
                                            </label>

                                            <input type="text"
                                                name="bloodPressure"
                                                id="bloodPressure"
                                                class="form-control"
                                                placeholder="Ex.: 120/80"
                                                value="{{ old('bloodPressure') }}">

                                        </div>
                                    </div>

                                    {{-- ALTURA --}}
                                    <div class="col-md-6">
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
                                                value="{{ old('height') }}">

                                        </div>
                                    </div>

                                    {{-- PESO --}}
                                    <div class="col-md-6">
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
                                                value="{{ old('weight') }}">

                                        </div>
                                    </div>

                                     {{-- ENFERMEIRO --}}
                                        <div class="col-md-6">
                                            <div class="mb-3">

                                                <label for="nurse" class="form-label">
                                                    Enfermeiro Responsável
                                                </label>

                                                <input type="text"
                                                    name="nurse"
                                                    id="nurse"
                                                    class="form-control"
                                                    value="{{ old('nurse') }}"
                                                    placeholder="Nome do enfermeiro">

                                            </div>
                                        </div>

                                </div>

                                <div class="d-flex justify-content-end mt-3">

                                    <button type="submit" class="btn btn-primary">
                                        <i class="ri-save-line me-1"></i>
                                        Registar Triagem
                                    </button>

                                </div>

                            </form>

                        </div>


                      {{-- REMARCAR CONSULTA --}}

                        <div class="tab-pane fade"
                            id="reschedule"
                            role="tabpanel">

                            <form action="{{ route('appointments.store') }}"
                                method="POST">

                                @csrf

                                <h5 class="mb-3">Informações da Remarcação</h5>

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
                                                    -
                                                    {{ $appointment->appointment_date }}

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

                                                @foreach($patients as $patient)
                                                <option value="{{ $patient->id }}">

                                                    {{ $patient->name }}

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

                                                @foreach($doctors as $doctor)
                                                <option value="{{ $doctor->id }}">

                                                    {{ $doctor->name }}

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

                                <input type="hidden" name="status" value="Agendada">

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