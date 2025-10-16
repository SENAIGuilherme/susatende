/**
 * Sistema QR Code Ultra-Robusto
 * Implementação independente de timing e sistema de alertas
 */

// Configuração global para debug
window.QR_DEBUG = true;

function debugLog(message, data = null) {
    if (window.QR_DEBUG) {
        console.log(`[QR Debug] ${message}`, data || '');
    }
}

/**
 * QRCodeManager Ultra-Robusto
 * Funciona independentemente do timing do DOM e sistema de alertas
 */
class QRCodeManager {
    constructor() {
        debugLog('Inicializando QRCodeManager Ultra-Robusto');
        this.pollingInterval = null;
        this.isPolling = false;
        this.setupComplete = false;
        this.isGenerating = false; // Proteção contra múltiplas execuções
        this.lastCheckTimestamp = null; // Timestamp da última verificação de anexos
        
        // Bind dos métodos para evitar duplicação de listeners
        this.boundHandleRefreshClick = this.handleRefreshClick.bind(this);
        this.boundGlobalClickHandler = this.globalClickHandler.bind(this);
        
        // Configurar imediatamente
        this.init();
        
        // Configurar novamente quando DOM estiver pronto
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => this.init());
        }
        
        // Configurar novamente quando window carregar
        window.addEventListener('load', () => this.init());
        
        // Configurar a cada 1 segundo até ter certeza que funcionou
        this.ensureSetup();
    }
    
    ensureSetup() {
        let attempts = 0;
        const maxAttempts = 30; // 30 segundos
        
        const checkSetup = () => {
            attempts++;
            debugLog(`Tentativa de setup ${attempts}/${maxAttempts}`);
            
            if (!this.setupComplete && attempts < maxAttempts) {
                this.init();
                setTimeout(checkSetup, 1000);
            } else if (attempts >= maxAttempts) {
                debugLog('Setup finalizado após múltiplas tentativas');
            }
        };
        
        setTimeout(checkSetup, 1000);
    }
    
    init() {
        debugLog('Executando init()');
        this.setupRefreshButton();
        this.setupGlobalDelegation();
        this.setupModalEvents();
        this.setupComplete = true;
    }
    
    setupRefreshButton() {
        debugLog('Configurando botão refresh');
        
        // Método 1: Event listener direto
        const refreshBtn = document.getElementById('refresh-qr');
        if (refreshBtn) {
            debugLog('Botão refresh encontrado, adicionando listeners');
            
            // Remover listeners existentes usando as funções bound
            refreshBtn.removeEventListener('click', this.boundHandleRefreshClick);
            refreshBtn.removeEventListener('mousedown', this.boundHandleRefreshClick);
            
            // Adicionar novos listeners usando as funções bound
            refreshBtn.addEventListener('click', this.boundHandleRefreshClick);
            refreshBtn.addEventListener('mousedown', this.boundHandleRefreshClick);
            
            // Garantir que o botão está habilitado
            refreshBtn.disabled = false;
            refreshBtn.style.pointerEvents = 'auto';
            refreshBtn.style.opacity = '1';
        } else {
            debugLog('Botão refresh não encontrado ainda');
        }
    }
    
    setupGlobalDelegation() {
        debugLog('Configurando delegação global');
        
        // Delegação no document
        document.removeEventListener('click', this.boundGlobalClickHandler);
        document.addEventListener('click', this.boundGlobalClickHandler);
        
        // Delegação no body
        if (document.body) {
            document.body.removeEventListener('click', this.boundGlobalClickHandler);
            document.body.addEventListener('click', this.boundGlobalClickHandler);
        }
        
        // Delegação em modais específicos
        const modal = document.getElementById('qrCodeModal');
        if (modal) {
            modal.removeEventListener('click', this.boundGlobalClickHandler);
            modal.addEventListener('click', this.boundGlobalClickHandler);
        }
    }
    
    setupModalEvents() {
        debugLog('Configurando eventos do modal');
        
        const modal = document.getElementById('qrCodeModal');
        if (modal) {
            // Quando modal é mostrado
            modal.addEventListener('shown.bs.modal', () => {
                debugLog('Modal QR Code mostrado - gerando QR Code automaticamente');
                
                // Configurar botão refresh
                setTimeout(() => this.setupRefreshButton(), 100);
                setTimeout(() => this.setupRefreshButton(), 500);
                setTimeout(() => this.setupRefreshButton(), 1000);
                
                // Gerar QR Code automaticamente se não existir
                setTimeout(() => {
                    const qrContainer = document.getElementById('qr-container');
                    const qrImage = document.getElementById('qr-image');
                    const qrContent = document.getElementById('qr-content');
                    
                    // Verificar se já existe QR Code
                    const hasQRCode = (qrContainer && qrContainer.innerHTML.trim()) || 
                                     (qrImage && qrImage.src && qrImage.src !== '');
                    
                    if (!hasQRCode || (qrContent && qrContent.style.display === 'none')) {
                        debugLog('QR Code não existe, gerando automaticamente');
                        this.gerarQRCode();
                    } else {
                        debugLog('QR Code já existe, não gerando novamente');
                    }
                }, 200);
            });
            
            // Observer para mudanças no modal
            if (window.MutationObserver) {
                const observer = new MutationObserver(() => {
                    debugLog('Mudança detectada no modal');
                    this.setupRefreshButton();
                });
                
                observer.observe(modal, {
                    childList: true,
                    subtree: true,
                    attributes: true
                });
            }
        }
    }
    
    globalClickHandler(event) {
        const target = event.target;
        
        // Verificar se é o botão refresh ou está dentro dele
        if (target && (
            target.id === 'refresh-qr' || 
            target.closest('#refresh-qr') ||
            target.classList.contains('refresh-qr') ||
            (target.textContent && target.textContent.includes('Gerar Novo QR Code'))
        )) {
            debugLog('Clique detectado no botão refresh via delegação global');
            event.preventDefault();
            event.stopPropagation();
            this.gerarQRCode();
        }
    }
    
    handleRefreshClick(event) {
        debugLog('handleRefreshClick chamado', event.type);
        event.preventDefault();
        event.stopPropagation();
        
        // Proteção adicional contra cliques múltiplos
        if (this.isGenerating) {
            debugLog('Já está gerando QR Code, ignorando clique');
            return;
        }
        
        // Desabilitar botão temporariamente
        const refreshBtn = document.getElementById('refresh-qr');
        if (refreshBtn) {
            refreshBtn.disabled = true;
        }
        
        this.gerarQRCode();
    }
    
    async gerarQRCode() {
        debugLog('=== GERANDO NOVO QR CODE ===');
        
        // Proteção contra múltiplas execuções simultâneas
        if (this.isGenerating) {
            debugLog('Já está gerando QR Code, ignorando nova solicitação');
            return;
        }
        
        this.isGenerating = true;
        
        try {
            // Obter elementos
            const qrLoading = document.getElementById('qr-loading');
            const qrContent = document.getElementById('qr-content');
            const qrError = document.getElementById('qr-error');
            const refreshBtn = document.getElementById('refresh-qr');
            
            // Mostrar loading
            if (qrLoading) qrLoading.style.display = 'block';
            if (qrContent) qrContent.style.display = 'none';
            if (qrError) qrError.style.display = 'none';
            if (refreshBtn) refreshBtn.disabled = true;
            
            // Obter dados necessários
            const consultaId = this.getConsultaId();
            const csrfToken = this.getCSRFToken();
            
            if (!consultaId) {
                throw new Error('ID da consulta não encontrado');
            }
            
            debugLog('Enviando requisição para gerar QR Code', { consultaId });
            
            // Fazer requisição
            const response = await fetch('/paciente/consultas/gerar-qr', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    consulta_id: consultaId
                })
            });
            
            const data = await response.json();
            debugLog('Resposta recebida', data);
            
            if (data.success && data.qr_code_svg) {
                // Sucesso - mostrar QR Code SVG
                let qrContainer = document.getElementById('qr-container');
                const qrImage = document.getElementById('qr-image');
                
                if (!qrContainer && qrImage) {
                    // Criar container SVG se não existir
                    qrContainer = document.createElement('div');
                    qrContainer.id = 'qr-container';
                    qrContainer.className = 'qr-svg-container';
                    qrContainer.style.cssText = 'max-width: 300px; margin: 0 auto;';
                    
                    // Substituir a imagem pelo container
                    qrImage.parentNode.insertBefore(qrContainer, qrImage);
                    qrImage.style.display = 'none';
                }
                
                if (qrContainer) {
                    // Inserir SVG diretamente no container
                    qrContainer.innerHTML = data.qr_code_svg;
                    
                    // Ajustar estilo do SVG
                    const svg = qrContainer.querySelector('svg');
                    if (svg) {
                        svg.style.cssText = 'width: 100%; height: auto; max-width: 300px;';
                    }
                } else if (qrImage) {
                    // Fallback: converter SVG para data URL
                    const svgBlob = new Blob([data.qr_code_svg], { type: 'image/svg+xml' });
                    const svgUrl = URL.createObjectURL(svgBlob);
                    qrImage.src = svgUrl;
                    qrImage.style.display = 'block';
                }
                
                if (qrLoading) qrLoading.style.display = 'none';
                if (qrContent) qrContent.style.display = 'block';
                
                // Iniciar polling
                this.iniciarPolling();
                
                debugLog('QR Code gerado com sucesso');
                
            } else {
                throw new Error(data.message || 'Erro ao gerar QR Code');
            }
            
        } catch (error) {
            debugLog('Erro ao gerar QR Code', error);
            
            // Mostrar erro
            const qrLoading = document.getElementById('qr-loading');
            const qrContent = document.getElementById('qr-content');
            const qrError = document.getElementById('qr-error');
            
            if (qrLoading) qrLoading.style.display = 'none';
            if (qrContent) qrContent.style.display = 'none';
            if (qrError) {
                qrError.style.display = 'block';
                const errorMsg = qrError.querySelector('.error-message');
                if (errorMsg) {
                    errorMsg.textContent = error.message;
                }
            }
            
        } finally {
            // Liberar proteção contra múltiplas execuções
            this.isGenerating = false;
            
            // Reabilitar botão
            const refreshBtn = document.getElementById('refresh-qr');
            if (refreshBtn) {
                refreshBtn.disabled = false;
                // Reconfigurar listeners após gerar QR Code
                setTimeout(() => this.setupRefreshButton(), 100);
            }
        }
    }
    
    iniciarPolling() {
        if (this.isPolling) {
            debugLog('Polling já está ativo');
            return;
        }
        
        debugLog('Iniciando polling para verificar anexos');
        this.isPolling = true;
        
        this.pollingInterval = setInterval(() => {
            this.verificarNovasImagens();
        }, 3000);
    }
    
    pararPolling() {
        if (this.pollingInterval) {
            debugLog('Parando polling');
            clearInterval(this.pollingInterval);
            this.pollingInterval = null;
            this.isPolling = false;
        }
    }
    
    async verificarNovasImagens() {
        if (!this.isPolling) {
            debugLog('Polling não está ativo, saindo...');
            return;
        }
        
        const consultaId = this.getConsultaId();
        if (!consultaId) {
            debugLog('ID da consulta não encontrado, saindo...');
            return;
        }
        
        try {
            // Usar timestamp da última verificação ou timestamp de 10 segundos atrás se for a primeira vez
            if (!this.lastCheckTimestamp) {
                // Na primeira verificação, usar timestamp de 10 segundos atrás para capturar anexos recentes
                this.lastCheckTimestamp = Date.now() - 10000; // 10 segundos atrás
                debugLog('Primeira verificação de anexos, definindo timestamp inicial para 10 segundos atrás');
            }
            
            const url = `/paciente/consultas/${consultaId}/anexos-recentes?timestamp=${this.lastCheckTimestamp}`;
            
            debugLog('=== VERIFICANDO NOVAS IMAGENS ===', { 
                url, 
                lastCheckTimestamp: this.lastCheckTimestamp,
                consultaId: consultaId,
                isPolling: this.isPolling 
            });
            
            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': this.getCSRFToken(),
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            debugLog('Status da resposta:', response.status);
            
            if (response.ok) {
                const data = await response.json();
                debugLog('=== RESPOSTA RECEBIDA ===', data);
                
                if (data.success && data.anexos && data.anexos.length > 0) {
                    debugLog(`Encontradas ${data.anexos.length} novas imagens`);
                    
                    data.anexos.forEach((anexo, index) => {
                        debugLog(`Adicionando anexo ${index + 1}:`, anexo);
                        this.adicionarImagemExistente(anexo);
                    });
                } else {
                    debugLog('Nenhuma nova imagem encontrada');
                }
                
                // Atualizar timestamp para próxima verificação
                this.lastCheckTimestamp = Date.now();
                debugLog('Timestamp atualizado para:', this.lastCheckTimestamp);
            } else {
                debugLog('Erro na resposta:', response.status, response.statusText);
            }
            
        } catch (error) {
            debugLog('=== ERRO AO VERIFICAR NOVAS IMAGENS ===', error);
        }
    }
    
    adicionarImagemExistente(anexo) {
        debugLog('=== ADICIONANDO IMAGEM EXISTENTE ===', anexo);
        
        const container = this.getOrCreateAnexosContainer();
        if (!container) {
            debugLog('Container não encontrado!');
            return;
        }
        
        debugLog('Container encontrado:', container);
        
        // Verificar se já existe
        const existingItem = container.querySelector(`[data-anexo-id="${anexo.id}"]`);
        if (existingItem) {
            debugLog('Anexo já existe, pulando...', anexo.id);
            return;
        }
        
        // Criar o HTML no formato da página (seguindo o padrão do Blade)
        const anexoHtml = `
            <div class="col-md-12 mb-3" data-anexo-id="${anexo.id}">
                <div class="anexo-item p-3 border rounded">
                    <div class="row align-items-start">
                        <div class="col-md-4">
                            <label class="form-label">Título da Imagem</label>
                            <input type="text" class="form-control titulo-anexo-existente" 
                                   value="${anexo.titulo || anexo.nome || 'Nova Imagem'}" 
                                   data-index="${anexo.id}"
                                   placeholder="Ex: Exame de sangue, Medicamento atual, etc.">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Arquivo</label>
                            <div class="form-control-plaintext">
                                <small class="text-muted">${anexo.nome_original || anexo.nome || 'arquivo.jpg'}</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Preview</label>
                            <div class="image-preview">
                                <img src="${anexo.url}" 
                                     class="img-thumbnail" 
                                     style="max-height: 100px; width: 100%; object-fit: cover;"
                                     alt="Preview">
                            </div>
                        </div>
                    </div>
                    <div class="mt-2">
                        <button type="button" class="btn btn-outline-danger btn-sm remover-anexo-existente" data-index="${anexo.id}">
                            <i class="fas fa-trash me-1"></i>
                            Remover
                        </button>
                    </div>
                </div>
            </div>
        `;
        
        container.insertAdjacentHTML('beforeend', anexoHtml);
        
        // Mostrar toast
        this.mostrarToastNovaImagem(anexo.nome_original || anexo.nome || 'Nova Imagem');
    }
    
    getOrCreateAnexosContainer() {
        // Primeiro, tentar encontrar o container existente na página
        let container = document.getElementById('anexos-existentes');
        
        if (!container) {
            // Se não existir, precisamos criar a estrutura completa
            // Procurar pela seção de anexos de imagens
            const anexosSection = document.querySelector('.card-header h5 i.fa-images')?.closest('.card');
            
            if (anexosSection) {
                const cardBody = anexosSection.querySelector('.card-body');
                
                if (cardBody) {
                    // Verificar se já existe a div com título "Imagens já anexadas"
                    let anexosExistentesDiv = null;
                    const h6Elements = cardBody.querySelectorAll('h6');
                    for (let h6 of h6Elements) {
                        if (h6.textContent.includes('Imagens já anexadas:')) {
                            anexosExistentesDiv = h6;
                            break;
                        }
                    }
                    
                    if (!anexosExistentesDiv) {
                        // Procurar por um local adequado para inserir (antes do container de anexos dinâmicos)
                        const anexosContainer = cardBody.querySelector('#anexos-container');
                        
                        const containerHtml = `
                            <div class="mb-3" id="anexos-existentes-wrapper">
                                <h6 class="text-muted">Imagens já anexadas:</h6>
                                <div class="row" id="anexos-existentes">
                                </div>
                            </div>
                        `;
                        
                        if (anexosContainer) {
                            // Inserir antes do container de anexos dinâmicos
                            anexosContainer.insertAdjacentHTML('beforebegin', containerHtml);
                        } else {
                            // Inserir no início do card-body
                            cardBody.insertAdjacentHTML('afterbegin', containerHtml);
                        }
                        
                        container = document.getElementById('anexos-existentes');
                    }
                }
            }
            
            // Fallback: se não encontrou a seção específica, usar o método anterior
            if (!container) {
                const targetElement = document.querySelector('.card-body');
                
                if (targetElement) {
                    const containerHtml = `
                        <div class="mb-3" id="anexos-existentes-wrapper">
                            <h6 class="text-muted">Imagens já anexadas:</h6>
                            <div class="row" id="anexos-existentes">
                            </div>
                        </div>
                    `;
                    targetElement.insertAdjacentHTML('beforeend', containerHtml);
                    container = document.getElementById('anexos-existentes');
                }
            }
        }
        
        return container;
    }
    
    mostrarToastNovaImagem(nomeArquivo) {
        // Toast simples sem dependência do sistema de alertas
        const toast = document.createElement('div');
        toast.className = 'toast-custom';
        toast.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: #28a745;
            color: white;
            padding: 15px;
            border-radius: 5px;
            z-index: 9999;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        `;
        toast.innerHTML = `
            <i class="fas fa-check-circle me-2"></i>
            Nova imagem recebida: ${nomeArquivo}
        `;
        
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.remove();
        }, 5000);
    }
    
    async removerAnexoExistente(anexoId) {
        try {
            const response = await fetch(`/paciente/consultas/anexos/${anexoId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': this.getCSRFToken(),
                    'Accept': 'application/json'
                }
            });
            
            const data = await response.json();
            
            if (data.success) {
                const anexoElement = document.querySelector(`[data-anexo-id="${anexoId}"]`);
                if (anexoElement) {
                    anexoElement.remove();
                }
            }
            
        } catch (error) {
            debugLog('Erro ao remover anexo', error);
        }
    }
    
    getConsultaId() {
        // Múltiplas formas de obter o ID da consulta
        const consultaIdElement = document.querySelector('[data-consulta-id]');
        if (consultaIdElement) {
            return consultaIdElement.getAttribute('data-consulta-id');
        }
        
        const urlMatch = window.location.pathname.match(/\/consultas\/(\d+)/);
        if (urlMatch) {
            return urlMatch[1];
        }
        
        const hiddenInput = document.querySelector('input[name="consulta_id"]');
        if (hiddenInput) {
            return hiddenInput.value;
        }
        
        return null;
    }
    
    getCSRFToken() {
        const metaToken = document.querySelector('meta[name="csrf-token"]');
        if (metaToken) {
            return metaToken.getAttribute('content');
        }
        
        const hiddenToken = document.querySelector('input[name="_token"]');
        if (hiddenToken) {
            return hiddenToken.value;
        }
        
        return '';
    }
}

// Inicialização Ultra-Robusta
debugLog('=== INICIANDO SISTEMA QR CODE ULTRA-ROBUSTO ===');

// Criar instância global
window.qrManager = null;

function initQRManager() {
    if (!window.qrManager) {
        debugLog('Criando nova instância do QRCodeManager');
        window.qrManager = new QRCodeManager();
    }
    return window.qrManager;
}

// Função global para refresh (backup)
window.refreshQRCode = function() {
    debugLog('refreshQRCode chamada globalmente');
    const manager = window.qrManager || initQRManager();
    if (manager && manager.gerarQRCode) {
        manager.gerarQRCode();
    } else {
        debugLog('Erro: QRCodeManager não disponível');
    }
};

// Inicializar imediatamente
initQRManager();

// Inicializar quando DOM estiver pronto
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initQRManager);
} else {
    initQRManager();
}

// Inicializar quando window carregar
window.addEventListener('load', initQRManager);

// Disponibilizar para debug
window.QRCodeManager = QRCodeManager;

debugLog('Sistema QR Code Ultra-Robusto carregado');