<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SusAtende')</title>
    <meta name="description" content="@yield('description', 'Sistema de Telecuidado - Conectando pacientes e profissionais')">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    
    <!-- Web App Manifest -->
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    
    <!-- PWA Meta Tags -->
    <meta name="theme-color" content="#2563eb">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="SusAtende">
    <meta name="msapplication-TileColor" content="#2563eb">
    <meta name="msapplication-config" content="{{ asset('browserconfig.xml') }}">
    
    <!-- Apple Touch Icons -->
    <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('icons/icon-152x152.svg') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('icons/icon-180x180.svg') }}">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body>
    <!-- Header (oculto na página home) -->
    @unless(request()->routeIs('welcome'))
    <header class="header" id="header">
        <div class="header-content">
            <a href="{{ route('welcome') }}" class="header-logo">
                🏥 SusAtende
            </a>

            <nav class="header-nav">
                <a href="{{ route('welcome') }}#servicos">Serviços</a>
                <a href="{{ route('welcome') }}#sobre">Sobre</a>
                <a href="{{ route('welcome') }}#contato">Contato</a>
            </nav>

            <div class="header-buttons">
                @auth
                @if(auth()->user()->isAdministrador())
                    @unless(request()->routeIs('admin.painel'))
                    <a href="{{ route('admin.painel') }}" class="header-btn header-btn-solid">Painel</a>
                    @endunless
                @elseif(auth()->user()->isProfissional())
                    @unless(request()->routeIs('profissional.painel'))
                    <a href="{{ route('profissional.painel') }}" class="header-btn header-btn-solid">Painel</a>
                    @endunless
                @else
                    @unless(request()->routeIs('paciente.painel'))
                    <a href="{{ route('paciente.painel') }}" class="header-btn header-btn-solid">Painel</a>
                    @endunless
                @endif
                @else
                @endauth
            </div>

            @unless(request()->routeIs('welcome') || request()->routeIs('login') || request()->routeIs('register') || request()->routeIs('password.*') || request()->routeIs('verification.*'))
            <button class="mobile-menu-toggle">
                ☰
            </button>
            @endunless
        </div>
    </header>
    @endunless

    <div class="main-container {{ request()->routeIs('welcome') ? 'welcome-page' : '' }}">
        @auth
        @unless(request()->routeIs('welcome') || request()->routeIs('login') || request()->routeIs('register') || request()->routeIs('password.*') || request()->routeIs('verification.*'))
        <!-- Menu Lateral -->
        <aside class="sidebar" role="navigation" aria-label="Menu principal">
            <nav class="nav-menu">
                
                @if(Auth::user()->isAdministrador())
                <a href="{{ route('admin.painel') }}" class="nav-link {{ request()->routeIs('admin.painel') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Painel</span>
                </a>

                <!-- Botão de Notificações (comum para todos os usuários) -->
                <a href="{{ route('notificacoes.index') }}" class="nav-link notification-link {{ request()->routeIs('notificacoes.*') ? 'active' : '' }}" id="notificationButton">
                    <i class="fas fa-bell"></i>
                    <span>Notificações</span>
                    <span class="notification-badge notification-badge-hidden" id="notificationBadge">0</span>
                </a>

                <div class="nav-section">
                    <h4 class="nav-section-title">Gestão</h4>
                    <a href="{{ route('admin.bloqueios.index') }}" class="nav-link {{ request()->routeIs('admin.bloqueios.*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-times"></i>
                        <span>Bloqueios de Agenda</span>
                    </a>
                    <a href="{{ route('admin.agenda.index') }}" class="nav-link {{ request()->routeIs('admin.agenda.*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Gerenciar Agendas</span>
                    </a>
                </div>

                <div class="nav-section">
                    <h4 class="nav-section-title">Listagens</h4>
                    <a href="{{ route('admin.profissionais.index') }}" class="nav-link {{ request()->routeIs('admin.profissionais.index') ? 'active' : '' }}">
                        <i class="fas fa-user-md"></i>
                        <span>Listar Profissionais</span>
                    </a>
                    <a href="{{ route('admin.admins.index') }}" class="nav-link {{ request()->routeIs('admin.admins.index') ? 'active' : '' }}">
                        <i class="fas fa-user-shield"></i>
                        <span>Listar Admins</span>
                    </a>
                    <a href="{{ route('admin.pacientes.index') }}" class="nav-link {{ request()->routeIs('admin.pacientes.*') ? 'active' : '' }}">
                        <i class="fas fa-users"></i>
                        <span>Listar Pacientes</span>
                    </a>
                    <a href="{{ route('admin.especialidades.index') }}" class="nav-link {{ request()->routeIs('admin.especialidades.*') ? 'active' : '' }}">
                        <i class="fas fa-stethoscope"></i>
                        <span>Especialidades</span>
                    </a>
                </div>

                <div class="nav-section">
                    <h4 class="nav-section-title">Perfil</h4>
                    <a href="{{ route('profile') }}" class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}">
                        <i class="fas fa-info-circle"></i>
                        <span>Meu Perfil</span>
                    </a>
                    <a href="{{ route('admin.profile.edit') }}" class="nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                        <i class="fas fa-edit"></i>
                        <span>Editar Perfil</span>
                    </a>
                </div>

                <!-- Botão de Logout -->
                <form action="{{ route('logout') }}" method="POST" class="nav-logout-form">
                    @csrf
                    <button type="submit" class="nav-link nav-logout" title="Sair">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Sair</span>
                    </button>
                </form>
                @elseif(Auth::user()->isProfissional())
                <a href="{{ route('profissional.painel') }}" class="nav-link {{ request()->routeIs('profissional.painel') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Painel</span>
                </a>

                <!-- Botão de Notificações (comum para todos os usuários) -->
                <a href="{{ route('notificacoes.index') }}" class="nav-link notification-link {{ request()->routeIs('notificacoes.*') ? 'active' : '' }}" id="notificationButton">
                    <i class="fas fa-bell"></i>
                    <span>Notificações</span>
                    <span class="notification-badge notification-badge-hidden" id="notificationBadge">0</span>
                </a>

                <div class="nav-section">
                    <h4 class="nav-section-title">Atendimento</h4>
                    <a href="{{ route('profissional.agenda') }}" class="nav-link {{ request()->routeIs('profissional.agenda.*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Minha Agenda</span>
                    </a>
                    <a href="{{ route('profissional.consultas') }}" class="nav-link {{ request()->routeIs('profissional.consultas') ? 'active' : '' }}">
                        <i class="fas fa-stethoscope"></i>
                        <span>Consultas</span>
                    </a>
                </div>

                <div class="nav-section">
                    <h4 class="nav-section-title">Gestão</h4>
                    <a href="{{ route('profissional.bloqueios.index') }}" class="nav-link {{ request()->routeIs('profissional.bloqueios.*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-times"></i>
                        <span>Solicitar Bloqueio</span>
                    </a>
                </div>

                <div class="nav-section">
                    <h4 class="nav-section-title">Perfil</h4>
                    <a href="{{ route('profile') }}" class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}">
                        <i class="fas fa-info-circle"></i>
                        <span>Meu Perfil</span>
                    </a>
                    <a href="{{ route('profissional.profile.edit') }}" class="nav-link {{ request()->routeIs('profissional.profile.*') ? 'active' : '' }}">
                        <i class="fas fa-edit"></i>
                        <span>Editar Perfil</span>
                    </a>
                </div>

                <!-- Botão de Logout -->
                <form action="{{ route('logout') }}" method="POST" class="nav-logout-form">
                    @csrf
                    <button type="submit" class="nav-link nav-logout" title="Sair">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Sair</span>
                    </button>
                </form>

                @elseif(Auth::user()->isPaciente())
                <a href="{{ route('paciente.painel') }}" class="nav-link {{ request()->routeIs('paciente.painel') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Painel</span>
                </a>

                <!-- Botão de Notificações para Paciente -->
                <a href="{{ route('notificacoes.index') }}" class="nav-link notification-link {{ request()->routeIs('notificacoes.*') ? 'active' : '' }}" id="notificationButton">
                    <i class="fas fa-bell"></i>
                    <span>Notificações</span>
                    <span class="notification-badge notification-badge-hidden" id="notificationBadge">0</span>
                </a>

                <div class="nav-section">
                    <h4 class="nav-section-title">Atendimento</h4>
                    <a href="{{ route('paciente.historico-clinico') }}" class="nav-link {{ request()->routeIs('paciente.historico-clinico') ? 'active' : '' }}">
                        <i class="fas fa-history"></i>
                        <span>Histórico Clínico</span>
                    </a>
                    <a href="{{ route('paciente.exames') }}" class="nav-link {{ request()->routeIs('paciente.exames') ? 'active' : '' }}">
                        <i class="fas fa-file-medical"></i>
                        <span>Exames</span>
                    </a>
                    <a href="{{ route('paciente.prescricoes') }}" class="nav-link {{ request()->routeIs('paciente.prescricoes') ? 'active' : '' }}">
                        <i class="fas fa-pills"></i>
                        <span>Prescrições</span>
                    </a>
                    <a href="{{ route('paciente.consultas.agendar') }}" class="nav-link {{ request()->routeIs('paciente.consultas.agendar') ? 'active' : '' }}">
                        <i class="fas fa-calendar-plus"></i>
                        <span>Agendar Consulta</span>
                    </a>
                    <a href="{{ route('paciente.consultas.historico') }}" class="nav-link {{ request()->routeIs('paciente.consultas.historico') ? 'active' : '' }}">
                        <i class="fas fa-calendar-check"></i>
                        <span>Minhas Consultas</span>
                    </a>

                </div>

                <div class="nav-section">
                    <h4 class="nav-section-title">Perfil</h4>
                    <a href="{{ route('profile') }}" class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}">
                        <i class="fas fa-info-circle"></i>
                        <span>Meu Perfil</span>
                    </a>
                    <a href="{{ route('paciente.profile.edit') }}" class="nav-link {{ request()->routeIs('paciente.profile.*') ? 'active' : '' }}">
                        <i class="fas fa-edit"></i>
                        <span>Editar Perfil</span>
                    </a>
                </div>

                <!-- Botão de Logout -->
                <form action="{{ route('logout') }}" method="POST" class="nav-logout-form">
                    @csrf
                    <button type="submit" class="nav-link nav-logout" title="Sair">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Sair</span>
                    </button>
                </form>
                @endif
            </nav>
        </aside>
        
        <!-- Overlay para mobile -->
        <div class="mobile-overlay"></div>
        @endunless
        @endauth

        <!-- Área de Conteúdo -->
        <main class="content {{ !auth()->check() ? 'full-width' : '' }}" role="main">
            <!-- Alertas do Sistema -->
            @if(session('success'))
            <div class="alert alert-success" role="alert" aria-live="polite">
                <i class="icon-check-circle"></i>
                <span>{{ session('success') }}</span>
                <button type="button" class="alert-close" aria-label="Fechar alerta">
                    <i class="icon-times"></i>
                </button>
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-error" role="alert" aria-live="assertive">
                <i class="icon-exclamation-circle"></i>
                <span>{{ session('error') }}</span>
                <button type="button" class="alert-close" aria-label="Fechar alerta">
                    <i class="icon-times"></i>
                </button>
            </div>
            @endif

            @if(session('warning'))
            <div class="alert alert-warning" role="alert" aria-live="polite">
                <i class="icon-exclamation-triangle"></i>
                <span>{{ session('warning') }}</span>
                <button type="button" class="alert-close" aria-label="Fechar alerta">
                    <i class="icon-times"></i>
                </button>
            </div>
            @endif

            @if(session('info'))
            <div class="alert alert-info" role="alert" aria-live="polite">
                <i class="icon-info-circle"></i>
                <span>{{ session('info') }}</span>
                <button type="button" class="alert-close" aria-label="Fechar alerta">
                    <i class="icon-times"></i>
                </button>
            </div>
            @endif

            <!-- Conteúdo da Página -->
            @yield('content')
        </main>
    </div>



    @stack('scripts')
    
    <!-- Auto-hide Flash Messages -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Selecionar todas as notificações/alertas
            const alerts = document.querySelectorAll('.alert');
            
            alerts.forEach(function(alert) {
                // Adicionar funcionalidade de fechar ao clicar no botão
                const closeButton = alert.querySelector('.alert-close');
                if (closeButton) {
                    closeButton.addEventListener('click', function() {
                        hideAlert(alert);
                    });
                }
                
                // Auto-hide após 5 segundos (5000ms)
                setTimeout(function() {
                    hideAlert(alert);
                }, 5000);
            });
            
            function hideAlert(alert) {
                // Adicionar animação de fade out
                alert.style.transition = 'opacity 0.5s ease-out, transform 0.5s ease-out';
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-20px)';
                
                // Remover o elemento após a animação
                setTimeout(function() {
                    if (alert.parentNode) {
                        alert.parentNode.removeChild(alert);
                    }
                }, 500);
            }
        });
    </script>
    
    <!-- Service Worker Registration -->
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('/sw.js')
                    .then(function(registration) {
                        console.log('Service Worker registrado com sucesso:', registration.scope);
                        
                        // Verificar atualizações
                        registration.addEventListener('updatefound', function() {
                            const newWorker = registration.installing;
                            newWorker.addEventListener('statechange', function() {
                                if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
                                    // Nova versão disponível
                                    if (confirm('Nova versão disponível! Deseja atualizar?')) {
                                        newWorker.postMessage({ type: 'SKIP_WAITING' });
                                        window.location.reload();
                                    }
                                }
                            });
                        });
                    })
                    .catch(function(error) {
                        console.log('Falha ao registrar Service Worker:', error);
                    });
                
                // Escutar mudanças no Service Worker
                navigator.serviceWorker.addEventListener('controllerchange', function() {
                    window.location.reload();
                });
            });
        }
        
        // Detectar se o app foi instalado
        let deferredPrompt;
        window.addEventListener('beforeinstallprompt', function(e) {
            e.preventDefault();
            deferredPrompt = e;
            
            // Mostrar botão de instalação personalizado se necessário
            const installButton = document.getElementById('install-button');
            if (installButton) {
                installButton.style.display = 'block';
                installButton.addEventListener('click', function() {
                    deferredPrompt.prompt();
                    deferredPrompt.userChoice.then(function(choiceResult) {
                        if (choiceResult.outcome === 'accepted') {
                            console.log('Usuário aceitou instalar o app');
                        }
                        deferredPrompt = null;
                        installButton.style.display = 'none';
                    });
                });
            }
        });
        
        // Detectar quando o app foi instalado
        window.addEventListener('appinstalled', function(evt) {
            console.log('App instalado com sucesso');
        });
    </script>
</body>

</html>

