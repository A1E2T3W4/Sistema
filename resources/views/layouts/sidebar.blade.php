
<nav id="sidebar" class="sidebar-wrapper">

    <style>
    </style>

    {{-- PERFIL --}}
    <a href="#" wire:navigate>
        <div class="sidebar-profile">

            <img src="{{ url('assets/images/user6.png') }}"
                 class="img-shadow img-3x me-3 rounded-5"
                 alt="Utilizador">

            <div class="m-0">
                <h5 class="mb-1 profile-name text-nowrap text-truncate">
                    {{ auth()->user()->name ?? 'Administrador' }}
                </h5>

                <p class="m-0 small profile-name text-nowrap text-truncate">
                    Administrador
                </p>
            </div>
        </div>
    </a>

    {{-- MENU --}}
    <div class="sidebarMenuScroll">
        <ul class="sidebar-menu">

            {{-- PAINEL --}}
            <li class="{{ request()->routeIs('dashboard') ? 'active current-page' : '' }}">
                <a href="{{ route('dashboard') }}">
                    <i class="ri-home-6-line"></i>
                    <span class="menu-text">Painel Hospitalar</span>
                </a>
            </li>

             {{-- PACIENTES --}}
            <li class="treeview {{ request()->routeIs('patients.*') ? 'active open' : '' }}">
                <a href="#!">
                    <i class="ri-heart-pulse-line"></i>
                    <span class="menu-text">Pacientes</span>
                </a>

                <ul class="treeview-menu">
                    <li>
                        <a href="{{ route('patients.index') }}" wire:navigate>
                            Lista de Pacientes
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('patients.create') }}" wire:navigate>
                            Novo Paciente
                        </a>
                    </li>
                </ul>
            </li>


             {{-- TRIAGEM --}}
            <li class="treeview {{ request()->routeIs('triage.*') ? 'active open' : '' }}">
                <a href="#!">
                    <i class="ri-stethoscope-line"></i>
                    <span class="menu-text">Triagem</span>
                </a>

                <ul class="treeview-menu">
                    <li><a href="{{ route('triage.index') }}">Lista de Triagem</a></li>
                    <li><a href="{{ route('triage.create') }}">Nova Triagem</a></li>
                </ul>
            </li>

             {{-- CONSULTAS --}}
            <li class="treeview {{ request()->routeIs('appointments.*') ? 'active open' : '' }}">
                <a href="#!">
                    <i class="ri-dossier-line"></i>
                    <span class="menu-text">Consultas</span>
                </a>

                <ul class="treeview-menu">
                    <li>
                        <a href="{{ route('appointments.index') }}" wire:navigate>
                            Lista de Consultas
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('appointments.create') }}" wire:navigate>
                             Consulta
                        </a>
                    </li>
                </ul>
            </li>


              {{-- ENFERMEIROS --}}
            <li class="treeview {{ request()->routeIs('nurses.*') ? 'active open' : '' }}">
                <a href="#!">
                    <i class="ri-stethoscope-line"></i>
                    <span class="menu-text">Enfermeiros</span>
                </a>

                <ul class="treeview-menu">
                    <li><a href="{{ route('nurses.index') }}">Lista de Enfermeiros</a></li>
                    <li><a href="{{ route('nurses.create') }}">Cadastro </a></li>
                </ul>
            </li>



            {{-- MÉDICOS --}}
            <li class="treeview {{ request()->routeIs('doctors.*') ? 'active open' : '' }}">
                <a href="#!">
                    <i class="ri-stethoscope-line"></i>
                    <span class="menu-text">Médicos</span>
                </a>

                <ul class="treeview-menu">
                    <li><a href="{{ route('doctors.index') }}">Lista de Médicos</a></li>
                    <li><a href="{{ route('doctors.create') }}">Cadastro</a></li>
                </ul>
            </li>


              {{-- Exame --}}
            <li class="treeview ">
                <a href="#!">
                   <i class="ri-dossier-line"></i>
                    <span class="menu-text">Exame</span>
                </a>

                <ul class="treeview-menu">
                    <li><a href="#">Lista de Exames</a></li>
                    <li><a href="#">Novo Exame</a></li>
                </ul>
            </li>

             <li class="treeview {{ request()->routeIs('specialty.*') ? 'active open' : '' }}">
                <a href="#!">
                    <i class="ri-stethoscope-line"></i>
                    <span class="menu-text">Especialidade</span>
                </a>

                <ul class="treeview-menu">
                    <li><a href="{{ route('specialties.index') }}">Lista de Especialidades</a></li>
                    <li><a href="{{ route('specialties.create') }}">Nova Especialidade</a></li>
                </ul>
            </li>

             {{-- Areas--}}
            <li class="treeview {{ request()->routeIs('specialties.*') ? 'active open' : '' }}">
                <a href="#!">
                    <i class="ri-building-2-line"></i>
                    <span class="menu-text">Areas</span>
                </a>

                <ul class="treeview-menu">
                     <li>
                        <a href="" wire:navigate>
                            Cadastro
                        </a>
                    </li>
                    <li>
                        <a href="" wire:navigate>
                            Especialidade
                        </a>
                    </li>
                   
                </ul>
            </li>


          
           

           

            {{-- FUNCIONÁRIOS --}}
            <li class="treeview {{ request()->routeIs('employees.*') ? 'active open' : '' }}">
                <a href="#!">
                    <i class="ri-nurse-line"></i>
                    <span class="menu-text">Funcionários</span>
                </a>

                <ul class="treeview-menu">
                    <li>
                        <a href="" wire:navigate>
                            Lista de Funcionários
                        </a>
                    </li>
                    <li>
                        <a href="" wire:navigate>
                            Novo Funcionário
                        </a>
                    </li>
                    <li>
                        <a href="" wire:navigate>
                            Presenças
                        </a>
                    </li>
                </ul>
            </li>

           
            {{-- AGENDAMENTOS --}}
            <li class="treeview {{ request()->routeIs('schedules.*') ? 'active open' : '' }}">
                <a href="#!">
                    <i class="ri-calendar-schedule-line"></i>
                    <span class="menu-text">Agendamentos</span>
                </a>

                <ul class="treeview-menu">
                    <li>
                        <a href="" wire:navigate>
                            Lista de Agendamentos
                        </a>
                    </li>
                    <li>
                        <a href="" wire:navigate>
                            Novo Agendamento
                        </a>
                    </li>
                </ul>
            </li>

           

            {{-- FINANCEIRO --}}
            <li class="treeview {{ request()->routeIs('invoices.*', 'payments.*', 'expenses.*', 'taxes.*') ? 'active open' : '' }}">
                <a href="#!">
                    <i class="ri-secure-payment-line"></i>
                    <span class="menu-text">Financeiro</span>
                </a>

                <ul class="treeview-menu">
                    <li>
                        <a href="" wire:navigate>
                            Facturas
                        </a>
                    </li>
                    <li>
                        <a href="" wire:navigate>
                            Pagamentos
                        </a>
                    </li>
                    <li>
                        <a href="" wire:navigate>
                            Despesas
                        </a>
                    </li>
                    <li>
                        <a href="" wire:navigate>
                            Impostos
                        </a>
                    </li>
                </ul>
            </li>

            {{-- ACTIVIDADES --}}
            <li class="{{ request()->routeIs('activities.index') ? 'active' : '' }}">
                <a href="">
                    <i class="ri-history-line"></i>
                    <span class="menu-text">Actividades</span>
                </a>
            </li>

            {{-- RELATÓRIOS --}}
            <li class="treeview {{ request()->routeIs('reports.*') ? 'active open' : '' }}">
                <a href="#!">
                    <i class="ri-bar-chart-line"></i>
                    <span class="menu-text">Relatórios</span>
                </a>

                <ul class="treeview-menu">
                    <li>
                        <a href="" wire:navigate>
                            Relatório de Despesas
                        </a>
                    </li>
                    <li>
                        <a href="" wire:navigate>
                            Relatório de Facturas
                        </a>
                    </li>
                </ul>
            </li>

            {{-- CONFIGURAÇÕES --}}
            <li class="treeview {{ request()->routeIs('settings.*') ? 'active open' : '' }}">
                <a href="#!">
                    <i class="ri-settings-5-line"></i>
                    <span class="menu-text">Configurações</span>
                </a>

                <ul class="treeview-menu">
                    <li>
                        <a href="">Configurações Gerais</a>
                    </li>
                    <li>
                        <a href="" wire:navigate>
                            Localização
                        </a>
                    </li>
                    <li>
                        <a href="" wire:navigate>
                            Tema
                        </a>
                    </li>
                    <li>
                        <a href="}" wire:navigate>
                            Funções e Permissões
                        </a>
                    </li>
                    <li>
                        <a href="" wire:navigate>
                            Nova Função
                        </a>
                    </li>
                    <li>
                        <a href="" wire:navigate>Email</a>
                    </li>
                    <li>
                        <a href="" wire:navigate>
                            Configurações de Facturas
                        </a>
                    </li>
                    <li>
                        <a href="" wire:navigate>
                            Notificações
                        </a>
                    </li>
                    <li>
                        <a href="" wire:navigate>
                            Palavra-passe
                        </a>
                    </li>
                </ul>
            </li>

            {{-- CALENDÁRIO --}}
            <li class="{{ request()->routeIs('calendar.index') ? 'active' : '' }}">
                <a href="" wire:navigate>
                    <i class="ri-calendar-line"></i>
                    <span class="menu-text">Calendário</span>
                </a>
            </li>

        </ul>
    </div>

    

</nav>
