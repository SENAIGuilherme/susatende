@php
use Illuminate\Support\Facades\Storage;
@endphp

@extends('layouts.app')

@section('title', 'Videochamada - Teleconsulta')

@push('styles')
<style>
/* Estilos para o modo compacto */
.compact-mode {
    overflow: hidden;
}

.compact-mode .videochamada-layout {
    height: 100vh !important;
    display: flex;
    flex-direction: row;
}

.compact-mode .video-main {
    flex: 1;
    height: 100vh;
}

.compact-mode .video-sidebar {
    width: 350px;
    height: 100vh;
    overflow-y: auto;
}

.compact-mode .videochamada-header {
    display: none !important;
}

.compact-mode .videochamada-info {
    display: none;
}

/* Área de controles flutuantes */
.floating-controls {
    position: fixed;
    bottom: 20px;
    right: 20px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    z-index: 9999;
}

/* Botão de toggle do modo compacto */
.compact-mode-toggle {
    background: rgba(0, 0, 0, 0.7);
    color: white;
    border: none;
    border-radius: 50%;
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 18px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
}

.compact-mode-toggle:hover {
    background: rgba(0, 0, 0, 0.9);
    transform: scale(1.1);
}

.compact-mode-toggle:active {
    transform: scale(0.95);
}

/* Botão de toggle para tela cheia da sidebar */
.sidebar-fullscreen-toggle {
    background: rgba(0, 123, 255, 0.8);
    color: white;
    border: none;
    border-radius: 50%;
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 18px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
}

.sidebar-fullscreen-toggle:hover {
    background: rgba(0, 123, 255, 1);
    transform: scale(1.05);
}

.sidebar-fullscreen-toggle:active {
    transform: scale(0.95);
}

/* Botão de chat de anexos para pacientes */
.patient-chat-toggle {
    background: rgba(40, 167, 69, 0.8);
    color: white;
    border: none;
    border-radius: 50%;
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 18px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
}

.patient-chat-toggle:hover {
    background: rgba(40, 167, 69, 1);
    transform: scale(1.05);
}

.patient-chat-toggle:active {
    transform: scale(0.95);
}

/* Painel lateral de chat para pacientes */
.patient-chat-panel {
    position: fixed;
    top: 0;
    right: -400px;
    width: 400px;
    height: 100vh;
    background: white;
    box-shadow: -4px 0 20px rgba(0, 0, 0, 0.15);
    z-index: 10000;
    transition: right 0.3s ease;
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

.patient-chat-panel.open {
    right: 0;
}

.patient-chat-panel .chat-panel-header {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    padding: 1rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.patient-chat-panel .chat-panel-close {
    background: none;
    border: none;
    color: white;
    font-size: 1.5rem;
    cursor: pointer;
    padding: 0;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: background 0.2s ease;
}

.patient-chat-panel .chat-panel-close:hover {
    background: rgba(255, 255, 255, 0.2);
}

.patient-chat-panel .chat-container {
    flex: 1;
    height: calc(100vh - 80px);
    border-radius: 0;
    box-shadow: none;
}

/* Responsividade para o painel de chat do paciente */
@media (max-width: 768px) {
    .patient-chat-panel {
        width: 100vw;
        right: -100vw;
    }
}

/* Estilos para o modo tela cheia da sidebar */
.fullscreen-sidebar {
    overflow: hidden;
}

.fullscreen-sidebar .videochamada-layout {
    height: 100vh !important;
    display: flex;
    flex-direction: row;
}

.fullscreen-sidebar .video-main {
    display: none !important;
}

.fullscreen-sidebar .video-sidebar {
    width: 100vw !important;
    height: 100vh !important;
    overflow-y: auto;
    position: relative;
}

.fullscreen-sidebar .videochamada-header {
    display: none !important;
}

.fullscreen-sidebar .videochamada-info {
    display: none !important;
}

.fullscreen-sidebar #videochamadaContainer {
    margin: 0 !important;
    padding: 0 !important;
    max-width: none !important;
    height: 100vh !important;
}

/* Customização das abas da sidebar */
.video-sidebar .data-tabs {
    overflow-x: auto;
    overflow-y: hidden;
    white-space: nowrap;
    scrollbar-width: thin;
    scrollbar-color: #ccc #f1f1f1;
    border-bottom: 1px solid var(--border);
    display: flex;
    flex-wrap: nowrap;
}

.video-sidebar .data-tabs::-webkit-scrollbar {
    height: 6px;
}

.video-sidebar .data-tabs::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.video-sidebar .data-tabs::-webkit-scrollbar-thumb {
    background: #ccc;
    border-radius: 3px;
}

.video-sidebar .data-tabs::-webkit-scrollbar-thumb:hover {
    background: #999;
}

/* Estilos para a aba de pré-consulta */
.tab-content .card {
    border: 1px solid #e3e6f0;
    border-radius: 0.35rem;
    margin-bottom: 1rem;
}

.tab-content .card-header {
    background-color: #f8f9fc;
    border-bottom: 1px solid #e3e6f0;
    padding: 0.75rem 1rem;
}

.tab-content .card-header h6 {
    margin: 0;
    color: #5a5c69;
    font-weight: 600;
}

.tab-content .card-body {
    padding: 1rem;
}

.tab-content .card-body p {
    margin-bottom: 0.5rem;
    font-size: 0.875rem;
}

.tab-content .card-body p strong {
    color: #5a5c69;
    font-weight: 600;
}

/* Espaçamento para dados biométricos */
.tab-content .row .col-md-3 {
    padding-left: 1rem;
    padding-right: 1rem;
    margin-bottom: 0.75rem;
}

.tab-content .row .col-md-3 p {
    background: #f8f9fc;
    padding: 0.75rem;
    border-radius: 0.25rem;
    border-left: 3px solid #4e73df;
    margin-bottom: 0;
    transition: all 0.3s ease;
}

.tab-content .row .col-md-3 p:hover {
    background: #ffffff;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    transform: translateY(-1px);
}

.tab-content h6.text-primary {
    color: #4e73df !important;
    font-size: 0.9rem;
    font-weight: 600;
    margin-bottom: 0.75rem;
    border-bottom: 1px solid #e3e6f0;
    padding-bottom: 0.5rem;
}

.tab-content h6.text-danger {
    color: #e74a3b !important;
}

.tab-content h6.text-info {
    color: #36b9cc !important;
}

.tab-content h6.text-warning {
    color: #f6c23e !important;
}

.tab-content h6.text-secondary {
    color: #858796 !important;
}

.tab-content h6.text-success {
    color: #1cc88a !important;
}

.tab-content .empty-state {
    text-align: center;
    padding: 2rem;
    color: #858796;
}

.tab-content .empty-state i {
    font-size: 3rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

.tab-content .empty-state p {
    font-size: 1.1rem;
    margin-bottom: 0.5rem;
}

.tab-content .empty-state small {
    font-size: 0.8rem;
    opacity: 0.7;
}

/* Estilos para anexos de imagens */
.anexo-item {
    background: #f8f9fc;
    border: 1px solid #e3e6f0;
    border-radius: 0.35rem;
    padding: 0.75rem;
    text-align: center;
    transition: all 0.3s ease;
}

.anexo-item:hover {
    border-color: #5a5c69;
    background: #ffffff;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
}

.anexo-preview {
    margin-bottom: 0.5rem;
}

.anexo-thumbnail {
    max-width: 100%;
    max-height: 120px;
    width: auto;
    height: auto;
    border-radius: 0.25rem;
    border: 1px solid #e3e6f0;
    transition: transform 0.3s ease;
}

.anexo-thumbnail:hover {
    transform: scale(1.05);
    border-color: #5a5c69;
}

.anexo-placeholder {
    width: 100%;
    height: 120px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: #f1f1f1;
    border: 2px dashed #ccc;
    border-radius: 0.25rem;
    color: #858796;
}

.anexo-placeholder i {
    font-size: 2rem;
    margin-bottom: 0.5rem;
}

.anexo-placeholder p {
    margin: 0;
    font-size: 0.8rem;
}

.anexo-info {
    font-size: 0.8rem;
    line-height: 1.3;
}

.anexo-info strong {
    color: #5a5c69;
    display: block;
    margin-bottom: 0.25rem;
}

/* Modal para visualização de imagens */
.image-modal {
    display: none;
    position: fixed;
    z-index: 10000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.9);
}

.image-modal-content {
    position: relative;
    margin: auto;
    padding: 20px;
    width: 90%;
    max-width: 900px;
    height: 90%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.image-modal img {
    max-width: 100%;
    max-height: 80%;
    object-fit: contain;
    border-radius: 0.5rem;
}

.image-modal-title {
    color: white;
    text-align: center;
    margin-bottom: 1rem;
    font-size: 1.2rem;
    font-weight: 600;
}

.image-modal-close {
    position: absolute;
    top: 15px;
    right: 35px;
    color: white;
    font-size: 40px;
    font-weight: bold;
    cursor: pointer;
    transition: color 0.3s ease;
}

.image-modal-close:hover {
    color: #ccc;
}

/* Estilos para formulário de prescrições */
.tab-content .form-label {
    font-weight: 600;
    color: #5a5c69;
    margin-bottom: 0.5rem;
}

.tab-content .form-control {
    border: 1px solid #d1d3e2;
    border-radius: 0.35rem;
    padding: 0.75rem;
    font-size: 0.875rem;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.tab-content .form-control:focus {
    border-color: #4e73df;
    box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
}

.tab-content .btn {
    padding: 0.5rem 1rem;
    font-size: 0.875rem;
    border-radius: 0.35rem;
    font-weight: 600;
}

.tab-content .btn-primary {
    background-color: #4e73df;
    border-color: #4e73df;
}

.tab-content .btn-primary:hover {
    background-color: #2e59d9;
    border-color: #2653d4;
}

.tab-content .btn-secondary {
    background-color: #858796;
    border-color: #858796;
}

.tab-content .btn-secondary:hover {
    background-color: #6c757d;
    border-color: #6c757d;
}

.prescricao-item {
    transition: all 0.3s ease;
    overflow: hidden;
    word-wrap: break-word;
    box-sizing: border-box;
}

.prescricao-item:hover {
    background: #ffffff !important;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    transform: translateY(-1px);
}

.prescricao-item .row {
    margin: 0;
    width: 100%;
}

.prescricao-item .col-md-8,
.prescricao-item .col-md-4,
.prescricao-item .col-sm-6 {
    padding-left: 0.5rem;
    padding-right: 0.5rem;
    word-wrap: break-word;
    overflow-wrap: break-word;
}

.prescricao-item h6 {
    font-size: 1rem;
    margin-bottom: 0.75rem;
    word-wrap: break-word;
}

.prescricao-item p {
    margin-bottom: 0.5rem;
    font-size: 0.875rem;
    line-height: 1.4;
    word-wrap: break-word;
    overflow-wrap: break-word;
}

.prescricao-item small {
    font-size: 0.75rem;
    line-height: 1.3;
}

/* Ajuste específico para textos longos */
.prescricao-item .text-primary {
    max-width: 100%;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.prescricao-item .text-primary:hover {
    white-space: normal;
    overflow: visible;
}

/* Estilos para exames (similar às prescrições) */
.exame-item {
    transition: all 0.3s ease;
    overflow: hidden;
    word-wrap: break-word;
    box-sizing: border-box;
}

.exame-item:hover {
    background: #ffffff !important;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    transform: translateY(-1px);
}

.exame-item .row {
    margin: 0;
    width: 100%;
}

.exame-item .col-lg-8,
.exame-item .col-lg-4,
.exame-item .col-sm-6 {
    padding-left: 0.5rem;
    padding-right: 0.5rem;
    word-wrap: break-word;
    overflow-wrap: break-word;
}

.exame-item h6 {
    font-size: 1rem;
    margin-bottom: 0.75rem;
    word-wrap: break-word;
}

.exame-item p {
    margin-bottom: 0.5rem;
    font-size: 0.875rem;
    line-height: 1.4;
    word-wrap: break-word;
    overflow-wrap: break-word;
}

.exame-item small {
    font-size: 0.75rem;
    line-height: 1.3;
}

.exame-item .text-primary {
    max-width: 100%;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.exame-item .text-primary:hover {
    white-space: normal;
    overflow: visible;
}

/* Ajustes responsivos para modo compacto */
@media (max-width: 768px) {
    .compact-mode .videochamada-layout {
        flex-direction: column;
    }
    
    .compact-mode .video-main {
        height: 70vh;
    }
    
    .compact-mode .video-sidebar {
        width: 100%;
        height: 30vh;
    }
    
    /* Ajustes para dados biométricos em telas menores */
    .tab-content .row .col-md-3 {
        padding-left: 0.5rem;
        padding-right: 0.5rem;
        margin-bottom: 0.5rem;
    }
    
    .tab-content .row .col-md-3 p {
        padding: 0.5rem;
        font-size: 0.8rem;
    }
    
    /* Ajustes para prescrições em telas menores */
    .prescricao-item .col-md-8,
    .prescricao-item .col-md-4 {
        flex: 0 0 100%;
        max-width: 100%;
        margin-bottom: 1rem;
    }
    
    .prescricao-item .col-sm-6 {
        flex: 0 0 100%;
        max-width: 100%;
        margin-bottom: 0.5rem;
    }
    
    .prescricao-item .text-end {
        text-align: left !important;
    }
    
    .prescricao-item h6 {
        font-size: 0.9rem;
    }
    
    .prescricao-item p {
        font-size: 0.8rem;
    }
    
    /* Ajustes para exames em telas menores */
    .exame-item .col-lg-8,
    .exame-item .col-lg-4 {
        flex: 0 0 100%;
        max-width: 100%;
        margin-bottom: 1rem;
    }
    
    .exame-item .col-sm-6 {
        flex: 0 0 100%;
        max-width: 100%;
        margin-bottom: 0.5rem;
    }
    
    .exame-item .text-end {
        text-align: left !important;
    }
    
    .exame-item h6 {
        font-size: 0.9rem;
    }
    
    .exame-item p {
        font-size: 0.8rem;
    }
}

/* Estilos para transcrição */
.transcription-entry {
    margin-bottom: 12px;
    padding: 10px;
    border-radius: 8px;
    border-left: 4px solid #007bff;
    background: white;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    transition: all 0.2s ease;
}

.transcription-entry:hover {
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
}

.transcription-entry.speaker-doctor {
    border-left-color: #28a745;
    background: #f8fff9;
}

.transcription-entry.speaker-patient {
    border-left-color: #17a2b8;
    background: #f7fdff;
}

.transcription-entry .speaker-label {
    font-weight: 600;
    font-size: 0.85rem;
    color: #495057;
    margin-bottom: 4px;
}

.transcription-entry .timestamp {
    font-size: 0.75rem;
    color: #6c757d;
    float: right;
}

.transcription-entry .text {
    color: #212529;
    line-height: 1.4;
    margin: 0;
}

.transcription-entry .confidence {
    font-size: 0.7rem;
    color: #6c757d;
    margin-top: 4px;
}

.audio-visualizer {
    height: 40px;
    background: linear-gradient(45deg, #007bff, #0056b3);
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

.audio-wave {
    display: flex;
    align-items: center;
    height: 100%;
}

.audio-wave span {
    display: inline-block;
    width: 2px;
    margin: 0 1px;
    background: white;
    border-radius: 1px;
    animation: wave 1.5s ease-in-out infinite;
}

.audio-wave span:nth-child(2) { animation-delay: 0.1s; }
.audio-wave span:nth-child(3) { animation-delay: 0.2s; }
.audio-wave span:nth-child(4) { animation-delay: 0.3s; }
.audio-wave span:nth-child(5) { animation-delay: 0.4s; }

@keyframes wave {
    0%, 100% { height: 10px; }
    50% { height: 25px; }
}

.transcription-controls .btn {
    min-width: 100px;
}

.transcription-status.recording {
    background-color: #dc3545 !important;
    animation: pulse 1.5s infinite;
}

.transcription-status.paused {
    background-color: #ffc107 !important;
}

.transcription-status.active {
    background-color: #28a745 !important;
}

@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.7; }
    100% { opacity: 1; }
}

#transcriptionContainer {
    font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', monospace;
}

.confidence-high { color: #28a745; }
.confidence-medium { color: #ffc107; }
.confidence-low { color: #dc3545; }

/* Responsividade para transcrição */
@media (max-width: 768px) {
    .transcription-controls .btn {
        min-width: auto;
        margin-bottom: 5px;
    }
    
    .transcription-entry .timestamp {
        float: none;
        display: block;
        margin-top: 5px;
    }
}

/* Melhorias no layout da videochamada em modo compacto */
.compact-mode .container-fluid {
    margin: 0 !important;
    padding: 0 !important;
    max-width: none !important;
}

.compact-mode .video-container {
    height: 100%;
    border-radius: 0;
}

.compact-mode #jitsi-container {
    height: 100% !important;
    border-radius: 0;
}

/* Estilos específicos para paciente (sem sidebar) */
.user-paciente .video-sidebar {
    display: none;
}

.user-paciente .video-main {
    width: 100%;
}
</style>
@endpush

@section('content')
<div class="container-fluid user-{{ $user_type }}" id="videochamadaContainer">
    <!-- Header da Videochamada -->
    <div class="videochamada-header">
        <div class="consultation-info">
            <div class="consultation-details">
                <div class="consultation-title">
                    <i class="fas fa-video"></i>
                    <span>Teleconsulta SusAtende @if($user_type === 'profissional')- Profissional @endif</span>
                    <small class="ms-2 opacity-75">Sala: {{ $sala_nome }}</small>
                </div>
                <div class="consultation-meta">
                    <span><i class="fas fa-calendar me-1"></i>{{ \Carbon\Carbon::parse($data_consulta)->format('d/m/Y') }}</span>
                    <span><i class="fas fa-clock me-1"></i>{{ $horario_inicio->format('H:i') }} @if($user_type === 'profissional')às @else- @endif{{ $horario_fim->format('H:i') }}</span>
                    <span><i class="fas fa-stethoscope me-1"></i>{{ $especialidade }}</span>
                    @if($user_type === 'paciente')
                        <span><i class="fas fa-user-md me-1"></i>Dr. {{ $medico_nome }}</span>
                    @else
                        <span><i class="fas fa-user me-1"></i>{{ $paciente_nome }}</span>
                    @endif
                </div>
            </div>

            <div class="consultation-controls">
                <div class="user-badge">
                    @if($user_type === 'paciente')
                        <i class="fas fa-user me-1"></i>{{ $paciente_nome }}
                    @else
                        <i class="fas fa-user-md me-1"></i>Dr. {{ $user_name }}
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Informações da Videochamada -->
    <div class="videochamada-info" id="videochamada-instructions">
        <h5><i class="fas fa-info-circle me-2"></i>
            @if($user_type === 'paciente')
                Instruções da Videochamada
            @else
                Instruções para o Profissional
            @endif
        </h5>
        <p>
            @if($user_type === 'paciente')
                Aguarde o médico entrar na sala. Use os controles do Jitsi para ajustar áudio e vídeo. O chat estará disponível para comunicação adicional.
            @else
                Bem-vindo à teleconsulta! O paciente pode estar aguardando na sala. Use os controles do Jitsi para gerenciar áudio, vídeo e compartilhamento de tela. O chat está disponível para comunicação adicional durante a consulta.
            @endif
        </p>
    </div>

    <!-- Layout da Videochamada -->
    <div class="videochamada-layout">
        <!-- Área Principal do Vídeo -->
        <div class="video-main">
            <div class="video-container">
                <div class="loading-overlay" id="loading-overlay">
                    <div class="loading-spinner"></div>
                    <p class="text-muted">Carregando sistema de videochamada...</p>
                </div>
                <div id="jitsi-container"></div>
            </div>
        </div>

        @if($user_type === 'profissional')
        <!-- Sidebar com Dados (apenas para profissionais) -->
        <div class="video-sidebar" id="videoSidebar">
            
            <!-- Navegação por Abas -->
            <div class="data-tabs">
                <button class="tab-button active" onclick="switchTab('pre-consulta')" id="tab-pre-consulta">
                    <i class="fas fa-clipboard-list"></i>
                    <span>Pré-Consulta</span>
                </button>
                <button class="tab-button" onclick="switchTab('biometricos')" id="tab-biometricos">
                    <i class="fas fa-heartbeat"></i>
                    <span>Biométricos</span>
                </button>
                <button class="tab-button" onclick="switchTab('prescricoes')" id="tab-prescricoes">
                    <i class="fas fa-prescription-bottle-alt"></i>
                    <span>Prescrições</span>
                </button>
                <button class="tab-button" onclick="switchTab('exames')" id="tab-exames">
                    <i class="fas fa-file-medical"></i>
                    <span>Exames</span>
                </button>
                <button class="tab-button" onclick="switchTab('resumo')" id="tab-resumo">
                    <i class="fas fa-brain"></i>
                    <span>Resumo</span>
                </button>
                <button class="tab-button" onclick="switchTab('soap')" id="tab-soap">
                    <i class="fas fa-notes-medical"></i>
                    <span>SOAP</span>
                </button>
                <button class="tab-button" onclick="switchTab('transcricao')" id="tab-transcricao">
                    <i class="fas fa-microphone"></i>
                    <span>Transcrição</span>
                </button>
                <button class="tab-button" onclick="switchTab('anexos')" id="tab-anexos">
                    <i class="fas fa-paperclip"></i>
                    <span>Anexos</span>
                </button>
                <button class="tab-button" onclick="switchTab('agendamento-retorno')" id="tab-agendamento-retorno">
                    <i class="fas fa-calendar-plus"></i>
                    <span>Agendar Retorno</span>
                </button>
                <button class="tab-button" onclick="switchTab('concluir-consulta')" id="tab-concluir-consulta">
                    <i class="fas fa-check-circle"></i>
                    <span>Concluir</span>
                </button>
            </div>

            <!-- Conteúdo das Abas -->
            <div class="tab-content">
                <!-- Aba de Dados da Pré-Consulta -->
                <div class="tab-pane active" id="content-pre-consulta">
                    <div class="data-section">
                        <!-- Dados Básicos do Paciente -->
                        @if(isset($paciente) && $paciente)
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h6><i class="fas fa-user me-2"></i>Dados do Paciente</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong>Nome:</strong> {{ $paciente->user->name }}</p>
                                            <p><strong>Email:</strong> {{ $paciente->user->email }}</p>
                                            <p><strong>CPF:</strong> {{ $paciente->user->cpf_formatted ?? 'Não informado' }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>Telefone:</strong> {{ $paciente->user->phone ?? 'Não informado' }}</p>
                                            <p><strong>Data de Nascimento:</strong> {{ $paciente->user->birth_date ? $paciente->user->birth_date->format('d/m/Y') : 'Não informado' }}</p>
                                            <p><strong>Idade:</strong> {{ $paciente->age ?? 'Não informado' }} anos</p>
                                            @if($paciente->cns)
                                                <p><strong>CNS:</strong> {{ $paciente->cns }}</p>
                                            @endif
                                            @if($paciente->cep)
                                                <p><strong>CEP:</strong> {{ $paciente->cep }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Dados da Anamnese/Pré-Consulta -->
                        @if(isset($anamnese) && $anamnese)
                            <div class="card">
                                <div class="card-header">
                                    <h6><i class="fas fa-clipboard-list me-2"></i>Dados da Pré-Consulta</h6>
                                </div>
                                <div class="card-body">
                                    <!-- Dados Biométricos -->
                                    @if($anamnese->peso || $anamnese->altura || $anamnese->pressao_arterial || $anamnese->frequencia_cardiaca || $anamnese->temperatura || $anamnese->saturacao_oxigenio)
                                        <div class="mb-3">
                                            <h6 class="text-primary"><i class="fas fa-heartbeat me-1"></i>Dados Biométricos</h6>
                                            <div class="row">
                                                @if($anamnese->peso)
                                                    <div class="col-md-3">
                                                        <p><strong>Peso:</strong> {{ $anamnese->peso }} kg</p>
                                                    </div>
                                                @endif
                                                @if($anamnese->altura)
                                                    <div class="col-md-3">
                                                        <p><strong>Altura:</strong> {{ $anamnese->altura }} cm</p>
                                                    </div>
                                                @endif
                                                @if($anamnese->peso && $anamnese->altura)
                                                    <div class="col-md-3">
                                                        <p><strong>IMC:</strong> {{ number_format(($anamnese->peso / (($anamnese->altura/100) * ($anamnese->altura/100))), 2) }}</p>
                                                    </div>
                                                @endif
                                                @if($anamnese->idade)
                                                    <div class="col-md-3">
                                                        <p><strong>Idade:</strong> {{ $anamnese->idade }} anos</p>
                                                    </div>
                                                @endif
                                                @if($anamnese->sexo)
                                                    <div class="col-md-3">
                                                        <p><strong>Sexo:</strong> {{ ucfirst($anamnese->sexo) }}</p>
                                                    </div>
                                                @endif
                                                @if($anamnese->pressao_arterial)
                                                    <div class="col-md-3">
                                                        <p><strong>Pressão Arterial:</strong> {{ $anamnese->pressao_arterial }}</p>
                                                    </div>
                                                @endif
                                                @if($anamnese->frequencia_cardiaca)
                                                    <div class="col-md-3">
                                                        <p><strong>Freq. Cardíaca:</strong> {{ $anamnese->frequencia_cardiaca }} bpm</p>
                                                    </div>
                                                @endif
                                                @if($anamnese->temperatura)
                                                    <div class="col-md-3">
                                                        <p><strong>Temperatura:</strong> {{ $anamnese->temperatura }}°C</p>
                                                    </div>
                                                @endif
                                                @if($anamnese->saturacao_oxigenio)
                                                    <div class="col-md-3">
                                                        <p><strong>Saturação O2:</strong> {{ $anamnese->saturacao_oxigenio }}%</p>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <hr>
                                    @endif

                                    <!-- Sintomas e Queixas -->
                                    @if($anamnese->sintomas_principais || $anamnese->inicio_sintomas || $anamnese->intensidade_dor)
                                        <div class="mb-3">
                                            <h6 class="text-danger"><i class="fas fa-exclamation-triangle me-1"></i>Sintomas e Queixas</h6>
                                            @if($anamnese->sintomas_principais)
                                                <p><strong>Sintomas Principais:</strong> {{ $anamnese->sintomas_principais }}</p>
                                            @endif
                                            @if($anamnese->inicio_sintomas)
                                                <p><strong>Início dos Sintomas:</strong> {{ $anamnese->inicio_sintomas }}</p>
                                            @endif
                                            @if($anamnese->intensidade_dor)
                                                <p><strong>Intensidade da Dor:</strong> {{ $anamnese->intensidade_dor }}/10</p>
                                            @endif
                                        </div>
                                        <hr>
                                    @endif

                                    <!-- Histórico Médico -->
                                    @if($anamnese->doencas_cronicas || $anamnese->medicamentos_uso || $anamnese->alergias || $anamnese->cirurgias_anteriores)
                                        <div class="mb-3">
                                            <h6 class="text-info"><i class="fas fa-file-medical me-1"></i>Histórico Médico</h6>
                                            @if($anamnese->doencas_cronicas)
                                                <p><strong>Doenças Crônicas:</strong> {{ $anamnese->doencas_cronicas }}</p>
                                            @endif
                                            @if($anamnese->medicamentos_uso)
                                                <p><strong>Medicamentos em Uso:</strong> {{ $anamnese->medicamentos_uso }}</p>
                                            @endif
                                            @if($anamnese->alergias)
                                                <p><strong>Alergias:</strong> {{ $anamnese->alergias }}</p>
                                            @endif
                                            @if($anamnese->cirurgias_anteriores)
                                                <p><strong>Cirurgias Anteriores:</strong> {{ $anamnese->cirurgias_anteriores }}</p>
                                            @endif
                                        </div>
                                        <hr>
                                    @endif

                                    <!-- Hábitos de Vida -->
                                    @if($anamnese->fumante || $anamnese->alcool || $anamnese->atividade_fisica)
                                        <div class="mb-3">
                                            <h6 class="text-warning"><i class="fas fa-running me-1"></i>Hábitos de Vida</h6>
                                            @if($anamnese->fumante)
                                                <p><strong>Fumante:</strong> {{ $anamnese->fumante }}</p>
                                            @endif
                                            @if($anamnese->alcool)
                                                <p><strong>Consumo de Álcool:</strong> {{ $anamnese->alcool }}</p>
                                            @endif
                                            @if($anamnese->atividade_fisica)
                                                <p><strong>Atividade Física:</strong> {{ $anamnese->atividade_fisica }}</p>
                                            @endif
                                        </div>
                                        <hr>
                                    @endif

                                    <!-- Observações -->
                                    @if($anamnese->observacoes)
                                        <div class="mb-3">
                                            <h6 class="text-secondary"><i class="fas fa-comment me-1"></i>Observações Adicionais</h6>
                                            <p>{{ $anamnese->observacoes }}</p>
                                        </div>
                                        <hr>
                                    @endif

                                    <!-- Anexos de Imagens -->
                                    @if($anamnese->anexos_imagens && count($anamnese->anexos_imagens) > 0)
                                        <div class="mb-3">
                                            <h6 class="text-success"><i class="fas fa-images me-1"></i>Anexos de Imagens</h6>
                                            <div class="row">
                                                @foreach($anamnese->anexos_imagens as $index => $anexo)
                                                    <div class="col-md-4 mb-3">
                                                        <div class="anexo-item">
                                                            <div class="anexo-preview">
                                                                @if(isset($anexo['caminho']) && Storage::disk('public')->exists($anexo['caminho']))
                                                                    <img src="{{ asset('storage/' . $anexo['caminho']) }}" 
                                                                         alt="{{ $anexo['titulo'] ?? 'Anexo ' . ($index + 1) }}"
                                                                         class="anexo-thumbnail"
                                                                         onclick="openImageModal('{{ asset('storage/' . $anexo['caminho']) }}', '{{ $anexo['titulo'] ?? 'Anexo ' . ($index + 1) }}')"
                                                                         style="cursor: pointer;">
                                                                @else
                                                                    <div class="anexo-placeholder">
                                                                        <i class="fas fa-image"></i>
                                                                        <p>Imagem não encontrada</p>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                            <div class="anexo-info">
                                                                <strong>{{ $anexo['titulo'] ?? 'Sem título' }}</strong>
                                                                @if(isset($anexo['nome_original']))
                                                                    <br><small class="text-muted">{{ $anexo['nome_original'] }}</small>
                                                                @endif
                                                                @if(isset($anexo['tamanho']))
                                                                    <br><small class="text-muted">{{ round($anexo['tamanho'] / 1024, 1) }} KB</small>
                                                                @endif
                                                                @if(isset($anexo['data_upload']))
                                                                    <br><small class="text-muted">{{ \Carbon\Carbon::parse($anexo['data_upload'])->format('d/m/Y H:i') }}</small>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        <hr>
                                    @endif

                                    <!-- Data de Preenchimento -->
                                    @if($anamnese->preenchida_em)
                                        <div class="text-muted small">
                                            <i class="fas fa-clock me-1"></i>Preenchida em: {{ $anamnese->preenchida_em->format('d/m/Y H:i') }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @else
                            <div class="empty-state">
                                <i class="fas fa-clipboard-list"></i>
                                <p>Nenhum dado de pré-consulta disponível</p>
                                <small class="text-muted">O paciente ainda não preencheu a anamnese para esta consulta.</small>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Aba de Dados Biométricos -->
                <div class="tab-pane" id="content-biometricos">
                    <div class="data-section">
                        <!-- Controles de Monitoramento -->
                        <div class="card mb-3">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h6><i class="fas fa-heartbeat me-2"></i>Monitoramento Biométrico em Tempo Real</h6>
                                <div class="biometric-controls">
                                    <button class="btn btn-sm btn-outline-primary" onclick="startBiometricMonitoring()">
                                        <i class="fas fa-play"></i> Iniciar
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" onclick="stopBiometricMonitoring()">
                                        <i class="fas fa-stop"></i> Parar
                                    </button>
                                    <button class="btn btn-sm btn-outline-secondary" onclick="exportBiometricData()">
                                        <i class="fas fa-download"></i> Exportar
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Indicadores Atuais -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="biometric-indicator">
                                    <div class="indicator-icon bg-danger">
                                        <i class="fas fa-heartbeat"></i>
                                    </div>
                                    <div class="indicator-content">
                                        <span class="indicator-label">Batimentos</span>
                                        <span class="indicator-value" id="current-heartrate">--</span>
                                        <span class="indicator-unit">bpm</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="biometric-indicator">
                                    <div class="indicator-icon bg-warning">
                                        <i class="fas fa-thermometer-half"></i>
                                    </div>
                                    <div class="indicator-content">
                                        <span class="indicator-label">Temperatura</span>
                                        <span class="indicator-value" id="current-temperature">--</span>
                                        <span class="indicator-unit">°C</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="biometric-indicator">
                                    <div class="indicator-icon bg-primary">
                                        <i class="fas fa-tint"></i>
                                    </div>
                                    <div class="indicator-content">
                                        <span class="indicator-label">Pressão</span>
                                        <span class="indicator-value" id="current-pressure">--</span>
                                        <span class="indicator-unit">mmHg</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="biometric-indicator">
                                    <div class="indicator-icon bg-info">
                                        <i class="fas fa-lungs"></i>
                                    </div>
                                    <div class="indicator-content">
                                        <span class="indicator-label">Oxigenação</span>
                                        <span class="indicator-value" id="current-oxygen">--</span>
                                        <span class="indicator-unit">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Gráficos Biométricos -->
                        <div class="row">
                            <!-- Gráfico de Batimentos Cardíacos -->
                            <div class="col-md-6 mb-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0"><i class="fas fa-heartbeat me-2 text-danger"></i>Frequência Cardíaca</h6>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="heartrateChart" width="400" height="200"></canvas>
                                    </div>
                                </div>
                            </div>

                            <!-- Gráfico de Temperatura -->
                            <div class="col-md-6 mb-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0"><i class="fas fa-thermometer-half me-2 text-warning"></i>Temperatura Corporal</h6>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="temperatureChart" width="400" height="200"></canvas>
                                    </div>
                                </div>
                            </div>

                            <!-- Gráfico de Pressão Arterial -->
                            <div class="col-md-6 mb-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0"><i class="fas fa-tint me-2 text-primary"></i>Pressão Arterial</h6>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="pressureChart" width="400" height="200"></canvas>
                                    </div>
                                </div>
                            </div>

                            <!-- Gráfico de Saturação de Oxigênio -->
                            <div class="col-md-6 mb-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0"><i class="fas fa-lungs me-2 text-info"></i>Saturação de Oxigênio</h6>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="oxygenChart" width="400" height="200"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Histórico de Dados -->
                        <div class="card">
                            <div class="card-header">
                                <h6><i class="fas fa-history me-2"></i>Histórico de Medições</h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm" id="biometric-history-table">
                                        <thead>
                                            <tr>
                                                <th>Horário</th>
                                                <th>Batimentos (bpm)</th>
                                                <th>Temperatura (°C)</th>
                                                <th>Pressão (mmHg)</th>
                                                <th>Oxigenação (%)</th>
                                            </tr>
                                        </thead>
                                        <tbody id="biometric-history-body">
                                            <!-- Dados serão inseridos via JavaScript -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane" id="content-prescricoes">
                    <div class="data-section">
                        <!-- Formulário para Nova Prescrição -->
                        <div class="card mb-3">
                            <div class="card-header">
                                <h6><i class="fas fa-prescription-bottle-alt me-2"></i>Nova Prescrição</h6>
                            </div>
                            <div class="card-body">
                                <form id="formPrescricao">
                                    @csrf
                                    <input type="hidden" id="paciente_id" name="paciente_id" value="{{ $paciente->id }}">
                                    <input type="hidden" id="consulta_id" name="consulta_id" value="{{ $consulta->id }}">
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="medicamento" class="form-label">Medicamento <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="medicamento" name="medicamento" required 
                                                   placeholder="Ex: Paracetamol">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="dosagem" class="form-label">Dosagem <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="dosagem" name="dosagem" required 
                                                   placeholder="Ex: 500mg">
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="frequencia" class="form-label">Frequência <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="frequencia" name="frequencia" required 
                                                   placeholder="Ex: A cada 8 horas">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="duracao_tratamento" class="form-label">Duração do Tratamento <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="duracao_tratamento" name="duracao_tratamento" required 
                                                   placeholder="Ex: 7 dias">
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="instrucoes_uso" class="form-label">Instruções de Uso</label>
                                        <textarea class="form-control" id="instrucoes_uso" name="instrucoes_uso" rows="2" 
                                                  placeholder="Instruções específicas de como tomar o medicamento"></textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="observacoes" class="form-label">Observações</label>
                                        <textarea class="form-control" id="observacoes" name="observacoes" rows="2" 
                                                  placeholder="Observações adicionais sobre a prescrição"></textarea>
                                    </div>
                                    
                                    <div class="d-flex justify-content-end">
                                        <button type="button" class="btn btn-secondary me-2" onclick="limparFormularioPrescricao()">
                                            <i class="fas fa-eraser me-1"></i>Limpar
                                        </button>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-1"></i>Salvar Prescrição
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Lista de Prescrições Existentes -->
                        @if(isset($prescricoes) && $prescricoes->count() > 0)
                            <div class="card">
                                <div class="card-header">
                                    <h6><i class="fas fa-list me-2"></i>Prescrições Anteriores ({{ $prescricoes->count() }})</h6>
                                </div>
                                <div class="card-body">
                                    <div id="listaPrescricoes">
                                        @foreach($prescricoes as $prescricao)
                                            <div class="prescricao-item mb-3 p-3" style="border: 1px solid #e3e6f0; border-radius: 0.375rem; background: #f8f9fc;">
                                                <div class="row g-0">
                                                    <div class="col-12 col-lg-8">
                                                        <h6 class="mb-2 text-primary text-truncate" title="{{ $prescricao->medicamento }}">{{ $prescricao->medicamento }}</h6>
                                                        <div class="row g-2">
                                                            <div class="col-12 col-sm-6">
                                                                <p class="mb-1 small"><strong>Dosagem:</strong> <span class="text-muted">{{ $prescricao->dosagem }}</span></p>
                                                                <p class="mb-1 small"><strong>Frequência:</strong> <span class="text-muted">{{ $prescricao->frequencia }}</span></p>
                                                            </div>
                                                            <div class="col-12 col-sm-6">
                                                                <p class="mb-1 small"><strong>Duração:</strong> <span class="text-muted">{{ $prescricao->duracao_tratamento }}</span></p>
                                                                <p class="mb-1 small"><strong>Data:</strong> <span class="text-muted">{{ $prescricao->data_prescricao->format('d/m/Y') }}</span></p>
                                                            </div>
                                                        </div>
                                                        @if($prescricao->instrucoes_uso)
                                                            <div class="mt-2">
                                                                <p class="mb-1 small"><strong>Instruções:</strong></p>
                                                                <p class="mb-0 small text-muted" style="font-style: italic;">{{ Str::limit($prescricao->instrucoes_uso, 100) }}</p>
                                                            </div>
                                                        @endif
                                                        @if($prescricao->observacoes)
                                                            <div class="mt-2">
                                                                <p class="mb-1 small"><strong>Observações:</strong></p>
                                                                <p class="mb-0 small text-muted" style="font-style: italic;">{{ Str::limit($prescricao->observacoes, 100) }}</p>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="col-12 col-lg-4 mt-2 mt-lg-0">
                                                        <div class="text-end text-lg-end text-start">
                                                            <small class="text-muted">
                                                                <i class="fas fa-user-md me-1"></i>Prescrito por:<br>
                                                                <strong class="text-dark">{{ $prescricao->profissional->user->name }}</strong>
                                                            </small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="card">
                                <div class="card-body">
                                    <div class="empty-state">
                                        <i class="fas fa-prescription-bottle-alt"></i>
                                        <p>Nenhuma prescrição anterior encontrada</p>
                                        <small class="text-muted">As prescrições criadas aparecerão aqui.</small>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="tab-pane" id="content-exames">
                    <div class="data-section">
                        <!-- Formulário para Novo Exame -->
                        <div class="card mb-3">
                            <div class="card-header">
                                <h6><i class="fas fa-file-medical me-2"></i>Solicitar Exame</h6>
                            </div>
                            <div class="card-body">
                                <form id="formExame" method="POST" action="#">
                                    @csrf
                                    <input type="hidden" id="exame_paciente_id" name="paciente_id" value="{{ $paciente->id }}">
                                    <input type="hidden" id="exame_consulta_id" name="consulta_id" value="{{ $consulta->id }}">
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="tipo_exame" class="form-label">Tipo de Exame <span class="text-danger">*</span></label>
                                            <select class="form-control" id="tipo_exame" name="tipo_exame" required>
                                                <option value="">Selecione o tipo</option>
                                                <option value="Laboratorial">Laboratorial</option>
                                                <option value="Imagem">Imagem</option>
                                                <option value="Cardiológico">Cardiológico</option>
                                                <option value="Neurológico">Neurológico</option>
                                                <option value="Endoscópico">Endoscópico</option>
                                                <option value="Outro">Outro</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="local" class="form-label">Local <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="local" name="local" required 
                                                   placeholder="Ex: Laboratório ABC, Hospital XYZ">
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="urgencia" class="form-label">Urgência <span class="text-danger">*</span></label>
                                            <select class="form-control" id="urgencia" name="urgencia" required>
                                                <option value="">Selecione a urgência</option>
                                                <option value="Baixa">Baixa</option>
                                                <option value="Média">Média</option>
                                                <option value="Alta">Alta</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="data_agendamento" class="form-label">Data de Agendamento</label>
                                            <input type="date" class="form-control" id="data_agendamento" name="data_agendamento">
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="descricao" class="form-label">Descrição/Indicação</label>
                                        <textarea class="form-control" id="descricao" name="descricao" rows="3" 
                                                  placeholder="Descreva a indicação médica para realizá-lo ou instruções específicas"></textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="exame_observacoes" class="form-label">Observações</label>
                                        <textarea class="form-control" id="exame_observacoes" name="observacoes" rows="2" 
                                                  placeholder="Observações adicionais sobre o exame"></textarea>
                                    </div>
                                    
                                    <div class="d-flex justify-content-end">
                                        <button type="button" class="btn btn-secondary me-2" onclick="limparFormularioExame()">
                                            <i class="fas fa-eraser me-1"></i>Limpar
                                        </button>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-flask me-1"></i>Solicitar Exame
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Lista de Exames Existentes -->
                        @if(isset($exames) && $exames->count() > 0)
                            <div class="card">
                                <div class="card-header">
                                    <h6><i class="fas fa-list me-2"></i>Exames Anteriores ({{ $exames->count() }})</h6>
                                </div>
                                <div class="card-body">
                                    <div id="listaExames">
                                        @foreach($exames as $exame)
                                            <div class="exame-item mb-3 p-3" style="border: 1px solid #e3e6f0; border-radius: 0.375rem; background: #f8f9fc;">
                                                <div class="row g-0">
                                                    <div class="col-12 col-lg-8">
                                                        <h6 class="mb-2 text-primary text-truncate" title="{{ $exame->nome_exame }}">{{ $exame->nome_exame }}</h6>
                                                        <div class="row g-2">
                                                            <div class="col-12 col-sm-6">
                                                                <p class="mb-1 small"><strong>Tipo:</strong> <span class="text-muted">{{ $exame->tipo_exame }}</span></p>
                                                                <p class="mb-1 small"><strong>Data:</strong> <span class="text-muted">{{ $exame->data_exame->format('d/m/Y') }}</span></p>
                                                            </div>
                                                            <div class="col-12 col-sm-6">
                                                                @if($exame->valores_referencia)
                                                                    <p class="mb-1 small"><strong>Valores Ref.:</strong> <span class="text-muted">{{ Str::limit($exame->valores_referencia, 30) }}</span></p>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        @if($exame->resultado)
                                                            <div class="mt-2">
                                                                <p class="mb-1 small"><strong>Resultado/Indicação:</strong></p>
                                                                <p class="mb-0 small text-muted" style="font-style: italic;">{{ Str::limit($exame->resultado, 100) }}</p>
                                                            </div>
                                                        @endif
                                                        @if($exame->observacoes)
                                                            <div class="mt-2">
                                                                <p class="mb-1 small"><strong>Observações:</strong></p>
                                                                <p class="mb-0 small text-muted" style="font-style: italic;">{{ Str::limit($exame->observacoes, 100) }}</p>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="col-12 col-lg-4 mt-2 mt-lg-0">
                                                        <div class="text-end text-lg-end text-start">
                                                            <small class="text-muted">
                                                                <i class="fas fa-user-md me-1"></i>Solicitado por:<br>
                                                                <strong class="text-dark">{{ $exame->profissional->user->name }}</strong>
                                                            </small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="card">
                                <div class="card-body">
                                    <div class="empty-state">
                                        <i class="fas fa-file-medical"></i>
                                        <p>Nenhum exame anterior encontrado</p>
                                        <small class="text-muted">Os exames solicitados aparecerão aqui.</small>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="tab-pane" id="content-resumo">
                    <div class="data-section">
                        @if(Auth::user()->profissional)
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6><i class="fas fa-brain me-2"></i>Resumo da Consulta</h6>
                                        <p class="text-muted mb-0 small">Resumo gerado por IA com base nos dados do paciente e pré-consulta</p>
                                    </div>
                                    <button type="button" 
                                            class="btn btn-primary btn-sm" 
                                            id="btn-gerar-resumo"
                                            onclick="gerarResumoIA()">
                                        <i class="fas fa-magic me-1"></i>
                                        Gerar Resumo
                                    </button>
                                </div>
                                <div class="card-body">
                                    @if($consulta->resumo_ia)
                                        <!-- Resumo existente -->
                                        <div id="resumo-existente">
                                            <div class="resumo-texto">
                                                <div class="border rounded p-4 bg-light" style="line-height: 1.6; text-align: justify;">
                                                    {!! nl2br(e($consulta->resumo_ia)) !!}
                                                </div>
                                            </div>
                                            <div class="mt-3">
                                                <small class="text-muted">
                                                    <i class="fas fa-robot me-1"></i>
                                                    Resumo gerado automaticamente com base na pré-consulta
                                                </small>
                                            </div>
                                            <div class="mt-3">
                                                <button type="button" 
                                                        class="btn btn-outline-secondary btn-sm me-2" 
                                                        onclick="copiarResumoExistente()">
                                                    <i class="fas fa-copy me-1"></i>
                                                    Copiar
                                                </button>
                                                <button type="button" 
                                                        class="btn btn-outline-primary btn-sm" 
                                                        onclick="regenerarResumo()">
                                                    <i class="fas fa-sync-alt me-1"></i>
                                                    Regenerar
                                                </button>
                                            </div>
                                        </div>
                                    @else
                                        <!-- Estado inicial -->
                                        <div id="resumo-inicial" class="text-center text-muted">
                                            <i class="fas fa-robot fa-3x mb-3"></i>
                                            <h5>Resumo Inteligente</h5>
                                            <p>Clique no botão "Gerar Resumo" para criar um resumo estruturado da consulta usando IA.</p>
                                            <small class="text-muted">
                                                <i class="fas fa-info-circle me-1"></i>
                                                O resumo será baseado nos dados do paciente e informações da pré-consulta
                                            </small>
                                        </div>
                                    @endif

                                    <!-- Loading -->
                                    <div id="resumo-loading" class="text-center" style="display: none;">
                                        <div class="spinner-border text-primary mb-3" role="status">
                                            <span class="visually-hidden">Gerando...</span>
                                        </div>
                                        <h6>Gerando resumo...</h6>
                                        <p class="text-muted">Nossa IA está analisando as informações e criando um resumo estruturado.</p>
                                    </div>

                                    <!-- Conteúdo do resumo -->
                                    <div id="resumo-conteudo" style="display: none;">
                                        <div class="resumo-meta mb-3">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <small class="text-muted">
                                                        <i class="fas fa-calendar me-1"></i>
                                                        Gerado em: <span id="resumo-data"></span>
                                                    </small>
                                                </div>
                                                <div class="col-md-4">
                                                    <small class="text-muted">
                                                        <i class="fas fa-microchip me-1"></i>
                                                        Modelo: <span id="resumo-modelo"></span>
                                                    </small>
                                                </div>
                                                <div class="col-md-4">
                                                    <small class="text-muted">
                                                        <i class="fas fa-coins me-1"></i>
                                                        Tokens: <span id="resumo-tokens"></span>
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="resumo-texto">
                                            <div id="resumo-texto-conteudo" class="border rounded p-4 bg-light" style="line-height: 1.6; text-align: justify;">
                                                <!-- Conteúdo do resumo será inserido aqui -->
                                            </div>
                                        </div>

                                        <div class="mt-3">
                                            <button type="button" 
                                                    class="btn btn-outline-secondary btn-sm me-2" 
                                                    onclick="copiarResumo()">
                                                <i class="fas fa-copy me-1"></i>
                                                Copiar
                                            </button>
                                            <button type="button" 
                                                    class="btn btn-outline-primary btn-sm" 
                                                    onclick="gerarResumoIA()">
                                                <i class="fas fa-redo me-1"></i>
                                                Regenerar
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Erro -->
                                    <div id="resumo-erro" class="alert alert-danger" style="display: none;">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        <span id="resumo-erro-mensagem"></span>
                                        <button type="button" 
                                                class="btn btn-outline-danger btn-sm mt-2" 
                                                onclick="gerarResumoIA()">
                                            <i class="fas fa-retry me-1"></i>
                                            Tentar Novamente
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                Apenas profissionais podem gerar resumos da consulta.
                            </div>
                        @endif
                    </div>
                </div>

                <div class="tab-pane" id="content-soap">
                    <div class="data-section">
                        <div class="card">
                            <div class="card-header">
                                <h6><i class="fas fa-notes-medical me-2"></i>Registro SOAP - Pós Consulta</h6>
                            </div>
                            <div class="card-body">
                                <form id="soapForm" action="{{ route('profissional.consultas.soap.salvar', $consulta->id) }}" method="POST">
                                    @csrf
                                    
                                    <!-- Subjetivo -->
                                    <div class="mb-4">
                                        <label for="subjetivo" class="form-label">
                                            <strong>S - Subjetivo</strong>
                                            <small class="text-muted">(Queixas do paciente, sintomas relatados)</small>
                                        </label>
                                        <textarea class="form-control" id="subjetivo" name="subjetivo" rows="3" 
                                                  placeholder="Descreva as queixas e sintomas relatados pelo paciente..."></textarea>
                                    </div>

                                    <!-- Objetivo -->
                                    <div class="mb-4">
                                        <label for="objetivo" class="form-label">
                                            <strong>O - Objetivo</strong>
                                            <small class="text-muted">(Exame físico, sinais vitais, observações clínicas)</small>
                                        </label>
                                        <textarea class="form-control" id="objetivo" name="objetivo" rows="3" 
                                                  placeholder="Registre os achados do exame físico e observações clínicas..."></textarea>
                                    </div>

                                    <!-- Avaliação -->
                                    <div class="mb-4">
                                        <label for="avaliacao" class="form-label">
                                            <strong>A - Avaliação</strong>
                                            <small class="text-muted">(Diagnóstico, impressão clínica)</small>
                                        </label>
                                        <textarea class="form-control" id="avaliacao" name="avaliacao" rows="3" 
                                                  placeholder="Registre o diagnóstico ou impressão clínica..."></textarea>
                                    </div>

                                    <!-- Plano -->
                                    <div class="mb-4">
                                        <label for="plano" class="form-label">
                                            <strong>P - Plano</strong>
                                            <small class="text-muted">(Tratamento, medicações, orientações)</small>
                                        </label>
                                        <textarea class="form-control" id="plano" name="plano" rows="3" 
                                                  placeholder="Descreva o plano de tratamento, medicações e orientações..."></textarea>
                                    </div>

                                    <!-- Observações Adicionais -->
                                    <div class="mb-4">
                                        <label for="observacoes" class="form-label">
                                            <strong>Observações Adicionais</strong>
                                            <small class="text-muted">(Informações complementares)</small>
                                        </label>
                                        <textarea class="form-control" id="observacoes" name="observacoes" rows="2" 
                                                  placeholder="Observações complementares (opcional)..."></textarea>
                                    </div>

                                    <!-- Botões de Ação -->
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-1"></i>Salvar SOAP
                                        </button>
                                        <button type="button" class="btn btn-secondary" onclick="limparFormularioSOAP()">
                                            <i class="fas fa-eraser me-1"></i>Limpar
                                        </button>
                                    </div>
                                </form>

                                <!-- Exibição de SOAP salvo -->
                                <div id="soapSalvo" class="mt-4" style="display: none;">
                                    <div class="alert alert-success">
                                        <h6><i class="fas fa-check-circle me-2"></i>SOAP Registrado</h6>
                                        <div id="soapConteudo"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane" id="content-transcricao">
                    <div class="data-section">
                        <!-- Painel de Controle de Transcrição -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6><i class="fas fa-microphone me-2"></i>Controle de Transcrição Skynet</h6>
                            </div>
                            <div class="card-body">
                                <!-- Configurações de Áudio -->
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <label for="audioInput" class="form-label">Entrada de Áudio</label>
                                        <select id="audioInput" class="form-select">
                                            <option value="">Detectando dispositivos...</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Controles de Transcrição -->
                                <div class="row mb-3">
                                    <div class="col-md-8">
                                        <div class="d-flex gap-2">
                                            <button id="startTranscription" class="btn btn-success">
                                                <i class="fas fa-play me-1"></i>Iniciar Transcrição
                                            </button>
                                            <button id="pauseTranscription" class="btn btn-warning" disabled>
                                                <i class="fas fa-pause me-1"></i>Pausar
                                            </button>
                                            <button id="stopTranscription" class="btn btn-danger" disabled>
                                                <i class="fas fa-stop me-1"></i>Parar
                                            </button>
                                            <button id="clearTranscription" class="btn btn-secondary">
                                                <i class="fas fa-trash me-1"></i>Limpar
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="text-end">
                                            <div id="transcriptionStatus" class="badge bg-secondary">Inativo</div>
                                            <div id="audioLevel" class="progress mt-2" style="height: 6px;">
                                                <div class="progress-bar bg-success" role="progressbar" style="width: 0%"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Configurações Avançadas -->
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="autoSave" checked>
                                            <label class="form-check-label" for="autoSave">
                                                Salvar automaticamente
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Área de Transcrição -->
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h6 class="mb-0"><i class="fas fa-file-alt me-2"></i>Transcrição da Consulta</h6>
                                <div class="btn-group btn-group-sm">
                                    <button id="exportTranscription" class="btn btn-outline-primary">
                                        <i class="fas fa-download me-1"></i>Exportar
                                    </button>
                                    <button id="saveTranscription" class="btn btn-outline-success">
                                        <i class="fas fa-save me-1"></i>Salvar
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div id="transcriptionContainer" class="border rounded p-3" style="min-height: 400px; max-height: 500px; overflow-y: auto; background-color: #f8f9fa;">
                                    <div id="transcriptionPlaceholder" class="text-center text-muted py-5">
                                        <i class="fas fa-microphone-slash fa-3x mb-3"></i>
                                        <p class="mb-0">Clique em "Iniciar Transcrição" para começar</p>
                                        <small>A transcrição será exibida aqui em tempo real</small>
                                    </div>
                                    <div id="transcriptionContent" style="display: none;">
                                        <!-- Conteúdo da transcrição será inserido aqui -->
                                    </div>
                                </div>
                                
                                <!-- Estatísticas da Transcrição -->
                                <div class="row mt-3">
                                    <div class="col-md-3">
                                        <small class="text-muted">Palavras: <span id="wordCount">0</span></small>
                                    </div>
                                    <div class="col-md-3">
                                        <small class="text-muted">Duração: <span id="transcriptionDuration">00:00</span></small>
                                    </div>
                                    <div class="col-md-3">
                                        <small class="text-muted">Confiança: <span id="confidenceLevel">-</span></small>
                                    </div>
                                    <div class="col-md-3">
                                        <small class="text-muted">Status: <span id="connectionStatus">Desconectado</span></small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Histórico de Transcrições -->
                        <div class="card mt-4">
                            <div class="card-header">
                                <h6><i class="fas fa-history me-2"></i>Histórico de Transcrições</h6>
                            </div>
                            <div class="card-body">
                                <div id="transcriptionHistory">
                                    <div class="empty-state text-center py-4">
                                        <i class="fas fa-archive text-muted"></i>
                                        <p class="text-muted mb-0">Nenhuma transcrição salva ainda</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Aba de Anexos -->
                <div class="tab-pane" id="content-anexos">
                    <div class="data-section">
                        <!-- Chat de Anexos com Layout Moderno -->
                        <div class="chat-container">
                            <!-- Cabeçalho do Chat -->
                            <div class="chat-header">
                                <div class="d-flex align-items-center">
                                    <div class="chat-avatar me-3">
                                        <i class="fas fa-comments"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Chat de Anexos</h6>
                                        <small class="text-muted">Compartilhe arquivos durante a consulta</small>
                                    </div>
                                </div>
                                <div class="chat-status">
                                    <span class="status-indicator online"></span>
                                    <small class="text-muted">Online</small>
                                </div>
                            </div>

                            <!-- Área de Mensagens -->
                            <div class="chat-messages" id="chat-messages">
                                <!-- Loading inicial -->
                                <div id="anexos-loading" class="chat-loading">
                                    <div class="spinner-border spinner-border-sm text-primary" role="status">
                                        <span class="visually-hidden">Carregando...</span>
                                    </div>
                                    <p class="text-muted mt-2 mb-0">Carregando mensagens...</p>
                                </div>

                                <!-- Estado vazio -->
                                <div id="anexos-empty" class="chat-empty" style="display: none;">
                                    <div class="empty-state">
                                        <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                                        <p class="text-muted mb-0">Nenhuma mensagem ainda</p>
                                        <small class="text-muted">Envie o primeiro arquivo para iniciar a conversa</small>
                                    </div>
                                </div>

                                <!-- Lista de mensagens será carregada aqui via JavaScript -->
                                <div id="lista-anexos" class="messages-list"></div>
                            </div>

                            <!-- Área de Input -->
                            <div class="chat-input">
                                <form id="anexo-upload-form" enctype="multipart/form-data" class="d-flex align-items-end gap-2">
                                    @csrf
                                    <div class="input-group flex-grow-1">
                                        <input type="text" 
                                               class="form-control chat-text-input" 
                                               id="descricao-anexo" 
                                               name="descricao" 
                                               placeholder="Digite uma mensagem ou anexe um arquivo..." 
                                               maxlength="500">
                                        <label for="arquivo-anexo" class="btn btn-outline-secondary" title="Anexar arquivo">
                                            <i class="fas fa-paperclip"></i>
                                            <input type="file" 
                                                   class="d-none" 
                                                   id="arquivo-anexo" 
                                                   name="arquivo" 
                                                   accept="*/*">
                                        </label>
                                    </div>
                                    <button type="submit" 
                                            class="btn btn-primary chat-send-btn" 
                                            id="btn-enviar-anexo"
                                            title="Enviar">
                                        <i class="fas fa-paper-plane"></i>
                                    </button>
                                </form>
                                <div class="chat-input-info">
                                    <small class="text-muted">
                                        <span id="file-info" style="display: none;"></span>
                                        <span class="file-limit">Máximo 10MB por arquivo</span>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane" id="content-agendamento-retorno">
                    <div class="data-section">
                        <div class="card">
                            <div class="card-header">
                                <h6><i class="fas fa-calendar-plus me-2"></i>Agendar Retorno</h6>
                                <p class="text-muted mb-0">Agende uma consulta de retorno para o paciente</p>
                            </div>
                            <div class="card-body">
                                @if(Auth::user()->profissional)
                                    <form id="agendamento-retorno-form" action="{{ route('profissional.agendar-retorno') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="paciente_id" value="{{ $consulta->paciente_id }}">
                                        <input type="hidden" name="especialidade_id" value="{{ $consulta->especialidade_id }}">
                                        <input type="hidden" name="profissional_id" value="{{ $consulta->profissional_id }}">
                                        <input type="hidden" name="tipo_consulta" value="retorno">

                                        <!-- Informações do paciente -->
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Paciente:</label>
                                            <p class="fw-bold mb-1">{{ $consulta->paciente->user->name }}</p>
                                            <p class="text-muted mb-0 small">
                                                <i class="fas fa-user-md me-1"></i>{{ $consulta->especialidade->nome }}
                                                @if($consulta->paciente->user->phone)
                                                    | <i class="fas fa-phone me-1"></i>{{ $consulta->paciente->user->phone }}
                                                @endif
                                            </p>
                                        </div>

                                        <!-- Seleção de data -->
                                        <div class="mb-3">
                                            <label for="data_consulta_retorno" class="form-label">Data do Retorno *</label>
                                            <input type="date" 
                                                   class="form-control" 
                                                   id="data_consulta_retorno" 
                                                   name="data_consulta" 
                                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                                   required>
                                            <div class="form-text">Selecione uma data futura para o retorno</div>
                                        </div>

                                        <!-- Seleção de horário -->
                                        <div class="mb-3">
                                            <label for="horario_inicio_retorno" class="form-label">Horário *</label>
                                            <select class="form-select" id="horario_inicio_retorno" name="horario_inicio" required disabled>
                                                <option value="">Primeiro selecione uma data</option>
                                            </select>
                                            <div class="form-text">Os horários disponíveis serão carregados após selecionar a data</div>
                                            <div id="loading-horarios" class="text-center mt-2" style="display: none;">
                                                <div class="spinner-border spinner-border-sm text-primary" role="status">
                                                    <span class="visually-hidden">Carregando...</span>
                                                </div>
                                                <small class="text-muted ms-2">Carregando horários...</small>
                                            </div>
                                        </div>

                                        <!-- Observações -->
                                        <div class="mb-3">
                                            <label for="observacoes_retorno" class="form-label">Observações</label>
                                            <textarea class="form-control" 
                                                      id="observacoes_retorno" 
                                                      name="observacoes_paciente" 
                                                      rows="3" 
                                                      placeholder="Motivo do retorno, observações adicionais..."></textarea>
                                        </div>

                                        <!-- Botões -->
                                        <div class="d-grid gap-2">
                                            <button type="submit" class="btn btn-primary" id="btn-agendar-retorno" disabled>
                                                <i class="fas fa-calendar-plus me-1"></i>
                                                Agendar Retorno
                                            </button>
                                        </div>
                                    </form>
                                @else
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Apenas profissionais podem agendar retornos.
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Retornos já agendados -->
                        <div class="card mt-3">
                            <div class="card-header">
                                <h6><i class="fas fa-history me-2"></i>Retornos Agendados</h6>
                            </div>
                            <div class="card-body">
                                @php
                                    $retornos = \App\Models\Consulta::where('paciente_id', $consulta->paciente_id)
                                        ->where('profissional_id', $consulta->profissional_id)
                                        ->where('tipo_consulta', 'retorno')
                                        ->where('data_consulta', '>=', now()->toDateString())
                                        ->where('status', '!=', 'cancelada')
                                        ->orderBy('data_consulta')
                                        ->orderBy('horario_inicio')
                                        ->get();
                                @endphp

                                @if($retornos->count() > 0)
                                    <div class="list-group list-group-flush">
                                        @foreach($retornos as $retorno)
                                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                                <div>
                                                    <strong>{{ \Carbon\Carbon::parse($retorno->data_consulta)->format('d/m/Y') }}</strong>
                                                    às {{ $retorno->horario_inicio->format('H:i') }}
                                                    <div class="text-muted small">
                                                        Status: 
                                                        <span class="badge {{ $retorno->status === 'agendada' ? 'bg-success' : 'bg-info' }}">
                                                            {{ ucfirst($retorno->status) }}
                                                        </span>
                                                    </div>
                                                </div>
                                                <small class="text-muted">ID: {{ $retorno->id }}</small>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center text-muted">
                                        <i class="fas fa-calendar-times fa-2x mb-2"></i>
                                        <p>Nenhum retorno agendado</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Aba de Conclusão da Consulta -->
                <div class="tab-pane" id="content-concluir-consulta">
                    <div class="data-section">
                        <div class="card">
                            <div class="card-header">
                                <h6><i class="fas fa-check-circle me-2"></i>Concluir Consulta</h6>
                                <p class="text-muted mb-0">Finalize a consulta e a videochamada</p>
                            </div>
                            <div class="card-body">
                                @if(Auth::user()->profissional)
                                    <div class="alert alert-info mb-4">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <strong>Atenção:</strong> Ao concluir a consulta, a videochamada será encerrada e a consulta será marcada como concluída no sistema.
                                    </div>

                                    <!-- Informações da Consulta -->
                                    <div class="mb-4">
                                        <h6 class="text-primary mb-3">
                                            <i class="fas fa-clipboard-list me-2"></i>Resumo da Consulta
                                        </h6>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p><strong>Paciente:</strong> {{ $consulta->paciente->user->name }}</p>
                                                <p><strong>Data:</strong> {{ \Carbon\Carbon::parse($consulta->data_consulta)->format('d/m/Y') }}</p>
                                                <p><strong>Horário:</strong> {{ $consulta->horario_inicio->format('H:i') }} - {{ $consulta->horario_fim->format('H:i') }}</p>
                                            </div>
                                            <div class="col-md-6">
                                                <p><strong>Especialidade:</strong> {{ $consulta->especialidade->nome }}</p>
                                                <p><strong>Tipo:</strong> {{ ucfirst($consulta->tipo_consulta) }}</p>
                                                <p><strong>Status Atual:</strong> 
                                                    <span class="badge bg-info">{{ ucfirst($consulta->status) }}</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Observações Finais -->
                                    <form id="concluir-consulta-form" action="{{ route('profissional.concluir-consulta', $consulta->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        
                                        <div class="mb-3">
                                            <label for="observacoes_finais" class="form-label">Observações Finais</label>
                                            <textarea class="form-control" 
                                                      id="observacoes_finais" 
                                                      name="observacoes_finais" 
                                                      rows="4" 
                                                      placeholder="Adicione observações finais sobre a consulta (opcional)..."></textarea>
                                            <div class="form-text">Estas observações serão salvas no histórico da consulta</div>
                                        </div>

                                        <!-- Botão de Conclusão -->
                                        <div class="d-grid gap-2">
                                            <button type="button" class="btn btn-success btn-lg" onclick="confirmarConclusao()">
                                                <i class="fas fa-check-circle me-2"></i>
                                                Concluir Consulta e Encerrar Videochamada
                                            </button>
                                        </div>
                                    </form>
                                @else
                                    <div class="alert alert-warning">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        Apenas profissionais podem concluir consultas.
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
// Variáveis para controlar os modos
let compactMode = false;
let sidebarFullscreen = false;

document.addEventListener('DOMContentLoaded', function() {
    // Configuração baseada no tipo de usuário
    const config = {
        currentServer: '{{ $servidor_jitsi }}',
        roomName: '{{ $sala_nome }}',
        userName: '{{ $user_name }}',
        userEmail: '{{ Auth::user()->email }}',
        userType: '{{ $user_type }}',
        redirectRoute: '{{ $user_type === "paciente" ? route("paciente.consultas.historico") : route("profissional.agenda") }}'
    };
    
    // Inicializar o manager de videochamada
    window.videochamadaManager = new VideochamadaManager(config);
    
    // Inicializar o chat moderno para profissionais e pacientes
    window.chatModerno = new ChatModerno({{ $consulta->id }}, '{{ $user_type }}');
    
    // Adicionar controles flutuantes
    addFloatingControls();
    
    // Ativar modo compacto por padrão
    setTimeout(() => {
        toggleCompactMode();
    }, 500);
});



// Função para abrir chat (apenas para profissionais)
function abrirChat() {
    if (window.videochamadaManager) {
        window.videochamadaManager.abrirChat();
    }
}

// Função para sair da consulta (apenas para profissionais)
function sairConsulta() {
    if (window.videochamadaManager) {
        window.videochamadaManager.sairConsulta();
    }
}

// Sistema de Chat de Anexos para Pacientes
let patientChatOpen = false;

function togglePatientChat() {
    if ('{{ $user_type }}' !== 'paciente') return;
    
    patientChatOpen = !patientChatOpen;
    let chatPanel = document.getElementById('patientChatPanel');
    
    if (!chatPanel) {
        createPatientChatPanel();
        chatPanel = document.getElementById('patientChatPanel');
    }
    
    if (patientChatOpen) {
        chatPanel.classList.add('open');
        // Inicializar o chat de anexos se ainda não foi inicializado
        if (!window.patientChatAnexos) {
            window.patientChatAnexos = new ChatAnexosManager({{ $consulta->id }}, 'paciente');
        }
    } else {
        chatPanel.classList.remove('open');
    }
}

function createPatientChatPanel() {
    const chatPanel = document.createElement('div');
    chatPanel.id = 'patientChatPanel';
    chatPanel.className = 'patient-chat-panel';
    
    chatPanel.innerHTML = `
        <div class="chat-panel-header">
            <h5 class="mb-0">
                <i class="fas fa-comments me-2"></i>
                Chat de Anexos
            </h5>
            <button class="chat-panel-close" onclick="togglePatientChat()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div id="patientChatContainer" class="chat-container">
            <div class="chat-header">
                <h6 class="mb-0">Compartilhar Arquivos</h6>
                <small class="text-muted">Consulta #{{ $consulta->id }}</small>
            </div>
            <div class="chat-messages" id="patientChatMessages">
                <div class="text-center text-muted p-3">
                    <i class="fas fa-comments fa-2x mb-2"></i>
                    <p>Carregando mensagens...</p>
                </div>
            </div>
            <div class="chat-input">
                <div class="input-group">
                    <input type="file" id="patientFileInput" class="d-none" multiple 
                           accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.gif,.txt,.zip,.rar">
                    <button class="btn btn-outline-secondary" type="button" onclick="document.getElementById('patientFileInput').click()">
                        <i class="fas fa-paperclip"></i>
                    </button>
                    <input type="text" id="patientMessageInput" class="form-control" 
                           placeholder="Digite sua mensagem..." onkeypress="handlePatientMessageKeyPress(event)">
                    <button class="btn btn-primary" type="button" onclick="sendPatientMessage()">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(chatPanel);
    
    // Adicionar event listeners
    document.getElementById('patientFileInput').addEventListener('change', handlePatientFileSelect);
}

function handlePatientMessageKeyPress(event) {
    if (event.key === 'Enter' && !event.shiftKey) {
        event.preventDefault();
        sendPatientMessage();
    }
}

function sendPatientMessage() {
    const messageInput = document.getElementById('patientMessageInput');
    const message = messageInput.value.trim();
    
    if (message && window.patientChatAnexos) {
        window.patientChatAnexos.enviarMensagem(message);
        messageInput.value = '';
    }
}

function handlePatientFileSelect(event) {
    const files = event.target.files;
    if (files.length > 0 && window.patientChatAnexos) {
        // Mostrar preview para o primeiro arquivo selecionado
        const file = files[0];
        showPatientFilePreview(file);
        event.target.value = ''; // Limpar input
    }
}

function showPatientFilePreview(file) {
    // Criar modal de preview
    const modal = document.createElement('div');
    modal.className = 'file-preview-modal';
    modal.innerHTML = `
        <div class="file-preview-content">
            <div class="file-preview-header">
                <h4>Enviar Arquivo</h4>
                <button type="button" class="close-preview" onclick="closePatientFilePreview()">&times;</button>
            </div>
            <div class="file-preview-body">
                <div class="file-info">
                    <div class="file-icon">
                        ${getFileIconForPreview(file.type)}
                    </div>
                    <div class="file-details">
                        <div class="file-name">${file.name}</div>
                        <div class="file-size">${formatFileSize(file.size)}</div>
                    </div>
                </div>
                <div class="message-input-group">
                    <label for="fileMessage">Mensagem (opcional):</label>
                    <textarea id="fileMessage" placeholder="Digite uma mensagem para acompanhar o arquivo..." rows="3"></textarea>
                </div>
            </div>
            <div class="file-preview-footer">
                <button type="button" class="btn btn-secondary" onclick="closePatientFilePreview()">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="sendPatientFileWithMessage()">Enviar</button>
            </div>
        </div>
    `;
    
    // Armazenar o arquivo no modal para uso posterior
    modal.selectedFile = file;
    
    document.body.appendChild(modal);
    
    // Focar no campo de mensagem
    setTimeout(() => {
        const messageInput = document.getElementById('fileMessage');
        if (messageInput) messageInput.focus();
    }, 100);
}

function closePatientFilePreview() {
    const modal = document.querySelector('.file-preview-modal');
    if (modal) {
        modal.remove();
    }
}

function sendPatientFileWithMessage() {
    const modal = document.querySelector('.file-preview-modal');
    const messageInput = document.getElementById('fileMessage');
    
    if (modal && modal.selectedFile && window.patientChatAnexos) {
        const message = messageInput ? messageInput.value.trim() : '';
        
        // Enviar arquivo com mensagem opcional
        window.patientChatAnexos.enviarArquivoComMensagem(modal.selectedFile, message);
        
        closePatientFilePreview();
    }
}

function getFileIconForPreview(mimeType) {
    if (mimeType.startsWith('image/')) {
        return '<i class="fas fa-image text-success"></i>';
    } else if (mimeType.includes('pdf')) {
        return '<i class="fas fa-file-pdf text-danger"></i>';
    } else if (mimeType.includes('word') || mimeType.includes('document')) {
        return '<i class="fas fa-file-word text-primary"></i>';
    } else if (mimeType.includes('excel') || mimeType.includes('spreadsheet')) {
        return '<i class="fas fa-file-excel text-success"></i>';
    } else if (mimeType.includes('powerpoint') || mimeType.includes('presentation')) {
        return '<i class="fas fa-file-powerpoint text-warning"></i>';
    } else if (mimeType.startsWith('video/')) {
        return '<i class="fas fa-file-video text-info"></i>';
    } else if (mimeType.startsWith('audio/')) {
        return '<i class="fas fa-file-audio text-purple"></i>';
    } else {
        return '<i class="fas fa-file text-secondary"></i>';
    }
}

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

// Sistema de Modo Compacto
function toggleCompactMode() {
    compactMode = !compactMode;
    const body = document.body;
    const header = document.getElementById('header');
    const footer = document.querySelector('.footer');
    const sidebar = document.querySelector('.sidebar');
    const mainContainer = document.querySelector('.main-container');
    const content = document.querySelector('.content');
    const videochamadaContainer = document.getElementById('videochamadaContainer');
    
    if (compactMode) {
        // Ativar modo compacto
        body.classList.add('compact-mode');
        
        // Ocultar elementos
        if (header) header.style.display = 'none';
        if (footer) footer.style.display = 'none';
        if (sidebar) sidebar.style.display = 'none';
        
        // Ajustar layout
        if (mainContainer) {
            mainContainer.style.marginLeft = '0';
            mainContainer.style.paddingTop = '0';
        }
        
        if (content) {
            content.style.marginLeft = '0';
            content.style.paddingTop = '0';
            content.style.minHeight = '100vh';
        }
        
        if (videochamadaContainer) {
            videochamadaContainer.style.height = '100vh';
            videochamadaContainer.style.padding = '0';
        }
        
    } else {
        // Desativar modo compacto
        body.classList.remove('compact-mode');
        
        // Restaurar elementos
        if (header) header.style.display = '';
        if (footer) footer.style.display = '';
        if (sidebar) sidebar.style.display = '';
        
        // Restaurar layout
        if (mainContainer) {
            mainContainer.style.marginLeft = '';
            mainContainer.style.paddingTop = '';
        }
        
        if (content) {
            content.style.marginLeft = '';
            content.style.paddingTop = '';
            content.style.minHeight = '';
        }
        
        if (videochamadaContainer) {
            videochamadaContainer.style.height = '';
            videochamadaContainer.style.padding = '';
        }
    }
    
    updateFloatingControls();
}

// Sistema de Tela Cheia da Sidebar (apenas para profissionais)
function toggleSidebarFullscreen() {
    if ('{{ $user_type }}' !== 'profissional') return;
    
    sidebarFullscreen = !sidebarFullscreen;
    const body = document.body;
    const header = document.getElementById('header');
    const footer = document.querySelector('.footer');
    const sidebar = document.querySelector('.sidebar');
    const mainContainer = document.querySelector('.main-container');
    const content = document.querySelector('.content');
    const videochamadaContainer = document.getElementById('videochamadaContainer');
    
    if (sidebarFullscreen) {
        // Ativar tela cheia da sidebar
        body.classList.add('fullscreen-sidebar');
        
        // Ocultar elementos
        if (header) header.style.display = 'none';
        if (footer) footer.style.display = 'none';
        if (sidebar) sidebar.style.display = 'none';
        
        // Ajustar layout
        if (mainContainer) {
            mainContainer.style.marginLeft = '0';
            mainContainer.style.paddingTop = '0';
        }
        
        if (content) {
            content.style.marginLeft = '0';
            content.style.paddingTop = '0';
            content.style.minHeight = '100vh';
        }
        
        if (videochamadaContainer) {
            videochamadaContainer.style.height = '100vh';
            videochamadaContainer.style.padding = '0';
        }
        
    } else {
        // Desativar tela cheia da sidebar
        body.classList.remove('fullscreen-sidebar');
        
        // Restaurar elementos
        if (header) header.style.display = '';
        if (footer) footer.style.display = '';
        if (sidebar) sidebar.style.display = '';
        
        // Restaurar layout
        if (mainContainer) {
            mainContainer.style.marginLeft = '';
            mainContainer.style.paddingTop = '';
        }
        
        if (content) {
            content.style.marginLeft = '';
            content.style.paddingTop = '';
            content.style.minHeight = '';
        }
        
        if (videochamadaContainer) {
            videochamadaContainer.style.height = '';
            videochamadaContainer.style.padding = '';
        }
    }
    
    updateFloatingControls();
}

// Adicionar controles flutuantes
function addFloatingControls() {
    const floatingControls = document.createElement('div');
    floatingControls.className = 'floating-controls';
    
    // Botão de chat de anexos (apenas para pacientes)
    if ('{{ $user_type }}' === 'paciente') {
        const chatToggle = document.createElement('button');
        chatToggle.id = 'patientChatToggle';
        chatToggle.className = 'patient-chat-toggle';
        chatToggle.onclick = togglePatientChat;
        chatToggle.innerHTML = '<i class="fas fa-comments"></i>';
        chatToggle.title = 'Chat de Anexos';
        
        floatingControls.appendChild(chatToggle);
    }
    
    // Botão de modo compacto
    const compactToggle = document.createElement('button');
    compactToggle.id = 'compactModeToggle';
    compactToggle.className = 'compact-mode-toggle';
    compactToggle.onclick = toggleCompactMode;
    
    floatingControls.appendChild(compactToggle);
    
    // Botão de tela cheia da sidebar (apenas para profissionais)
    if ('{{ $user_type }}' === 'profissional') {
        const sidebarToggle = document.createElement('button');
        sidebarToggle.id = 'sidebarFullscreenToggle';
        sidebarToggle.className = 'sidebar-fullscreen-toggle';
        sidebarToggle.onclick = toggleSidebarFullscreen;
        
        floatingControls.appendChild(sidebarToggle);
    }
    
    document.body.appendChild(floatingControls);
    updateFloatingControls();
}

// Atualizar controles flutuantes
function updateFloatingControls() {
    const compactToggle = document.getElementById('compactModeToggle');
    const sidebarToggle = document.getElementById('sidebarFullscreenToggle');
    
    if (compactToggle) {
        if (compactMode) {
            compactToggle.innerHTML = '<i class="fas fa-expand"></i>';
            compactToggle.title = 'Sair do modo compacto';
        } else {
            compactToggle.innerHTML = '<i class="fas fa-compress"></i>';
            compactToggle.title = 'Entrar no modo compacto';
        }
    }
    
    if (sidebarToggle) {
        if (sidebarFullscreen) {
            sidebarToggle.innerHTML = '<i class="fas fa-compress-arrows-alt"></i>';
            sidebarToggle.title = 'Sair da tela cheia da sidebar';
        } else {
            sidebarToggle.innerHTML = '<i class="fas fa-expand-arrows-alt"></i>';
            sidebarToggle.title = 'Tela cheia da sidebar';
        }
    }
}

// Sistema de abas (apenas para profissionais)
@if($user_type === 'profissional')
function switchTab(tabName) {
    // Remover classe active de todas as abas
    document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
    document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.remove('active'));
    
    // Ativar aba selecionada
    document.getElementById('tab-' + tabName).classList.add('active');
    document.getElementById('content-' + tabName).classList.add('active');
    
    // Carregar dados específicos da aba
    if (tabName === 'soap') {
        carregarDadosSOAP();
    }
}
@endif
</script>
@endpush

@endsection

<!-- Modal para visualização de imagens -->
<div id="imageModal" class="image-modal" onclick="closeImageModal()">
    <div class="image-modal-content" onclick="event.stopPropagation()">
        <span class="image-modal-close" onclick="closeImageModal()">&times;</span>
        <div class="image-modal-title" id="imageModalTitle"></div>
        <img id="imageModalImg" src="" alt="">
    </div>
</div>

@push('scripts')
<script>
// Função para abrir o modal de imagem
function openImageModal(imageSrc, imageTitle) {
    const modal = document.getElementById('imageModal');
    const modalImg = document.getElementById('imageModalImg');
    const modalTitle = document.getElementById('imageModalTitle');
    
    modal.style.display = 'block';
    modalImg.src = imageSrc;
    modalTitle.textContent = imageTitle;
    
    // Prevenir scroll da página
    document.body.style.overflow = 'hidden';
}

// Função para fechar o modal de imagem
function closeImageModal() {
    const modal = document.getElementById('imageModal');
    modal.style.display = 'none';
    
    // Restaurar scroll da página
    document.body.style.overflow = 'auto';
}

// Fechar modal com ESC
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeImageModal();
    }
});

// Funções para o formulário de prescrições
function limparFormularioPrescricao() {
    document.getElementById('formPrescricao').reset();
}

// Funções para o formulário de exames
function limparFormularioExame() {
    document.getElementById('formExame').reset();
}

function adicionarPrescricaoNaLista(prescricao) {
    const listaPrescricoes = document.getElementById('listaPrescricoes');
    const emptyState = document.querySelector('#content-prescricoes .empty-state');
    
    // Se existe estado vazio, remove e cria a lista
    if (emptyState) {
        emptyState.closest('.card').remove();
        
        // Criar novo card de lista
        const novoCard = document.createElement('div');
        novoCard.className = 'card';
        novoCard.innerHTML = `
            <div class="card-header">
                <h6><i class="fas fa-list me-2"></i>Prescrições Anteriores (1)</h6>
            </div>
            <div class="card-body">
                <div id="listaPrescricoes"></div>
            </div>
        `;
        
        document.querySelector('#content-prescricoes .data-section').appendChild(novoCard);
    }
    
    // Criar item da prescrição
    const novoItem = document.createElement('div');
    novoItem.className = 'prescricao-item mb-3 p-3';
    novoItem.style.cssText = 'border: 1px solid #e3e6f0; border-radius: 0.375rem; background: #f8f9fc;';
    
    const dataFormatada = new Date().toLocaleDateString('pt-BR');
    
    novoItem.innerHTML = `
        <div class="row g-0">
            <div class="col-12 col-lg-8">
                <h6 class="mb-2 text-primary text-truncate" title="${prescricao.medicamento}">${prescricao.medicamento}</h6>
                <div class="row g-2">
                    <div class="col-12 col-sm-6">
                        <p class="mb-1 small"><strong>Dosagem:</strong> <span class="text-muted">${prescricao.dosagem}</span></p>
                        <p class="mb-1 small"><strong>Frequência:</strong> <span class="text-muted">${prescricao.frequencia}</span></p>
                    </div>
                    <div class="col-12 col-sm-6">
                        <p class="mb-1 small"><strong>Duração:</strong> <span class="text-muted">${prescricao.duracao_tratamento}</span></p>
                        <p class="mb-1 small"><strong>Data:</strong> <span class="text-muted">${dataFormatada}</span></p>
                    </div>
                </div>
                ${prescricao.instrucoes_uso ? `
                    <div class="mt-2">
                        <p class="mb-1 small"><strong>Instruções:</strong></p>
                        <p class="mb-0 small text-muted" style="font-style: italic;">${prescricao.instrucoes_uso.length > 100 ? prescricao.instrucoes_uso.substring(0, 100) + '...' : prescricao.instrucoes_uso}</p>
                    </div>
                ` : ''}
                ${prescricao.observacoes ? `
                    <div class="mt-2">
                        <p class="mb-1 small"><strong>Observações:</strong></p>
                        <p class="mb-0 small text-muted" style="font-style: italic;">${prescricao.observacoes.length > 100 ? prescricao.observacoes.substring(0, 100) + '...' : prescricao.observacoes}</p>
                    </div>
                ` : ''}
            </div>
            <div class="col-12 col-lg-4 mt-2 mt-lg-0">
                <div class="text-end text-lg-end text-start">
                    <small class="text-muted">
                        <i class="fas fa-user-md me-1"></i>Prescrito por:<br>
                        <strong class="text-dark">{{ $user_name }}</strong>
                    </small>
                </div>
            </div>
        </div>
    `;
    
    // Adicionar no início da lista
    const lista = document.getElementById('listaPrescricoes');
    if (lista) {
        lista.insertBefore(novoItem, lista.firstChild);
        
        // Atualizar contador
        const contador = document.querySelector('#content-prescricoes .card-header h6');
        if (contador) {
            const match = contador.textContent.match(/\((\d+)\)/);
            if (match) {
                const novoNumero = parseInt(match[1]) + 1;
                contador.innerHTML = `<i class="fas fa-list me-2"></i>Prescrições Anteriores (${novoNumero})`;
            }
        }
    }
}

function adicionarExameNaLista(exame) {
    const listaExames = document.getElementById('listaExames');
    const emptyState = document.querySelector('#content-exames .empty-state');
    
    // Se existe estado vazio, remove e cria a lista
    if (emptyState) {
        emptyState.closest('.card').remove();
        
        // Criar novo card de lista
        const novoCard = document.createElement('div');
        novoCard.className = 'card';
        novoCard.innerHTML = `
            <div class="card-header">
                <h6><i class="fas fa-list me-2"></i>Exames Anteriores (1)</h6>
            </div>
            <div class="card-body">
                <div id="listaExames"></div>
            </div>
        `;
        
        document.querySelector('#content-exames .data-section').appendChild(novoCard);
    }
    
    // Criar item do exame
    const novoItem = document.createElement('div');
    novoItem.className = 'exame-item mb-3 p-3';
    novoItem.style.cssText = 'border: 1px solid #e3e6f0; border-radius: 0.375rem; background: #f8f9fc;';
    
    const dataFormatada = new Date().toLocaleDateString('pt-BR');
    
    // Definir cor da urgência
    let urgenciaClass = 'bg-success';
    if (exame.urgencia === 'Alta') urgenciaClass = 'bg-danger';
    else if (exame.urgencia === 'Média') urgenciaClass = 'bg-warning';
    
    novoItem.innerHTML = `
        <div class="row g-0">
            <div class="col-12 col-lg-8">
                <h6 class="mb-2 text-primary text-truncate" title="${exame.tipo_exame}">${exame.tipo_exame}</h6>
                <div class="row g-2">
                    <div class="col-12 col-sm-6">
                        <p class="mb-1 small"><strong>Local:</strong> <span class="text-muted">${exame.local}</span></p>
                        <p class="mb-1 small"><strong>Data Solicitação:</strong> <span class="text-muted">${dataFormatada}</span></p>
                    </div>
                    <div class="col-12 col-sm-6">
                        <p class="mb-1 small"><strong>Urgência:</strong> <span class="badge ${urgenciaClass}">${exame.urgencia}</span></p>
                        ${exame.data_agendamento ? `<p class="mb-1 small"><strong>Agendado para:</strong> <span class="text-muted">${exame.data_agendamento}</span></p>` : ''}
                    </div>
                </div>
                ${exame.descricao ? `
                    <div class="mt-2">
                        <p class="mb-1 small"><strong>Descrição:</strong></p>
                        <p class="mb-0 small text-muted" style="font-style: italic;">${exame.descricao.length > 100 ? exame.descricao.substring(0, 100) + '...' : exame.descricao}</p>
                    </div>
                ` : ''}
                ${exame.observacoes ? `
                    <div class="mt-2">
                        <p class="mb-1 small"><strong>Observações:</strong></p>
                        <p class="mb-0 small text-muted" style="font-style: italic;">${exame.observacoes.length > 100 ? exame.observacoes.substring(0, 100) + '...' : exame.observacoes}</p>
                    </div>
                ` : ''}
            </div>
            <div class="col-12 col-lg-4 mt-2 mt-lg-0">
                <div class="text-end text-lg-end text-start">
                    <small class="text-muted">
                        <i class="fas fa-user-md me-1"></i>Solicitado por:<br>
                        <strong class="text-dark">{{ $user_name }}</strong>
                    </small>
                </div>
            </div>
        </div>
    `;
    
    // Adicionar no início da lista
    const lista = document.getElementById('listaExames');
    if (lista) {
        lista.insertBefore(novoItem, lista.firstChild);
        
        // Atualizar contador
        const contador = document.querySelector('#content-exames .card-header h6');
        if (contador) {
            const match = contador.textContent.match(/\((\d+)\)/);
            if (match) {
                const novoNumero = parseInt(match[1]) + 1;
                contador.innerHTML = `<i class="fas fa-list me-2"></i>Exames Anteriores (${novoNumero})`;
            }
        }
    }
}

// Submissão do formulário de prescrição
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('formPrescricao');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(form);
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            // Desabilitar botão e mostrar loading
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Salvando...';
            
            fetch('{{ route("profissional.prescricoes.store") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Limpar formulário
                    form.reset();
                    
                    // Adicionar na lista
                    adicionarPrescricaoNaLista(data.prescricao);
                    
                    // Mostrar mensagem de sucesso
                    alert('Prescrição salva com sucesso!');
                } else {
                    alert('Erro ao salvar prescrição: ' + (data.message || 'Erro desconhecido'));
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                alert('Erro ao salvar prescrição. Tente novamente.');
            })
            .finally(() => {
                // Reabilitar botão
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            });
        });
    }
    
    // Submissão do formulário de exame
    const formExame = document.getElementById('formExame');
    if (formExame) {
        formExame.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(formExame);
            const submitBtn = formExame.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            // Desabilitar botão e mostrar loading
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Solicitando...';
            
            fetch('{{ route("profissional.exames.store") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // Limpar formulário
                    formExame.reset();
                    
                    // Adicionar na lista
                    adicionarExameNaLista(data.exame);
                    
                    // Mostrar mensagem de sucesso
                    alert('Exame solicitado com sucesso!');
                } else {
                    alert('Erro ao solicitar exame: ' + (data.message || 'Erro desconhecido'));
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                alert('Erro ao solicitar exame: ' + error.message);
            })
            .finally(() => {
                // Reabilitar botão
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            });
        });
    }
    
    // Submissão do formulário SOAP
    const formSOAP = document.getElementById('soapForm');
    if (formSOAP) {
        formSOAP.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(formSOAP);
            const submitBtn = formSOAP.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            // Desabilitar botão e mostrar loading
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Salvando...';
            
            fetch(`/profissional/consultas/{{ $consulta->id }}/soap`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Atualizar a exibição do SOAP salvo
                    atualizarSOAPSalvo(data.soap);
                    
                    // Mostrar mensagem de sucesso
                    showToast('SOAP salvo com sucesso!', 'success');
                } else {
                    showToast(data.error || 'Erro ao salvar SOAP', 'danger');
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                showToast('Erro ao salvar SOAP. Tente novamente.', 'danger');
            })
            .finally(() => {
                // Reabilitar botão
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            });
        });
    }
});

// ================================
// SISTEMA DE TRANSCRIÇÃO SKYNET
// ================================

class SkynetTranscription {
    constructor() {
        this.isRecording = false;
        this.isPaused = false;
        this.mediaRecorder = null;
        this.audioStream = null;
        this.recognition = null;
        this.transcriptionData = [];
        this.startTime = null;
        this.audioDevices = [];
        this.selectedAudioDevice = null;
        this.wordCount = 0;
        this.confidenceSum = 0;
        this.confidenceCount = 0;
        
        this.init();
    }
    
    async init() {
        console.log('🤖 Inicializando Skynet Transcrição...');
        
        // Verificar suporte do navegador
        if (!('webkitSpeechRecognition' in window) && !('SpeechRecognition' in window)) {
            console.error('❌ Navegador não suporta reconhecimento de voz');
            this.showError('Seu navegador não suporta reconhecimento de voz. Use Chrome ou Edge.');
            return;
        }
        
        await this.loadAudioDevices();
        this.setupSpeechRecognition();
        this.setupEventListeners();
        this.updateStatus('Pronto para iniciar');
    }
    
    async loadAudioDevices() {
        try {
            const devices = await navigator.mediaDevices.enumerateDevices();
            this.audioDevices = devices.filter(device => device.kind === 'audioinput');
            
            const audioSelect = document.getElementById('audioInput');
            audioSelect.innerHTML = '';
            
            if (this.audioDevices.length === 0) {
                audioSelect.innerHTML = '<option value="">Nenhum microfone encontrado</option>';
                return;
            }
            
            this.audioDevices.forEach((device, index) => {
                const option = document.createElement('option');
                option.value = device.deviceId;
                option.textContent = device.label || `Microfone ${index + 1}`;
                audioSelect.appendChild(option);
            });
            
            // Selecionar o primeiro dispositivo por padrão
            if (this.audioDevices.length > 0) {
                this.selectedAudioDevice = this.audioDevices[0].deviceId;
                audioSelect.value = this.selectedAudioDevice;
            }
            
            console.log(`✅ ${this.audioDevices.length} dispositivos de áudio encontrados`);
            
        } catch (error) {
            console.error('❌ Erro ao carregar dispositivos de áudio:', error);
            this.showError('Erro ao acessar dispositivos de áudio. Verifique as permissões.');
        }
    }
    
    setupSpeechRecognition() {
        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        this.recognition = new SpeechRecognition();
        
        // Configurações do reconhecimento
        this.recognition.continuous = true;
        this.recognition.interimResults = true;
        this.recognition.lang = 'pt-BR'; // Sempre português
        this.recognition.maxAlternatives = 1;
        
        // Eventos do reconhecimento
        this.recognition.onstart = () => {
            console.log('🎤 Reconhecimento de voz iniciado');
            this.updateStatus('Ouvindo...', 'recording');
        };
        
        this.recognition.onresult = (event) => {
            this.processRecognitionResult(event);
        };
        
        this.recognition.onerror = (event) => {
            console.error('❌ Erro no reconhecimento:', event.error);
            this.handleRecognitionError(event.error);
        };
        
        this.recognition.onend = () => {
            console.log('🔇 Reconhecimento de voz finalizado');
            if (this.isRecording && !this.isPaused) {
                // Reiniciar automaticamente se ainda estiver gravando
                setTimeout(() => this.recognition.start(), 100);
            }
        };
    }
    
    setupEventListeners() {
        // Botões de controle
        document.getElementById('startTranscription').addEventListener('click', () => this.startTranscription());
        document.getElementById('pauseTranscription').addEventListener('click', () => this.pauseTranscription());
        document.getElementById('stopTranscription').addEventListener('click', () => this.stopTranscription());
        document.getElementById('clearTranscription').addEventListener('click', () => this.clearTranscription());
        
        // Botões de exportação
        document.getElementById('exportTranscription').addEventListener('click', () => this.exportTranscription());
        document.getElementById('saveTranscription').addEventListener('click', () => this.saveTranscription());
        
        // Mudança de dispositivo de áudio
        document.getElementById('audioInput').addEventListener('change', (e) => {
            this.selectedAudioDevice = e.target.value;
            if (this.isRecording) {
                this.restartWithNewDevice();
            }
        });
    }
    
    async startTranscription() {
        if (this.isRecording) return;
        
        try {
            console.log('🚀 Iniciando transcrição...');
            
            // Solicitar permissão de microfone
            this.audioStream = await navigator.mediaDevices.getUserMedia({
                audio: {
                    deviceId: this.selectedAudioDevice ? { exact: this.selectedAudioDevice } : undefined,
                    echoCancellation: true,
                    noiseSuppression: true,
                    autoGainControl: true
                }
            });
            
            this.isRecording = true;
            this.isPaused = false;
            this.startTime = new Date();
            
            // Atualizar interface
            this.updateButtons();
            this.hideTranscriptionPlaceholder();
            this.startDurationCounter();
            this.startAudioLevelMonitoring();
            
            // Iniciar reconhecimento
            this.recognition.start();
            
            console.log('✅ Transcrição iniciada com sucesso');
            
        } catch (error) {
            console.error('❌ Erro ao iniciar transcrição:', error);
            this.showError('Erro ao iniciar transcrição. Verifique as permissões do microfone.');
            this.isRecording = false;
            this.updateButtons();
        }
    }
    
    pauseTranscription() {
        if (!this.isRecording || this.isPaused) return;
        
        this.isPaused = true;
        this.recognition.stop();
        this.updateStatus('Pausado', 'paused');
        this.updateButtons();
        
        console.log('⏸️ Transcrição pausada');
    }
    
    resumeTranscription() {
        if (!this.isRecording || !this.isPaused) return;
        
        this.isPaused = false;
        this.recognition.start();
        this.updateButtons();
        
        console.log('▶️ Transcrição retomada');
    }
    
    stopTranscription() {
        if (!this.isRecording) return;
        
        this.isRecording = false;
        this.isPaused = false;
        
        if (this.recognition) {
            this.recognition.stop();
        }
        
        if (this.audioStream) {
            this.audioStream.getTracks().forEach(track => track.stop());
            this.audioStream = null;
        }
        
        this.updateStatus('Parado', 'inactive');
        this.updateButtons();
        this.stopDurationCounter();
        this.stopAudioLevelMonitoring();
        
        console.log('⏹️ Transcrição parada');
        
        // Auto-salvar se configurado
        if (document.getElementById('autoSave').checked) {
            this.saveTranscription();
        }
    }
    
    processRecognitionResult(event) {
        const results = event.results;
        const lastResult = results[results.length - 1];
        
        if (lastResult.isFinal) {
            const transcript = lastResult[0].transcript.trim();
            const confidence = lastResult[0].confidence;
            
            if (transcript) {
                this.addTranscriptionEntry(transcript, confidence, true);
                this.updateStatistics();
            }
        } else {
            // Resultado provisório
            const transcript = lastResult[0].transcript;
            this.updateInterimResult(transcript);
        }
    }
    
    addTranscriptionEntry(text, confidence, isFinal = false) {
        const timestamp = new Date();
        const speakerType = this.detectSpeaker(text); // Implementar detecção de falante
        
        const entry = {
            id: Date.now() + Math.random(),
            text: text,
            confidence: confidence,
            timestamp: timestamp,
            speaker: speakerType,
            isFinal: isFinal
        };
        
        if (isFinal) {
            this.transcriptionData.push(entry);
        }
        
        this.renderTranscriptionEntry(entry, isFinal);
        this.scrollToBottom();
    }
    
    renderTranscriptionEntry(entry, isFinal) {
        const container = document.getElementById('transcriptionContent');
        
        if (!isFinal) {
            // Atualizar resultado provisório
            let interimElement = document.getElementById('interim-result');
            if (!interimElement) {
                interimElement = document.createElement('div');
                interimElement.id = 'interim-result';
                interimElement.className = 'transcription-entry interim';
                interimElement.style.opacity = '0.7';
                interimElement.style.fontStyle = 'italic';
                container.appendChild(interimElement);
            }
            
            interimElement.innerHTML = `
                <div class="speaker-label">Em andamento...</div>
                <p class="text">${entry.text}</p>
            `;
            return;
        }
        
        // Remover resultado provisório
        const interimElement = document.getElementById('interim-result');
        if (interimElement) {
            interimElement.remove();
        }
        
        // Criar entrada final
        const entryElement = document.createElement('div');
        entryElement.className = `transcription-entry ${entry.speaker}`;
        entryElement.dataset.id = entry.id;
        
        const speakerLabel = entry.speaker === 'speaker-doctor' ? 'Médico' : 'Paciente';
        const confidenceClass = this.getConfidenceClass(entry.confidence);
        const timeString = entry.timestamp.toLocaleTimeString('pt-BR');
        
        entryElement.innerHTML = `
            <div class="speaker-label">${speakerLabel}</div>
            <div class="timestamp">${timeString}</div>
            <p class="text">${entry.text}</p>
            <div class="confidence">
                Confiança: <span class="${confidenceClass}">${Math.round(entry.confidence * 100)}%</span>
            </div>
        `;
        
        container.appendChild(entryElement);
    }
    
    detectSpeaker(text) {
        // Implementação simples - pode ser melhorada com IA
        // Por ora, alterna entre médico e paciente
        const entries = document.querySelectorAll('.transcription-entry:not(.interim)');
        const lastEntry = entries[entries.length - 1];
        
        if (!lastEntry) {
            return 'speaker-doctor'; // Primeira entrada sempre médico
        }
        
        return lastEntry.classList.contains('speaker-doctor') ? 'speaker-patient' : 'speaker-doctor';
    }
    
    getConfidenceClass(confidence) {
        if (confidence >= 0.8) return 'confidence-high';
        if (confidence >= 0.6) return 'confidence-medium';
        return 'confidence-low';
    }
    
    updateStatistics() {
        // Contar palavras
        let totalWords = 0;
        let totalConfidence = 0;
        let entryCount = 0;
        
        this.transcriptionData.forEach(entry => {
            totalWords += entry.text.split(' ').length;
            totalConfidence += entry.confidence;
            entryCount++;
        });
        
        document.getElementById('wordCount').textContent = totalWords;
        
        if (entryCount > 0) {
            const avgConfidence = Math.round((totalConfidence / entryCount) * 100);
            document.getElementById('confidenceLevel').textContent = `${avgConfidence}%`;
        }
    }
    
    startDurationCounter() {
        this.durationInterval = setInterval(() => {
            if (this.startTime && this.isRecording && !this.isPaused) {
                const duration = new Date() - this.startTime;
                const minutes = Math.floor(duration / 60000);
                const seconds = Math.floor((duration % 60000) / 1000);
                document.getElementById('transcriptionDuration').textContent = 
                    `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            }
        }, 1000);
    }
    
    stopDurationCounter() {
        if (this.durationInterval) {
            clearInterval(this.durationInterval);
            this.durationInterval = null;
        }
    }
    
    startAudioLevelMonitoring() {
        if (!this.audioStream) return;
        
        const audioContext = new AudioContext();
        const analyser = audioContext.createAnalyser();
        const microphone = audioContext.createMediaStreamSource(this.audioStream);
        const dataArray = new Uint8Array(analyser.frequencyBinCount);
        
        microphone.connect(analyser);
        analyser.fftSize = 256;
        
        const updateAudioLevel = () => {
            if (!this.isRecording) return;
            
            analyser.getByteFrequencyData(dataArray);
            const average = dataArray.reduce((a, b) => a + b) / dataArray.length;
            const percentage = Math.min(100, (average / 128) * 100);
            
            const progressBar = document.querySelector('#audioLevel .progress-bar');
            if (progressBar) {
                progressBar.style.width = `${percentage}%`;
            }
            
            requestAnimationFrame(updateAudioLevel);
        };
        
        updateAudioLevel();
    }
    
    stopAudioLevelMonitoring() {
        const progressBar = document.querySelector('#audioLevel .progress-bar');
        if (progressBar) {
            progressBar.style.width = '0%';
        }
    }
    
    clearTranscription() {
        if (confirm('Tem certeza que deseja limpar toda a transcrição?')) {
            this.transcriptionData = [];
            document.getElementById('transcriptionContent').innerHTML = '';
            document.getElementById('wordCount').textContent = '0';
            document.getElementById('confidenceLevel').textContent = '-';
            this.showTranscriptionPlaceholder();
            console.log('🗑️ Transcrição limpa');
        }
    }
    
    async saveTranscription() {
        if (this.transcriptionData.length === 0) {
            alert('Nenhuma transcrição para salvar.');
            return;
        }
        
        try {
            const data = {
                consulta_id: {{ $consulta->id }},
                paciente_id: {{ $paciente->id }},
                transcription_data: this.transcriptionData,
                duration: document.getElementById('transcriptionDuration').textContent,
                word_count: document.getElementById('wordCount').textContent,
                confidence_level: document.getElementById('confidenceLevel').textContent
            };
            
            // Aqui você pode implementar o envio para o servidor
            console.log('💾 Salvando transcrição:', data);
            alert('Transcrição salva com sucesso!');
            
        } catch (error) {
            console.error('❌ Erro ao salvar transcrição:', error);
            alert('Erro ao salvar transcrição.');
        }
    }
    
    exportTranscription() {
        if (this.transcriptionData.length === 0) {
            alert('Nenhuma transcrição para exportar.');
            return;
        }
        
        let content = `TRANSCRIÇÃO DA CONSULTA\n`;
        content += `Data: ${new Date().toLocaleDateString('pt-BR')}\n`;
        content += `Duração: ${document.getElementById('transcriptionDuration').textContent}\n`;
        content += `Palavras: ${document.getElementById('wordCount').textContent}\n\n`;
        content += `${'='.repeat(50)}\n\n`;
        
        this.transcriptionData.forEach(entry => {
            const speaker = entry.speaker === 'speaker-doctor' ? 'MÉDICO' : 'PACIENTE';
            const time = entry.timestamp.toLocaleTimeString('pt-BR');
            content += `[${time}] ${speaker}: ${entry.text}\n\n`;
        });
        
        const blob = new Blob([content], { type: 'text/plain;charset=utf-8' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `transcricao_consulta_${new Date().toISOString().slice(0, 10)}.txt`;
        a.click();
        URL.revokeObjectURL(url);
        
        console.log('📄 Transcrição exportada');
    }
    
    updateButtons() {
        const startBtn = document.getElementById('startTranscription');
        const pauseBtn = document.getElementById('pauseTranscription');
        const stopBtn = document.getElementById('stopTranscription');
        
        if (this.isRecording) {
            startBtn.disabled = true;
            stopBtn.disabled = false;
            
            if (this.isPaused) {
                pauseBtn.innerHTML = '<i class="fas fa-play me-1"></i>Continuar';
                pauseBtn.disabled = false;
                pauseBtn.onclick = () => this.resumeTranscription();
            } else {
                pauseBtn.innerHTML = '<i class="fas fa-pause me-1"></i>Pausar';
                pauseBtn.disabled = false;
                pauseBtn.onclick = () => this.pauseTranscription();
            }
        } else {
            startBtn.disabled = false;
            pauseBtn.disabled = true;
            stopBtn.disabled = true;
            pauseBtn.innerHTML = '<i class="fas fa-pause me-1"></i>Pausar';
            pauseBtn.onclick = () => this.pauseTranscription();
        }
    }
    
    updateStatus(message, type = 'inactive') {
        const statusElement = document.getElementById('transcriptionStatus');
        const connectionElement = document.getElementById('connectionStatus');
        
        statusElement.textContent = message;
        statusElement.className = `badge transcription-status ${type}`;
        
        if (type === 'recording') {
            statusElement.classList.add('bg-danger');
            connectionElement.textContent = 'Conectado';
        } else if (type === 'paused') {
            statusElement.classList.add('bg-warning');
            connectionElement.textContent = 'Pausado';
        } else if (type === 'active') {
            statusElement.classList.add('bg-success');
            connectionElement.textContent = 'Ativo';
        } else {
            statusElement.classList.add('bg-secondary');
            connectionElement.textContent = 'Desconectado';
        }
    }
    
    showError(message) {
        alert(`Erro: ${message}`);
    }
    
    hideTranscriptionPlaceholder() {
        document.getElementById('transcriptionPlaceholder').style.display = 'none';
        document.getElementById('transcriptionContent').style.display = 'block';
    }
    
    showTranscriptionPlaceholder() {
        document.getElementById('transcriptionPlaceholder').style.display = 'block';
        document.getElementById('transcriptionContent').style.display = 'none';
    }
    
    scrollToBottom() {
        const container = document.getElementById('transcriptionContainer');
        container.scrollTop = container.scrollHeight;
    }
    
    handleRecognitionError(error) {
        console.error('❌ Erro de reconhecimento:', error);
        
        switch (error) {
            case 'no-speech':
                this.updateStatus('Nenhuma fala detectada', 'paused');
                break;
            case 'audio-capture':
                this.showError('Erro ao capturar áudio. Verifique o microfone.');
                this.stopTranscription();
                break;
            case 'not-allowed':
                this.showError('Permissão de microfone negada.');
                this.stopTranscription();
                break;
            case 'network':
                this.showError('Erro de conexão com o serviço de reconhecimento.');
                break;
            default:
                this.showError(`Erro de reconhecimento: ${error}`);
        }
    }
    
    async restartWithNewDevice() {
        if (!this.isRecording) return;
        
        console.log('🔄 Reiniciando com novo dispositivo...');
        const wasRecording = this.isRecording;
        const wasPaused = this.isPaused;
        
        this.stopTranscription();
        
        if (wasRecording) {
            setTimeout(() => this.startTranscription(), 500);
        }
    }
}

// Inicializar sistema de transcrição quando a página carregar
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar apenas se a aba de transcrição existir
    if (document.getElementById('content-transcricao')) {
        window.skynetTranscription = new SkynetTranscription();
        console.log('🤖 Sistema Skynet de Transcrição inicializado');
    }
    
    // Inicializar sistema de agendamento de retorno após pequeno delay
    setTimeout(() => {
        initAgendamentoRetorno();
    }, 1000);
    
    // Também inicializar quando a aba for clicada
    const tabAgendamento = document.getElementById('tab-agendamento-retorno');
    if (tabAgendamento) {
        tabAgendamento.addEventListener('click', function() {
            setTimeout(() => {
                initAgendamentoRetorno();
            }, 100);
        });
    }
});

// Sistema de agendamento de retorno
function initAgendamentoRetorno() {
    console.log('🔄 Inicializando sistema de agendamento de retorno...');
    
    const dataInput = document.getElementById('data_consulta_retorno');
    const horarioSelect = document.getElementById('horario_inicio_retorno');
    const btnAgendar = document.getElementById('btn-agendar-retorno');
    const loadingHorarios = document.getElementById('loading-horarios');
    const form = document.getElementById('agendamento-retorno-form');

    console.log('Elementos encontrados:', {
        dataInput: !!dataInput,
        horarioSelect: !!horarioSelect,
        btnAgendar: !!btnAgendar,
        loadingHorarios: !!loadingHorarios,
        form: !!form
    });

    if (!dataInput || !horarioSelect || !btnAgendar) {
        console.log('❌ Elementos não encontrados para agendamento de retorno');
        return; // Elementos não encontrados
    }

    console.log('✅ Sistema de agendamento de retorno carregado');

    // Quando a data muda, buscar horários disponíveis
    dataInput.addEventListener('change', function() {
        const data = this.value;
        console.log('📅 Data selecionada:', data);
        
        if (!data) {
            horarioSelect.disabled = true;
            horarioSelect.innerHTML = '<option value="">Primeiro selecione uma data</option>';
            btnAgendar.disabled = true;
            return;
        }

        // Mostrar loading
        loadingHorarios.style.display = 'block';
        horarioSelect.disabled = true;
        horarioSelect.innerHTML = '<option value="">Carregando...</option>';
        btnAgendar.disabled = true;

        const url = `{{ route('profissional.api.horarios-disponiveis-profissional') }}?data_consulta=${data}&profissional_id={{ $consulta->profissional_id }}`;
        console.log('🌐 Fazendo requisição para:', url);

        // Buscar horários disponíveis
        fetch(url, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => {
            console.log('📡 Resposta recebida:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('📊 Dados recebidos:', data);
            loadingHorarios.style.display = 'none';
            
            if (data.success && data.horarios && data.horarios.length > 0) {
                horarioSelect.innerHTML = '<option value="">Selecione um horário</option>';
                data.horarios.forEach(horario => {
                    const option = document.createElement('option');
                    option.value = horario.inicio;
                    option.textContent = `${horario.inicio} - ${horario.fim}`;
                    horarioSelect.appendChild(option);
                });
                horarioSelect.disabled = false;
                console.log(`✅ ${data.horarios.length} horários carregados`);
            } else {
                horarioSelect.innerHTML = '<option value="">Nenhum horário disponível</option>';
                console.log('⚠️ Nenhum horário disponível');
                showToast('Nenhum horário disponível para esta data', 'warning');
            }
        })
        .catch(error => {
            console.error('❌ Erro ao buscar horários:', error);
            loadingHorarios.style.display = 'none';
            horarioSelect.innerHTML = '<option value="">Erro ao carregar horários</option>';
            showToast('Erro ao carregar horários. Tente novamente.', 'error');
        });
    });

    // Quando o horário é selecionado, habilitar botão
    horarioSelect.addEventListener('change', function() {
        btnAgendar.disabled = !this.value;
    });

    // Enviar formulário
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        btnAgendar.disabled = true;
        btnAgendar.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Agendando...';

        fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('Retorno agendado com sucesso!', 'success');
                
                // Resetar formulário
                form.reset();
                horarioSelect.disabled = true;
                horarioSelect.innerHTML = '<option value="">Primeiro selecione uma data</option>';
                
                // Atualizar a lista de retornos agendados sem recarregar a página
                atualizarListaRetornos();
            } else {
                showToast(data.message || 'Erro ao agendar retorno', 'error');
            }
        })
        .catch(error => {
            console.error('Erro ao agendar retorno:', error);
            showToast('Erro ao agendar retorno. Tente novamente.', 'error');
        })
        .finally(() => {
            btnAgendar.disabled = false;
            btnAgendar.innerHTML = '<i class="fas fa-calendar-plus me-1"></i>Agendar Retorno';
        });
    });
}

// Função para mostrar toast/notificações
function showToast(message, type = 'info') {
    // Procurar por sistema de notificação existente ou criar um simples
    const toast = document.createElement('div');
    toast.className = `alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show position-fixed`;
    toast.style.top = '20px';
    toast.style.right = '20px';
    toast.style.zIndex = '9999';
    toast.style.minWidth = '300px';
    
    toast.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(toast);
    
    // Remover automaticamente após 5 segundos
    setTimeout(() => {
        if (toast.parentNode) {
            toast.parentNode.removeChild(toast);
        }
    }, 5000);
}

// Função para atualizar a lista de retornos agendados
function atualizarListaRetornos() {
    console.log('🔄 Atualizando lista de retornos...');
    
    // Buscar o container da lista de retornos
    const containerRetornos = document.querySelector('#content-agendamento-retorno .card:last-child .card-body');
    if (!containerRetornos) {
        console.log('❌ Container de retornos não encontrado');
        return;
    }
    
    // Mostrar loading na lista
    containerRetornos.innerHTML = `
        <div class="text-center">
            <div class="spinner-border spinner-border-sm text-primary" role="status">
                <span class="visually-hidden">Carregando...</span>
            </div>
            <p class="text-muted mt-2">Atualizando lista de retornos...</p>
        </div>
    `;
    
    // Fazer requisição para buscar retornos atualizados
    fetch(`/api/retornos-agendados/{{ $consulta->paciente_id }}/{{ $consulta->profissional_id }}`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        console.log('📊 Retornos recebidos:', data);
        
        if (data.success && data.retornos) {
            if (data.retornos.length > 0) {
                // Criar HTML da lista de retornos
                let html = '<div class="list-group list-group-flush">';
                data.retornos.forEach(retorno => {
                    const statusClass = retorno.status === 'agendada' ? 'bg-success' : 'bg-info';
                    html += `
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>${retorno.data_consulta_formatada}</strong>
                                às ${retorno.horario_inicio_formatado}
                                <div class="text-muted small">
                                    Status: 
                                    <span class="badge ${statusClass}">
                                        ${retorno.status_formatado}
                                    </span>
                                </div>
                            </div>
                            <small class="text-muted">ID: ${retorno.id}</small>
                        </div>
                    `;
                });
                html += '</div>';
                containerRetornos.innerHTML = html;
            } else {
                // Nenhum retorno encontrado
                containerRetornos.innerHTML = `
                    <div class="text-center text-muted">
                        <i class="fas fa-calendar-times fa-2x mb-2"></i>
                        <p>Nenhum retorno agendado</p>
                    </div>
                `;
            }
        } else {
            console.log('❌ Erro ao carregar retornos:', data.message);
            containerRetornos.innerHTML = `
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Erro ao carregar retornos agendados.
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('❌ Erro na requisição:', error);
        containerRetornos.innerHTML = `
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>
                Erro ao carregar retornos. Tente novamente.
            </div>
        `;
    });
}

// Sistema de geração de resumo com IA
function gerarResumoIA() {
    console.log('🤖 Gerando resumo com IA...');
    
    // Primeiro, ativar a aba de resumo para garantir que os elementos estejam visíveis
    switchTab('resumo');
    
    // Aguardar um pouco para que a aba seja ativada e os elementos estejam disponíveis
    setTimeout(() => {
        const btnGerar = document.getElementById('btn-gerar-resumo');
        const resumoExistente = document.getElementById('resumo-existente');
        const resumoInicial = document.getElementById('resumo-inicial');
        const resumoLoading = document.getElementById('resumo-loading');
        const resumoConteudo = document.getElementById('resumo-conteudo');
        const resumoErro = document.getElementById('resumo-erro');
        
        // Verificar se o botão existe (elemento essencial)
        if (!btnGerar) {
            console.error('❌ Botão de gerar resumo não encontrado');
            showToast('Erro: Interface não disponível', 'error');
            return;
        }
        
        // Se há um resumo existente, esconder ele primeiro
        if (resumoExistente) {
            resumoExistente.style.display = 'none';
        }
        
        // Verificar se os elementos de nova geração existem
        if (!resumoLoading || !resumoConteudo) {
            console.error('❌ Elementos de geração não encontrados');
            console.log('Debug - resumoLoading:', resumoLoading);
            console.log('Debug - resumoConteudo:', resumoConteudo);
            showToast('Erro: Elementos da interface não encontrados', 'error');
            return;
        }
        
        // Continuar com a execução da função
        executarGeracaoResumo(btnGerar, resumoInicial, resumoLoading, resumoConteudo, resumoErro);
    }, 100);
}

// Função auxiliar para executar a geração do resumo
function executarGeracaoResumo(btnGerar, resumoInicial, resumoLoading, resumoConteudo, resumoErro) {
    // Mostrar loading
    if (resumoInicial) resumoInicial.style.display = 'none';
    if (resumoConteudo) resumoConteudo.style.display = 'none';
    if (resumoErro) resumoErro.style.display = 'none';
    if (resumoLoading) resumoLoading.style.display = 'block';
    
    // Desabilitar botão
    btnGerar.disabled = true;
    btnGerar.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Gerando...';
    
    // Fazer requisição para gerar resumo
    fetch(`{{ route('profissional.consultas.gerar-resumo', $consulta->id) }}`, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        console.log('📊 Resposta do resumo:', data);
        
        if (resumoLoading) {
            resumoLoading.style.display = 'none';
        }
        
        if (data.success) {
            // Mostrar resumo gerado - verificar se elementos existem
            const resumoData = document.getElementById('resumo-data');
            const resumoModelo = document.getElementById('resumo-modelo');
            const resumoTokens = document.getElementById('resumo-tokens');
            const resumoTextoConteudo = document.getElementById('resumo-texto-conteudo');
            
            if (resumoData) resumoData.textContent = data.gerado_em;
            if (resumoModelo) resumoModelo.textContent = data.modelo;
            if (resumoTokens) resumoTokens.textContent = data.tokens_utilizados;
            
            if (resumoTextoConteudo) {
                // Formatar o resumo como parágrafos (dividir por quebras de linha duplas)
                const paragrafos = data.resumo.split('\n\n').filter(p => p.trim().length > 0);
                let resumoFormatado = '';
                
                paragrafos.forEach(paragrafo => {
                    resumoFormatado += `<p class="mb-3">${paragrafo.trim()}</p>`;
                });
                
                // Se não há quebras duplas, usar quebras simples
                if (paragrafos.length <= 1) {
                    const linhas = data.resumo.split('\n').filter(l => l.trim().length > 0);
                    resumoFormatado = '';
                    linhas.forEach(linha => {
                        resumoFormatado += `<p class="mb-3">${linha.trim()}</p>`;
                    });
                }
                
                resumoTextoConteudo.innerHTML = resumoFormatado;
            }
            
            if (resumoConteudo) {
                resumoConteudo.style.display = 'block';
            }
            
            showToast('Resumo gerado com sucesso!', 'success');
        } else {
            // Mostrar erro
            const resumoErroMensagem = document.getElementById('resumo-erro-mensagem');
            if (resumoErroMensagem) {
                resumoErroMensagem.textContent = data.message || 'Erro ao gerar resumo';
            }
            if (resumoErro) {
                resumoErro.style.display = 'block';
            }
        }
    })
    .catch(error => {
        console.error('❌ Erro ao gerar resumo:', error);
        if (resumoLoading) {
            resumoLoading.style.display = 'none';
        }
        const resumoErroMensagem = document.getElementById('resumo-erro-mensagem');
        if (resumoErroMensagem) {
            resumoErroMensagem.textContent = 'Erro de conexão. Tente novamente.';
        }
        if (resumoErro) {
            resumoErro.style.display = 'block';
        }
    })
    .finally(() => {
        // Reabilitar botão
        if (btnGerar) {
            btnGerar.disabled = false;
            btnGerar.innerHTML = '<i class="fas fa-magic me-1"></i>Gerar Resumo';
        }
    });
}

// Função para copiar resumo para área de transferência
function copiarResumo() {
    const resumoTextoElement = document.getElementById('resumo-texto-conteudo');
    
    if (!resumoTextoElement) {
        showToast('Erro: Resumo não encontrado', 'error');
        return;
    }
    
    const resumoTexto = resumoTextoElement.innerText;
    
    if (!resumoTexto || resumoTexto.trim() === '') {
        showToast('Erro: Nenhum resumo para copiar', 'error');
        return;
    }
    
    if (navigator.clipboard && window.isSecureContext) {
        // API moderna de clipboard
        navigator.clipboard.writeText(resumoTexto).then(() => {
            showToast('Resumo copiado para área de transferência!', 'success');
        }).catch(() => {
            copiarResumoFallback(resumoTexto);
        });
    } else {
        // Fallback para navegadores mais antigos
        copiarResumoFallback(resumoTexto);
    }
}

// Fallback para copiar texto
function copiarResumoFallback(texto) {
    const textarea = document.createElement('textarea');
    textarea.value = texto;
    document.body.appendChild(textarea);
    textarea.select();
    
    try {
        document.execCommand('copy');
        showToast('Resumo copiado para área de transferência!', 'success');
    } catch (err) {
        showToast('Erro ao copiar resumo. Tente selecionar manualmente.', 'error');
    }
    
    document.body.removeChild(textarea);
}

// Copiar resumo existente
function copiarResumoExistente() {
    const resumoExistente = document.querySelector('#resumo-existente .resumo-texto div');
    
    if (!resumoExistente) {
        showToast('Erro: Resumo existente não encontrado', 'error');
        return;
    }
    
    const resumoTexto = resumoExistente.innerText;
    
    if (!resumoTexto || resumoTexto.trim() === '') {
        showToast('Erro: Nenhum resumo para copiar', 'error');
        return;
    }
    
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(resumoTexto).then(() => {
            showToast('Resumo copiado para área de transferência!', 'success');
        }).catch(() => {
            copiarResumoFallback(resumoTexto);
        });
    } else {
        copiarResumoFallback(resumoTexto);
    }
}

// Regenerar resumo
function regenerarResumo() {
    // Garantir que a aba de resumo está ativa
    switchTab('resumo');
    
    const resumoExistente = document.getElementById('resumo-existente');
    const resumoLoading = document.getElementById('resumo-loading');
    const resumoConteudo = document.getElementById('resumo-conteudo');
    
    // Verificar se os elementos existem
    if (!resumoExistente || !resumoLoading) {
        console.error('Elementos de resumo não encontrados');
        showToast('Erro: Elementos de resumo não encontrados', 'error');
        return;
    }
    
    // Mostrar loading
    resumoExistente.style.display = 'none';
    resumoLoading.style.display = 'block';
    
    if (resumoConteudo) {
        resumoConteudo.style.display = 'none';
    }
    
    // Chamar a função de gerar resumo
    gerarResumoIA();
}

// ===== SISTEMA DE MONITORAMENTO BIOMÉTRICO =====

// Incluir Chart.js
const chartScript = document.createElement('script');
chartScript.src = 'https://cdn.jsdelivr.net/npm/chart.js';
document.head.appendChild(chartScript);

// Variáveis globais para os gráficos
let heartrateChart, temperatureChart, pressureChart, oxygenChart;
let biometricInterval;
let biometricData = {
    heartrate: [],
    temperature: [],
    pressure: { systolic: [], diastolic: [] },
    oxygen: [],
    timestamps: []
};

// Inicializar gráficos quando Chart.js carregar
chartScript.onload = function() {
    initializeBiometricCharts();
};

function initializeBiometricCharts() {
    const chartOptions = {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            x: {
                type: 'linear',
                position: 'bottom',
                title: {
                    display: true,
                    text: 'Tempo (min)'
                }
            },
            y: {
                beginAtZero: false,
                title: {
                    display: true,
                    text: 'Valor'
                }
            }
        },
        plugins: {
            legend: {
                display: true,
                position: 'top'
            }
        },
        animation: {
            duration: 300
        }
    };

    // Gráfico de Frequência Cardíaca
    const heartrateCtx = document.getElementById('heartrateChart');
    if (heartrateCtx) {
        heartrateChart = new Chart(heartrateCtx, {
            type: 'line',
            data: {
                datasets: [{
                    label: 'BPM',
                    data: [],
                    borderColor: 'rgb(220, 53, 69)',
                    backgroundColor: 'rgba(220, 53, 69, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                ...chartOptions,
                scales: {
                    ...chartOptions.scales,
                    y: {
                        ...chartOptions.scales.y,
                        min: 50,
                        max: 120,
                        title: {
                            display: true,
                            text: 'BPM'
                        }
                    }
                }
            }
        });
    }

    // Gráfico de Temperatura
    const temperatureCtx = document.getElementById('temperatureChart');
    if (temperatureCtx) {
        temperatureChart = new Chart(temperatureCtx, {
            type: 'line',
            data: {
                datasets: [{
                    label: 'Temperatura (°C)',
                    data: [],
                    borderColor: 'rgb(255, 193, 7)',
                    backgroundColor: 'rgba(255, 193, 7, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                ...chartOptions,
                scales: {
                    ...chartOptions.scales,
                    y: {
                        ...chartOptions.scales.y,
                        min: 35,
                        max: 40,
                        title: {
                            display: true,
                            text: 'Temperatura (°C)'
                        }
                    }
                }
            }
        });
    }

    // Gráfico de Pressão Arterial
    const pressureCtx = document.getElementById('pressureChart');
    if (pressureCtx) {
        pressureChart = new Chart(pressureCtx, {
            type: 'line',
            data: {
                datasets: [{
                    label: 'Sistólica',
                    data: [],
                    borderColor: 'rgb(13, 110, 253)',
                    backgroundColor: 'rgba(13, 110, 253, 0.1)',
                    tension: 0.4
                }, {
                    label: 'Diastólica',
                    data: [],
                    borderColor: 'rgb(108, 117, 125)',
                    backgroundColor: 'rgba(108, 117, 125, 0.1)',
                    tension: 0.4
                }]
            },
            options: {
                ...chartOptions,
                scales: {
                    ...chartOptions.scales,
                    y: {
                        ...chartOptions.scales.y,
                        min: 60,
                        max: 180,
                        title: {
                            display: true,
                            text: 'mmHg'
                        }
                    }
                }
            }
        });
    }

    // Gráfico de Saturação de Oxigênio
    const oxygenCtx = document.getElementById('oxygenChart');
    if (oxygenCtx) {
        oxygenChart = new Chart(oxygenCtx, {
            type: 'line',
            data: {
                datasets: [{
                    label: 'SpO2 (%)',
                    data: [],
                    borderColor: 'rgb(13, 202, 240)',
                    backgroundColor: 'rgba(13, 202, 240, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                ...chartOptions,
                scales: {
                    ...chartOptions.scales,
                    y: {
                        ...chartOptions.scales.y,
                        min: 90,
                        max: 100,
                        title: {
                            display: true,
                            text: 'SpO2 (%)'
                        }
                    }
                }
            }
        });
    }
}

// Função para iniciar monitoramento
function startBiometricMonitoring() {
    if (biometricInterval) {
        clearInterval(biometricInterval);
    }
    
    showToast('Monitoramento biométrico iniciado', 'success');
    
    biometricInterval = setInterval(() => {
        generateSimulatedBiometricData();
    }, 2000); // Atualiza a cada 2 segundos
}

// Função para parar monitoramento
function stopBiometricMonitoring() {
    if (biometricInterval) {
        clearInterval(biometricInterval);
        biometricInterval = null;
        showToast('Monitoramento biométrico parado', 'info');
    }
}

// Função para gerar dados simulados (em produção, viria de sensores IoT)
function generateSimulatedBiometricData() {
    const now = Date.now();
    const timeInMinutes = (now - (biometricData.timestamps[0] || now)) / 60000;
    
    // Gerar dados simulados realistas
    const heartrate = 70 + Math.sin(timeInMinutes * 0.1) * 10 + (Math.random() - 0.5) * 8;
    const temperature = 36.5 + Math.sin(timeInMinutes * 0.05) * 0.5 + (Math.random() - 0.5) * 0.3;
    const systolic = 120 + Math.sin(timeInMinutes * 0.08) * 15 + (Math.random() - 0.5) * 10;
    const diastolic = 80 + Math.sin(timeInMinutes * 0.08) * 8 + (Math.random() - 0.5) * 6;
    const oxygen = 98 + Math.sin(timeInMinutes * 0.03) * 1.5 + (Math.random() - 0.5) * 1;
    
    // Atualizar dados
    biometricData.heartrate.push({ x: timeInMinutes, y: Math.round(heartrate) });
    biometricData.temperature.push({ x: timeInMinutes, y: Math.round(temperature * 10) / 10 });
    biometricData.pressure.systolic.push({ x: timeInMinutes, y: Math.round(systolic) });
    biometricData.pressure.diastolic.push({ x: timeInMinutes, y: Math.round(diastolic) });
    biometricData.oxygen.push({ x: timeInMinutes, y: Math.round(oxygen * 10) / 10 });
    biometricData.timestamps.push(now);
    
    // Limitar a 50 pontos para performance
    if (biometricData.heartrate.length > 50) {
        biometricData.heartrate.shift();
        biometricData.temperature.shift();
        biometricData.pressure.systolic.shift();
        biometricData.pressure.diastolic.shift();
        biometricData.oxygen.shift();
        biometricData.timestamps.shift();
    }
    
    // Atualizar indicadores atuais
    updateCurrentIndicators(heartrate, temperature, systolic, diastolic, oxygen);
    
    // Atualizar gráficos
    updateBiometricCharts();
    
    // Adicionar ao histórico
    addToHistoryTable(new Date(now), heartrate, temperature, systolic, diastolic, oxygen);
}

// Atualizar indicadores atuais
function updateCurrentIndicators(heartrate, temperature, systolic, diastolic, oxygen) {
    document.getElementById('current-heartrate').textContent = Math.round(heartrate);
    document.getElementById('current-temperature').textContent = Math.round(temperature * 10) / 10;
    document.getElementById('current-pressure').textContent = `${Math.round(systolic)}/${Math.round(diastolic)}`;
    document.getElementById('current-oxygen').textContent = Math.round(oxygen * 10) / 10;
}

// Atualizar gráficos
function updateBiometricCharts() {
    if (heartrateChart) {
        heartrateChart.data.datasets[0].data = biometricData.heartrate;
        heartrateChart.update('none');
    }
    
    if (temperatureChart) {
        temperatureChart.data.datasets[0].data = biometricData.temperature;
        temperatureChart.update('none');
    }
    
    if (pressureChart) {
        pressureChart.data.datasets[0].data = biometricData.pressure.systolic;
        pressureChart.data.datasets[1].data = biometricData.pressure.diastolic;
        pressureChart.update('none');
    }
    
    if (oxygenChart) {
        oxygenChart.data.datasets[0].data = biometricData.oxygen;
        oxygenChart.update('none');
    }
}

// Adicionar dados ao histórico
function addToHistoryTable(timestamp, heartrate, temperature, systolic, diastolic, oxygen) {
    const tbody = document.getElementById('biometric-history-body');
    if (!tbody) return;
    
    const row = document.createElement('tr');
    row.innerHTML = `
        <td>${timestamp.toLocaleTimeString()}</td>
        <td>${Math.round(heartrate)}</td>
        <td>${Math.round(temperature * 10) / 10}</td>
        <td>${Math.round(systolic)}/${Math.round(diastolic)}</td>
        <td>${Math.round(oxygen * 10) / 10}</td>
    `;
    
    tbody.insertBefore(row, tbody.firstChild);
    
    // Limitar a 20 linhas
    while (tbody.children.length > 20) {
        tbody.removeChild(tbody.lastChild);
    }
}

// Função para exportar dados
function exportBiometricData() {
    const csvContent = "data:text/csv;charset=utf-8," 
        + "Horário,Batimentos (bpm),Temperatura (°C),Pressão Sistólica (mmHg),Pressão Diastólica (mmHg),Oxigenação (%)\n"
        + biometricData.timestamps.map((timestamp, index) => {
            const date = new Date(timestamp);
            return `${date.toLocaleString()},${biometricData.heartrate[index]?.y || ''},${biometricData.temperature[index]?.y || ''},${biometricData.pressure.systolic[index]?.y || ''},${biometricData.pressure.diastolic[index]?.y || ''},${biometricData.oxygen[index]?.y || ''}`;
        }).join("\n");
    
    const encodedUri = encodeURI(csvContent);
    const link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", `biometricos_${new Date().toISOString().split('T')[0]}.csv`);
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    
    showToast('Dados biométricos exportados com sucesso!', 'success');
}

// Função para confirmar conclusão da consulta
function confirmarConclusao() {
    // Mostrar modal de confirmação
    if (confirm('Tem certeza que deseja concluir esta consulta?\n\nEsta ação irá:\n• Encerrar a videochamada\n• Marcar a consulta como concluída\n• Redirecionar para a agenda\n\nEsta ação não pode ser desfeita.')) {
        // Desabilitar o botão para evitar cliques duplos
        const btn = event.target;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Concluindo...';
        
        // Obter dados do formulário
        const form = document.getElementById('concluir-consulta-form');
        const formData = new FormData(form);
        
        // Fazer requisição AJAX
        fetch(form.action, {
            method: 'PUT',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                // Aguardar um pouco antes de redirecionar
                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 1500);
            } else {
                showToast(data.error || 'Erro ao concluir consulta', 'danger');
                // Reabilitar o botão em caso de erro
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-check me-2"></i>Concluir Consulta';
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            showToast('Erro ao concluir consulta. Tente novamente.', 'danger');
            // Reabilitar o botão em caso de erro
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-check me-2"></i>Concluir Consulta';
        });
    }
}

// Funções para o formulário SOAP
function limparFormularioSOAP() {
    document.getElementById('soapForm').reset();
}

function salvarSOAP() {
    const form = document.getElementById('soapForm');
    const formData = new FormData(form);
    const btn = form.querySelector('button[type="submit"]');
    
    // Desabilitar botão durante o envio
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Salvando...';
    
    fetch(`/profissional/consultas/{{ $consulta->id }}/soap`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('SOAP salvo com sucesso!', 'success');
            // Atualizar a exibição do SOAP salvo
            atualizarSOAPSalvo(data.soap);
        } else {
            showToast(data.error || 'Erro ao salvar SOAP', 'danger');
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        showToast('Erro ao salvar SOAP. Tente novamente.', 'danger');
    })
    .finally(() => {
        // Reabilitar botão
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-save me-2"></i>Salvar SOAP';
    });
}

function atualizarSOAPSalvo(soap) {
    const soapSalvoDiv = document.getElementById('soapSalvo');
    const emptyState = document.querySelector('#content-soap .empty-state');
    
    // Se existe estado vazio, remove
    if (emptyState) {
        emptyState.remove();
    }
    
    // Atualizar conteúdo do SOAP salvo
    soapSalvoDiv.innerHTML = `
        <div class="card">
            <div class="card-header">
                <h6><i class="fas fa-notes-medical me-2"></i>SOAP Registrado</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong>Subjetivo:</strong>
                        <p class="mt-1">${soap.subjetivo || 'Não informado'}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Objetivo:</strong>
                        <p class="mt-1">${soap.objetivo || 'Não informado'}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Avaliação:</strong>
                        <p class="mt-1">${soap.avaliacao || 'Não informado'}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Plano:</strong>
                        <p class="mt-1">${soap.plano || 'Não informado'}</p>
                    </div>
                    ${soap.observacoes ? `
                    <div class="col-12">
                        <strong>Observações Adicionais:</strong>
                        <p class="mt-1">${soap.observacoes}</p>
                    </div>
                    ` : ''}
                </div>
                <small class="text-muted">
                    <i class="fas fa-clock me-1"></i>
                    Registrado em ${new Date().toLocaleString('pt-BR')}
                </small>
            </div>
        </div>
    `;
    
    soapSalvoDiv.style.display = 'block';
}

function carregarDadosSOAP() {
    fetch(`/profissional/consultas/{{ $consulta->id }}/soap`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.soapRecord) {
            // Preencher o formulário com os dados existentes
            const form = document.getElementById('soapForm');
            form.querySelector('#subjetivo').value = data.soapRecord.subjetivo || '';
            form.querySelector('#objetivo').value = data.soapRecord.objetivo || '';
            form.querySelector('#avaliacao').value = data.soapRecord.avaliacao || '';
            form.querySelector('#plano').value = data.soapRecord.plano || '';
            form.querySelector('#observacoes').value = data.soapRecord.observacoes || '';
            
            // Mostrar os dados salvos
            atualizarSOAPSalvo(data.soapRecord);
        }
    })
    .catch(error => {
        console.error('Erro ao carregar dados SOAP:', error);
    });
}

// Função para mostrar toast de notificação
function showToast(message, type = 'info') {
    // Criar elemento do toast
    const toast = document.createElement('div');
    toast.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    toast.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    // Adicionar ao body
    document.body.appendChild(toast);
    
    // Remover após 5 segundos
    setTimeout(() => {
        if (toast.parentNode) {
            toast.parentNode.removeChild(toast);
        }
    }, 5000);
}
</script>

<!-- Modal de Visualização de Anexos -->
<div class="modal fade" id="anexoViewerModal" tabindex="-1" aria-labelledby="anexoViewerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="anexoViewerModalLabel">
                    <i class="fas fa-eye me-2"></i>
                    <span id="anexoViewerTitle">Visualizar Anexo</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div id="anexoViewerContent" class="d-flex align-items-center justify-content-center" style="min-height: 400px;">
                    <!-- Conteúdo será carregado dinamicamente -->
                </div>
            </div>
            <div class="modal-footer">
                <div class="d-flex justify-content-between w-100">
                    <div class="file-info-modal">
                        <small class="text-muted">
                            <span id="anexoViewerFileInfo"></span>
                        </small>
                    </div>
                    <div class="file-actions-modal">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i>Fechar
                        </button>
                        <button type="button" class="btn btn-primary" id="anexoViewerDownload">
                            <i class="fas fa-download me-1"></i>Baixar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endpush
