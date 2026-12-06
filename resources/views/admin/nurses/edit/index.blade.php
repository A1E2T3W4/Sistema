
@extends('layouts.main')

@section('title', 'Editar Enfermeiro')
@section('page-title', 'Editar Enfermeiro')

@section('content')

<div class="app-body">

    <div class="row gx-3">
        <div class="col-xl-12">

            <div class="card">
                <div class="card-body">

                    <form action="{{ route('nurses.update', $nurse->id) }}" method="POST" enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        <div class="custom-tabs-container">

                            {{-- NAVEGAÇÃO DOS SEPARADORES --}}
                            <ul class="nav nav-tabs" id="nurseTabs" role="tablist">

                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active"
                                        data-bs-toggle="tab"
                                        data-bs-target="#personal"
                                        type="button">
                                        <i class="ri-user-line me-1"></i>
                                        Dados Pessoais
                                    </button>
                                </li>

                                <li class="nav-item" role="presentation">
                                    <button class="nav-link"
                                        data-bs-toggle="tab"
                                        data-bs-target="#professional"
                                        type="button">
                                        <i class="ri-stethoscope-line me-1"></i>
                                        Perfil Profissional
                                    </button>
                                </li>

                                <li class="nav-item" role="presentation">
                                    <button class="nav-link"
                                        data-bs-toggle="tab"
                                        data-bs-target="#account"
                                        type="button">
                                        <i class="ri-lock-password-line me-1"></i>
                                        Dados da Conta
                                    </button>
                                </li>

                            </ul>

                            {{-- CONTEÚDO DOS SEPARADORES --}}
                            <div class="tab-content pt-4">

                                {{-- DADOS PESSOAIS --}}
                                <div class="tab-pane fade show active" id="personal">

                                    <div class="row gx-3">

                                        <div class="col-xxl-3 col-lg-4 col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label">Nome</label>

                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <i class="ri-user-line"></i>
                                                    </span>

                                                    <input type="text"
                                                        name="name"
                                                        class="form-control"
                                                        value="{{ old('name', $nurse->name) }}"
                                                        placeholder="Introduza o nome"
                                                        required>
                                                </div>

                                                @error('name')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-xxl-3 col-lg-4 col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label">Data de Nascimento</label>

                                                <input type="date"
                                                    name="dateOfBirth"
                                                    class="form-control"
                                                    value="{{ old('dateOfBirth', $nurse->dateOfBirth) }}">
                                            </div>
                                        </div>

                                        <div class="col-xxl-3 col-lg-4 col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label">Género</label>

                                                <select name="gender" class="form-select">
                                                    <option value="">Seleccionar género</option>

                                                    <option value="Masculino" {{ old('gender', $nurse->gender) == 'Masculino' ? 'selected' : '' }}>
                                                        Masculino
                                                    </option>

                                                    <option value="Feminino" {{ old('gender', $nurse->gender) == 'Feminino' ? 'selected' : '' }}>
                                                        Feminino
                                                    </option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-xxl-3 col-lg-4 col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label">Identificação</label>

                                                <input type="text"
                                                    name="BI"
                                                    class="form-control"
                                                    value="{{ old('BI', $nurse->BI) }}"
                                                    placeholder="Número de identificação">
                                            </div>
                                        </div>

                                        <div class="col-xxl-3 col-lg-4 col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label">E-mail</label>

                                                <input type="email"
                                                    name="email"
                                                    class="form-control"
                                                    value="{{ old('email', $nurse->email) }}"
                                                    placeholder="exemplo@email.com">
                                            </div>
                                        </div>

                                        <div class="col-xxl-3 col-lg-4 col-sm-6">
                                            <div class="mb-3">
                                                <label class="form-label">Telefone</label>

                                                <input type="text"
                                                    id="phone"
                                                    name="phone"
                                                    class="form-control"
                                                    value="{{ old('phone', $nurse->phone) }}"
                                                    placeholder="+244 900-000-000"
                                                    maxlength="16"
                                                    inputmode="numeric"
                                                    autocomplete="tel">
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label">Morada</label>

                                                <input type="text"
                                                    name="address"
                                                    class="form-control"
                                                    value="{{ old('address', $nurse->address) }}"
                                                    placeholder="Introduza a morada completa">
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                {{-- PERFIL PROFISSIONAL --}}
                                <div class="tab-pane fade" id="professional">

                                    <div class="row gx-3">

                                        {{-- FOTOGRAFIA --}}
                                        <div class="col-lg-3 col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Fotografia do Enfermeiro</label>

                                                <div class="border rounded-3 p-3 text-center">

                                                    <img src="{{ $nurse->photo ? asset('storage/'.$nurse->photo) : asset('assets/images/user6.png') }}"
                                                        class="img-fluid rounded-circle mb-3"
                                                        style="width: 110px; height: 110px; object-fit: cover;"
                                                        alt="Fotografia do enfermeiro">

                                                    <input type="file"
                                                        name="photo"
                                                        class="form-control"
                                                        accept="image/*">
                                                </div>

                                                @error('photo')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- DADOS PROFISSIONAIS --}}
                                        <div class="col-lg-9 col-md-8">

                                            <div class="row gx-3">

                                                {{-- ESPECIALIDADE --}}
                                                <div class="col-md-6">
                                                    <div class="mb-3">

                                                        <label class="form-label">Especialidade</label>

                                                        <select name="specialty_id" class="form-select">

                                                            <option value="">
                                                                Seleccionar especialidade
                                                            </option>

                                                            @foreach($specialties as $specialty)

                                                                <option value="{{ $specialty->id }}"
                                                                    {{ old('specialty_id', $nurse->specialty_id) == $specialty->id ? 'selected' : '' }}>
                                                                    {{ $specialty->name }}
                                                                </option>

                                                            @endforeach

                                                        </select>

                                                        @error('specialty_id')
                                                            <small class="text-danger">{{ $message }}</small>
                                                        @enderror

                                                    </div>
                                                </div>

                                                {{-- INSCRIÇÃO PROFISSIONAL --}}
                                                <div class="col-md-6">
                                                    <div class="mb-3">

                                                        <label class="form-label">
                                                            Número de Inscrição Profissional
                                                        </label>

                                                        <input type="number"
                                                            name="professionalRegistration"
                                                            class="form-control"
                                                            value="{{ old('professionalRegistration', $nurse->professionalRegistration) }}"
                                                            placeholder="Número de inscrição">

                                                    </div>
                                                </div>

                                                {{-- CARGO --}}
                                                <div class="col-md-6">
                                                    <div class="mb-3">

                                                        <label class="form-label">Cargo</label>

                                                        <select name="load_id" class="form-select">

                                                            <option value="">
                                                                Seleccione um cargo
                                                            </option>

                                                            @foreach($loads as $load)

                                                                <option value="{{ $load->id }}"
                                                                    {{ old('load_id', $nurse->load_id) == $load->id ? 'selected' : '' }}>
                                                                    {{ $load->name }}
                                                                </option>

                                                            @endforeach

                                                        </select>

                                                        @error('load_id')
                                                            <small class="text-danger">{{ $message }}</small>
                                                        @enderror

                                                    </div>
                                                </div>

                                                {{-- QUALIFICAÇÃO ACADÉMICA --}}
                                                <div class="col-md-6">
                                                    <div class="mb-3">

                                                        <label class="form-label">Qualificações Académicas</label>

                                                        <select name="qualification_id" class="form-select">

                                                            <option value="">
                                                                Seleccione uma Qualificação
                                                            </option>

                                                            @foreach($Qualifications as $qualification)

                                                                <option value="{{ $qualification->id }}"
                                                                    {{ old('qualification_id', $nurse->qualification_id) == $qualification->id ? 'selected' : '' }}>
                                                                    {{ $qualification->name }}
                                                                </option>

                                                            @endforeach

                                                        </select>

                                                        @error('qualification_id')
                                                            <small class="text-danger">{{ $message }}</small>
                                                        @enderror

                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                </div>

                                {{-- DADOS DA CONTA --}}
                                <div class="tab-pane fade" id="account">

                                    <div class="alert alert-warning">
                                        Os campos de utilizador e palavra-passe ainda não estão ligados à tabela de enfermeiros.
                                        Para os guardar, será necessário adicionar as respectivas colunas e implementar a criação da conta.
                                    </div>

                                    <div class="row gx-3">

                                        <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Nome de Utilizador</label>

                                                <input type="text"
                                                    class="form-control"
                                                    placeholder="Criar nome de utilizador"
                                                    disabled>
                                            </div>
                                        </div>

                                        <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Palavra-passe</label>

                                                <input type="password"
                                                    class="form-control"
                                                    placeholder="Introduza a palavra-passe"
                                                    disabled>
                                            </div>
                                        </div>

                                        <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Confirmar Palavra-passe</label>

                                                <input type="password"
                                                    class="form-control"
                                                    placeholder="Confirme a palavra-passe"
                                                    disabled>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </div>
                        </div>

                        {{-- ACÇÕES --}}
                        <div class="d-flex gap-2 justify-content-end mt-4">

                            <a href="{{ route('nurses.index') }}" class="btn btn-secondary">
                                Cancelar
                            </a>

                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i>
                                Actualizar Enfermeiro
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection
