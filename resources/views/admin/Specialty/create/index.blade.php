@extends('layouts.main')

@section('title', 'Nova Especialidade')
@section('page-title', 'Nova Especialidade')

@section('content')

<div class="app-body">
    <div class="row gx-3">
        <div class="col-sm-12">

            <div class="card">

                <div class="card-header">
                    <h5 class="card-title mb-0">Especialidade</h5>
                </div>

                <div class="card-body p-4">

                    {{-- Erros de validação --}}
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

                    <form action="{{ route('specialties.store') }}" method="POST">
                        @csrf

                        {{-- Identificação do Paciente --}}
                        <div class="mb-4">

                            <div class="row gx-3">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Nome</label>
                                        <input type="text"
                                            name="patient_name"
                                            class="form-control"
                                            value="{{ old('name') }}"
                                            placeholder="Definir Especialidade...">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="mb-3">

                                <label for="message" class="form-label">
                                    Observação 
                                </label>

                                <textarea
                                    name="message"
                                    id="message"
                                    class="form-control"
                                    rows="3"
                                    value="{{ old('description') }}"
                                    placeholder="Descreva a especialidade">{{ old('message') }}</textarea>

                            </div>
                        </div>



                        {{-- Sinais Vitais --}}
                        <div class="mb-4">






                            {{-- Botões --}}
                            <div class="d-flex gap-2 justify-content-end">

                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-save-line me-1"></i>
                                    Registar Triagem
                                </button>

                            </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection