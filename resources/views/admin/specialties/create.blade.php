
@extends('layouts.main')

@section('title', 'Áreas Profissionais')
@section('page-title', 'Áreas Profissionais')

@section('content')

<div class="card" style="margin: 20px;">

    <div class="card-body">

        {{-- CABEÇALHO --}}
        <div class="page-header mb-4">
            <div class="row align-items-center">
                <div class="col">
                    <h4 class="page-title">Gestão de Áreas Profissionais</h4>
                    <p class="text-muted mb-0">
                        Gerir departamentos, especialidades, cargos e qualificações académicas.
                    </p>
                </div>
            </div>
        </div>

        {{-- NAVEGAÇÃO DOS SEPARADORES --}}
        <ul class="nav nav-tabs" id="areaTabs" role="tablist">

            {{-- DEPARTAMENTOS --}}
            <li class="nav-item" role="presentation">
                <button class="nav-link active"
                    data-bs-toggle="tab"
                    data-bs-target="#departments"
                    type="button">
                    <i class="ri-building-2-line me-1"></i>
                    Departamentos
                </button>
            </li>

            {{-- ESPECIALIDADES --}}
            <li class="nav-item" role="presentation">
                <button class="nav-link"
                    data-bs-toggle="tab"
                    data-bs-target="#specialties"
                    type="button">
                    <i class="ri-stethoscope-line me-1"></i>
                    Especialidades
                </button>
            </li>

            {{-- CARGOS --}}
            <li class="nav-item" role="presentation">
                <button class="nav-link"
                    data-bs-toggle="tab"
                    data-bs-target="#positions"
                    type="button">
                    <i class="ri-briefcase-3-line me-1"></i>
                    Cargos
                </button>
            </li>

            {{-- QUALIFICAÇÕES --}}
            <li class="nav-item" role="presentation">
                <button class="nav-link"
                    data-bs-toggle="tab"
                    data-bs-target="#qualifications"
                    type="button">
                    <i class="ri-graduation-cap-line me-1"></i>
                    Qualificações Académicas
                </button>
            </li>

        </ul>


        {{-- CONTEÚDO DOS SEPARADORES --}}
        <div class="tab-content pt-4" id="areaTabsContent">


            

            <div class="tab-pane fade show active"
                id="departments"
                role="tabpanel">

                <h5 class="mb-4">Adicionar Departamento</h5>

                <form action="{{ route('departments.store') }}" method="POST">
                    @csrf

                    <div class="form-group mb-3">
                        <label>Nome do Departamento <span class="text-danger">*</span></label>

                        <input type="text"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="Digite o nome do departamento"
                            value="{{ old('name') }}"
                            required>

                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label>Descrição</label>

                        <textarea name="description"
                            rows="4"
                            class="form-control"
                            placeholder="Digite a descrição do departamento">{{ old('description') }}</textarea>
                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save me-1"></i>
                            Criar Departamento
                        </button>
                    </div>

                </form>
            </div>


         

            <div class="tab-pane fade"
                id="specialties"
                role="tabpanel">

                <h5 class="mb-4">Adicionar Especialidade</h5>

                <form action="{{ route('specialties.store') }}" method="POST">
                    @csrf

                 

                    <div class="form-group mb-3">
                        <label>Nome da Especialidade <span class="text-danger">*</span></label>

                        <input type="text"
                            name="name"
                            class="form-control"
                            placeholder="Digite o nome da especialidade"
                            value="{{ old('name') }}"
                            required>
                    </div>

                    <div class="form-group mb-3">
                        <label>Descrição</label>

                        <textarea name="description"
                            rows="4"
                            class="form-control"
                            placeholder="Digite a descrição da especialidade">{{ old('description') }}</textarea>
                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save me-1"></i>
                            Criar Especialidade
                        </button>
                    </div>

                </form>
            </div>


            {{-- ========================================= --}}
            {{-- 3. CARGOS --}}
            {{-- ========================================= --}}

            <div class="tab-pane fade"
                id="positions"
                role="tabpanel">

                <h5 class="mb-4">Adicionar Cargo</h5>

                <form action="{{ route('positions.store') }}" method="POST">
                    @csrf

                    <div class="form-group mb-3">
                        <label>Nome do Cargo <span class="text-danger">*</span></label>

                        <input type="text"
                            name="name"
                            class="form-control"
                            placeholder="Digite o nome do cargo"
                            value="{{ old('name') }}"
                            required>
                    </div>

                    <div class="form-group mb-3">
                        <label>Descrição</label>

                        <textarea name="description"
                            rows="4"
                            class="form-control"
                            placeholder="Digite a descrição do cargo">{{ old('description') }}</textarea>
                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save me-1"></i>
                            Criar Cargo
                        </button>
                    </div>

                </form>
            </div>


            {{-- ========================================= --}}
            {{-- 4. QUALIFICAÇÕES ACADÉMICAS --}}
            {{-- ========================================= --}}

            <div class="tab-pane fade"
                id="qualifications"
                role="tabpanel">

                <h5 class="mb-4">Adicionar Qualificação Académica</h5>

                <form action="{{ route('qualifications.store') }}" method="POST">
                    @csrf

                    <div class="form-group mb-3">
                        <label>Qualificação Académica <span class="text-danger">*</span></label>

                        <input type="text"
                            name="name"
                            class="form-control"
                            placeholder="Ex.: Licenciatura em Medicina"
                            value="{{ old('name') }}"
                            required>
                    </div>

                    <div class="form-group mb-3">
                        <label>Descrição</label>

                        <textarea name="description"
                            rows="4"
                            class="form-control"
                            placeholder="Digite a descrição da qualificação">{{ old('description') }}</textarea>
                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save me-1"></i>
                            Criar Qualificação
                        </button>
                    </div>

                </form>
            </div>

        </div>

    </div>
</div>

@endsection
