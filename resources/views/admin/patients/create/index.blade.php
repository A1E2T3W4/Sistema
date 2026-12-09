@extends('layouts.main')

@section('title', 'Cadastrar Paciente')
@section('page-title', 'Cadastrar Paciente')

@section('content')

<div class="app-body">
    <div class="row gx-3">
        <div class="col-12">

            <div class="card">

                <div class="card-header">
                    <h5 class="card-title mb-1">
                        <i class="ri-user-add-line me-2"></i>
                        Cadastro de Paciente
                    </h5>
                </div>

                <div class="card-body">

                    {{-- MENSAGEM DE SUCESSO --}}
                    @if(session('success'))
                    <div class="alert alert-success">
                        <i class="ri-checkbox-circle-line me-2"></i>
                        {{ session('success') }}
                    </div>
                    @endif

                    {{-- ERROS --}}
                    @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>Verifique os seguintes erros:</strong>

                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('patients.store') }}" method="POST">
                        @csrf

                        {{-- DADOS PESSOAIS --}}
                        <h6 class="mb-3">
                            <i class="ri-user-line me-2"></i>
                            Dados Pessoais
                        </h6>

                        <div class="row gx-3">

                            {{-- NOME --}}
                            <div class="col-md-12 mb-3">
                                <label class="form-label">
                                    Nome Completo *
                                </label>

                                <input type="text"
                                    name="name"
                                    class="form-control"
                                    value="{{ old('name') }}"
                                    placeholder="Digite o nome completo"
                                    required>
                            </div>

                            {{-- GÉNERO --}}
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Género</label>

                                <select name="gender" class="form-select">
                                    <option value="">Selecionar género</option>

                                    <option value="Masculino"
                                        {{ old('gender') == 'Masculino' ? 'selected' : '' }}>
                                        Masculino
                                    </option>

                                    <option value="Feminino"
                                        {{ old('gender') == 'Feminino' ? 'selected' : '' }}>
                                        Feminino
                                    </option>
                                </select>
                            </div>

                            {{-- BI --}}
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Identificação</label>
                                <input type="text"
                                    name="BI"
                                    class="form-control"
                                    value="{{ old('BI') }}"
                                    placeholder="Indentificação do paciente">
                            </div>

                            {{-- DATA DE NASCIMENTO --}}
                            <div class="col-md-4 mb-3">
                                <label class="form-label">
                                    Data de Nascimento
                                </label>

                                <input type="date"
                                    name="birthDate"
                                    class="form-control"
                                    value="{{ old('birthDate') }}">
                            </div>

                        </div>

                        <hr class="my-4">

                        {{-- CONTACTOS --}}
                        <h6 class="mb-3">
                            <i class="ri-contacts-line me-2"></i>
                            Contactos e Localização
                        </h6>

                        <div class="row gx-3">

                            {{-- TELEFONE --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Telefone</label>

                                <input type="text"
                                    name="phone"
                                    class="form-control"
                                    value="{{ old('phone') }}"
                                    placeholder="Ex: 923 000 000">
                            </div>

                            {{-- MORADA --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Morada</label>

                                <input type="text"
                                    name="address"
                                    class="form-control"
                                    value="{{ old('address') }}"
                                    placeholder="Endereço do paciente">
                            </div>

                        </div>

                        {{-- BOTÃO --}}
                        <div class="d-flex justify-content-end mt-4">

                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i>
                                Cadastrar Paciente
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>


{{-- ========================================= --}}
{{-- MODAL DO CÓDIGO DO PACIENTE --}}
{{-- ========================================= --}}

@if(session()->has('patient_code'))

<div class="modal fade"
    id="patientCodeModal"
    tabindex="-1"
    aria-labelledby="patientCodeModalLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="patientCodeModalLabel">
                    <i class="ri-checkbox-circle-line text-success me-2"></i>
                    Paciente Cadastrado
                </h5>

                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>
            </div>

            <div class="modal-body text-center">

                <div id="patientCodePrint">

                    <div class="mb-3">
                        <i class="ri-hospital-line fs-1"></i>

                        <h5 class="mt-2">
                            Identificação do Paciente
                        </h5>
                    </div>

                    <p class="text-muted mb-2">
                        Paciente
                    </p>

                    <h6 class="mb-4">
                        {{ session('patient_name') }}
                    </h6>

                    <p class="text-muted mb-2">
                        Código do Paciente
                    </p>

                    <h1 class="fw-bold text-primary"
                        style="letter-spacing: 5px;">
                        {{ session('patient_code') }}
                    </h1>

                    <p class="text-muted mt-3 mb-0">
                        Apresente este código sempre que precisar
                        de identificação no hospital.
                    </p>

                </div>

            </div>

            <div class="modal-footer justify-content-center">

                <button type="button"
                    class="btn btn-primary"
                    onclick="window.print()">

                    <i class="ri-printer-line me-1"></i>
                    Imprimir Código
                </button>

            </div>

        </div>

    </div>

</div>

@endif


{{-- ABRIR AUTOMATICAMENTE O MODAL --}}
@if(session()->has('patient_code'))

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const modalElement = document.getElementById('patientCodeModal');

        if (modalElement && window.bootstrap) {
            const modal = new bootstrap.Modal(modalElement);
            modal.show();
        }

    });
</script>

@endif


{{-- ESTILO DE IMPRESSÃO --}}
<style>
    @media print {

        body * {
            visibility: hidden !important;
        }

        #patientCodePrint,
        #patientCodePrint * {
            visibility: visible !important;
        }

        #patientCodePrint {
            position: absolute;
            top: 30px;
            left: 0;
            width: 100%;
            padding: 30px;
            text-align: center;
        }

    }
</style>

@endsection