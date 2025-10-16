import './bootstrap';
import './notifications';
import './agendamento-melhorado';
import './anexos-qrcode';

// Classe para gerenciar máscaras de input
class InputMasks {
    static init() {
        // Máscara para CPF
        document.querySelectorAll('input[name="cpf"]').forEach(input => {
            input.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                value = value.replace(/(\d{3})(\d)/, '$1.$2');
                value = value.replace(/(\d{3})(\d)/, '$1.$2');
                value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
                e.target.value = value;
            });
        });

        // Máscara para telefone
        document.querySelectorAll('input[name="phone"], input[name="telefone"]').forEach(input => {
            input.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length <= 10) {
                    value = value.replace(/(\d{2})(\d)/, '($1) $2');
                    value = value.replace(/(\d{4})(\d)/, '$1-$2');
                } else {
                    value = value.replace(/(\d{2})(\d)/, '($1) $2');
                    value = value.replace(/(\d{5})(\d)/, '$1-$2');
                }
                e.target.value = value;
            });
        });

        // Máscara para CEP
        document.querySelectorAll('input[name="cep"]').forEach(input => {
            input.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                value = value.replace(/(\d{5})(\d)/, '$1-$2');
                e.target.value = value;
            });
        });

        // Máscara para CNS
        document.querySelectorAll('input[name="cns"]').forEach(input => {
            input.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                value = value.replace(/(\d{3})(\d{4})(\d{4})(\d{4})/, '$1 $2 $3 $4');
                e.target.value = value;
            });
        });
    }
}

// Classe para validação de formulários
class FormValidators {
    static init() {
        // Validação de email
        document.querySelectorAll('input[name="email"]').forEach(input => {
            input.addEventListener('blur', function(e) {
                const email = e.target.value;
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (email && !emailRegex.test(email)) {
                    e.target.classList.add('is-invalid');
                } else {
                    e.target.classList.remove('is-invalid');
                }
            });
        });

        // Validação de CPF
        document.querySelectorAll('input[name="cpf"]').forEach(input => {
            input.addEventListener('blur', function(e) {
                const cpf = e.target.value.replace(/\D/g, '');
                if (cpf && !FormValidators.validateCPF(cpf)) {
                    e.target.classList.add('is-invalid');
                } else {
                    e.target.classList.remove('is-invalid');
                }
            });
        });

        // Validação de senha
        document.querySelectorAll('input[name="password"]').forEach(input => {
            input.addEventListener('blur', function(e) {
                const password = e.target.value;
                if (password && password.length < 8) {
                    e.target.classList.add('is-invalid');
                } else {
                    e.target.classList.remove('is-invalid');
                }
            });
        });
    }

    static validateCPF(cpf) {
        if (cpf.length !== 11 || /^(\d)\1{10}$/.test(cpf)) return false;
        
        let sum = 0;
        for (let i = 0; i < 9; i++) {
            sum += parseInt(cpf.charAt(i)) * (10 - i);
        }
        let remainder = (sum * 10) % 11;
        if (remainder === 10 || remainder === 11) remainder = 0;
        if (remainder !== parseInt(cpf.charAt(9))) return false;
        
        sum = 0;
        for (let i = 0; i < 10; i++) {
            sum += parseInt(cpf.charAt(i)) * (11 - i);
        }
        remainder = (sum * 10) % 11;
        if (remainder === 10 || remainder === 11) remainder = 0;
        return remainder === parseInt(cpf.charAt(10));
    }
}

// Classe para efeitos visuais
class UIEffects {
    static init() {
        // Fade-in para elementos
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.fade-in').forEach(el => {
            observer.observe(el);
        });

        // Smooth scroll para links internos
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    }
}

// Classe para gerenciar o menu mobile
class MobileMenu {
    static init() {
        const mobileToggle = document.querySelector('.mobile-menu-toggle');
        const sidebar = document.querySelector('.sidebar');
        const sidebarClose = document.querySelector('.sidebar-close, .close-sidebar, [data-close-sidebar]');
        const mainContainer = document.querySelector('.main-container');

        if (!mobileToggle || !sidebar) {
            return; // Elementos não encontrados, provavelmente não é uma página com menu
        }

        // Função para abrir o menu
        const openMenu = () => {
            sidebar.classList.add('show');
            document.body.classList.add('menu-open');
            
            // Adicionar overlay para fechar o menu ao clicar fora
            const overlay = document.createElement('div');
            overlay.className = 'menu-overlay';
            overlay.addEventListener('click', closeMenu);
            document.body.appendChild(overlay);
        };

        // Função para fechar o menu
        const closeMenu = () => {
            sidebar.classList.remove('show');
            document.body.classList.remove('menu-open');
            
            // Remover overlay
            const overlay = document.querySelector('.menu-overlay');
            if (overlay) {
                overlay.remove();
            }
        };

        // Event listeners
        mobileToggle.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            
            if (sidebar.classList.contains('show')) {
                closeMenu();
            } else {
                openMenu();
            }
        });

        // Botão de fechar do sidebar
        if (sidebarClose) {
            sidebarClose.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                closeMenu();
            });
        }

        // Fechar menu ao pressionar ESC
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && sidebar.classList.contains('show')) {
                closeMenu();
            }
        });

        // Fechar menu ao redimensionar para desktop
        window.addEventListener('resize', () => {
            if (window.innerWidth > 768 && sidebar.classList.contains('show')) {
                closeMenu();
            }
        });
    }
}

// Gerenciador de videochamadas com Jitsi
class VideochamadaManager {
    constructor(config) {
        this.config = config;
        this.api = null;
        this.isInitialized = false;
        this.currentServer = config.currentServer;
        this.loadingOverlay = document.getElementById('loading-overlay');
        this.jitsiContainer = document.getElementById('jitsi-container');
        
        // Inicializar automaticamente
        this.init();
    }

    async init() {
        try {
            console.log('Inicializando VideochamadaManager...');
            
            // Carregar script do Jitsi se não estiver carregado
            await this.loadJitsiScript();
            
            // Configurar e inicializar Jitsi
            this.setupJitsi();
            
        } catch (error) {
            console.error('Erro ao inicializar videochamada:', error);
            this.showError('Erro ao carregar sistema de videochamada');
        }
    }

    async loadJitsiScript() {
        return new Promise((resolve, reject) => {
            // Verificar se o script já foi carregado
            if (window.JitsiMeetExternalAPI) {
                resolve();
                return;
            }

            const script = document.createElement('script');
            script.src = `https://${this.currentServer}/external_api.js`;
            script.onload = () => {
                console.log('Script do Jitsi carregado com sucesso');
                resolve();
            };
            script.onerror = () => {
                console.error('Erro ao carregar script do Jitsi');
                reject(new Error('Falha ao carregar script do Jitsi'));
            };
            
            document.head.appendChild(script);
        });
    }

    setupJitsi() {
        if (!window.JitsiMeetExternalAPI) {
            throw new Error('JitsiMeetExternalAPI não disponível');
        }

        const options = {
            roomName: this.config.roomName,
            width: '100%',
            height: '100%',
            parentNode: this.jitsiContainer,
            userInfo: {
                displayName: this.config.userName,
                email: this.config.userEmail
            },
            configOverwrite: {
                startWithAudioMuted: false,
                startWithVideoMuted: false,
                enableWelcomePage: false,
                prejoinPageEnabled: false,
                disableDeepLinking: true,
                enableChat: true,
                enablePrivateChat: true,
                toolbarButtons: [
                    'microphone', 'camera', 'closedcaptions', 'desktop', 'embedmeeting',
                    'fullscreen', 'fodeviceselection', 'hangup', 'profile', 'chat',
                    'recording', 'livestreaming', 'etherpad', 'sharedvideo', 'settings',
                    'raisehand', 'videoquality', 'filmstrip', 'invite', 'feedback',
                    'stats', 'shortcuts', 'tileview', 'videobackgroundblur', 'download', 'help'
                ]
            },
            interfaceConfigOverwrite: {
                SHOW_JITSI_WATERMARK: false,
                SHOW_WATERMARK_FOR_GUESTS: false,
                DISABLE_VIDEO_BACKGROUND: false,
                ENABLE_CHAT: true
            }
        };

        this.api = new JitsiMeetExternalAPI(this.currentServer, options);
        
        // Configurar eventos
        this.setupEventListeners();
        
        // Ocultar loading após inicialização
        setTimeout(() => {
            this.hideLoading();
            this.isInitialized = true;
            console.log('Jitsi inicializado com sucesso');
        }, 2000);
    }

    setupEventListeners() {
        if (!this.api) return;

        this.api.addEventListener('videoConferenceJoined', () => {
            console.log('Usuário entrou na videochamada');
            this.hideLoading();
        });

        this.api.addEventListener('videoConferenceLeft', () => {
            console.log('Usuário saiu da videochamada');
            this.handleCallEnd();
        });

        this.api.addEventListener('participantJoined', (participant) => {
            console.log('Participante entrou:', participant);
        });

        this.api.addEventListener('participantLeft', (participant) => {
            console.log('Participante saiu:', participant);
        });

        this.api.addEventListener('readyToClose', () => {
            console.log('Pronto para fechar');
            this.handleCallEnd();
        });
    }



    showLoading() {
        if (this.loadingOverlay) {
            this.loadingOverlay.style.display = 'flex';
        }
    }

    hideLoading() {
        if (this.loadingOverlay) {
            this.loadingOverlay.style.display = 'none';
        }
    }

    showError(message) {
        this.hideLoading();
        if (this.jitsiContainer) {
            this.jitsiContainer.innerHTML = `
                <div class="error-container" style="
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    justify-content: center;
                    height: 100%;
                    text-align: center;
                    color: #dc3545;
                ">
                    <i class="fas fa-exclamation-triangle" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                    <h4>Erro na Videochamada</h4>
                    <p>${message}</p>
                    <button class="btn btn-primary" onclick="location.reload()">Tentar Novamente</button>
                </div>
            `;
        }
    }

    handleCallEnd() {
        // Redirecionar após sair da chamada
        if (this.config.redirectRoute) {
            setTimeout(() => {
                window.location.href = this.config.redirectRoute;
            }, 1000);
        }
    }

    dispose() {
        if (this.api) {
            this.api.dispose();
            this.api = null;
        }
        this.isInitialized = false;
    }
}

// Gerenciador de notificações
class NotificationManager {
    static init() {
        // Marcar notificação como lida
        document.querySelectorAll('.notification-item').forEach(item => {
            item.addEventListener('click', function() {
                this.classList.add('read');
                // Aqui seria feita a requisição para marcar como lida no backend
            });
        });

        // Auto-hide para alerts (exceto os que estão dentro do modal QR Code)
        document.querySelectorAll('.alert').forEach(alert => {
            if ((alert.classList.contains('alert-success') || alert.classList.contains('alert-info')) 
                && !alert.closest('#qrCodeModal')) {
                setTimeout(() => {
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 300);
                }, 5000);
            }
        });
    }
}

// Validador de formulário de bloqueios
class BlockingFormValidator {
    static init() {
        // Aguardar um pouco para garantir que o DOM esteja completamente carregado
        setTimeout(() => {
            this.initializeForm();
        }, 100);
    }

    static initializeForm() {
        const form = document.querySelector('#bloqueioForm');
        if (!form) {
            console.log('Formulário #bloqueioForm não encontrado');
            return;
        }

        console.log('BlockingFormValidator: Formulário encontrado, inicializando...');

        // Elementos do formulário
        const radioButtons = form.querySelectorAll('input[name="tipo_bloqueio"]');
        const campoDataUnica = document.getElementById('campo_data_unica');
        const campoFaixaDatas = document.getElementById('campo_faixa_datas');
        const dataInicio = form.querySelector('input[name="data_inicio"]');
        const dataFim = form.querySelector('input[name="data_fim"]');
        const motivoTextarea = form.querySelector('textarea[name="motivo"]');
        const charCount = document.getElementById('charCount');

        console.log('Elementos encontrados:', {
            radioButtons: radioButtons.length,
            campoDataUnica: !!campoDataUnica,
            campoFaixaDatas: !!campoFaixaDatas,
            dataInicio: !!dataInicio,
            dataFim: !!dataFim,
            motivoTextarea: !!motivoTextarea,
            charCount: !!charCount
        });

        // Configurar exibição inicial dos campos
        this.toggleFields(radioButtons, campoDataUnica, campoFaixaDatas);

        // Event listeners para radio buttons
        radioButtons.forEach(radio => {
            radio.addEventListener('change', () => {
                console.log('Radio button alterado:', radio.value);
                this.toggleFields(radioButtons, campoDataUnica, campoFaixaDatas);
            });
        });

        // Validação dinâmica das datas
        if (dataInicio && dataFim) {
            dataInicio.addEventListener('change', () => {
                if (dataInicio.value) {
                    const minDataFim = new Date(dataInicio.value);
                    minDataFim.setDate(minDataFim.getDate() + 1);
                    dataFim.min = minDataFim.toISOString().split('T')[0];
                    
                    if (dataFim.value && new Date(dataFim.value) <= new Date(dataInicio.value)) {
                        dataFim.value = '';
                    }
                }
            });
        }

        // Contador de caracteres para o motivo
        if (motivoTextarea && charCount) {
            motivoTextarea.addEventListener('input', () => {
                const count = motivoTextarea.value.length;
                charCount.textContent = count;
                
                if (count > 500) {
                    charCount.style.color = '#dc3545';
                } else if (count < 10) {
                    charCount.style.color = '#6c757d';
                } else {
                    charCount.style.color = '#198754';
                }
            });
        }

        // Validação no envio do formulário
        form.addEventListener('submit', (e) => {
            this.validateForm(e, form);
        });
    }

    static toggleFields(radioButtons, campoDataUnica, campoFaixaDatas) {
        const selectedValue = Array.from(radioButtons).find(radio => radio.checked)?.value;
        
        console.log('toggleFields chamado:', {
            selectedValue,
            campoDataUnica: !!campoDataUnica,
            campoFaixaDatas: !!campoFaixaDatas
        });
        
        if (selectedValue === 'dia_unico') {
            console.log('Mostrando campo data única');
            if (campoDataUnica) campoDataUnica.style.display = 'block';
            if (campoFaixaDatas) campoFaixaDatas.style.display = 'none';
            
            // Limpar campos da faixa de datas
            const dataInicio = document.querySelector('input[name="data_inicio"]');
            const dataFim = document.querySelector('input[name="data_fim"]');
            if (dataInicio) dataInicio.value = '';
            if (dataFim) dataFim.value = '';
        } else if (selectedValue === 'faixa_datas') {
            console.log('Mostrando campo faixa de datas');
            if (campoDataUnica) campoDataUnica.style.display = 'none';
            if (campoFaixaDatas) campoFaixaDatas.style.display = 'block';
            
            // Limpar campo de data única
            const dataBloqueio = document.querySelector('input[name="data_bloqueio"]');
            if (dataBloqueio) dataBloqueio.value = '';
        } else {
            console.log('Nenhum radio button selecionado, mantendo estado padrão');
            // Estado padrão: mostrar data única
            if (campoDataUnica) campoDataUnica.style.display = 'block';
            if (campoFaixaDatas) campoFaixaDatas.style.display = 'none';
        }
    }

    static validateForm(e, form) {
        const tipoSelecionado = form.querySelector('input[name="tipo_bloqueio"]:checked')?.value;
        const motivo = form.querySelector('textarea[name="motivo"]')?.value;

        // Validar motivo
        if (!motivo || motivo.trim().length < 10) {
            e.preventDefault();
            alert('O motivo deve ter pelo menos 10 caracteres.');
            return;
        }

        if (motivo.length > 500) {
            e.preventDefault();
            alert('O motivo não pode exceder 500 caracteres.');
            return;
        }

        // Validar campos específicos baseado no tipo
        if (tipoSelecionado === 'dia_unico') {
            const dataBloqueio = form.querySelector('input[name="data_bloqueio"]')?.value;
            if (!dataBloqueio) {
                e.preventDefault();
                alert('A data do bloqueio é obrigatória.');
                return;
            }

            const hoje = new Date();
            hoje.setHours(0, 0, 0, 0);
            const dataEscolhida = new Date(dataBloqueio);
            
            if (dataEscolhida <= hoje) {
                e.preventDefault();
                alert('A data do bloqueio deve ser futura.');
                return;
            }
        } else if (tipoSelecionado === 'faixa_datas') {
            const dataInicio = form.querySelector('input[name="data_inicio"]')?.value;
            const dataFim = form.querySelector('input[name="data_fim"]')?.value;

            if (!dataInicio || !dataFim) {
                e.preventDefault();
                alert('As datas de início e fim são obrigatórias.');
                return;
            }

            const hoje = new Date();
            hoje.setHours(0, 0, 0, 0);
            const inicio = new Date(dataInicio);
            const fim = new Date(dataFim);

            if (inicio <= hoje) {
                e.preventDefault();
                alert('A data de início deve ser futura.');
                return;
            }

            if (fim <= inicio) {
                e.preventDefault();
                alert('A data de fim deve ser posterior à data de início.');
                return;
            }
        }
    }
}

// Validador de senhas
class PasswordValidator {
    static init() {
        const passwordField = document.getElementById('password');
        const confirmField = document.getElementById('password_confirmation');
        const strengthIndicator = document.getElementById('password-strength');
        const matchIndicator = document.getElementById('password-match');

        if (passwordField && strengthIndicator) {
            passwordField.addEventListener('input', function() {
                PasswordValidator.checkPasswordStrength(this.value, strengthIndicator);
            });
        }

        if (passwordField && confirmField && matchIndicator) {
            confirmField.addEventListener('input', function() {
                PasswordValidator.checkPasswordMatch(passwordField.value, this.value, matchIndicator);
            });

            passwordField.addEventListener('input', function() {
                if (confirmField.value) {
                    PasswordValidator.checkPasswordMatch(this.value, confirmField.value, matchIndicator);
                }
            });
        }
    }

    static checkPasswordStrength(password, indicator) {
        let strength = 0;
        let feedback = [];

        if (password.length >= 8) {
            strength += 1;
        } else {
            feedback.push('Mínimo 8 caracteres');
        }

        if (/[a-z]/.test(password)) {
            strength += 1;
        } else {
            feedback.push('Letra minúscula');
        }

        if (/[A-Z]/.test(password)) {
            strength += 1;
        } else {
            feedback.push('Letra maiúscula');
        }

        if (/[0-9]/.test(password)) {
            strength += 1;
        } else {
            feedback.push('Número');
        }

        if (/[^A-Za-z0-9]/.test(password)) {
            strength += 1;
        } else {
            feedback.push('Caractere especial');
        }

        let strengthText = '';
        let strengthClass = '';

        switch (strength) {
            case 0:
            case 1:
                strengthText = 'Muito fraca';
                strengthClass = 'very-weak';
                break;
            case 2:
                strengthText = 'Fraca';
                strengthClass = 'weak';
                break;
            case 3:
                strengthText = 'Média';
                strengthClass = 'medium';
                break;
            case 4:
                strengthText = 'Forte';
                strengthClass = 'strong';
                break;
            case 5:
                strengthText = 'Muito forte';
                strengthClass = 'very-strong';
                break;
        }

        if (password.length > 0) {
            indicator.innerHTML = `
                <div class="password-strength-bar ${strengthClass}">
                    <div class="strength-fill" style="width: ${(strength / 5) * 100}%"></div>
                </div>
                <div class="strength-text ${strengthClass}">${strengthText}</div>
                ${feedback.length > 0 ? `<div class="strength-feedback">Faltam: ${feedback.join(', ')}</div>` : ''}
            `;
        } else {
            indicator.innerHTML = '';
        }
    }

    static checkPasswordMatch(password, confirmation, indicator) {
        if (confirmation.length > 0) {
            if (password === confirmation) {
                indicator.innerHTML = '<div class="password-match-success">✓ Senhas coincidem</div>';
                indicator.className = 'password-match success';
            } else {
                indicator.innerHTML = '<div class="password-match-error">✗ Senhas não coincidem</div>';
                indicator.className = 'password-match error';
            }
        } else {
            indicator.innerHTML = '';
            indicator.className = 'password-match';
        }
    }
}

// Inicialização automática
class AutoInitializer {
    static init() {
        document.addEventListener('DOMContentLoaded', function() {
            InputMasks.init();
            FormValidators.init();
            UIEffects.init();
            MobileMenu.init();
            NotificationManager.init();
            BlockingFormValidator.init();
            PasswordValidator.init();
            VideochamadaInstructions.init();
            HistoricoCollapseManager.init();

            // A VideochamadaManager será inicializada diretamente nas views de videochamada
            // quando necessário, com as configurações específicas
        });
    }
}

// Inicializar tudo
AutoInitializer.init();

// Exportar classes para uso global
window.InputMasks = InputMasks;
window.FormValidators = FormValidators;
window.UIEffects = UIEffects;
window.MobileMenu = MobileMenu;
window.VideochamadaManager = VideochamadaManager;
window.NotificationManager = NotificationManager;
window.BlockingFormValidator = BlockingFormValidator;
window.PasswordValidator = PasswordValidator;

// Funções globais utilizadas nas views
window.verDetalhes = function(id) {
    window.location.href = `/consulta/${id}`;
};

window.confirmarConsulta = function(id) {
    if (confirm('Confirmar esta consulta?')) {
        // Lógica de confirmação
        console.log('Consulta confirmada:', id);
    }
};

// Funcionalidade para fazer as instruções da videochamada desaparecerem automaticamente
class VideochamadaInstructions {
    static init() {
        const instructionsElement = document.getElementById('videochamada-instructions');
        
        if (instructionsElement) {
            // Fazer o aviso desaparecer após 10 segundos (10000ms)
            setTimeout(() => {
                this.fadeOutInstructions(instructionsElement);
            }, 10000);
        }
    }
    
    static fadeOutInstructions(element) {
        // Adicionar classe de fade-out
        element.classList.add('fade-out');
        
        // Após a animação de fade-out (500ms), esconder completamente o elemento
        setTimeout(() => {
            element.classList.add('hidden');
        }, 500);
    }
}

// Adicionar à inicialização automática
window.VideochamadaInstructions = VideochamadaInstructions;

// Funcionalidade para o collapse do histórico clínico
class HistoricoCollapseManager {
    static init() {
        // Adicionar event listeners para todos os elementos de collapse do histórico
        document.querySelectorAll('.historico-list [data-bs-toggle="collapse"]').forEach(element => {
            element.addEventListener('click', function() {
                const icon = this.querySelector('.collapse-icon');
                const isExpanded = this.getAttribute('aria-expanded') === 'true';
                
                // Atualizar o aria-expanded para o próximo estado
                this.setAttribute('aria-expanded', !isExpanded);
                
                // A rotação do ícone será controlada pelo CSS usando o atributo aria-expanded
            });
        });

        // Event listeners para quando o collapse é mostrado/escondido
        document.querySelectorAll('.historico-list .collapse').forEach(collapseElement => {
            collapseElement.addEventListener('shown.bs.collapse', function() {
                const trigger = document.querySelector(`[data-bs-target="#${this.id}"]`);
                if (trigger) {
                    trigger.setAttribute('aria-expanded', 'true');
                }
            });

            collapseElement.addEventListener('hidden.bs.collapse', function() {
                const trigger = document.querySelector(`[data-bs-target="#${this.id}"]`);
                if (trigger) {
                    trigger.setAttribute('aria-expanded', 'false');
                }
            });
        });
    }
}

// Adicionar à inicialização automática
window.HistoricoCollapseManager = HistoricoCollapseManager;

// Gerenciador do Chat de Anexos
class ChatAnexosManager {
    constructor(consultaId, userType = 'profissional') {
        this.consultaId = consultaId;
        this.userType = userType;
        
        // Elementos para profissionais (sidebar)
        if (userType === 'profissional') {
            this.form = document.getElementById('anexo-upload-form');
            this.fileInput = document.getElementById('arquivo-anexo');
            this.descricaoInput = document.getElementById('descricao-anexo');
            this.submitBtn = document.getElementById('btn-enviar-anexo');
            this.listaAnexos = document.getElementById('lista-anexos');
            this.loadingDiv = document.getElementById('anexos-loading');
            this.emptyDiv = document.getElementById('anexos-empty');
        } 
        // Elementos para pacientes (painel lateral)
        else {
            this.messagesContainer = document.getElementById('patientChatMessages');
            this.messageInput = document.getElementById('patientMessageInput');
            this.fileInput = document.getElementById('patientFileInput');
        }
        
        this.init();
    }
    
    init() {
        if (!this.consultaId) {
            console.warn('ChatAnexosManager: ID da consulta não fornecido');
            return;
        }
        
        // Verificar elementos necessários baseado no tipo de usuário
        if (this.userType === 'profissional' && !this.form) {
            console.warn('ChatAnexosManager: Elementos do profissional não encontrados');
            return;
        }
        
        if (this.userType === 'paciente' && !this.messagesContainer) {
            console.warn('ChatAnexosManager: Elementos do paciente não encontrados');
            return;
        }
        
        this.setupEventListeners();
        this.carregarAnexos();
        
        // Polling para atualizações (a cada 10 segundos)
        this.pollingInterval = setInterval(() => {
            this.carregarAnexos(false); // false = não mostrar loading
        }, 10000);
    }
    
    setupEventListeners() {
        if (this.userType === 'profissional') {
            // Submit do formulário (profissional)
            this.form.addEventListener('submit', (e) => {
                e.preventDefault();
                this.enviarAnexo();
            });
            
            // Validação do arquivo (profissional)
            this.fileInput.addEventListener('change', (e) => {
                this.validarArquivo(e.target.files[0]);
            });
        } else {
            // Event listeners para pacientes já são configurados na view
            // Os métodos enviarMensagem e enviarArquivo são chamados diretamente
        }
    }
    
    validarArquivo(file) {
        if (!file) return;
        
        const maxSize = 10 * 1024 * 1024; // 10MB
        
        if (file.size > maxSize) {
            this.showToast('Arquivo muito grande. Máximo permitido: 10MB', 'error');
            this.fileInput.value = '';
            return false;
        }
        
        return true;
    }
    
    async enviarAnexo() {
        const file = this.fileInput.files[0];
        
        if (!file) {
            this.showToast('Selecione um arquivo', 'error');
            return;
        }
        
        if (!this.validarArquivo(file)) {
            return;
        }
        
        const formData = new FormData();
        formData.append('arquivo', file);
        formData.append('descricao', this.descricaoInput.value);
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
        
        // Desabilitar botão e mostrar loading
        this.submitBtn.disabled = true;
        this.submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Enviando...';
        
        try {
            const response = await fetch(`/profissional/consultas/${this.consultaId}/chat-anexos`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            const data = await response.json();
            
            if (data.success) {
                this.showToast('Anexo enviado com sucesso!', 'success');
                this.form.reset();
                this.carregarAnexos();
            } else {
                this.showToast(data.message || 'Erro ao enviar anexo', 'error');
            }
        } catch (error) {
            console.error('Erro ao enviar anexo:', error);
            this.showToast('Erro de conexão ao enviar anexo', 'error');
        } finally {
            // Reabilitar botão
            this.submitBtn.disabled = false;
            this.submitBtn.innerHTML = '<i class="fas fa-upload me-1"></i>Enviar';
        }
    }
    
    // Método para enviar mensagem (pacientes)
    async enviarMensagem(mensagem) {
        if (this.userType !== 'paciente') return;
        
        const formData = new FormData();
        formData.append('mensagem', mensagem);
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
        
        try {
            const response = await fetch(`/paciente/consultas/${this.consultaId}/chat-anexos`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            const data = await response.json();
            
            if (data.success) {
                this.showToast('Mensagem enviada!', 'success');
                this.carregarAnexos();
            } else {
                this.showToast(data.message || 'Erro ao enviar mensagem', 'error');
            }
        } catch (error) {
            console.error('Erro ao enviar mensagem:', error);
            this.showToast('Erro de conexão ao enviar mensagem', 'error');
        }
    }
    
    // Método para enviar arquivo (pacientes)
    async enviarArquivo(file) {
        if (this.userType !== 'paciente') return;
        
        if (!this.validarArquivo(file)) {
            return;
        }
        
        const formData = new FormData();
        formData.append('arquivo', file);
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
        
        try {
            const response = await fetch(`/paciente/consultas/${this.consultaId}/chat-anexos`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            const data = await response.json();
            
            if (data.success) {
                this.showToast('Arquivo enviado com sucesso!', 'success');
                this.carregarAnexos();
            } else {
                this.showToast(data.message || 'Erro ao enviar arquivo', 'error');
            }
        } catch (error) {
            console.error('Erro ao enviar arquivo:', error);
            this.showToast('Erro de conexão ao enviar arquivo', 'error');
        }
    }
    
    // Método para enviar arquivo com mensagem opcional (pacientes)
    async enviarArquivoComMensagem(file, mensagem = '') {
        if (this.userType !== 'paciente') return;
        
        if (!this.validarArquivo(file)) {
            return;
        }
        
        const formData = new FormData();
        formData.append('arquivo', file);
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
        
        // Adicionar mensagem se fornecida (usando campo 'descricao' do backend)
        if (mensagem && mensagem.trim()) {
            formData.append('descricao', mensagem.trim());
        }
        
        try {
            const response = await fetch(`/paciente/consultas/${this.consultaId}/chat-anexos`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            const data = await response.json();
            
            if (data.success) {
                this.showToast('Arquivo enviado com sucesso!', 'success');
                this.carregarAnexos();
            } else {
                this.showToast(data.message || 'Erro ao enviar arquivo', 'error');
            }
        } catch (error) {
            console.error('Erro ao enviar arquivo com mensagem:', error);
            this.showToast('Erro de conexão ao enviar arquivo', 'error');
        }
    }
    
    async carregarAnexos(showLoading = true) {
        console.log('🔄 carregarAnexos iniciado', { userType: this.userType, consultaId: this.consultaId, showLoading });
        
        // Mostrar loading apenas para profissionais
        if (showLoading && this.loadingDiv && this.userType === 'profissional') {
            this.loadingDiv.style.display = 'block';
            this.emptyDiv.style.display = 'none';
        }
        
        // Mostrar loading para pacientes
        if (showLoading && this.userType === 'paciente' && this.messagesContainer) {
            console.log('📱 Mostrando loading para paciente');
            this.messagesContainer.innerHTML = `
                <div class="text-center text-muted p-3">
                    <i class="fas fa-spinner fa-spin fa-2x mb-2"></i>
                    <p>Carregando mensagens...</p>
                </div>
            `;
        }
        
        try {
            // Rota baseada no tipo de usuário
            const route = this.userType === 'profissional' 
                ? `/profissional/consultas/${this.consultaId}/chat-anexos`
                : `/paciente/consultas/${this.consultaId}/chat-anexos`;
                
            const response = await fetch(route, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
            
            const data = await response.json();
            
            if (data.success) {
                this.renderizarAnexos(data.anexos);
            } else {
                console.error('❌ Erro ao carregar anexos:', data.message);
                if (this.userType === 'paciente' && this.messagesContainer) {
                    this.messagesContainer.innerHTML = `
                        <div class="text-center text-danger p-3">
                            <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                            <p>Erro ao carregar mensagens: ${data.message}</p>
                        </div>
                    `;
                }
            }
        } catch (error) {
            console.error('💥 Erro ao carregar anexos:', error);
            if (this.userType === 'paciente' && this.messagesContainer) {
                this.messagesContainer.innerHTML = `
                    <div class="text-center text-danger p-3">
                        <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                        <p>Erro de conexão ao carregar mensagens</p>
                    </div>
                `;
            }
        } finally {
            // Ocultar loading apenas para profissionais
            if (this.loadingDiv && this.userType === 'profissional') {
                this.loadingDiv.style.display = 'none';
            }
        }
    }
    
    renderizarAnexos(anexos) {
        if (this.userType === 'profissional') {
            if (!this.listaAnexos) return;
            
            // Limpar conteúdo atual (exceto loading e empty)
            const anexosContainer = this.listaAnexos.querySelector('.anexos-list') || 
                                   this.listaAnexos.appendChild(document.createElement('div'));
            anexosContainer.className = 'anexos-list';
            anexosContainer.innerHTML = '';
            
            if (anexos.length === 0) {
                this.emptyDiv.style.display = 'block';
                return;
            }
            
            this.emptyDiv.style.display = 'none';
            
            anexos.forEach(anexo => {
                const anexoElement = this.criarElementoAnexo(anexo);
                anexosContainer.appendChild(anexoElement);
            });
        } else {
            // Renderização para pacientes
            console.log('📱 Renderizando para paciente', { messagesContainer: !!this.messagesContainer });
            
            if (!this.messagesContainer) {
                console.error('❌ messagesContainer não encontrado!');
                return;
            }
            
            if (anexos.length === 0) {
                console.log('📭 Nenhum anexo encontrado');
                this.messagesContainer.innerHTML = `
                    <div class="text-center text-muted p-3">
                        <i class="fas fa-comments fa-2x mb-2"></i>
                        <p>Nenhuma mensagem ainda.<br>Inicie a conversa!</p>
                    </div>
                `;
                return;
            }
            
            console.log('📝 Limpando container e renderizando anexos');
            this.messagesContainer.innerHTML = '';
            
            anexos.forEach((anexo, index) => {
                console.log(`📄 Criando elemento para anexo ${index + 1}:`, anexo);
                const messageElement = this.criarElementoMensagemPaciente(anexo);
                this.messagesContainer.appendChild(messageElement);
            });
            
            // Scroll para o final
            this.messagesContainer.scrollTop = this.messagesContainer.scrollHeight;
            console.log('✅ Renderização concluída');
        }
    }
    
    criarElementoAnexo(anexo) {
        const div = document.createElement('div');
        div.className = 'anexo-item mb-3 p-3 border rounded';
        div.dataset.anexoId = anexo.id;
        
        const isFromProfessional = anexo.tipo_remetente === 'profissional';
        const alignClass = isFromProfessional ? 'text-end' : 'text-start';
        const bgClass = isFromProfessional ? 'bg-primary text-white' : 'bg-light';
        
        div.innerHTML = `
            <div class="d-flex ${isFromProfessional ? 'justify-content-end' : 'justify-content-start'}">
                <div class="anexo-content ${bgClass} rounded p-3" style="max-width: 80%;">
                    <div class="d-flex align-items-center mb-2">
                        <i class="${this.getFileIcon(anexo.tipo_arquivo)} me-2"></i>
                        <strong class="me-2">${anexo.nome_original}</strong>
                        <small class="opacity-75">(${anexo.tamanho_formatado})</small>
                    </div>
                    
                    ${anexo.descricao ? `<p class="mb-2 small">${anexo.descricao}</p>` : ''}
                    
                    <div class="d-flex align-items-center justify-content-between">
                        <small class="opacity-75">
                            ${isFromProfessional ? 'Você' : 'Paciente'} • 
                            ${new Date(anexo.enviado_em).toLocaleString('pt-BR')}
                        </small>
                        <div class="anexo-actions">
                            <button onclick="chatModerno.visualizarAnexo(${anexo.id})" 
                                    class="btn btn-sm ${isFromProfessional ? 'btn-outline-light' : 'btn-outline-primary'}" 
                                    title="Visualizar arquivo">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button onclick="chatModerno.downloadAnexo(${anexo.id}, '${anexo.nome_original}')" 
                                    class="btn btn-sm ${isFromProfessional ? 'btn-outline-light' : 'btn-outline-primary'} ms-1" 
                                    title="Baixar arquivo">
                                <i class="fas fa-download"></i>
                            </button>
                            ${isFromProfessional ? `
                                <button class="btn btn-sm btn-outline-danger ms-1" 
                                        onclick="chatAnexosManager.excluirAnexo(${anexo.id})"
                                        title="Excluir anexo">
                                    <i class="fas fa-trash"></i>
                                </button>
                            ` : ''}
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        return div;
    }

    criarElementoMensagemPaciente(anexo) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${anexo.tipo_remetente === 'paciente' ? 'message-sent' : 'message-received'}`;
        messageDiv.dataset.anexoId = anexo.id;
        
        const isImage = anexo.tipo_arquivo && (anexo.tipo_arquivo.startsWith('image/') || anexo.mime_type?.startsWith('image/'));
        const isPdf = anexo.tipo_arquivo === 'application/pdf';
        
        let iconClass = 'fas fa-file';
        if (isImage) iconClass = 'fas fa-image';
        else if (isPdf) iconClass = 'fas fa-file-pdf';
        
        let content = '';
        
        // Se tem arquivo
        if (anexo.nome_arquivo || anexo.nome_original) {
            const nomeArquivo = anexo.nome_arquivo || anexo.nome_original;
            const isFromPatient = anexo.tipo_remetente === 'paciente';
            
            // Se é imagem, exibir diretamente
            if (isImage) {
                const previewUrl = anexo.url_preview || anexo.url_arquivo || `/storage/anexos/${anexo.nome_arquivo}`;
                
                content += `
                    <div class="message-image">
                        <img src="${previewUrl}" 
                             alt="${nomeArquivo}" 
                             class="img-fluid rounded"
                             style="max-width: 250px; max-height: 200px; cursor: pointer;"
                             onclick="window.chatModerno.visualizarAnexo(${anexo.id})"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                        <div class="image-fallback" style="display: none;">
                            <div class="message-file">
                                <i class="${iconClass}"></i>
                                <span class="file-name">${nomeArquivo}</span>
                                <div class="file-actions">
                                    <button type="button" class="btn btn-sm ${isFromPatient ? 'btn-outline-light' : 'btn-outline-primary'}" onclick="window.chatModerno.visualizarAnexo(${anexo.id})" title="Visualizar">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm ${isFromPatient ? 'btn-outline-light' : 'btn-outline-primary'} ms-1" onclick="window.chatModerno.downloadAnexo(${anexo.id}, '${nomeArquivo.replace(/'/g, "\\'")}')" title="Baixar">
                                        <i class="fas fa-download"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="file-actions mt-2">
                            <button type="button" class="btn btn-sm ${isFromPatient ? 'btn-outline-light' : 'btn-outline-primary'}" onclick="window.chatModerno.visualizarAnexo(${anexo.id})" title="Visualizar imagem">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button type="button" class="btn btn-sm ${isFromPatient ? 'btn-outline-light' : 'btn-outline-primary'} ms-1" onclick="window.chatModerno.downloadAnexo(${anexo.id}, '${nomeArquivo.replace(/'/g, "\\'")}')" title="Baixar imagem">
                                <i class="fas fa-download"></i>
                            </button>
                        </div>
                    </div>
                `;
            } else {
                // Para outros tipos de arquivo
                content += `
                    <div class="message-file">
                        <div class="file-info">
                            <i class="${iconClass}"></i>
                            <span class="file-name">${nomeArquivo}</span>
                        </div>
                        <div class="file-actions">
                            <button type="button" class="btn btn-sm ${isFromPatient ? 'btn-outline-light' : 'btn-outline-primary'}" onclick="window.chatModerno.visualizarAnexo(${anexo.id})" title="Visualizar">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button type="button" class="btn btn-sm ${isFromPatient ? 'btn-outline-light' : 'btn-outline-primary'} ms-1" onclick="window.chatModerno.downloadAnexo(${anexo.id}, '${nomeArquivo.replace(/'/g, "\\'")}')" title="Baixar">
                                <i class="fas fa-download"></i>
                            </button>
                        </div>
                    </div>
                `;
            }
        }
        
        // Se tem mensagem de texto
        if (anexo.descricao) {
            content += `<div class="message-text">${anexo.descricao}</div>`;
        }
        
        messageDiv.innerHTML = `
            <div class="message-content">
                ${content}
                <div class="message-time">${this.formatarData(anexo.created_at)}</div>
            </div>
        `;
        
        return messageDiv;
    }
    
    getFileIcon(tipoArquivo) {
        const iconMap = {
            'image': 'fas fa-image text-success',
            'document': 'fas fa-file-alt text-primary',
            'video': 'fas fa-video text-danger',
            'audio': 'fas fa-music text-warning',
            'default': 'fas fa-file text-secondary'
        };
        
        return iconMap[tipoArquivo] || iconMap.default;
    }
    
    async downloadAnexo(anexoId, nomeArquivo) {
        try {
            // Rota baseada no tipo de usuário
            const route = this.userType === 'profissional' 
                ? `/chat-anexos/${anexoId}/download`
                : `/paciente/chat-anexos/${anexoId}/download`;
                
            const response = await fetch(route, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            if (!response.ok) {
                throw new Error('Erro ao baixar arquivo');
            }
            
            // Criar blob do arquivo
            const blob = await response.blob();
            
            // Criar URL temporária para o blob
            const url = window.URL.createObjectURL(blob);
            
            // Criar elemento de link temporário para download
            const a = document.createElement('a');
            a.style.display = 'none';
            a.href = url;
            a.download = nomeArquivo;
            
            // Adicionar ao DOM, clicar e remover
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            
            // Limpar URL temporária
            window.URL.revokeObjectURL(url);
            
            this.showToast('Download iniciado!', 'success');
        } catch (error) {
            console.error('Erro ao baixar anexo:', error);
            this.showToast('Erro ao baixar arquivo', 'error');
        }
    }

    async excluirAnexo(anexoId) {
        if (!confirm('Tem certeza que deseja excluir este anexo?')) {
            return;
        }
        
        try {
            // Rota baseada no tipo de usuário
            const route = this.userType === 'profissional' 
                ? `/profissional/consultas/${this.consultaId}/chat-anexos/${anexoId}`
                : `/paciente/consultas/${this.consultaId}/chat-anexos/${anexoId}`;
                
            const response = await fetch(route, {
                method: 'DELETE',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
            
            const data = await response.json();
            
            if (data.success) {
                this.showToast('Anexo excluído com sucesso!', 'success');
                this.carregarAnexos();
            } else {
                this.showToast(data.message || 'Erro ao excluir anexo', 'error');
            }
        } catch (error) {
            console.error('Erro ao excluir anexo:', error);
            this.showToast('Erro de conexão ao excluir anexo', 'error');
        }
    }
    
    formatarData(timestamp) {
        const date = new Date(timestamp);
        const now = new Date();
        const diff = now - date;
        
        // Se foi hoje
        if (diff < 24 * 60 * 60 * 1000 && date.getDate() === now.getDate()) {
            return date.toLocaleTimeString('pt-BR', { hour: '2-digit', minute: '2-digit' });
        }
        
        // Se foi ontem
        const yesterday = new Date(now);
        yesterday.setDate(yesterday.getDate() - 1);
        if (date.getDate() === yesterday.getDate() && date.getMonth() === yesterday.getMonth()) {
            return 'Ontem ' + date.toLocaleTimeString('pt-BR', { hour: '2-digit', minute: '2-digit' });
        }
        
        // Caso contrário, mostrar data completa
        return date.toLocaleDateString('pt-BR') + ' ' + date.toLocaleTimeString('pt-BR', { hour: '2-digit', minute: '2-digit' });
    }
    
    showToast(message, type = 'info') {
        // Usar o sistema de toast existente se disponível
        if (window.showToast) {
            window.showToast(message, type);
        } else {
            // Fallback para alert
            alert(message);
        }
    }
}

// Exportar para uso global
window.ChatAnexosManager = ChatAnexosManager;

// ===== CHAT MODERNO =====
class ChatModerno {
    constructor(consultaId, userType = 'profissional') {
        this.consultaId = consultaId;
        this.userType = userType;
        this.isPolling = false;
        this.lastMessageId = 0;
        this.pollingInterval = null;
        
        this.initializeElements();
        this.bindEvents();
        this.startPolling();
    }
    
    initializeElements() {
        this.chatContainer = document.querySelector('.chat-container');
        this.messagesContainer = document.querySelector('.chat-messages');
        this.messagesList = document.querySelector('#lista-anexos');
        this.loadingElement = document.querySelector('#anexos-loading');
        this.emptyElement = document.querySelector('#anexos-empty');
        this.textInput = document.querySelector('#descricao-anexo');
        this.fileInput = document.querySelector('#arquivo-anexo');
        this.sendButton = document.querySelector('#btn-enviar-anexo');
        this.fileInfo = document.querySelector('#file-info');
        this.statusIndicator = document.querySelector('.status-indicator');
        this.uploadForm = document.querySelector('#anexo-upload-form');
        
        if (!this.chatContainer) {
            console.error('Chat container não encontrado');
            return;
        }
    }
    
    bindEvents() {
        if (this.uploadForm) {
            this.uploadForm.addEventListener('submit', (e) => {
                e.preventDefault();
                this.enviarMensagem();
            });
        }
        
        if (this.sendButton) {
            this.sendButton.addEventListener('click', (e) => {
                e.preventDefault();
                this.enviarMensagem();
            });
        }
        
        if (this.textInput) {
            this.textInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    this.enviarMensagem();
                }
            });
        }
        
        if (this.fileInput) {
            this.fileInput.addEventListener('change', (e) => this.handleFileSelect(e));
        }
    }
    
    async startPolling() {
        if (this.isPolling) return;
        
        this.isPolling = true;
        await this.carregarMensagens();
        
        // Polling a cada 3 segundos
        this.pollingInterval = setInterval(() => {
            this.carregarMensagens();
        }, 3000);
    }
    
    stopPolling() {
        this.isPolling = false;
        if (this.pollingInterval) {
            clearInterval(this.pollingInterval);
            this.pollingInterval = null;
        }
    }
    
    async carregarMensagens() {
        try {
            const response = await fetch(`/profissional/consultas/${this.consultaId}/chat-anexos`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });
            
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }
            
            const data = await response.json();
            this.renderizarMensagens(data.anexos || []);
            this.updateStatus('online');
            
        } catch (error) {
            console.error('Erro ao carregar mensagens:', error);
            this.updateStatus('offline');
        }
    }
    
    renderizarMensagens(anexos) {
        if (!this.messagesList) return;
        
        if (anexos.length === 0) {
            this.showEmpty();
            return;
        }
        
        this.hideLoadingAndEmpty();
        
        // Verificar se há mudanças nas mensagens para evitar piscar
        const currentMessageIds = Array.from(this.messagesList.children)
            .map(el => el.dataset.messageId)
            .filter(id => id);
        
        const newMessageIds = anexos.map(anexo => anexo.id.toString());
        
        // Se as mensagens são idênticas, não fazer nada
        if (this.arraysEqual(currentMessageIds, newMessageIds)) {
            return;
        }
        
        // Se há novas mensagens, adicionar apenas as novas
        if (newMessageIds.length > currentMessageIds.length && 
            currentMessageIds.every((id, index) => id === newMessageIds[index])) {
            
            // Adicionar apenas as novas mensagens
            const newMessages = anexos.slice(currentMessageIds.length);
            newMessages.forEach(anexo => {
                const messageElement = this.criarElementoMensagem(anexo);
                this.messagesList.appendChild(messageElement);
            });
            
            // Scroll para o final apenas se há novas mensagens
            this.scrollToBottom();
            return;
        }
        
        // Se há mudanças significativas, recriar tudo (fallback)
        this.messagesList.innerHTML = '';
        
        anexos.forEach(anexo => {
            const messageElement = this.criarElementoMensagem(anexo);
            this.messagesList.appendChild(messageElement);
        });
        
        // Scroll para o final
        this.scrollToBottom();
    }
    
    // Método auxiliar para comparar arrays
    arraysEqual(a, b) {
        if (a.length !== b.length) return false;
        return a.every((val, index) => val === b[index]);
    }
    
    criarElementoMensagem(anexo) {
        const div = document.createElement('div');
        const isFromUser = anexo.tipo_remetente === this.userType;
        
        div.className = `message-item ${isFromUser ? 'sent' : 'received'}`;
        div.dataset.messageId = anexo.id;
        
        const bubbleClass = isFromUser ? 'sent' : 'received';
        const senderName = isFromUser ? 'Você' : (this.userType === 'profissional' ? 'Paciente' : 'Profissional');
        
        // Verificar se é uma imagem para exibir preview
        const isImage = anexo.tipo_arquivo === 'image' || (anexo.mime_type && anexo.mime_type.startsWith('image/'));
        
        if (isImage) {
            div.innerHTML = `
                <div class="message-bubble ${bubbleClass}">
                    <div class="message-image">
                        <img src="${anexo.url_preview || anexo.url_download}" 
                             alt="${anexo.nome_original}" 
                             class="img-fluid rounded"
                             style="max-width: 300px; max-height: 200px; cursor: pointer;"
                             onclick="chatModerno.visualizarAnexo(${anexo.id})"
                             loading="lazy">
                        <div class="image-overlay">
                            <div class="file-actions">
                                <button onclick="chatModerno.visualizarAnexo(${anexo.id})" 
                                        class="btn btn-sm btn-outline-light" 
                                        title="Visualizar">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button onclick="chatModerno.downloadAnexo(${anexo.id}, '${anexo.nome_original}')" 
                                        class="btn btn-sm btn-outline-light ms-1" 
                                        title="Baixar">
                                    <i class="fas fa-download"></i>
                                </button>
                                ${isFromUser ? `
                                    <button class="btn btn-sm btn-outline-danger ms-1" 
                                            onclick="chatModerno.excluirMensagem(${anexo.id})"
                                            title="Excluir">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                ` : ''}
                            </div>
                        </div>
                    </div>
                    ${anexo.descricao ? `<div class="message-content">${anexo.descricao}</div>` : ''}
                    <div class="message-meta">
                        <span class="message-sender">${senderName}</span>
                        <span class="message-time">${this.formatTime(anexo.enviado_em)}</span>
                    </div>
                </div>
            `;
        } else {
            div.innerHTML = `
                <div class="message-bubble ${bubbleClass}">
                    <div class="message-file">
                        <div class="file-icon ${this.getFileTypeClass(anexo.tipo_arquivo)}">
                            <i class="${this.getFileIcon(anexo.tipo_arquivo)}"></i>
                        </div>
                        <div class="file-info">
                            <div class="file-name">${anexo.nome_original}</div>
                            <div class="file-size">${anexo.tamanho_formatado}</div>
                        </div>
                        <div class="file-actions">
                            <button onclick="chatModerno.visualizarAnexo(${anexo.id})" 
                                    class="btn btn-sm btn-outline-primary" 
                                    title="Visualizar">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button onclick="chatModerno.downloadAnexo(${anexo.id}, '${anexo.nome_original}')" 
                                    class="btn btn-sm btn-outline-primary ms-1" 
                                    title="Baixar">
                                <i class="fas fa-download"></i>
                            </button>
                            ${isFromUser ? `
                                <button class="btn btn-sm btn-outline-danger ms-1" 
                                        onclick="chatModerno.excluirMensagem(${anexo.id})"
                                        title="Excluir">
                                    <i class="fas fa-trash"></i>
                                </button>
                            ` : ''}
                        </div>
                    </div>
                    ${anexo.descricao ? `<div class="message-content">${anexo.descricao}</div>` : ''}
                    <div class="message-meta">
                        <span class="message-sender">${senderName}</span>
                        <span class="message-time">${this.formatTime(anexo.enviado_em)}</span>
                    </div>
                </div>
            `;
        }
        
        return div;
    }
    
    getFileTypeClass(tipoArquivo) {
        const typeMap = {
            'image': 'image',
            'document': 'document', 
            'video': 'video',
            'audio': 'audio'
        };
        return typeMap[tipoArquivo] || 'default';
    }
    
    getFileIcon(tipoArquivo) {
        const iconMap = {
            'image': 'fas fa-image',
            'document': 'fas fa-file-alt',
            'video': 'fas fa-video',
            'audio': 'fas fa-music'
        };
        return iconMap[tipoArquivo] || 'fas fa-file';
    }
    
    formatTime(timestamp) {
        const date = new Date(timestamp);
        return date.toLocaleTimeString('pt-BR', { 
            hour: '2-digit', 
            minute: '2-digit' 
        });
    }
    
    async enviarMensagem() {
        const file = this.fileInput?.files[0];
        const description = this.textInput?.value.trim();
        
        if (!file && !description) {
            this.showToast('Selecione um arquivo ou digite uma mensagem', 'warning');
            return;
        }
        
        if (file && file.size > 10 * 1024 * 1024) {
            this.showToast('Arquivo muito grande. Máximo 10MB.', 'error');
            return;
        }
        
        const formData = new FormData();
        if (file) {
            formData.append('arquivo', file);
        }
        if (description) {
            formData.append('descricao', description);
        }
        
        try {
            this.setSendingState(true);
            
            const response = await fetch(`/profissional/consultas/${this.consultaId}/chat-anexos`, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                this.clearInput();
                this.showToast('Mensagem enviada!', 'success');
                // Recarregar mensagens imediatamente
                await this.carregarMensagens();
            } else {
                this.showToast(data.message || 'Erro ao enviar mensagem', 'error');
            }
            
        } catch (error) {
            console.error('Erro ao enviar mensagem:', error);
            this.showToast('Erro de conexão', 'error');
        } finally {
            this.setSendingState(false);
        }
    }
    
    async excluirMensagem(messageId) {
        if (!confirm('Tem certeza que deseja excluir esta mensagem?')) {
            return;
        }
        
        try {
            const response = await fetch(`/profissional/consultas/${this.consultaId}/chat-anexos/${messageId}`, {
                method: 'DELETE',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
            
            const data = await response.json();
            
            if (data.success) {
                this.showToast('Mensagem excluída!', 'success');
                await this.carregarMensagens();
            } else {
                this.showToast(data.message || 'Erro ao excluir mensagem', 'error');
            }
        } catch (error) {
            console.error('Erro ao excluir mensagem:', error);
            this.showToast('Erro de conexão', 'error');
        }
    }
    
    handleFileSelect(event) {
        const file = event.target.files[0];
        if (file) {
            if (file.size > 10 * 1024 * 1024) {
                this.showToast('Arquivo muito grande. Máximo 10MB.', 'error');
                this.fileInput.value = '';
                this.hideFileInfo();
                return;
            }
            
            this.showFileInfo(file);
        } else {
            this.hideFileInfo();
        }
    }
    
    showFileInfo(file) {
        if (this.fileInfo) {
            const fileIcon = this.getFileIcon(file.type);
            this.fileInfo.innerHTML = `
                <span class="file-selected">
                    <i class="${fileIcon}" style="color: #007bff; margin-right: 5px;"></i>
                    <strong>${file.name}</strong> 
                    <span class="text-muted">(${this.formatFileSize(file.size)})</span>
                    <button type="button" class="btn btn-sm btn-link text-danger p-0 ms-2" onclick="this.closest('.chat-moderno').querySelector('#arquivo-anexo').value = ''; window.chatModerno.hideFileInfo();" title="Remover arquivo">
                        <i class="fas fa-times"></i>
                    </button>
                </span>
            `;
            this.fileInfo.style.display = 'block';
            
            // Adicionar classe visual ao input para indicar que há arquivo
            if (this.fileInput) {
                this.fileInput.classList.add('file-selected');
            }
        }
    }
    
    hideFileInfo() {
        if (this.fileInfo) {
            this.fileInfo.style.display = 'none';
            this.fileInfo.innerHTML = '';
        }
        
        // Remover classe visual do input
        if (this.fileInput) {
            this.fileInput.classList.remove('file-selected');
        }
    }
    
    getFileIcon(mimeType) {
        if (mimeType.startsWith('image/')) {
            return 'fas fa-image';
        } else if (mimeType.startsWith('video/')) {
            return 'fas fa-video';
        } else if (mimeType.startsWith('audio/')) {
            return 'fas fa-volume-up';
        } else if (mimeType === 'application/pdf') {
            return 'fas fa-file-pdf';
        } else if (mimeType.includes('word') || mimeType.includes('document')) {
            return 'fas fa-file-word';
        } else if (mimeType.includes('excel') || mimeType.includes('spreadsheet')) {
            return 'fas fa-file-excel';
        } else {
            return 'fas fa-file';
        }
    }
    
    formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
    
    clearInput() {
        if (this.textInput) this.textInput.value = '';
        if (this.fileInput) this.fileInput.value = '';
        this.hideFileInfo();
    }
    
    setSendingState(sending) {
        if (this.sendButton) {
            this.sendButton.disabled = sending;
            this.sendButton.innerHTML = sending ? 
                '<i class="fas fa-spinner fa-spin"></i>' : 
                '<i class="fas fa-paper-plane"></i>';
        }
        
        if (this.textInput) {
            this.textInput.disabled = sending;
        }
        
        if (this.fileInput) {
            this.fileInput.disabled = sending;
        }
    }
    
    updateStatus(status) {
        if (this.statusIndicator) {
            this.statusIndicator.className = `status-indicator ${status}`;
        }
    }
    
    showEmpty() {
        if (this.loadingElement) this.loadingElement.style.display = 'none';
        if (this.emptyElement) this.emptyElement.style.display = 'flex';
        if (this.messagesList) this.messagesList.style.display = 'none';
    }
    
    hideLoadingAndEmpty() {
        if (this.loadingElement) this.loadingElement.style.display = 'none';
        if (this.emptyElement) this.emptyElement.style.display = 'none';
        if (this.messagesList) this.messagesList.style.display = 'block';
    }
    
    scrollToBottom() {
        if (this.messagesContainer) {
            this.messagesContainer.scrollTop = this.messagesContainer.scrollHeight;
        }
    }

    async visualizarAnexo(anexoId) {
        try {
            // Verificar se os elementos do modal existem
            const modalElement = document.getElementById('anexoViewerModal');
            const modalTitle = document.getElementById('anexoViewerTitle');
            const modalContent = document.getElementById('anexoViewerContent');
            const modalFileInfo = document.getElementById('anexoViewerFileInfo');
            const downloadBtn = document.getElementById('anexoViewerDownload');

            if (!modalElement || !modalTitle || !modalContent || !modalFileInfo || !downloadBtn) {
                console.error('Elementos do modal não encontrados');
                return;
            }

            // Mostrar modal com loading
            const modal = new bootstrap.Modal(modalElement);

            // Mostrar loading
            modalContent.innerHTML = `
                <div class="anexo-loading">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Carregando...</span>
                    </div>
                    <p class="mt-3 mb-0">Carregando anexo...</p>
                </div>
            `;

            // Mostrar modal
            modal.show();

            // Buscar dados do anexo
            const response = await fetch(`/chat-anexos/${anexoId}/view`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            if (!response.ok) {
                throw new Error('Erro ao carregar anexo');
            }

            const anexoData = await response.json();
            
            // Configurar título e informações após receber os dados
            modalTitle.textContent = anexoData.nome_original;
            modalFileInfo.textContent = `${anexoData.tamanho_formatado} • ${anexoData.remetente}`;

            // Configurar botão de download
            downloadBtn.onclick = () => this.downloadAnexo(anexoId, anexoData.nome_original);
            
            // Renderizar conteúdo baseado no tipo
            this.renderizarConteudoVisualizacao(anexoData, modalContent);

        } catch (error) {
            console.error('Erro ao visualizar anexo:', error);
            const modalContent = document.getElementById('anexoViewerContent');
            if (modalContent) {
                this.mostrarErroVisualizacao(modalContent);
            }
        }
    }

    renderizarConteudoVisualizacao(anexoData, container) {
        const { tipo_arquivo, url_arquivo, nome_original, tamanho_formatado } = anexoData;
        
        // Debug logs
        console.log('=== DEBUG VISUALIZAÇÃO ===');
        console.log('Dados do anexo:', anexoData);
        console.log('Tipo arquivo:', tipo_arquivo);
        console.log('URL arquivo:', url_arquivo);
        console.log('Nome original:', nome_original);
        
        container.innerHTML = '';
        
        switch (tipo_arquivo) {
            case 'image':
                console.log('Renderizando imagem...');
                container.innerHTML = `
                    <div class="anexo-image-viewer anexo-fade-in">
                        <img src="${url_arquivo}" alt="${nome_original}" loading="lazy"
                             onload="console.log('Imagem carregada com sucesso:', '${url_arquivo}')"
                             onerror="console.error('Erro ao carregar imagem:', '${url_arquivo}')">
                    </div>
                `;
                break;

            case 'video':
                container.innerHTML = `
                    <div class="anexo-video-viewer anexo-fade-in">
                        <video controls preload="metadata">
                            <source src="${url_arquivo}" type="video/mp4">
                            <source src="${url_arquivo}" type="video/webm">
                            <source src="${url_arquivo}" type="video/ogg">
                            Seu navegador não suporta reprodução de vídeo.
                        </video>
                    </div>
                `;
                break;

            case 'audio':
                container.innerHTML = `
                    <div class="anexo-audio-viewer anexo-fade-in">
                        <div class="audio-icon">
                            <i class="fas fa-music"></i>
                        </div>
                        <h4 class="mb-3">${nome_original}</h4>
                        <audio controls preload="metadata">
                            <source src="${url_arquivo}" type="audio/mpeg">
                            <source src="${url_arquivo}" type="audio/wav">
                            <source src="${url_arquivo}" type="audio/ogg">
                            Seu navegador não suporta reprodução de áudio.
                        </audio>
                    </div>
                `;
                break;

            case 'document':
                // Verificar se é PDF
                if (nome_original.toLowerCase().endsWith('.pdf')) {
                    container.innerHTML = `
                        <div class="anexo-pdf-viewer anexo-fade-in">
                            <iframe src="${url_arquivo}" type="application/pdf">
                                <p>Seu navegador não suporta visualização de PDF. 
                                   <a href="${url_arquivo}" target="_blank">Clique aqui para abrir em nova aba</a>
                                </p>
                            </iframe>
                        </div>
                    `;
                } else {
                    // Outros documentos
                    container.innerHTML = `
                        <div class="anexo-document-viewer anexo-fade-in">
                            <div class="document-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div class="document-info">
                                <div class="document-name">${nome_original}</div>
                                <div class="document-size">${tamanho_formatado}</div>
                                <div class="document-actions">
                                    <button class="btn btn-light" onclick="window.open('${url_arquivo}', '_blank')">
                                        <i class="fas fa-external-link-alt me-2"></i>
                                        Abrir em Nova Aba
                                    </button>
                                    <button class="btn btn-outline-light" onclick="chatModerno.downloadAnexo(${anexoData.id}, '${nome_original}')">
                                        <i class="fas fa-download me-2"></i>
                                        Baixar Arquivo
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                }
                break;

            default:
                container.innerHTML = `
                    <div class="anexo-document-viewer anexo-fade-in">
                        <div class="document-icon">
                            <i class="fas fa-file"></i>
                        </div>
                        <div class="document-info">
                            <div class="document-name">${nome_original}</div>
                            <div class="document-size">${tamanho_formatado}</div>
                            <div class="document-actions">
                                <button class="btn btn-light" onclick="window.open('${url_arquivo}', '_blank')">
                                    <i class="fas fa-external-link-alt me-2"></i>
                                    Abrir em Nova Aba
                                </button>
                                <button class="btn btn-outline-light" onclick="chatModerno.downloadAnexo(${anexoData.id}, '${nome_original}')">
                                    <i class="fas fa-download me-2"></i>
                                    Baixar Arquivo
                                </button>
                            </div>
                        </div>
                    </div>
                `;
        }
    }

    mostrarErroVisualizacao(container) {
        container.innerHTML = `
            <div class="anexo-error">
                <div class="error-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <h5>Erro ao carregar anexo</h5>
                <p class="text-muted">Não foi possível carregar o conteúdo do arquivo.</p>
            </div>
        `;
    }

    async downloadAnexo(anexoId, nomeArquivo) {
        try {
            const response = await fetch(`/chat-anexos/${anexoId}/download`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            if (!response.ok) {
                throw new Error('Erro ao baixar arquivo');
            }
            
            // Criar blob do arquivo
            const blob = await response.blob();
            
            // Criar URL temporária para o blob
            const url = window.URL.createObjectURL(blob);
            
            // Criar elemento de link temporário para download
            const a = document.createElement('a');
            a.style.display = 'none';
            a.href = url;
            a.download = nomeArquivo;
            
            // Adicionar ao DOM, clicar e remover
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            
            // Limpar URL temporária
            window.URL.revokeObjectURL(url);
            
            this.showToast('Download iniciado!', 'success');
        } catch (error) {
            console.error('Erro ao baixar anexo:', error);
            this.showToast('Erro ao baixar arquivo', 'error');
        }
    }
    
    showToast(message, type = 'info') {
        if (window.showToast) {
            window.showToast(message, type);
        } else {
            alert(message);
        }
    }
    
    destroy() {
        this.stopPolling();
    }
}

// Exportar para uso global
window.ChatModerno = ChatModerno;