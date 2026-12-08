
@extends('layouts.main')

@section('title', 'Ver Triagem')
@section('page-title', 'Ver Triagem')

@section('content')

<style>
    /* A ficha de impressão não aparece no módulo normal */
    #impressao-triagem {
        display: none;
    }

    @media print {

        @page {
            size: A4;
            margin: 15mm;
        }

        /* Esconde o módulo normal */
        #visualizacao-triagem {
            display: none !important;
        }

        /* Mostra a ficha de impressão */
        #impressao-triagem {
            display: block !important;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            color: #000;
            background: #fff;
            font-family: Arial, sans-serif;
        }

        #impressao-triagem h2 {
            text-align: center;
            font-size: 20px;
            margin-bottom: 5px;
        }

        #impressao-triagem .subtitulo {
            text-align: center;
            margin-bottom: 25px;
            font-size: 13px;
        }

        #impressao-triagem h4 {
            font-size: 15px;
            background: #eee;
            padding: 10px;
            margin-top: 20px;
            border: 1px solid #ccc;
        }

        #impressao-triagem ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        #impressao-triagem li {
            display: flex;
            justify-content: space-between;
            padding: 10px;
            border-bottom: 1px solid #ddd;
            font-size: 13px;
        }

        #impressao-triagem .rodape {
            margin-top: 60px;
            display: flex;
            justify-content: space-between;
            text-align: center;
            font-size: 12px;
        }

        #impressao-triagem .assinatura {
            width: 45%;
            border-top: 1px solid #000;
            padding-top: 8px;
        }
    }
</style>

{{-- ================================================== --}}
{{-- MÓDULO NORMAL DE VISUALIZAÇÃO --}}
{{-- ================================================== --}}

<div class="app-body" id="visualizacao-triagem">

    {{-- Cabeçalho --}}
    <div class="row gx-3 mb-3">
        <div class="col-sm-12">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">

                <div>
                    <h5 class="mb-1">Detalhes da Triagem</h5>
                    <p class="text-muted mb-0">
                        Consulta das informações registadas na triagem.
                    </p>
                </div>

                <span class="badge bg-primary-subtle text-primary fs-6">
                    TRI-{{ str_pad($triage->id, 4, '0', STR_PAD_LEFT) }}
                </span>

            </div>
        </div>
    </div>

    {{-- Identificação e Data --}}
    <div class="row gx-3">
        <div class="col-sm-12">
            <div class="card mb-3">

                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="ri-file-list-3-line me-2 text-primary"></i>
                        Informação da Triagem
                    </h5>
                </div>

                <div class="card-body">
                    <div class="row gx-3">

                        <div class="col-md-4 col-sm-6 mb-3">
                            <small class="text-muted d-block">N.º da Triagem</small>
                            <h6 class="mb-0">
                                TRI-{{ str_pad($triage->id, 4, '0', STR_PAD_LEFT) }}
                            </h6>
                        </div>

                        <div class="col-md-4 col-sm-6 mb-3">
                            <small class="text-muted d-block">Data da Triagem</small>
                            <h6 class="mb-0">
                                {{ $triage->triageDate
                                    ? \Carbon\Carbon::parse($triage->triageDate)->format('d/m/Y')
                                    : 'Não informado' }}
                            </h6>
                        </div>

                        <div class="col-md-4 col-sm-6 mb-3">
                            <small class="text-muted d-block">Hora da Triagem</small>
                            <h6 class="mb-0">
                                {{ $triage->triagetime ?? 'Não informado' }}
                            </h6>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Sinais Vitais --}}
    <div class="row gx-3">
        <div class="col-sm-12">
            <div class="card mb-3">

                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="ri-heart-pulse-line me-2 text-danger"></i>
                        Sinais Vitais
                    </h5>
                </div>

                <div class="card-body">
                    <div class="row gx-3">

                        <div class="col-xxl-3 col-lg-4 col-sm-6 mb-3">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted d-block">Temperatura</small>
                                <h5 class="mb-0">
                                    {{ $triage->temperature !== null ? $triage->temperature . ' °C' : 'Não informado' }}
                                </h5>
                            </div>
                        </div>

                        <div class="col-xxl-3 col-lg-4 col-sm-6 mb-3">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted d-block">Pressão Arterial</small>
                                <h5 class="mb-0">
                                    {{ $triage->bloodPressure ?? 'Não informado' }}
                                </h5>
                            </div>
                        </div>

                        <div class="col-xxl-3 col-lg-4 col-sm-6 mb-3">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted d-block">Peso</small>
                                <h5 class="mb-0">
                                    {{ $triage->weight !== null ? $triage->weight . ' kg' : 'Não informado' }}
                                </h5>
                            </div>
                        </div>

                        <div class="col-xxl-3 col-lg-4 col-sm-6 mb-3">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted d-block">Altura</small>
                                <h5 class="mb-0">
                                    {{ $triage->height !== null ? $triage->height . ' cm' : 'Não informado' }}
                                </h5>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Botões --}}
    <div class="row gx-3">
        <div class="col-sm-12">
            <div class="d-flex gap-2 justify-content-end">

                <a href="{{ route('triage.index') }}" class="btn btn-outline-secondary">
                    <i class="ri-arrow-left-line me-1"></i>
                    Voltar
                </a>

                <button type="button" class="btn btn-primary" onclick="window.print()">
                    <i class="ri-printer-line me-1"></i>
                    Imprimir Triagem
                </button>

            </div>
        </div>
    </div>

</div>

{{-- ================================================== --}}
{{-- MODELO EXCLUSIVO PARA IMPRESSÃO --}}
{{-- ================================================== --}}

<div id="impressao-triagem">

    <h2>FICHA DE TRIAGEM</h2>

    <p class="subtitulo">
        Sistema de Gestão Hospitalar
    </p>

    <hr>

    <h4>IDENTIFICAÇÃO DA TRIAGEM</h4>

    <ul>
        <li>
            <strong>Número da Triagem</strong>
            <span>TRI-{{ str_pad($triage->id, 4, '0', STR_PAD_LEFT) }}</span>
        </li>

        <li>
            <strong>Nome do Paciente</strong>
            <span>{{ $triage->name }}</span>
        </li>

        <li>
            <strong>Data da Triagem</strong>
            <span>
                {{ $triage->triageDate
                    ? \Carbon\Carbon::parse($triage->triageDate)->format('d/m/Y')
                    : 'Não informado' }}
            </span>
        </li>

        <li>
            <strong>Hora da Triagem</strong>
            <span>{{ $triage->triagetime ?? 'Não informado' }}</span>
        </li>
    </ul>

    <h4>REGISTO DOS SINAIS VITAIS</h4>

    <ul>
        <li>
            <strong>Temperatura</strong>
            <span>
                {{ $triage->temperature !== null ? $triage->temperature . ' °C' : 'Não informado' }}
            </span>
        </li>

        <li>
            <strong>Pressão Arterial</strong>
            <span>{{ $triage->bloodPressure ?? 'Não informado' }}</span>
        </li>

        <li>
            <strong>Peso</strong>
            <span>
                {{ $triage->weight !== null ? $triage->weight . ' kg' : 'Não informado' }}
            </span>
        </li>

        <li>
            <strong>Altura</strong>
            <span>
                {{ $triage->height !== null ? $triage->height . ' cm' : 'Não informado' }}
            </span>
        </li>
    </ul>

    <div class="rodape">
        <div class="assinatura">
            Responsável pela Triagem
        </div>

        <div class="assinatura">
            Assinatura
        </div>
    </div>

    <p style="text-align:center; margin-top:40px; font-size:11px;">
        Documento emitido pelo Sistema de Gestão Hospitalar.
    </p>

</div>

@endsection
