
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

                        <div class="mb-3">
                            <label for="name" class="form-label">Nome da Especialidade</label>

                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-control"
                                value="{{ old('name') }}"
                                placeholder="Definir especialidade..."
                                required>
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label">
                                Observação
                            </label>

                            <textarea
                                name="description"
                                id="description"
                                class="form-control"
                                rows="3"
                                placeholder="Descreva a especialidade">{{ old('description') }}</textarea>
                        </div>

                        <div class="d-flex gap-2 justify-content-end">

                            <a href="{{ route('specialties.index') }}"
                               class="btn btn-secondary">
                                Cancelar
                            </a>

                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i>
                                Registar Especialidade
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
