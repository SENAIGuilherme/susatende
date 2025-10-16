@extends('layouts.app')

@section('title', 'Teste de Dispositivos - Preparar-se para Consulta')

@push('styles')
<style>
    .device-test-container {
        width: 100%;
        height: 100%;
        padding: 20px;
        padding-top: calc(var(--header-height) + 20px);
        min-height: calc(100vh - var(--header-height));
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
    }

    /* Ajustes para mobile - container principal */
    @media (max-width: 768px) {
        .device-test-container {
            margin-left: 0 !important;
            padding: 15px !important;
            padding-top: calc(var(--header-height) + 15px) !important;
            max-width: 100vw !important;
            overflow-x: hidden;
            min-height: calc(100vh - var(--header-height));
        }

        .test-steps {
            grid-template-columns: 1fr !important;
            gap: 15px !important;
        }

        .test-header {
            padding: 20px 15px !important;
        }

        .confirmation-checklist {
            max-width: 100% !important;
            margin: 15px 0 !important;
        }
    }

    /* Ajustes para tablets */
    @media (max-width: 1024px) and (min-width: 769px) {
        .test-steps {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    /* Ajustes para telas muito pequenas */
    @media (max-width: 480px) {
        .test-step {
            padding: 15px !important;
        }

        .device-preview {
            height: 120px !important;
        }

        .step-title {
            font-size: 1rem !important;
        }
    }

    .test-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 25px 20px;
        border-radius: 15px;
        text-align: center;
        margin-bottom: 25px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .test-header h1 {
        margin: 0;
        font-size: clamp(1.8rem, 4vw, 2.5rem);
        font-weight: 300;
        line-height: 1.2;
    }

    .test-header p {
        margin: 10px 0 0 0;
        opacity: 0.9;
        font-size: clamp(0.9rem, 2vw, 1.1rem);
    }

    .test-steps {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 25px;
        width: 100%;
        flex: 1;
        box-sizing: border-box;
    }

    .test-step {
        background: white;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        border: 2px solid #f8f9fa;
        transition: all 0.3s ease;
        width: 100%;
        box-sizing: border-box;
        overflow: hidden;
    }

    .test-step:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .test-step.completed {
        border-color: #28a745;
        background: linear-gradient(135deg, #f8fff9 0%, #e8f5e8 100%);
    }

    .test-step.active {
        border-color: #007bff;
        background: linear-gradient(135deg, #f8fbff 0%, #e3f2fd 100%);
    }

    .step-header {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
    }

    .step-number {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #6c757d;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        margin-right: 15px;
        transition: all 0.3s ease;
    }

    .test-step.completed .step-number {
        background: #28a745;
    }

    .test-step.active .step-number {
        background: #007bff;
    }

    .step-title {
        font-size: clamp(1.1rem, 2.5vw, 1.3rem);
        font-weight: 600;
        margin: 0;
        color: #333;
        line-height: 1.3;
    }

    .device-preview {
        background: #000;
        border-radius: 10px;
        height: clamp(150px, 25vw, 200px);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 15px 0;
        position: relative;
        overflow: hidden;
        width: 100%;
        box-sizing: border-box;
    }

    .device-preview video {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 10px;
    }

    .device-preview .placeholder {
        color: #6c757d;
        text-align: center;
        padding: 10px;
    }

    .device-controls {
        display: flex;
        gap: 10px;
        margin: 15px 0;
        flex-wrap: wrap;
        width: 100%;
        box-sizing: border-box;
    }

    .device-select {
        flex: 1;
        min-width: 180px;
        max-width: 100%;
    }

    .test-controls {
        display: flex;
        gap: 8px;
        margin-top: 15px;
        flex-wrap: wrap;
        width: 100%;
        box-sizing: border-box;
    }

    .test-controls .btn {
        flex: 1;
        min-width: 120px;
        white-space: nowrap;
    }

    .volume-indicator {
        height: 20px;
        background: #e9ecef;
        border-radius: 10px;
        overflow: hidden;
        margin: 10px 0;
        width: 100%;
        box-sizing: border-box;
    }

    .volume-level {
        height: 100%;
        background: linear-gradient(90deg, #28a745, #ffc107, #dc3545);
        width: 0%;
        transition: width 0.1s ease;
        border-radius: 10px;
    }

    .confirmation-section {
        background: white;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        text-align: center;
        margin-top: 25px;
        width: 100%;
        box-sizing: border-box;
    }

    .confirmation-checklist {
        text-align: left;
        margin: 20px 0;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
        width: 100%;
        box-sizing: border-box;
    }

    .checklist-item {
        display: flex;
        align-items: flex-start;
        padding: 12px 0;
        border-bottom: 1px solid #e9ecef;
        gap: 12px;
    }

    .checklist-item:last-child {
        border-bottom: none;
    }

    .checklist-item input[type="checkbox"] {
        margin-top: 2px;
        transform: scale(1.2);
        flex-shrink: 0;
    }

    .checklist-item label {
        flex: 1;
        line-height: 1.4;
        font-size: 0.95rem;
    }

    .btn-start-consultation {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        padding: 15px 40px;
        font-size: 1.2rem;
        font-weight: 600;
        border-radius: 50px;
        color: white;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        text-decoration: none;
        display: inline-block;
    }

    .btn-start-consultation:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(40, 167, 69, 0.4);
        color: white;
        text-decoration: none;
    }

    .btn-start-consultation:disabled,
    .btn-start-consultation.disabled {
        background: #6c757d;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
        pointer-events: none;
        opacity: 0.6;
    }

    .status-indicator {
        display: inline-flex;
        align-items: center;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 500;
        margin-top: 20px;
    }

    .status-pending {
        background: #fff3cd;
        color: #856404;
        border: 1px solid #ffeaa7;
    }

    .status-testing {
        background: #cce5ff;
        color: #004085;
        border: 1px solid #74c0fc;
    }

    .status-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .status-error {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    /* Responsive styles */
    @media (max-width: 992px) {
        .device-test-container {
            margin-left: 0;
            max-width: 100%;
            padding: 15px;
        }

        .test-steps {
            grid-template-columns: 1fr;
            gap: 15px;
        }
    }

    @media (max-width: 768px) {
        .device-test-container {
            padding: 12px;
            margin: 0;
            max-width: 100vw;
        }

        .test-controls {
            flex-direction: column;
            gap: 10px;
        }

        .test-controls .btn {
            min-width: auto;
            width: 100%;
        }

        .btn-start-consultation {
            width: 100%;
            padding: 18px 20px;
        }
    }
</style>
@endpush

@section('content')
<div class="device-test-container">
    <!-- Header -->
    <div class="test-header">
        <h1><i class="fas fa-cogs me-3"></i>Preparar-se para Consulta</h1>
        <p>Configure e teste seus dispositivos antes de iniciar a videochamada</p>
        <div class="mt-3">
            <small><i class="fas fa-user me-2"></i>{{ $consulta->paciente->user->name }}</small>
            <span class="mx-3">|</span>
            <small><i class="fas fa-calendar me-2"></i>{{ $consulta->data_consulta->format('d/m/Y') }}</small>
            <span class="mx-3">|</span>
            <small><i class="fas fa-clock me-2"></i>{{ $consulta->horario_inicio->format('H:i') }}</small>
        </div>
    </div>

    <!-- Etapas de Teste -->
    <div class="test-steps">
        <!-- Teste de Câmera -->
        <div class="test-step" id="camera-step">
            <div class="step-header">
                <div class="step-number">1</div>
                <h3 class="step-title">Teste de Câmera</h3>
            </div>

            <div class="device-preview" id="camera-preview">
                <div class="placeholder">
                    <i class="fas fa-video fa-3x mb-3"></i>
                    <p>Clique em "Testar Câmera" para visualizar</p>
                </div>
            </div>

            <div class="device-controls">
                <select class="form-select device-select" id="camera-select">
                    <option value="">Selecione uma câmera</option>
                </select>
            </div>

            <div class="test-controls">
                <button class="btn btn-primary" id="test-camera-btn">
                    <i class="fas fa-play me-2"></i>Testar Câmera
                </button>
                <button class="btn btn-secondary" id="stop-camera-btn" style="display: none;">
                    <i class="fas fa-stop me-2"></i>Parar Teste
                </button>
            </div>

            <div class="status-indicator status-pending" id="camera-status">
                <i class="fas fa-clock me-2"></i>Aguardando teste
            </div>
        </div>

        <!-- Teste de Microfone -->
        <div class="test-step" id="microphone-step">
            <div class="step-header">
                <div class="step-number">2</div>
                <h3 class="step-title">Teste de Microfone</h3>
            </div>

            <div class="device-controls">
                <select class="form-select device-select" id="microphone-select">
                    <option value="">Selecione um microfone</option>
                </select>
            </div>

            <div class="volume-indicator">
                <div class="volume-level" id="volume-level"></div>
            </div>
            <p class="text-muted small">Fale algo para testar o microfone</p>

            <div class="test-controls">
                <button class="btn btn-primary" id="test-microphone-btn">
                    <i class="fas fa-microphone me-2"></i>Testar Microfone
                </button>
                <button class="btn btn-secondary" id="stop-microphone-btn" style="display: none;">
                    <i class="fas fa-stop me-2"></i>Parar Teste
                </button>
                <button class="btn btn-outline-info" id="toggle-feedback-btn" style="display: none;">
                    <i class="fas fa-volume-up me-2"></i>Ativar Feedback
                </button>
            </div>

            <p class="text-muted small mt-2" id="feedback-info" style="display: none;">
                <i class="fas fa-info-circle me-1"></i>
                Clique em "Ativar Feedback" para se escutar através dos alto-falantes
            </p>

            <div class="status-indicator status-pending" id="microphone-status">
                <i class="fas fa-clock me-2"></i>Aguardando teste
            </div>
        </div>

        <!-- Teste de Alto-falantes -->
        <div class="test-step" id="speakers-step">
            <div class="step-header">
                <div class="step-number">3</div>
                <h3 class="step-title">Teste de Alto-falantes</h3>
            </div>

            <div class="device-controls">
                <select class="form-select device-select" id="speakers-select">
                    <option value="">Selecione um dispositivo de áudio</option>
                </select>
            </div>

            <div class="test-controls">
                <button class="btn btn-primary" id="test-speakers-btn">
                    <i class="fas fa-volume-up me-2"></i>Testar Alto-falantes
                </button>
                <button class="btn btn-secondary" id="stop-speakers-btn" style="display: none;">
                    <i class="fas fa-stop me-2"></i>Parar Teste
                </button>
            </div>

            <p class="text-muted small mt-2">
                <i class="fas fa-info-circle me-1"></i>
                Você deve escutar um som de teste
            </p>

            <div class="status-indicator status-pending" id="speakers-status">
                <i class="fas fa-clock me-2"></i>Aguardando teste
            </div>
        </div>
    </div>

    <!-- Seção de Confirmação -->
    <div class="confirmation-section">
        <h3><i class="fas fa-check-circle me-2"></i>Confirmação Final</h3>
        <p>Confirme que todos os dispositivos estão funcionando corretamente:</p>

        <div class="confirmation-checklist">
            <div class="checklist-item">
                <input type="checkbox" id="camera-check">
                <label for="camera-check">Minha câmera está funcionando e posso me ver claramente</label>
            </div>
            <div class="checklist-item">
                <input type="checkbox" id="microphone-check">
                <label for="microphone-check">Meu microfone está captando minha voz adequadamente</label>
            </div>
            <div class="checklist-item">
                <input type="checkbox" id="speakers-check">
                <label for="speakers-check">Meus alto-falantes estão funcionando e posso escutar claramente</label>
            </div>
            <div class="checklist-item">
                <input type="checkbox" id="final-confirmation">
                <label for="final-confirmation">
                    @if(Auth::user()->paciente)
                    Confirmo que todos os dispositivos estão funcionando e estou pronto para a consulta
                    @else
                    Estou pronto para iniciar a teleconsulta
                    @endif
                </label>
            </div>
        </div>

        <div class="mt-4">
            @if(Auth::user()->paciente)
            <a href="{{ route('paciente.consultas.videochamada', $consulta) }}"
                class="btn-start-consultation disabled"
                id="start-consultation-btn">
                <i class="fas fa-video me-2"></i>Iniciar Videochamada
            </a>
            @else
            <button class="btn-start-consultation" 
                id="start-consultation-btn" 
                data-url="{{ route('profissional.consultas.videochamada', $consulta->id) }}"
                disabled>
                <i class="fas fa-video me-2"></i>Iniciar Teleconsulta
            </button>
            @endif
        </div>

        <div class="mt-3">
            @if(Auth::user()->paciente)
            <a href="{{ route('paciente.consultas.historico') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Voltar ao Histórico
            </a>
            @else
            <a href="{{ route('profissional.agenda') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Voltar à Agenda
            </a>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
    let currentStream = null;
    let audioContext = null;
    let analyser = null;
    let microphone = null;
    let testAudio = null;
    let currentTestAudio = null;

    // Estados dos testes
    let deviceTests = {
        camera: false,
        microphone: false,
        speakers: false
    };

    // Função para gerar tom de teste
    function generateTestTone() {
        return new Promise((resolve, reject) => {
            try {
                const audioContext = new(window.AudioContext || window.webkitAudioContext)();

                // Criar oscilador para gerar um tom
                const oscillator = audioContext.createOscillator();
                const gainNode = audioContext.createGain();

                oscillator.connect(gainNode);
                gainNode.connect(audioContext.destination);

                // Configurar o tom (440Hz - Lá)
                oscillator.frequency.setValueAtTime(440, audioContext.currentTime);
                oscillator.type = 'sine';

                // Configurar volume com fade in/out
                gainNode.gain.setValueAtTime(0, audioContext.currentTime);
                gainNode.gain.linearRampToValueAtTime(0.3, audioContext.currentTime + 0.1);
                gainNode.gain.linearRampToValueAtTime(0.3, audioContext.currentTime + 2);
                gainNode.gain.linearRampToValueAtTime(0, audioContext.currentTime + 2.5);

                // Iniciar o tom
                oscillator.start(audioContext.currentTime);
                oscillator.stop(audioContext.currentTime + 2.5);

                // Resolver quando terminar
                oscillator.onended = () => {
                    audioContext.close();
                    resolve();
                };

                // Retornar controles para parar se necessário
                resolve({
                    stop: () => {
                        oscillator.stop();
                        audioContext.close();
                    },
                    context: audioContext,
                    oscillator: oscillator
                });

            } catch (error) {
                reject(error);
            }
        });
    }

    // Inicializar quando a página carregar
    document.addEventListener('DOMContentLoaded', function() {
        initializeDeviceTests();
        updateStartButton();
    });

    async function initializeDeviceTests() {
        try {
            // Listar dispositivos disponíveis
            const devices = await navigator.mediaDevices.enumerateDevices();

            // Preencher selects de dispositivos
            populateDeviceSelects(devices);

            // Configurar event listeners
            setupEventListeners();

        } catch (error) {
            console.error('Erro ao inicializar testes de dispositivos:', error);
            showNotification('Erro ao acessar dispositivos. Verifique as permissões do navegador.', 'error');
        }
    }

    function populateDeviceSelects(devices) {
        const cameraSelect = document.getElementById('camera-select');
        const microphoneSelect = document.getElementById('microphone-select');
        const speakersSelect = document.getElementById('speakers-select');

        // Limpar opções existentes (exceto a primeira)
        [cameraSelect, microphoneSelect, speakersSelect].forEach(select => {
            while (select.children.length > 1) {
                select.removeChild(select.lastChild);
            }
        });

        devices.forEach(device => {
            const option = document.createElement('option');
            option.value = device.deviceId;
            option.textContent = device.label || `${device.kind} ${device.deviceId.substr(0, 8)}`;

            if (device.kind === 'videoinput') {
                cameraSelect.appendChild(option.cloneNode(true));
            } else if (device.kind === 'audioinput') {
                microphoneSelect.appendChild(option.cloneNode(true));
            } else if (device.kind === 'audiooutput') {
                speakersSelect.appendChild(option.cloneNode(true));
            }
        });
    }

    function setupEventListeners() {
        // Teste de câmera
        const testCameraBtn = document.getElementById('test-camera-btn');
        const stopCameraBtn = document.getElementById('stop-camera-btn');
        if (testCameraBtn) testCameraBtn.addEventListener('click', testCamera);
        if (stopCameraBtn) stopCameraBtn.addEventListener('click', stopCamera);

        // Teste de microfone
        const testMicrophoneBtn = document.getElementById('test-microphone-btn');
        const stopMicrophoneBtn = document.getElementById('stop-microphone-btn');
        const toggleFeedbackBtn = document.getElementById('toggle-feedback-btn');
        if (testMicrophoneBtn) testMicrophoneBtn.addEventListener('click', testMicrophone);
        if (stopMicrophoneBtn) stopMicrophoneBtn.addEventListener('click', stopMicrophone);
        if (toggleFeedbackBtn) toggleFeedbackBtn.addEventListener('click', toggleFeedback);

        // Teste de alto-falantes
        const testSpeakersBtn = document.getElementById('test-speakers-btn');
        const stopSpeakersBtn = document.getElementById('stop-speakers-btn');
        if (testSpeakersBtn) testSpeakersBtn.addEventListener('click', testSpeakers);
        if (stopSpeakersBtn) stopSpeakersBtn.addEventListener('click', stopSpeakers);

        // Botão de iniciar consulta para profissionais
        const startConsultationBtn = document.getElementById('start-consultation-btn');
        if (startConsultationBtn) {
            startConsultationBtn.addEventListener('click', function() {
                if (!this.disabled) {
                    window.location.href = this.getAttribute('data-url');
                }
            });
        }
    }

    async function testCamera() {
        const cameraSelect = document.getElementById('camera-select');
        const deviceId = cameraSelect.value;

        if (!deviceId) {
            showNotification('Selecione uma câmera primeiro', 'error');
            return;
        }

        try {
            updateStatus('camera', 'testing', 'Testando câmera...');

            const constraints = {
                video: {
                    deviceId: {
                        exact: deviceId
                    }
                },
                audio: false
            };

            currentStream = await navigator.mediaDevices.getUserMedia(constraints);

            const video = document.createElement('video');
            video.srcObject = currentStream;
            video.autoplay = true;
            video.muted = true;

            const preview = document.getElementById('camera-preview');
            preview.innerHTML = '';
            preview.appendChild(video);

            // Mostrar botão de parar
            document.getElementById('test-camera-btn').style.display = 'none';
            document.getElementById('stop-camera-btn').style.display = 'inline-block';

            deviceTests.camera = true;
            updateStatus('camera', 'success', 'Câmera funcionando!');
            updateStepStatus('camera-step', 'completed');
            updateStartButton();

            showNotification('Câmera testada com sucesso!', 'success');

        } catch (error) {
            console.error('Erro no teste de câmera:', error);
            updateStatus('camera', 'error', 'Erro ao acessar câmera');
            showNotification('Erro ao acessar a câmera. Verifique as permissões.', 'error');
        }
    }

    function stopCamera() {
        if (currentStream) {
            currentStream.getTracks().forEach(track => track.stop());
            currentStream = null;
        }

        const preview = document.getElementById('camera-preview');
        preview.innerHTML = `
        <div class="placeholder">
            <i class="fas fa-video fa-3x mb-3"></i>
            <p>Clique em "Testar Câmera" para visualizar</p>
        </div>
    `;

        document.getElementById('test-camera-btn').style.display = 'inline-block';
        document.getElementById('stop-camera-btn').style.display = 'none';

        // Não resetar o status se o teste já foi bem-sucedido
        if (deviceTests.camera) {
            updateStatus('camera', 'success', 'Câmera testada com sucesso!');
            updateStepStatus('camera-step', 'completed');
        } else {
            updateStatus('camera', 'pending', 'Aguardando teste');
            updateStepStatus('camera-step', '');
        }
        updateStartButton();
    }

    async function testMicrophone() {
        const microphoneSelect = document.getElementById('microphone-select');
        const deviceId = microphoneSelect.value;

        if (!deviceId) {
            showNotification('Selecione um microfone primeiro', 'error');
            return;
        }

        try {
            updateStatus('microphone', 'testing', 'Testando microfone...');

            const constraints = {
                audio: {
                    deviceId: {
                        exact: deviceId
                    }
                },
                video: false
            };

            const stream = await navigator.mediaDevices.getUserMedia(constraints);

            // Configurar análise de áudio
            audioContext = new(window.AudioContext || window.webkitAudioContext)();
            analyser = audioContext.createAnalyser();
            microphone = audioContext.createMediaStreamSource(stream);

            microphone.connect(analyser);
            analyser.fftSize = 256;

            const bufferLength = analyser.frequencyBinCount;
            const dataArray = new Uint8Array(bufferLength);

            // Monitorar volume
            function updateVolume() {
                analyser.getByteFrequencyData(dataArray);

                let sum = 0;
                for (let i = 0; i < bufferLength; i++) {
                    sum += dataArray[i];
                }
                const average = sum / bufferLength;
                const volumePercent = (average / 255) * 100;

                document.getElementById('volume-level').style.width = volumePercent + '%';

                if (volumePercent > 10) {
                    deviceTests.microphone = true;
                    updateStatus('microphone', 'success', 'Microfone funcionando!');
                    updateStepStatus('microphone-step', 'completed');
                    updateStartButton();
                }

                requestAnimationFrame(updateVolume);
            }

            updateVolume();

            // Mostrar controles
            document.getElementById('test-microphone-btn').style.display = 'none';
            document.getElementById('stop-microphone-btn').style.display = 'inline-block';
            document.getElementById('toggle-feedback-btn').style.display = 'inline-block';
            document.getElementById('feedback-info').style.display = 'block';

            showNotification('Fale algo para testar o microfone', 'info');

        } catch (error) {
            console.error('Erro no teste de microfone:', error);
            updateStatus('microphone', 'error', 'Erro ao acessar microfone');
            showNotification('Erro ao acessar o microfone. Verifique as permissões.', 'error');
        }
    }

    function stopMicrophone() {
        if (audioContext) {
            audioContext.close();
            audioContext = null;
        }

        document.getElementById('volume-level').style.width = '0%';
        document.getElementById('test-microphone-btn').style.display = 'inline-block';
        document.getElementById('stop-microphone-btn').style.display = 'none';
        document.getElementById('toggle-feedback-btn').style.display = 'none';
        document.getElementById('feedback-info').style.display = 'none';

        // Não resetar o status se o teste já foi bem-sucedido
        if (deviceTests.microphone) {
            updateStatus('microphone', 'success', 'Microfone testado com sucesso!');
            updateStepStatus('microphone-step', 'completed');
        } else {
            updateStatus('microphone', 'pending', 'Aguardando teste');
            updateStepStatus('microphone-step', '');
        }
        updateStartButton();
    }

    function toggleFeedback() {
        // Implementar feedback de áudio se necessário
        showNotification('Feedback de áudio ativado', 'info');
    }

    async function testSpeakers() {
        try {
            updateStatus('speakers', 'testing', 'Testando alto-falantes...');

            document.getElementById('test-speakers-btn').style.display = 'none';
            document.getElementById('stop-speakers-btn').style.display = 'inline-block';

            // Criar e reproduzir tom de teste
            currentTestAudio = await generateTestTone();

            deviceTests.speakers = true;
            updateStatus('speakers', 'success', 'Alto-falantes funcionando!');
            updateStepStatus('speakers-step', 'completed');
            updateStartButton();

            showNotification('Teste de áudio reproduzido. Você conseguiu escutar o tom?', 'success');

            // Aguardar o fim da reprodução (3 segundos) e restaurar botões
            setTimeout(() => {
                document.getElementById('test-speakers-btn').style.display = 'inline-block';
                document.getElementById('stop-speakers-btn').style.display = 'none';
                currentTestAudio = null;
            }, 3000);

        } catch (error) {
            console.error('Erro no teste de alto-falantes:', error);
            updateStatus('speakers', 'error', 'Erro ao testar alto-falantes: ' + error.message);
            showNotification('Erro ao testar alto-falantes. Verifique se o áudio está habilitado no navegador.', 'error');

            // Restaurar botões em caso de erro
            document.getElementById('test-speakers-btn').style.display = 'inline-block';
            document.getElementById('stop-speakers-btn').style.display = 'none';
            currentTestAudio = null;
        }
    }

    function stopSpeakers() {
        // Parar o teste de áudio atual
        if (currentTestAudio && currentTestAudio.stop) {
            try {
                currentTestAudio.stop();
                currentTestAudio = null;
            } catch (error) {
                console.log('Erro ao parar áudio:', error);
            }
        }

        document.getElementById('test-speakers-btn').style.display = 'inline-block';
        document.getElementById('stop-speakers-btn').style.display = 'none';

        // Manter o status se o teste já foi bem-sucedido
        if (deviceTests.speakers) {
            updateStatus('speakers', 'success', 'Alto-falantes testados com sucesso!');
            updateStepStatus('speakers-step', 'completed');
        }
        updateStartButton();
    }

    function updateStatus(device, status, message) {
        const statusElement = document.getElementById(device + '-status');
        statusElement.className = 'status-indicator status-' + status;

        let icon = 'fas fa-clock';
        if (status === 'testing') icon = 'fas fa-spinner fa-spin';
        else if (status === 'success') icon = 'fas fa-check';
        else if (status === 'error') icon = 'fas fa-times';

        statusElement.innerHTML = `<i class="${icon} me-2"></i>${message}`;
    }

    function updateStepStatus(stepId, status) {
        const step = document.getElementById(stepId);
        step.className = 'test-step ' + status;
    }

    function updateStartButton() {
        // Automaticamente marcar checkboxes para testes completados
        const checkboxes = document.querySelectorAll('.checklist-item input[type="checkbox"]');
        checkboxes.forEach(checkbox => {
            const checkboxId = checkbox.id;
            if (checkboxId === 'camera-check' && deviceTests.camera) {
                checkbox.checked = true;
            } else if (checkboxId === 'microphone-check' && deviceTests.microphone) {
                checkbox.checked = true;
            } else if (checkboxId === 'speakers-check' && deviceTests.speakers) {
                checkbox.checked = true;
            }
        });

        const allTestsPassed = Object.values(deviceTests).every(test => test === true);
        const allCheckboxesChecked = Array.from(document.querySelectorAll('.checklist-item input[type="checkbox"]'))
            .every(checkbox => checkbox.checked);

        const startBtn = document.getElementById('start-consultation-btn');

        if (allTestsPassed && allCheckboxesChecked) {
            startBtn.disabled = false;
            startBtn.classList.remove('disabled');
            startBtn.style.pointerEvents = 'auto';
            startBtn.style.opacity = '1';
        } else {
            startBtn.disabled = true;
            startBtn.classList.add('disabled');
            startBtn.style.pointerEvents = 'none';
            startBtn.style.opacity = '0.6';
        }
    }

    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type === 'error' ? 'danger' : type === 'success' ? 'success' : 'info'} position-fixed`;
        notification.style.top = '20px';
        notification.style.right = '20px';
        notification.style.zIndex = '9999';
        notification.style.minWidth = '300px';
        notification.innerHTML = `
        <i class="fas fa-${type === 'error' ? 'exclamation-triangle' : type === 'success' ? 'check' : 'info-circle'} me-2"></i>
        ${message}
    `;

        document.body.appendChild(notification);

        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 3000);
    }

    // Atualizar botão quando checkboxes mudarem
    document.addEventListener('change', function(e) {
        if (e.target.type === 'checkbox') {
            updateStartButton();
        }
    });
</script>
@endpush

@endsection
