/**
 * Sistema de Agendamento Melhorado
 * Resolve problemas de carregamento intermitente de horários
 */

console.log('🚀 Carregando agendamento-melhorado.js');

class AgendamentoManager {
    constructor() {
        this.cache = new Map();
        this.activeRequests = new Map();
        this.retryAttempts = 3;
        this.retryDelay = 1000; // 1 segundo
        this.requestTimeout = 10000; // 10 segundos
        this.debounceDelay = 300; // 300ms
        this.debounceTimers = new Map();
    }

    /**
     * Inicializa o gerenciador de agendamento
     */
    init() {
        console.log('🔧 Inicializando AgendamentoManager...');
        console.log('📍 Página atual:', window.location.pathname);
        console.log('📋 Estado do DOM:', document.readyState);
        console.log('🔍 loadHorarios existe:', typeof window.loadHorarios);
        console.log('🔍 selectDate existe:', typeof window.selectDate);
        
        this.setupErrorHandling();
        
        // Aguardar as funções originais carregarem se necessário
        this.waitForOriginalFunctions().then(() => {
            this.interceptLoadHorarios();
            this.interceptSelectDate();
            console.log('✅ AgendamentoManager inicializado com sucesso');
        });
    }

    /**
     * Aguarda as funções originais carregarem
     */
    async waitForOriginalFunctions() {
        const maxAttempts = 10;
        let attempts = 0;
        
        while (attempts < maxAttempts) {
            if (typeof window.loadHorarios === 'function' || typeof window.selectDate === 'function') {
                console.log('✅ Funções originais encontradas após', attempts, 'tentativas');
                return;
            }
            
            console.log('⏳ Aguardando funções originais... tentativa', attempts + 1);
            await new Promise(resolve => setTimeout(resolve, 100));
            attempts++;
        }
        
        console.log('⚠️ Funções originais não encontradas após', maxAttempts, 'tentativas. Prosseguindo mesmo assim...');
    }

    /**
     * Configura tratamento global de erros
     */
    setupErrorHandling() {
        window.addEventListener('unhandledrejection', (event) => {
            console.error('❌ Erro não tratado:', event.reason);
            this.showUserFriendlyError('Ocorreu um erro inesperado. Tente novamente.');
        });
    }

    /**
     * Intercepta a função loadHorarios original para usar o sistema melhorado
     */
    interceptLoadHorarios() {
        console.log('🔧 Tentando interceptar loadHorarios...');
        
        // Salvar referência da função original se existir
        if (typeof window.loadHorarios === 'function') {
            this.originalLoadHorarios = window.loadHorarios;
            console.log('💾 Função loadHorarios original salva');
        } else {
            console.log('⚠️ Função loadHorarios original não encontrada');
        }

        // Capturar referência do contexto
        const self = this;

        // Substituir pela versão melhorada
        window.loadHorarios = function(especialidade, data, container) {
            console.log('🔄 loadHorarios interceptado pelo sistema melhorado');
            
            // Aguardar um pouco para garantir que as variáveis sejam definidas
            setTimeout(() => {
                // Verificar se temos os dados necessários das variáveis globais
                const globalEspecialidade = window.selectedEspecialidade;
                const globalData = window.selectedData;
                const globalContainer = document.getElementById('horarios-container');
                
                // Usar dados globais se os parâmetros não estiverem completos
                const finalEspecialidade = especialidade || globalEspecialidade;
                const finalData = data || globalData;
                const finalContainer = container || globalContainer;

                console.log('📊 Dados disponíveis:', {
                    especialidade: finalEspecialidade,
                    data: finalData,
                    container: !!finalContainer
                });

                if (!finalContainer) {
                     console.log('❌ Container de horários não encontrado');
                     return;
                 }

                 // Garantir que a seção de horários esteja visível
                 const horariosSection = document.getElementById('horarios-section');
                 if (horariosSection && horariosSection.classList.contains('hidden')) {
                     console.log('👁️ Mostrando seção de horários');
                     if (typeof window.showSection === 'function') {
                         window.showSection('horarios-section');
                     } else {
                         horariosSection.classList.remove('hidden');
                         horariosSection.classList.add('show');
                     }
                 }

                 if (!finalEspecialidade || !finalData) {
                     console.log('⚠️ Dados insuficientes para carregar horários');
                     console.log('🔍 Especialidade:', finalEspecialidade);
                     console.log('🔍 Data:', finalData);
                     
                     // Mostrar mensagem apenas se realmente não há dados
                     if (!finalEspecialidade && !finalData) {
                         finalContainer.innerHTML = '<div class="alert alert-info text-center"><i class="fas fa-info-circle"></i> Selecione uma especialidade e uma data para ver os horários disponíveis</div>';
                     } else if (!finalEspecialidade) {
                         finalContainer.innerHTML = '<div class="alert alert-info text-center"><i class="fas fa-info-circle"></i> Selecione uma especialidade para ver os horários disponíveis</div>';
                     } else if (!finalData) {
                         finalContainer.innerHTML = '<div class="alert alert-info text-center"><i class="fas fa-info-circle"></i> Selecione uma data para ver os horários disponíveis</div>';
                     }
                     return;
                 }

                 console.log('🚀 Chamando loadHorariosComMelhorias...');
                 self.loadHorariosComMelhorias(finalEspecialidade.id, finalData, finalContainer);
            }, 50); // Pequeno delay para aguardar as variáveis serem definidas
        };

        console.log('✅ Função loadHorarios interceptada com sucesso');
    }

    /**
     * Intercepta a função selectDate para limpar cache quando necessário
     */
    interceptSelectDate() {
        console.log('🔧 Interceptando selectDate...');
        
        // Verificar se a função original existe
        if (typeof window.selectDate === 'function') {
            this.originalSelectDate = window.selectDate;
            console.log('💾 Função selectDate original salva:', typeof this.originalSelectDate);
        } else {
            console.log('⚠️ Função selectDate original não encontrada');
            this.originalSelectDate = null;
        }

        // Capturar referência do contexto
        const self = this;

        // Substituir pela versão que limpa cache
        window.selectDate = function(dateString, element) {
            console.log('🎯 Interceptação selectDate ativada');
            console.log('📅 selectDate interceptado - limpando cache para nova data:', dateString);
            console.log('🔍 Elemento:', element);
            
            // Limpar cache relacionado a horários quando uma nova data é selecionada
            self.clearHorariosCache();
            
            // Chamar função original se existir
            if (self.originalSelectDate && typeof self.originalSelectDate === 'function') {
                try {
                    const result = self.originalSelectDate.call(this, dateString, element);
                    
                    // Garantir que a seção de horários esteja visível após selecionar data
                    setTimeout(() => {
                        const horariosSection = document.getElementById('horarios-section');
                        if (horariosSection && horariosSection.classList.contains('hidden')) {
                            console.log('👁️ Mostrando seção de horários após seleção de data');
                            if (typeof window.showSection === 'function') {
                                window.showSection('horarios-section');
                            } else {
                                horariosSection.classList.remove('hidden');
                                horariosSection.classList.add('show');
                            }
                        }
                    }, 100);
                    
                    return result;
                } catch (error) {
                    console.error('❌ Erro ao chamar função selectDate original:', error);
                }
            }
        };

        console.log('✅ Função selectDate interceptada com sucesso');
    }

    /**
     * Limpa apenas o cache de horários (mantém outros caches se houver)
     */
    clearHorariosCache() {
        const keysToDelete = [];
        for (const key of this.cache.keys()) {
            if (key.startsWith('horarios_')) {
                keysToDelete.push(key);
            }
        }
        
        keysToDelete.forEach(key => this.cache.delete(key));
        console.log(`🗑️ Cache de horários limpo (${keysToDelete.length} entradas removidas)`);
    }

    /**
     * Carrega horários com retry automático e cache
     */
    async loadHorariosComMelhorias(especialidadeId, dataConsulta, container) {
        const cacheKey = `horarios_${especialidadeId}_${dataConsulta}`;
        
        // Verificar cache primeiro
        if (this.cache.has(cacheKey)) {
            console.log('📦 Usando dados do cache para horários');
            const cachedData = this.cache.get(cacheKey);
            this.renderHorarios(cachedData, container);
            return;
        }

        // Verificar se já existe uma requisição ativa para evitar duplicatas
        if (this.activeRequests.has(cacheKey)) {
            console.log('⏳ Requisição já em andamento, aguardando...');
            try {
                const result = await this.activeRequests.get(cacheKey);
                this.renderHorarios(result, container);
                return;
            } catch (error) {
                console.error('❌ Erro na requisição ativa:', error);
            }
        }

        // Mostrar loading
        this.showLoadingState(container, 'Carregando horários...');

        // Criar nova requisição com retry
        const requestPromise = this.makeRequestWithRetry(
            `/paciente/consultas/api/horarios-disponiveis?especialidade_id=${especialidadeId}&data_consulta=${dataConsulta}`,
            this.retryAttempts
        );

        // Armazenar requisição ativa
        this.activeRequests.set(cacheKey, requestPromise);

        try {
            const data = await requestPromise;
            
            if (data.success && data.horarios) {
                // Armazenar no cache
                this.cache.set(cacheKey, data.horarios);
                this.renderHorarios(data.horarios, container);
                console.log('✅ Horários carregados com sucesso');
            } else {
                throw new Error(data.message || 'Nenhum horário disponível');
            }
        } catch (error) {
            console.error('❌ Erro ao carregar horários:', error);
            this.showErrorState(container, 'Erro ao carregar horários. Clique para tentar novamente.', () => {
                this.loadHorariosComMelhorias(especialidadeId, dataConsulta, container);
            });
        } finally {
            // Remover requisição ativa
            this.activeRequests.delete(cacheKey);
        }
    }

    /**
     * Faz requisição com retry automático
     */
    async makeRequestWithRetry(url, maxAttempts) {
        let lastError;

        for (let attempt = 1; attempt <= maxAttempts; attempt++) {
            try {
                console.log(`🔄 Tentativa ${attempt}/${maxAttempts} para: ${url}`);
                
                const controller = new AbortController();
                const timeoutId = setTimeout(() => controller.abort(), this.requestTimeout);

                const response = await fetch(url, {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': this.getCSRFToken(),
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin',
                    signal: controller.signal
                });

                clearTimeout(timeoutId);

                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }

                const data = await response.json();
                console.log(`✅ Sucesso na tentativa ${attempt}`);
                return data;

            } catch (error) {
                lastError = error;
                console.warn(`⚠️ Tentativa ${attempt} falhou:`, error.message);

                // Se não é a última tentativa, aguardar antes de tentar novamente
                if (attempt < maxAttempts) {
                    const delay = this.retryDelay * attempt; // Backoff exponencial
                    console.log(`⏳ Aguardando ${delay}ms antes da próxima tentativa...`);
                    await this.sleep(delay);
                }
            }
        }

        throw lastError;
    }

    /**
     * Renderiza horários na interface
     */
    renderHorarios(horarios, container) {
        if (!horarios || horarios.length === 0) {
            container.innerHTML = `
                <div class="alert alert-warning text-center">
                    <i class="fas fa-exclamation-triangle"></i>
                    Nenhum horário disponível para esta data
                </div>
            `;
            return;
        }

        container.innerHTML = '<div class="horarios-grid"></div>';
        const grid = container.querySelector('.horarios-grid');
        
        horarios.forEach(horario => {
            const slot = document.createElement('div');
            slot.className = 'horario-slot';
            slot.textContent = horario.inicio;
            slot.dataset.horario = horario.inicio;
            
            // Adicionar evento com debounce
            slot.addEventListener('click', this.debounce(() => {
                if (window.selectHorario) {
                    window.selectHorario(horario.inicio, slot);
                }
            }, this.debounceDelay));
            
            grid.appendChild(slot);
        });
    }

    /**
     * Mostra estado de carregamento
     */
    showLoadingState(container, message = 'Carregando...') {
        container.innerHTML = `
            <div class="text-center p-4">
                <div class="spinner-border text-primary mb-3" role="status">
                    <span class="sr-only">Carregando...</span>
                </div>
                <p class="text-muted mb-0">${message}</p>
            </div>
        `;
    }

    /**
     * Mostra estado de erro com botão de retry
     */
    showErrorState(container, message, retryCallback) {
        container.innerHTML = `
            <div class="alert alert-danger text-center">
                <i class="fas fa-exclamation-circle mb-2"></i>
                <p class="mb-3">${message}</p>
                <button type="button" class="btn btn-outline-danger btn-sm retry-btn">
                    <i class="fas fa-redo"></i> Tentar Novamente
                </button>
            </div>
        `;

        const retryBtn = container.querySelector('.retry-btn');
        if (retryBtn && retryCallback) {
            retryBtn.addEventListener('click', retryCallback);
        }
    }

    /**
     * Mostra erro amigável ao usuário
     */
    showUserFriendlyError(message) {
        // Criar notificação toast
        const toast = document.createElement('div');
        toast.className = 'toast-notification error';
        toast.innerHTML = `
            <div class="toast-content">
                <i class="fas fa-exclamation-triangle"></i>
                <span>${message}</span>
            </div>
        `;

        document.body.appendChild(toast);

        // Remover após 5 segundos
        setTimeout(() => {
            toast.remove();
        }, 5000);
    }

    /**
     * Implementa debounce para evitar múltiplas chamadas
     */
    debounce(func, delay) {
        return (...args) => {
            const key = func.toString();
            
            if (this.debounceTimers.has(key)) {
                clearTimeout(this.debounceTimers.get(key));
            }

            const timeoutId = setTimeout(() => {
                func.apply(this, args);
                this.debounceTimers.delete(key);
            }, delay);

            this.debounceTimers.set(key, timeoutId);
        };
    }

    /**
     * Utilitário para sleep
     */
    sleep(ms) {
        return new Promise(resolve => setTimeout(resolve, ms));
    }

    /**
     * Obtém token CSRF
     */
    getCSRFToken() {
        const token = document.querySelector('meta[name="csrf-token"]');
        return token ? token.getAttribute('content') : '';
    }

    /**
     * Limpa cache (útil para forçar atualização)
     */
    clearCache() {
        this.cache.clear();
        console.log('🗑️ Cache limpo');
    }

    /**
     * Limpa requisições ativas (útil para cancelar requisições pendentes)
     */
    cancelActiveRequests() {
        this.activeRequests.clear();
        console.log('🚫 Requisições ativas canceladas');
    }
}

// Instância global
window.agendamentoManager = new AgendamentoManager();

// Função para inicializar o sistema melhorado
function initializeAgendamentoManager() {
    console.log('🔧 Inicializando AgendamentoManager...');
    
    // Verificar se estamos na página correta
    const currentPath = window.location.pathname;
    console.log('📍 Página atual:', currentPath);
    
    if (!currentPath.includes('/agendar')) {
        console.log('❌ Não está na página de agendamento, pulando inicialização');
        return;
    }
    
    console.log('✅ Página de agendamento detectada, inicializando...');
    
    // Verificar se as funções originais existem
    const hasLoadHorarios = typeof window.loadHorarios === 'function';
    const hasSelectDate = typeof window.selectDate === 'function';
    
    console.log('🔍 Verificando funções:');
    console.log('  - loadHorarios:', hasLoadHorarios);
    console.log('  - selectDate:', hasSelectDate);
    
    // Inicializar mesmo se as funções não existirem ainda
    console.log('🚀 Criando AgendamentoManager...');
    window.agendamentoManager.init();
}

// Inicializar quando o DOM estiver pronto
console.log('📋 Estado do DOM:', document.readyState);

if (document.readyState === 'loading') {
    console.log('⏳ DOM carregando, aguardando DOMContentLoaded...');
    document.addEventListener('DOMContentLoaded', initializeAgendamentoManager);
} else {
    console.log('✅ DOM já pronto, inicializando imediatamente...');
    setTimeout(initializeAgendamentoManager, 100);
}

// Exportar para uso em outros scripts
export default AgendamentoManager;