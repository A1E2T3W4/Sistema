
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Pacientes</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            color: #222;
            margin: 30px;
        }

        .report-header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .report-header h2 {
            margin-bottom: 5px;
        }

        .report-info {
            margin-bottom: 20px;
            font-size: 13px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #eee;
        }

        .report-footer {
            margin-top: 20px;
            font-size: 12px;
            text-align: right;
        }

        .no-print {
            margin-bottom: 20px;
        }

        .no-print button,
        .no-print a {
            padding: 9px 15px;
            border: none;
            border-radius: 4px;
            text-decoration: none;
            cursor: pointer;
            margin-right: 5px;
        }

        @media print {
            body {
                margin: 10mm;
            }

            .no-print {
                display: none;
            }

            th {
                background: #eee !important;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>

    {{-- Botões fora da impressão --}}
    <div class="no-print">
        <button onclick="window.print()">Imprimir relatório</button>
    </div>

    {{-- Cabeçalho --}}
    <div class="report-header">
        <h2>RELATÓRIO DE PACIENTES</h2>
        <p>Sistema de Gestão Hospitalar</p>
    </div>

    {{-- Informações da pesquisa --}}
    <div class="report-info">

        <p>
            <strong>Data de emissão:</strong>
            {{ now()->format('d/m/Y H:i') }}
        </p>

        @if(request('search'))
            <p>
                <strong>Pesquisa:</strong>
                {{ request('search') }}
            </p>
        @endif

        @if(request('date_from') || request('date_to'))
            <p>
                <strong>Período de registo:</strong>

                {{ request('date_from')
                    ? \Carbon\Carbon::parse(request('date_from'))->format('d/m/Y')
                    : 'Sem data inicial' }}

                até

                {{ request('date_to')
                    ? \Carbon\Carbon::parse(request('date_to'))->format('d/m/Y')
                    : 'Sem data final' }}
            </p>
        @endif

        <p>
            <strong>Total de pacientes:</strong>
            {{ $patients->count() }}
        </p>

    </div>

    {{-- Tabela do relatório --}}
    <table>

        <thead>
            <tr>
                <th>Código</th>
                <th>Nome</th>
                <th>BI</th>
                <th>Data de nascimento</th>
                <th>Género</th>
                <th>Telefone</th>
                <th>Endereço</th>
                <th>Data de registo</th>
            </tr>
        </thead>

        <tbody>

            @forelse($patients as $patient)

                <tr>
                    <td>{{ $patient->patient_code ?? 'N/A' }}</td>

                    <td>{{ $patient->name }}</td>

                    <td>{{ $patient->BI ?? 'Não informado' }}</td>

                    <td>
                        {{ $patient->birthDate
                            ? \Carbon\Carbon::parse($patient->birthDate)->format('d/m/Y')
                            : 'Não informado' }}
                    </td>

                    <td>{{ $patient->gender ?? 'Não informado' }}</td>

                    <td>{{ $patient->phone ?? 'Não informado' }}</td>

                    <td>{{ $patient->address ?? 'Não informado' }}</td>

                    <td>
                        {{ $patient->created_at
                            ? $patient->created_at->format('d/m/Y')
                            : 'Não informado' }}
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="8" style="text-align:center;">
                        Nenhum paciente encontrado.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <div class="report-footer">
        Sistema de Gestão Hospitalar
    </div>

    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>

</body>
</html>
