
@extends('layouts.main')

@section('title', 'Lista de Especialidades')
@section('page-title', 'Gestão de Especialidades')

@section('content')

<div class="app-body">

    <div class="row gx-3">
        <div class="col-sm-12">

            <div class="card">

                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Especialidades Registadas</h5>

                    <a href="{{ route('specialties.create') }}" class="btn btn-primary">
                        <i class="ri-add-line me-1"></i>
                        Nova Especialidade
                    </a>
                </div>

                <div class="card-body">

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Pesquisa --}}
                    <form action="{{ route('specialties.index') }}" method="GET" class="mb-3">
                        <div class="col-md-5">
                            <div class="input-group">
                                <input
                                    type="text"
                                    name="search"
                                    class="form-control"
                                    placeholder="Pesquisar especialidade..."
                                    value="{{ request('search') }}">

                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-search-line"></i>
                                    Pesquisar
                                </button>
                            </div>
                        </div>
                    </form>

                    {{-- Tabela --}}
                    <div class="table-responsive">
                        <table class="table align-middle table-hover">

                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nome da Especialidade</th>
                                    <th>Descrição</th>
                                    <th class="text-center">Acções</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($specialties as $specialty)
                                    <tr>
                                        <td>{{ $specialty->id }}</td>

                                        <td>
                                            <strong>{{ $specialty->name }}</strong>
                                        </td>

                                        <td>
                                            {{ $specialty->description ?: 'Sem descrição' }}
                                        </td>

                                        <td class="text-center">

                                            <div class="d-flex justify-content-center gap-2">

                                                {{-- Botão Editar --}}
                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-warning"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editSpecialty{{ $specialty->id }}"
                                                    title="Editar">
                                                    <i class="ri-edit-line"></i>
                                                </button>

                                                {{-- Botão Eliminar --}}
                                                <form action="{{ route('specialties.destroy', $specialty->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Tens a certeza que pretendes eliminar esta especialidade?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="btn btn-sm btn-danger"
                                                            title="Eliminar">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>

                                                </form>

                                            </div>

                                        </td>
                                    </tr>

                                    {{-- Modal de edição --}}
                                    <div class="modal fade"
                                         id="editSpecialty{{ $specialty->id }}"
                                         tabindex="-1"
                                         aria-hidden="true">

                                        <div class="modal-dialog modal-dialog-centered">

                                            <div class="modal-content">

                                                <div class="modal-header">
                                                    <h5 class="modal-title">
                                                        Editar Especialidade
                                                    </h5>

                                                    <button type="button"
                                                            class="btn-close"
                                                            data-bs-dismiss="modal"
                                                            aria-label="Fechar">
                                                    </button>
                                                </div>

                                                <form action="{{ route('specialties.update', $specialty->id) }}"
                                                      method="POST">

                                                    @csrf
                                                    @method('PUT')

                                                    <div class="modal-body">

                                                        <div class="mb-3">
                                                            <label class="form-label">
                                                                Nome da Especialidade
                                                            </label>

                                                            <input
                                                                type="text"
                                                                name="name"
                                                                class="form-control"
                                                                value="{{ $specialty->name }}"
                                                                required>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label">
                                                                Observação
                                                            </label>

                                                            <textarea
                                                                name="description"
                                                                class="form-control"
                                                                rows="3"
                                                                placeholder="Descreva a especialidade">{{ $specialty->description }}</textarea>
                                                        </div>

                                                    </div>

                                                    <div class="modal-footer">

                                                        <button type="button"
                                                                class="btn btn-secondary"
                                                                data-bs-dismiss="modal">
                                                            Cancelar
                                                        </button>

                                                        <button type="submit" class="btn btn-primary">
                                                            <i class="ri-save-line me-1"></i>
                                                            Actualizar
                                                        </button>

                                                    </div>

                                                </form>

                                            </div>
                                        </div>
                                    </div>

                                @empty

                                    <tr>
                                        <td colspan="4" class="text-center py-4">
                                            Nenhuma especialidade encontrada.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>
                        </table>
                    </div>

                    {{-- Paginação --}}
                    <div class="d-flex justify-content-between align-items-center mt-3">

                        <span class="text-muted">
                            Total: {{ $specialties->total() }} especialidade(s)
                        </span>

                        {{ $specialties->links() }}

                    </div>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection
