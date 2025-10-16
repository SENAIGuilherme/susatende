@extends('layouts.app')

@section('title', 'SusAtende - Cuidado de Saúde Digital')

@section('content')
<!-- Header -->


<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1 class="logo">🏥 SusAtende</h1>
            <p class="tagline">Telemedicina Municipal</p>
            <p class="description">
                Conectamos cidadãos e profissionais em uma plataforma integrada
                para oferecer cuidados de saúde modernos, acessíveis e eficientes.
            </p>
            @guest
            <div class="cta-buttons">
                <a href="{{ route('login') }}" class="btn btn-primary">Fazer Login</a>
                <a href="{{ route('register') }}" class="btn btn-secondary">Cadastrar-se</a>
            </div>
            @endguest
            
            @auth
            <div class="cta-buttons">
                @if(Auth::user()->isPaciente())
                    <a href="{{ route('paciente.painel') }}" class="btn btn-primary">Acessar Painel</a>
                        @elseif(auth()->user()->isProfissional())
                        <a href="{{ route('profissional.painel') }}" class="btn btn-primary">Acessar Serviços</a>
                        @elseif(auth()->user()->isAdministrador())
                        <a href="{{ route('admin.painel') }}" class="btn btn-primary">Acessar Painel</a>
                @endif
            </div>
            @endauth
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features" id="servicos">
    <div class="container">
        <h2 class="section-title">Nossos Serviços</h2>
        <p class="section-subtitle">
            Uma plataforma completa que revoluciona a forma como cuidamos da sua saúde
        </p>
        <div class="features-grid">
            <div class="feature-card">
                <span class="feature-icon">👩</span>
                <h3 class="feature-title">Para cidadãos</h3>
                <p class="feature-description">
                    Agende consultas, acompanhe seu histórico de saúde e mantenha-se
                    conectado com seus profissionais.
                </p>
            </div>
            <div class="feature-card">
                <span class="feature-icon">👨🏾‍⚕️</span>
                <h3 class="feature-title">Para profissionais</h3>
                <p class="feature-description">
                    Gerencie consultas, acompanhe cidadãos e tenha acesso a ferramentas
                    profissionais para otimizar seu atendimento.
                </p>
            </div>
            <div class="feature-card">
                <span class="feature-icon">👨🏻‍💼</span>
                <h3 class="feature-title">Para Gestores</h3>
                <p class="feature-description">
                    Usando tecnologia para oferecer atendimento de qualidade para o cidadão.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="about about-section" id="sobre">
    <div class="container">
        <h2 class="section-title">Sobre o SusAtende</h2>
        <p class="section-subtitle">
            Revolucionando o cuidado em saúde através da tecnologia
        </p>

        <div class="about-content">
            <p class="about-paragraph">
                O SusAtende nasceu da necessidade de conectar cidadãos, profissionais e administradores
                em uma plataforma única, segura e eficiente. Nossa missão é tornar o cuidado em saúde
                mais acessível, organizado e humanizado.
            </p>
            <p class="about-paragraph">
                Com tecnologia de ponta e foco na experiência do usuário, oferecemos ferramentas
                que simplificam processos, melhoram a comunicação e garantem que cada pessoa
                receba o cuidado que merece.
            </p>
            <p>
                Junte-se a nós nesta jornada de transformação digital da saúde.
                <strong>Seu bem-estar é nossa prioridade.</strong>
            </p>
        </div>
    </div>
</section>
@endsection

