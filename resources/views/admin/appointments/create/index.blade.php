@extends('layouts.main')

@section('title', 'Adicionar Médico')
@section('page-title', 'Adicionar Médico')

@section('content')

<div class="app-body">

    <div class="row gx-3">
        <div class="col-xl-12">

            <div class="card">
                <div class="card-body">

                    <form action="{{ route('doctors.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="custom-tabs-container">

                            {{-- NAVEGAÇÃO DOS SEPARADORES --}}
                            <ul class="nav nav-tabs" id="doctorTabs" role="tablist">

                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active"
                                        id="personal-tab"
                                        data-bs-toggle="tab"
                                        data-bs-target="#personal"
                                        type="button"
                                        role="tab">
                                        <i class="ri-briefcase-4-line me-1"></i>
                                        Consulta
                                    </button>
                                </li>

                                <li class="nav-item" role="presentation">
                                    <button class="nav-link"
                                        id="profile-tab"
                                        data-bs-toggle="tab"
                                        data-bs-target="#profile"
                                        type="button"
                                        role="tab">
                                        <i class="ri-account-pin-circle-line me-1"></i>
                                        Dados da Triagem
                                    </button>
                                </li>



                            </ul>

                            {{-- CONTEÚDO DOS SEPARADORES --}}
                            <div class="tab-content pt-4">

                                {{-- DADOS PESSOAIS --}}
                                <div class="tab-pane fade show active"
                                    id="personal"
                                    role="tabpanel">



                                    <form action="{{ route('appointments.store') }}" method="POST">
                                        @csrf

                                        <div class="row gx-3">

                                            {{-- Nome do Paciente --}}
                                            <div class="col-xxl-3 col-lg-4 col-sm-6">
                                                <div class="mb-3 position-relative">

                                                    <label for="patient_search" class="form-label">
                                                        Nome do Paciente
                                                    </label>

                                                    <input
                                                        type="text"
                                                        id="patient_search"
                                                        class="form-control"
                                                        placeholder="Pesquisar paciente pelo nome..."
                                                        autocomplete="off">

                                                    <input
                                                        type="hidden"
                                                        name="patient_id"
                                                        id="patient_id"
                                                        value="">

                                                    <div
                                                        id="patient_results"
                                                        class="list-group position-absolute w-100 shadow"
                                                        style="z-index: 1000; display: none;">
                                                    </div>

                                                </div>
                                            </div>

                                            {{-- Médico --}}
                                            <div class="col-xxl-3 col-lg-4 col-sm-6">
                                                <div class="mb-3">

                                                    <label for="doctor" class="form-label">
                                                        Médico
                                                    </label>

                                                    <input
                                                        type="text"
                                                        name="doctor"
                                                        id="doctor"
                                                        class="form-control"
                                                        value="">

                                                </div>
                                            </div>

                                            {{-- Enfermeiro Responsável --}}
                                            <div class="col-xxl-3 col-lg-4 col-sm-6">
                                                <div class="mb-3">

                                                    <label for="nurse" class="form-label">
                                                        Enfermeiro Responsável
                                                    </label>

                                                    <input
                                                        type="text"
                                                        name="nurse"
                                                        id="nurse"
                                                        class="form-control"
                                                        value="">

                                                </div>
                                            </div>

                                            {{-- Observação da Consulta --}}
                                            <div class="col-sm-12">
                                                <div class="mb-3">

                                                    <label for="message" class="form-label">
                                                        Observação da Consulta
                                                    </label>

                                                    <textarea
                                                        name="message"
                                                        id="message"
                                                        class="form-control"
                                                        rows="3"
                                                        placeholder="Descreva o problema de saúde do paciente">{{ old('message') }}</textarea>

                                                </div>
                                            </div>
                                        </div>
                                    </form>


                                </div>

                                {{-- PERFIL E BIOGRAFIA --}}
                                <div class="tab-pane fade" id="profile" role="tabpanel">

                                    <form action="" method="POST">
                                        @csrf

                                        {{-- Identificação do Paciente --}}
                                        <div class="mb-4">


                                        </div>



                                        {{-- Sinais Vitais --}}
                                        <div class="mb-4">



                                            <div class="row gx-3">

                                                <div class="col-xxl-3 col-lg-4 col-sm-6">
                                                    <div class="mb-3">
                                                        <label for="temperature" class="form-label">
                                                            Temperatura (°C)
                                                        </label>

                                                        <input type="number" step="0.1"
                                                            name="temperature"
                                                            id="temperature"
                                                            class="form-control"
                                                            placeholder="Ex.: 36.5"
                                                            value="">
                                                    </div>
                                                </div>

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
                                                            value="">
                                                    </div>
                                                </div>





                                                <div class="col-xxl-3 col-lg-4 col-sm-6">
                                                    <div class="mb-3">
                                                        <label for="height" class="form-label">
                                                            Altura (cm)
                                                        </label>

                                                        <input type="number" step="0.1"
                                                            name="height"
                                                            id="height"
                                                            class="form-control"
                                                            placeholder="Ex.: 170"
                                                            value="">
                                                    </div>

                                                </div>

                                                <div class="col-xxl-3 col-lg-4 col-sm-6">
                                                    <div class="mb-3">
                                                        <label for="weight" class="form-label">
                                                            Peso (kg)
                                                        </label>

                                                        <input type="number" step="0.1"
                                                            name="weight"
                                                            id="weight"
                                                            class="form-control"
                                                            placeholder="Ex.: 70"
                                                            value="">
                                                    </div>


                                                </div>

                                                {{-- Responsável pela Triagem --}}
                                                <div class="col-xxl-4 col-lg-4 col-sm-6">
                                                    <div class="mb-3">
                                                        <label for="professional_name" class="form-label">
                                                            Enfermeiro / Técnico Responsável
                                                        </label>

                                                        <input type="text"
                                                            name="professional_name"
                                                            id="professional_name"
                                                            class="form-control"
                                                            placeholder="Nome do profissional"
                                                            value="">
                                                    </div>
                                                </div>
                                            </div>
                                    </form>
                                </div>



                            </div>
                        </div>

                        {{-- ACÇÕES --}}
                        <div class="d-flex gap-2 justify-content-end mt-4">

                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i>
                                Criar Consulta
                            </button>


                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection