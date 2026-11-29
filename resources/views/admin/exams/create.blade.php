
@extends('layouts.main')

@section('title', 'Registar Exame')
@section('page-title', 'Registar Exame')

@section('content')

<div class="app-body">

    <div class="row gx-3">
        <div class="col-xl-12">

            <div class="card">

                <div class="card-header">
                    <h5 class="card-title mb-0">Exame</h5>
                </div>

                <div class="card-body">

                    <form>

                        {{-- DADOS DO EXAME --}}
                        <h6 class="mb-3">
                            <i class="ri-file-list-3-line me-1"></i>
                            Informações do Exame
                        </h6>

                        <div class="row gx-3">

                             <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Paciente</label>
                                    <input type="text" class="form-control" placeholder="Pesquisar Paciente">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Médico Solicitante</label>
                                   <input
                                    type="text"
                                    name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value=""
                                    placeholder="Medico"
                                    required
                                >
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Tipo de Exame</label>
                                    <select class="form-select">
                                        <option value="">Seleccionar exame</option>
                                        <option>Hemograma</option>
                                        <option>Glicemia</option>
                                        <option>Exame de Urina</option>
                                        <option>Exame de Fezes</option>
                                        <option>Raio-X</option>
                                        <option>Ecografia</option>
                                        <option>Electrocardiograma</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Prioridade</label>
                                    <select class="form-select">
                                        <option value="">Seleccionar prioridade</option>
                                        <option>Normal</option>
                                        <option>Urgente</option>
                                    </select>
                                </div>
                            </div>


                        </div>

                        <hr class="my-4">

                        {{-- INFORMAÇÕES CLÍNICAS --}}
                      

                        <div class="row gx-3">

                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="form-label">Diagnostico</label>
                                    <textarea class="form-control"
                                        rows="3"
                                        placeholder="Descreva o diagnostico do exame..."></textarea>
                                </div>
                            </div>

                           

                        </div>

                        {{-- ACÇÕES --}}
                        <div class="d-flex justify-content-end gap-2 mt-4">

                            <button type="button" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i>
                                Registar Exame
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection
