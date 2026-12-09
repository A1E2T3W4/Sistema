
@extends('layouts.main')

@section('title', 'Lista de Pacientes')
@section('page-title', 'Lista de Pacientes')

@section('content')

<div class="row gx-3" style="margin: 20px;">
    <div class="col-sm-12">

        <div class="card">

            {{-- Cabeçalho --}}
            <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">

                <h5 class="card-title mb-0">
                    <i class="ri-group-line me-2"></i>
                    Lista de Pacientes
                </h5>

                <a href="{{ route('patients.create') }}" class="btn btn-primary">
                    <i class="ri-add-line me-1"></i>
                    Novo Paciente
                </a>

            </div>

            <div class="card-body">

                {{-- Mensagem de sucesso --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}

                        <button type="button" class="btn-close"
                            data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- Pesquisa e filtros --}}
                <form action="{{ route('patients.index') }}" method="GET">

                    <div class="row g-3 mb-3">

                        {{-- Pesquisa geral --}}
                        <div class="col-md-5">
                            <label class="form-label">Pesquisar pacientes</label>

                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="Nome, código, BI, telefone, endereço..."
                                value="{{ request('search') }}">
                        </div>

                        {{-- Data inicial --}}
                        <div class="col-md-3">
                            <label class="form-label">Registado desde</label>

                            <input
                                type="date"
                                name="date_from"
                                class="form-control"
                                value="{{ request('date_from') }}"
                                min="2000-01-01">
                        </div>

                        {{-- Data final --}}
                        <div class="col-md-3">
                            <label class="form-label">Registado até</label>

                            <input
                                type="date"
                                name="date_to"
                                class="form-control"
                                value="{{ request('date_to') }}">
                        </div>

                        {{-- Botões --}}
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100"
                                title="Pesquisar">
                                <i class="ri-search-line"></i>
                            </button>
                        </div>

                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">

                        <a href="{{ route('patients.index') }}"
                           class="btn btn-outline-secondary btn-sm">
                            <i class="ri-refresh-line me-1"></i>
                            Limpar filtros
                        </a>

                        <a href="{{ route('patients.report', request()->query()) }}"
                           target="_blank"
                           class="btn btn-outline-danger btn-sm">
                            <i class="ri-printer-line me-1"></i>
                            Imprimir relatório
                        </a>

                    </div>

                </form>

                {{-- Tabela --}}
                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Nome</th>
                                <th>BI</th>
                                <th>Idade</th>
                                <th>Género</th>
                                <th>Telefone</th>
                                <th>Endereço</th>
                                <th>Registo</th>
                                <th class="text-center">Acções</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($patients as $patient)

                                <tr>

                                    {{-- Código --}}
                                    <td>
                                        <span class="badge bg-light text-dark">
                                            {{ $patient->patient_code ?? 'N/A' }}
                                        </span>
                                    </td>

                                    {{-- Nome --}}
                                    <td>
                                        <span class="fw-medium">
                                            {{ $patient->name }}
                                        </span>
                                    </td>

                                    {{-- BI --}}
                                    <td>
                                        {{ $patient->BI ?? 'Não informado' }}
                                    </td>

                                    {{-- Idade --}}
                                    <td>
                                        @if($patient->birthDate)
                                            {{ \Carbon\Carbon::parse($patient->birthDate)->age }} 
                                        @else
                                            Não informado
                                        @endif
                                    </td>

                                    {{-- Género --}}
                                    <td>
                                        {{ $patient->gender ?? 'Não informado' }}
                                    </td>

                                    {{-- Telefone --}}
                                    <td>
                                        {{ $patient->phone ?? 'Não informado' }}
                                    </td>

                                    {{-- Endereço --}}
                                    <td>
                                        {{ $patient->address ?? 'Não informado' }}
                                    </td>

                                    {{-- Data de registo --}}
                                    <td>
                                        {{ $patient->created_at
                                            ? $patient->created_at->format('d/m/Y')
                                            : 'Não informado' }}
                                    </td>

                                    {{-- Acções --}}
                                    <td class="text-center">

                                        <div class="dropdown">

                                            <button
                                                class="btn btn-light btn-sm"
                                                type="button"
                                                data-bs-toggle="dropdown"
                                                aria-expanded="false">

                                                <i class="ri-more-2-fill fs-5"></i>

                                            </button>

                                            <ul class="dropdown-menu dropdown-menu-end">

                                                <li>
                                                    <a class="dropdown-item"
                                                       href="{{ route('patients.show', $patient->id) }}">
                                                        <i class="ri-eye-line me-2"></i>
                                                        Visualizar
                                                    </a>
                                                </li>

                                                <li>
                                                    <a class="dropdown-item"
                                                       href="{{ route('patients.edit', $patient->id) }}">
                                                        <i class="ri-edit-line me-2"></i>
                                                        Editar
                                                    </a>
                                                </li>

                                                <li>
                                                    <hr class="dropdown-divider">
                                                </li>

                                                <li>
                                                    <form action="{{ route('patients.destroy', $patient->id) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Tens a certeza que desejas eliminar este paciente?')">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit" class="dropdown-item text-danger">
                                                            <i class="ri-delete-bin-line me-2"></i>
                                                            Eliminar
                                                        </button>

                                                    </form>
                                                </li>

                                            </ul>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="9" class="text-center py-5">

                                        <i class="ri-user-search-line fs-1 text-muted"></i>

                                        <p class="text-muted mt-2 mb-0">
                                            Nenhum paciente encontrado.
                                        </p>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                {{-- Paginação --}}
                @if($patients->total() > 0)

                    <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 mt-3 pt-3 border-top">

                        <div class="text-muted small">
                            A mostrar
                            <strong>{{ $patients->firstItem() }}</strong>
                            a
                            <strong>{{ $patients->lastItem() }}</strong>
                            de
                            <strong>{{ $patients->total() }}</strong>
                            pacientes
                        </div>

                        <div>
                            {{ $patients->links('pagination::bootstrap-5') }}
                        </div>

                    </div>

                @endif

            </div>

        </div>

    </div>
</div>

@endsection
