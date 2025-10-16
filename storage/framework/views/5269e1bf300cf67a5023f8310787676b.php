

<?php $__env->startSection('title', 'Agendar Consulta - Interface Unificada'); ?>

<?php $__env->startPush('head'); ?>
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<meta name="dias-disponiveis" content="<?php echo e(json_encode($diasDisponiveis ?? [])); ?>">
<meta name="especialidades" content="<?php echo e(json_encode($especialidades ?? [])); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="painel-container fade-in booking-main-container">
    <div class="painel-header">
        <h1><i class="fas fa-calendar-plus me-2"></i>Agendar Nova Consulta</h1>
        <p class="painel-subtitle"></p>
    </div>

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo e(route('paciente.painel')); ?>">Painel</a></li>
            <li class="breadcrumb-item active" aria-current="page">Agendar Consulta</li>
        </ol>
    </nav>

    <form id="unified-booking-form" action="<?php echo e(route('paciente.consultas.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        
        <!-- Hidden inputs para armazenar seleções -->
        <input type="hidden" id="selected_especialidade" name="especialidade_id" value="">
        <input type="hidden" id="selected_data" name="data_consulta" value="">
        <input type="hidden" id="selected_horario_inicio" name="horario_inicio" value="">
        <input type="hidden" id="selected_horario_fim" name="horario_fim" value="">
        <input type="hidden" id="selected_profissional" name="profissional_id" value="">
        <input type="hidden" name="tipo_consulta" value="primeira_vez">
        <input type="hidden" name="observacoes_paciente" value="">

        <div class="unified-booking-container">
            <!-- Seção 1: Especialidade -->
            <div class="booking-section" id="especialidade-section">
                <div class="section-header">
                    <h3><i class="fas fa-stethoscope"></i> 1. Especialidade</h3>
                    <p class="text-muted">Selecione a especialidade médica</p>
                </div>
                <div class="section-content">
                    <div class="search-container mb-3">
                        <input type="text" id="especialidade-search" class="form-control" placeholder="Buscar especialidade...">
                    </div>
                    <div class="especialidades-grid" id="especialidades-container">
                        <?php if(isset($especialidades) && $especialidades->count() > 0): ?>
                            <?php $__currentLoopData = $especialidades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $especialidade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="specialty-card" data-id="<?php echo e($especialidade->id); ?>" data-name="<?php echo e($especialidade->nome); ?>">
                                <div class="specialty-content">
                                    <h5 class="specialty-name"><?php echo e($especialidade->nome); ?></h5>
                                    <?php if($especialidade->descricao): ?>
                                        <p class="specialty-description"><?php echo e(Str::limit($especialidade->descricao, 80)); ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="specialty-status">
                                    <span class="badge badge-success">Disponível</span>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                Nenhuma especialidade disponível no momento.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Seção 2: Calendário -->
            <div class="booking-section hidden" id="calendario-section">
                <div class="section-header">
                    <h3><i class="fas fa-calendar-alt"></i> 2. Data</h3>
                    <p class="text-muted">Escolha o dia da consulta</p>
                </div>
                <div class="section-content calendar-section">
                    <!-- Tela de carregamento -->
                    <div class="calendar-loading" id="calendar-loading" style="display: none;">
                        <div class="loading-content">
                            <div class="spinner-border text-primary" role="status">
                                <span class="sr-only">Carregando...</span>
                            </div>
                            <p class="mt-3 text-muted">Carregando dias disponíveis...</p>
                        </div>
                    </div>
                    
                    <div class="calendar-container-unified" id="calendar-container">
                        <div class="calendar-header">
                            <button type="button" id="prev-month" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <h4 id="calendar-title">Carregando...</h4>
                            <button type="button" id="next-month" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>
                        <div class="calendar-grid" id="calendar-grid">
                            <!-- Calendário será gerado via JavaScript -->
                        </div>
                    </div>
                    <div class="selected-date-info" id="selected-date-info" style="display: none;">
                        <div class="alert alert-info">
                            <h6 class="alert-heading">Data Selecionada:</h6>
                            <span id="selected-date-text"></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Seção 3: Horários -->
            <div class="booking-section hidden" id="horarios-section">
                <div class="section-header">
                    <h3><i class="fas fa-clock"></i> 3. Horário</h3>
                    <p class="text-muted">Selecione o horário disponível</p>
                </div>
                <div class="section-content">
                    <div class="horarios-container" id="horarios-container">
                        <div class="alert alert-secondary text-center">
                            <i class="fas fa-info-circle"></i>
                            Selecione uma especialidade e data para ver os horários disponíveis
                        </div>
                    </div>
                </div>
            </div>

            <!-- Seção 4: Profissional -->
            <div class="booking-section hidden" id="profissional-section">
                <div class="section-header">
                    <h3><i class="fas fa-user-md"></i> 4. Profissional</h3>
                    <p class="text-muted">Escolha o profissional</p>
                </div>
                <div class="section-content">
                    <div class="profissionais-container" id="profissionais-container">
                        <div class="alert alert-secondary text-center">
                            <i class="fas fa-info-circle"></i>
                            Selecione uma especialidade, data e horário para ver os profissionais disponíveis
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Resumo da Seleção -->
        <div class="booking-summary" id="booking-summary" style="display: none;">
            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-check-circle"></i> Resumo do Agendamento</h4>
                </div>
                <div class="card-body">
                    <div class="summary-horizontal">
                        <div class="summary-item-inline">
                            <strong class="text-primary">Especialidade:</strong>
                            <span id="summary-especialidade" class="fw-medium">-</span>
                        </div>
                        <div class="summary-separator">•</div>
                        <div class="summary-item-inline">
                            <strong class="text-primary">Data:</strong>
                            <span id="summary-data" class="fw-medium">-</span>
                        </div>
                        <div class="summary-separator">•</div>
                        <div class="summary-item-inline">
                            <strong class="text-primary">Horário:</strong>
                            <span id="summary-horario" class="fw-medium">-</span>
                        </div>
                        <div class="summary-separator">•</div>
                        <div class="summary-item-inline">
                            <strong class="text-primary">Profissional:</strong>
                            <span id="summary-profissional" class="fw-medium">-</span>
                        </div>
                    </div>
                    <div class="text-center mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-primary btn-lg px-5" id="confirm-booking-btn" disabled>
                            <i class="fas fa-calendar-check me-2"></i> Confirmar Agendamento
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
/* Container principal centralizado */
.booking-main-container {
    width: 100%;
    margin: 0 auto;
    padding: 2rem 0;
}

/* Sobrescrever padding do painel-container para esta página */
.booking-main-container.painel-container {
    padding: 2rem 1rem;
}

/* Estilos para a interface unificada */
.unified-booking-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 1.5rem;
    margin-bottom: 2rem;
    width: 100%;
    margin-left: auto;
    margin-right: auto;
}

.booking-section {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    transition: all 0.3s ease;
    width: 100%;
    max-width: 100%;
}

.booking-section:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    transform: translateY(-2px);
}

.section-header {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    color: white;
    padding: 1rem;
}

.section-header h3 {
    margin: 0;
    font-size: 1.1rem;
    font-weight: 600;
}

.section-header p {
    margin: 0.25rem 0 0 0;
    opacity: 0.9;
    font-size: 0.85rem;
    color: white !important;
}

.section-content {
    padding: 1rem;
}

.section-content.calendar-section {
    max-height: none;
    overflow-y: visible;
}

/* Especialidades */
.especialidades-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 0.75rem;
}

.specialty-card {
    border: 2px solid #e9ecef;
    border-radius: 6px;
    padding: 0.75rem;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.specialty-card:hover {
    border-color: #007bff;
    background-color: #f8f9fa;
}

.specialty-card.selected {
    border-color: #007bff;
    background-color: #e3f2fd;
}

.specialty-name {
    margin: 0;
    font-size: 0.9rem;
    font-weight: 600;
    color: #333;
}

.specialty-description {
    margin: 0.25rem 0 0 0;
    font-size: 0.75rem;
    color: #666;
}

/* Calendário Unificado */
.calendar-container-unified {
    background: white;
    border-radius: 6px;
    border: 1px solid #dee2e6;
}

.calendar-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem;
    background: #f8f9fa;
    border-bottom: 1px solid #dee2e6;
}

.calendar-header h4 {
    margin: 0;
    font-size: 1rem;
    font-weight: 600;
}

.calendar-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 1px;
    background: #dee2e6;
    padding: 1px;
}

.day-header {
    background: #f8f9fa;
    padding: 0.5rem;
    text-align: center;
    font-weight: 600;
    font-size: 0.75rem;
    color: #666;
}

.calendar-day {
    background: white;
    min-height: 45px;
    padding: 0.25rem;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
    position: relative;
}

.calendar-day:hover {
    background: #f8f9fa;
}

.calendar-day.available {
    background: #e8f5e8;
    color: #155724;
}

.calendar-day.available:hover {
    background: #d4edda;
}

.calendar-day.selected {
    background: #007bff !important;
    color: white !important;
}

.calendar-day.today {
    background: #fff3cd;
    color: #856404;
    font-weight: bold;
}

.calendar-day.unavailable {
    background: #f8f9fa;
    color: #6c757d;
    cursor: not-allowed;
}

.day-number {
    font-size: 0.8rem;
    font-weight: 600;
}

/* Horários */
.horarios-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
    gap: 0.5rem;
}

.horario-slot {
    background: #f8f9fa;
    border: 2px solid #dee2e6;
    border-radius: 6px;
    padding: 0.75rem;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s ease;
    font-weight: 600;
    font-size: 0.85rem;
}

.horario-slot:hover {
    border-color: #007bff;
    background-color: #e3f2fd;
}

.horario-slot.selected {
    background: #007bff;
    color: white;
    border-color: #0056b3;
}

.horario-slot.unavailable {
    background: #e9ecef;
    color: #6c757d;
    cursor: not-allowed;
    opacity: 0.6;
}

/* Profissionais */
.profissionais-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 0.75rem;
}

.profissional-card {
    border: 2px solid #e9ecef;
    border-radius: 6px;
    padding: 0.75rem;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
}

.profissional-card:hover {
    border-color: #007bff;
    background-color: #f8f9fa;
}

.profissional-card.selected {
    border-color: #007bff;
    background-color: #e3f2fd;
}

.profissional-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #007bff;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    margin-right: 0.75rem;
}

.profissional-info h6 {
    margin: 0;
    font-size: 0.9rem;
    font-weight: 600;
}

.profissional-info p {
    margin: 0.25rem 0 0 0;
    font-size: 0.75rem;
    color: #666;
}

/* Resumo */
.booking-summary {
    margin-top: 2rem;
    width: 100%;
    margin-left: auto;
    margin-right: auto;
}

.summary-horizontal {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 1rem;
    padding: 1.5rem;
    background-color: #f8f9fa;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

.summary-item-inline {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.summary-item-inline strong {
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    white-space: nowrap;
}

.summary-item-inline .fw-medium {
    font-size: 1rem;
    color: #333;
    white-space: nowrap;
}

.summary-separator {
    color: #6c757d;
    font-weight: bold;
    font-size: 1.2rem;
}

@media (max-width: 768px) {
    .summary-horizontal {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .summary-separator {
        display: none;
    }
}

/* Exibição progressiva */
.booking-section.hidden {
    display: none;
}

.booking-section.show {
    display: block;
    animation: fadeInUp 0.5s ease-out;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Tela de carregamento do calendário */
.calendar-loading {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 300px;
    background-color: #f8f9fa;
    border-radius: 8px;
}

.loading-content {
    text-align: center;
}

.loading-content .spinner-border {
    width: 3rem;
    height: 3rem;
}

.loading-content p {
    margin: 0;
    font-size: 0.9rem;
}

/* Responsividade */
@media (max-width: 768px) {
    .booking-main-container {
        width: 100%;
        padding: 1rem 0;
    }
    
    .booking-main-container.painel-container {
        padding: 1rem 0.5rem;
    }
    
    .unified-booking-container {
        width: 100%;
        gap: 1rem;
    }
    
    .section-content {
        max-height: 300px;
        overflow-y: auto;
    }
    
    .horarios-grid {
        grid-template-columns: repeat(auto-fit, minmax(80px, 1fr));
    }
}

@media (max-width: 576px) {
    .calendar-grid {
        gap: 0;
    }
    
    .calendar-day {
        min-height: 35px;
        padding: 0.15rem;
    }
    
    .day-number {
        font-size: 0.7rem;
    }
}

/* Estilos para proteção contra cliques múltiplos */
.btn-submitting {
    position: relative;
    pointer-events: none;
    opacity: 0.7;
}

.btn-submitting::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 16px;
    height: 16px;
    margin: -8px 0 0 -8px;
    border: 2px solid transparent;
    border-top: 2px solid #ffffff;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.form-submitting {
    opacity: 0.8;
    pointer-events: none;
}

.form-submitting .form-control,
.form-submitting .btn:not(.btn-submitting) {
    opacity: 0.6;
    pointer-events: none;
}
</style>

<?php $__env->startPush('scripts'); ?>

<script>
// Função auxiliar para verificar se elemento existe antes de acessá-lo
function getMetaContent(name, defaultValue = null) {
    const element = document.querySelector(`meta[name="${name}"]`);
    return element ? element.getAttribute('content') : defaultValue;
}

// Dados dos dias disponíveis (será preenchido pelo backend)
const diasDisponiveisContent = getMetaContent('dias-disponiveis', '[]');
const especialidadesContent = getMetaContent('especialidades', '[]');

let diasDisponiveis = [];
let especialidades = [];

try {
    diasDisponiveis = JSON.parse(diasDisponiveisContent);
} catch (e) {
    console.error('Erro ao parse de diasDisponiveis:', e);
    diasDisponiveis = [];
}

try {
    especialidades = JSON.parse(especialidadesContent);
} catch (e) {
    console.error('Erro ao parse de especialidades:', e);
    especialidades = [];
}

// Estado da aplicação - definindo como variáveis globais
window.selectedEspecialidade = null;
window.selectedData = null;
window.selectedHorario = null;
window.selectedProfissional = null;

// Manter referências locais para compatibilidade
let selectedEspecialidade = window.selectedEspecialidade;
let selectedData = window.selectedData;
let selectedHorario = window.selectedHorario;
let selectedProfissional = window.selectedProfissional;
let currentDate = new Date();

// Nomes dos meses
const meses = [
    'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho',
    'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'
];

const diasSemana = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];

document.addEventListener('DOMContentLoaded', function() {
    initializeUnifiedBooking();
});

function initializeUnifiedBooking() {
    // Inicializar eventos
    setupEspecialidadeSelection();
    setupCalendar();
    setupSearch();
    
    // Renderizar calendário inicial
    renderCalendar();
}

// Configurar seleção de especialidade
function setupEspecialidadeSelection() {
    document.querySelectorAll('.specialty-card').forEach(card => {
        card.addEventListener('click', function() {
            const especialidadeId = this.dataset.id;
            const especialidadeName = this.dataset.name;
            
            // Remover seleção anterior
            document.querySelectorAll('.specialty-card').forEach(c => c.classList.remove('selected'));
            
            // Adicionar seleção atual
            this.classList.add('selected');
            
            // Atualizar estado
            selectedEspecialidade = {
                id: especialidadeId,
                name: especialidadeName
            };
            window.selectedEspecialidade = selectedEspecialidade;
            
            // Atualizar input hidden
            document.getElementById('selected_especialidade').value = especialidadeId;
            
            // Atualizar resumo
            document.getElementById('summary-especialidade').textContent = especialidadeName;
            
            // Mostrar seção do calendário
            showSection('calendario-section');
            
            // Ocultar seções subsequentes
            hideSection('horarios-section');
            hideSection('profissional-section');
            
            // Limpar seleções subsequentes
            clearDateSelection();
            clearTimeSelection();
            clearProfessionalSelection();
            
            // Recarregar dados dependentes
            loadDiasDisponiveis();
            updateBookingSummary();
        });
    });
}

// Configurar calendário
function setupCalendar() {
    document.getElementById('prev-month').addEventListener('click', function() {
        currentDate.setMonth(currentDate.getMonth() - 1);
        renderCalendar();
    });
    
    document.getElementById('next-month').addEventListener('click', function() {
        currentDate.setMonth(currentDate.getMonth() + 1);
        renderCalendar();
    });
}

// Renderizar calendário
function renderCalendar() {
    console.log('🗓️ renderCalendar chamada');
    console.log('🌍 window.diasDisponiveisData no renderCalendar:', window.diasDisponiveisData);
    
    const year = currentDate.getFullYear();
    const month = currentDate.getMonth();
    
    // Atualizar título
    document.getElementById('calendar-title').textContent = `${meses[month]} ${year}`;
    
    // Limpar grid
    const calendarGrid = document.getElementById('calendar-grid');
    calendarGrid.innerHTML = '';
    
    // Adicionar cabeçalhos dos dias
    diasSemana.forEach(dia => {
        const dayHeader = document.createElement('div');
        dayHeader.className = 'day-header';
        dayHeader.textContent = dia;
        calendarGrid.appendChild(dayHeader);
    });
    
    // Calcular dias do mês
    const firstDay = new Date(year, month, 1);
    const lastDay = new Date(year, month + 1, 0);
    const daysInMonth = lastDay.getDate();
    const startingDayOfWeek = firstDay.getDay();
    
    // Adicionar dias vazios
    for (let i = 0; i < startingDayOfWeek; i++) {
        const emptyDay = document.createElement('div');
        emptyDay.className = 'calendar-day';
        calendarGrid.appendChild(emptyDay);
    }
    
    // Adicionar dias do mês
    for (let day = 1; day <= daysInMonth; day++) {
        const dayElement = document.createElement('div');
        dayElement.className = 'calendar-day';
        
        const dateString = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
        
        // Verificar se é hoje
        const today = new Date();
        if (year === today.getFullYear() && month === today.getMonth() && day === today.getDate()) {
            dayElement.classList.add('today');
        }
        
        // Adicionar data como atributo
        dayElement.dataset.date = dateString;
        
        // Verificar disponibilidade (só se especialidade estiver selecionada)
        if (selectedEspecialidade && isDayAvailable(dateString)) {
            dayElement.classList.add('available');
            dayElement.addEventListener('click', (e) => {
                e.preventDefault();
                selectDate(dateString, dayElement);
            });
        } else if (selectedEspecialidade) {
            dayElement.classList.add('unavailable');
        }
        
        dayElement.innerHTML = `<div class="day-number">${day}</div>`;
        calendarGrid.appendChild(dayElement);
    }
}

// Verificar se dia está disponível
function isDayAvailable(dateString) {
    console.log(`🔍 isDayAvailable chamada para: ${dateString}`);
    console.log('🌍 window.diasDisponiveisData:', window.diasDisponiveisData);
    
    if (!window.diasDisponiveisData) {
        console.log('❌ window.diasDisponiveisData não existe');
        return false;
    }
    
    const isAvailable = window.diasDisponiveisData.some(dia => dia.data === dateString);
    console.log(`📅 Data ${dateString} disponível: ${isAvailable}`);
    
    return isAvailable;
}

// Selecionar data
function selectDate(dateString, element) {
    console.log('=== INÍCIO selectDate ===');
    console.log('📅 Data selecionada:', dateString);
    console.log('📅 Elemento clicado:', element);
    
    // Remover seleção anterior
    document.querySelectorAll('.calendar-day').forEach(day => day.classList.remove('selected'));
    
    // Adicionar seleção atual
    if (element) {
        element.classList.add('selected');
    } else {
        // Fallback para encontrar o elemento pelo dateString
        document.querySelectorAll('.calendar-day').forEach(day => {
            if (day.dataset.date === dateString) {
                day.classList.add('selected');
            }
        });
    }
    
    // Atualizar estado
    selectedData = dateString;
    window.selectedData = selectedData;
    console.log('📅 selectedData atualizada para:', selectedData);
    
    // Atualizar input hidden
    document.getElementById('selected_data').value = dateString;
    console.log('📅 Input hidden atualizado:', document.getElementById('selected_data').value);
    
    // Mostrar informações da data
    // Dividir a string da data para evitar problemas de timezone
    const [year, month, day] = dateString.split('-').map(Number);
    const date = new Date(year, month - 1, day); // month - 1 porque Date usa 0-11 para meses
    const dayName = date.toLocaleDateString('pt-BR', { weekday: 'long' });
    const formattedDate = date.toLocaleDateString('pt-BR');
    
    // Verificar se os elementos existem antes de atualizar
    const selectedDateText = document.getElementById('selected-date-text');
    if (selectedDateText) {
        selectedDateText.textContent = `${dayName.charAt(0).toUpperCase() + dayName.slice(1)}, ${formattedDate}`;
    }
    
    const selectedDateInfo = document.getElementById('selected-date-info');
    if (selectedDateInfo) {
        selectedDateInfo.style.display = 'block';
    }
    
    // Atualizar resumo
    const summaryData = document.getElementById('summary-data');
    if (summaryData) {
        summaryData.textContent = formattedDate;
    }
    
    // Mostrar seção de horários
    showSection('horarios-section');
    
    // Ocultar seção de profissional
    hideSection('profissional-section');
    
    // Limpar seleções subsequentes
    clearTimeSelection();
    clearProfessionalSelection();
    
    console.log('📅 Chamando loadHorarios...');
    // Carregar horários
    loadHorarios();
    updateBookingSummary();
    console.log('=== FIM selectDate ===');
}

// Carregar horários disponíveis
function loadHorarios() {
    console.log('=== INÍCIO loadHorarios ===');
    console.log('selectedEspecialidade:', selectedEspecialidade);
    console.log('selectedData:', selectedData);
    
    const container = document.getElementById('horarios-container');
    
    // Se não há especialidade ou data selecionada, mostrar mensagem
    if (!selectedEspecialidade || !selectedData) {
        console.log('⚠️ Especialidade ou data não selecionada, não carregando horários');
        container.innerHTML = '<div class="alert alert-info text-center"><i class="fas fa-info-circle"></i> Selecione uma especialidade e uma data para ver os horários disponíveis</div>';
        return;
    }
    
    const especialidadeId = selectedEspecialidade.id;
    const dataConsulta = selectedData;
    
    // Mostrar loading
    container.innerHTML = '<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Carregando horários...</div>';
    
    const url = `/paciente/consultas/api/horarios-disponiveis?especialidade_id=${especialidadeId}&data_consulta=${dataConsulta}`;
    console.log('🌐 URL da requisição (TESTE):', url);

    
    fetch(url, {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': getMetaContent('csrf-token', ''),
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        credentials: 'same-origin'
    })
    .then(response => {
        console.log('📡 Resposta recebida:', response.status, response.statusText);
        console.log('📡 Headers da resposta:', response.headers);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('📦 Dados recebidos completos:', data);
        console.log('📦 data.success:', data.success);
        console.log('📦 data.horarios:', data.horarios);
        console.log('📦 data.horarios.length:', data.horarios ? data.horarios.length : 'undefined');
        if (data.success && data.horarios && data.horarios.length > 0) {
            container.innerHTML = '<div class="horarios-grid"></div>';
            const grid = container.querySelector('.horarios-grid');
            
            data.horarios.forEach(horario => {
                const slot = document.createElement('div');
                slot.className = 'horario-slot';
                slot.textContent = horario.inicio;
                slot.dataset.horario = horario.inicio;
                slot.addEventListener('click', () => selectHorario(horario.inicio, slot));
                grid.appendChild(slot);
            });
        } else {
            console.log('Nenhum horário encontrado ou erro na resposta');
            container.innerHTML = '<div class="alert alert-warning text-center"><i class="fas fa-exclamation-triangle"></i> Nenhum horário disponível para esta data</div>';
        }
    })
    .catch(error => {
        console.error('Erro ao carregar horários:', error);
        container.innerHTML = '<div class="alert alert-danger text-center"><i class="fas fa-exclamation-circle"></i> Erro ao carregar horários: ' + error.message + '</div>';
    });
}

// Selecionar horário
function selectHorario(horario, element) {
    // Remover seleção anterior
    document.querySelectorAll('.horario-slot').forEach(slot => slot.classList.remove('selected'));
    
    // Adicionar seleção atual
    element.classList.add('selected');
    
    // Atualizar estado
    selectedHorario = horario;
    
    // Atualizar input hidden
    document.getElementById('selected_horario_inicio').value = horario;
                
                // Calcular horário de fim (assumindo 30 minutos de duração)
                const [hora, minuto] = horario.split(':').map(Number);
                const inicioMinutos = hora * 60 + minuto;
                const fimMinutos = inicioMinutos + 30; // 30 minutos de duração
                const horaFim = Math.floor(fimMinutos / 60);
                const minutoFim = fimMinutos % 60;
                const horarioFim = `${horaFim.toString().padStart(2, '0')}:${minutoFim.toString().padStart(2, '0')}`;
                document.getElementById('selected_horario_fim').value = horarioFim;
    
    // Atualizar resumo
    document.getElementById('summary-horario').textContent = horario;
    
    // Mostrar seção de profissional
    showSection('profissional-section');
    
    // Limpar seleção de profissional anterior
    clearProfessionalSelection();
    
    // Carregar profissionais
    loadProfissionais();
    updateBookingSummary();
}

// Carregar profissionais disponíveis
function loadProfissionais() {
    const container = document.getElementById('profissionais-container');
    
    if (!selectedEspecialidade || !selectedData || !selectedHorario) {
        container.innerHTML = '<div class="alert alert-secondary text-center"><i class="fas fa-info-circle"></i> Selecione uma especialidade, data e horário para ver os profissionais disponíveis</div>';
        return;
    }
    
    // Mostrar loading
    container.innerHTML = '<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Carregando profissionais...</div>';
    
    fetch(`/paciente/consultas/api/profissionais-disponiveis?especialidade_id=${selectedEspecialidade.id}&data_consulta=${selectedData}&horario_inicio=${selectedHorario}`, {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': getMetaContent('csrf-token', ''),
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        credentials: 'same-origin'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.profissionais.length > 0) {
            // Se há apenas um profissional, selecionar automaticamente e pular para confirmação
            if (data.profissionais.length === 1) {
                const unicoProfissional = data.profissionais[0];
                console.log('🎯 Apenas um profissional disponível, selecionando automaticamente:', unicoProfissional.nome);
                
                // Selecionar automaticamente o único profissional
                selectedProfissional = unicoProfissional;
                window.selectedProfissional = selectedProfissional;
                
                // Atualizar input hidden
                document.getElementById('selected_profissional').value = unicoProfissional.id;
                
                // Atualizar resumo
                document.getElementById('summary-profissional').textContent = unicoProfissional.nome;
                
                // Mostrar mensagem informativa no container
                container.innerHTML = `
                    <div class="alert alert-info text-center">
                        <i class="fas fa-user-check"></i> 
                        <strong>Profissional selecionado automaticamente:</strong><br>
                        ${unicoProfissional.nome}
                        <br><small class="text-muted">Apenas um profissional disponível para este horário</small>
                    </div>
                `;
                
                // Ocultar a seção de profissional e mostrar diretamente o botão de confirmar
                hideSection('profissional-section');
                
                // Atualizar resumo da consulta
                updateBookingSummary();
                
                // Mostrar mensagem de sucesso
                console.log('✅ Profissional selecionado automaticamente, pronto para confirmação');
                
                return; // Sair da função sem mostrar a grid de seleção
            }
            
            // Se há múltiplos profissionais, mostrar a grid normal
            container.innerHTML = '<div class="profissionais-grid"></div>';
            const grid = container.querySelector('.profissionais-grid');
            
            data.profissionais.forEach(prof => {
                const card = document.createElement('div');
                card.className = 'profissional-card';
                card.innerHTML = `
                    <div class="profissional-avatar">${prof.nome.charAt(0)}</div>
                    <div class="profissional-info">
                        <h6>${prof.nome}</h6>
                        <p>${prof.registro || 'Registro não informado'}</p>
                    </div>
                `;
                card.addEventListener('click', () => selectProfissional(prof, card));
                grid.appendChild(card);
            });
        } else {
            container.innerHTML = '<div class="alert alert-warning text-center"><i class="fas fa-exclamation-triangle"></i> Nenhum profissional disponível para este horário</div>';
        }
    })
    .catch(error => {
        console.error('Erro ao carregar profissionais:', error);
        container.innerHTML = '<div class="alert alert-danger text-center"><i class="fas fa-exclamation-circle"></i> Erro ao carregar profissionais</div>';
    });
}

// Selecionar profissional
function selectProfissional(profissional, element) {
    // Remover seleção anterior
    document.querySelectorAll('.profissional-card').forEach(card => card.classList.remove('selected'));
    
    // Adicionar seleção atual
    element.classList.add('selected');
    
    // Atualizar estado
    selectedProfissional = profissional;
    window.selectedProfissional = selectedProfissional;
    
    // Atualizar input hidden
    document.getElementById('selected_profissional').value = profissional.id;
    
    // Atualizar resumo
    document.getElementById('summary-profissional').textContent = profissional.nome;
    
    updateBookingSummary();
}

// Atualizar resumo do agendamento
function updateBookingSummary() {
    const summary = document.getElementById('booking-summary');
    const confirmBtn = document.getElementById('confirm-booking-btn');
    
    if (selectedEspecialidade && selectedData && selectedHorario && selectedProfissional) {
        summary.style.display = 'block';
        confirmBtn.disabled = false;
        
        // Scroll automático para o resumo
        setTimeout(() => {
            summary.scrollIntoView({
                behavior: 'smooth',
                block: 'center',
                inline: 'nearest'
            });
        }, 300);
    } else {
        summary.style.display = 'none';
        confirmBtn.disabled = true;
    }
}

// Variável para controlar se o formulário está sendo enviado
let isSubmitting = false;

// Função para proteger contra cliques múltiplos
function setupFormSubmissionProtection() {
    const form = document.getElementById('unified-booking-form');
    const confirmBtn = document.getElementById('confirm-booking-btn');
    
    if (!form || !confirmBtn) {
        console.log('⚠️ Formulário ou botão não encontrado para proteção');
        return;
    }
    
    // Interceptar o evento de submit do formulário
    form.addEventListener('submit', function(e) {
        // Se já está enviando, prevenir o envio
        if (isSubmitting) {
            e.preventDefault();
            console.log('🚫 Envio bloqueado - formulário já está sendo processado');
            return false;
        }
        
        // Marcar como enviando
        isSubmitting = true;
        
        // Desabilitar o botão e mostrar feedback visual
        confirmBtn.disabled = true;
        confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processando...';
        confirmBtn.classList.add('btn-loading');
        
        // Adicionar classe de loading ao formulário
        form.classList.add('form-submitting');
        
        console.log('✅ Formulário sendo enviado - proteção ativada');
        
        // Se houver erro no servidor, reabilitar após timeout
        setTimeout(() => {
            if (isSubmitting) {
                console.log('⚠️ Timeout atingido - reabilitando formulário');
                resetFormSubmissionState();
            }
        }, 30000); // 30 segundos de timeout
    });
    
    // Interceptar cliques diretos no botão (proteção adicional)
    confirmBtn.addEventListener('click', function(e) {
        if (isSubmitting) {
            e.preventDefault();
            e.stopPropagation();
            console.log('🚫 Clique bloqueado - formulário já está sendo processado');
            return false;
        }
    });
    
    console.log('✅ Proteção contra cliques múltiplos configurada');
}

// Função para resetar o estado do formulário
function resetFormSubmissionState() {
    isSubmitting = false;
    const confirmBtn = document.getElementById('confirm-booking-btn');
    const form = document.getElementById('unified-booking-form');
    
    if (confirmBtn) {
        confirmBtn.disabled = false;
        confirmBtn.innerHTML = '<i class="fas fa-calendar-check me-2"></i> Confirmar Agendamento';
        confirmBtn.classList.remove('btn-loading');
    }
    
    if (form) {
        form.classList.remove('form-submitting');
    }
    
    console.log('🔄 Estado do formulário resetado');
}

// Configurar busca de especialidades
function setupSearch() {
    const searchInput = document.getElementById('especialidade-search');
    searchInput.addEventListener('input', function() {
        const query = this.value.toLowerCase();
        document.querySelectorAll('.specialty-card').forEach(card => {
            const name = card.dataset.name.toLowerCase();
            if (name.includes(query)) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    });
}

// Funções para controle de exibição progressiva
function showSection(sectionId) {
    const section = document.getElementById(sectionId);
    if (section) {
        section.classList.remove('hidden');
        section.classList.add('show');
        
        // Scroll automático suave para a seção
        setTimeout(() => {
            section.scrollIntoView({
                behavior: 'smooth',
                block: 'center',
                inline: 'nearest'
            });
        }, 300); // Aguarda a animação de fade-in
    }
}

function hideSection(sectionId) {
    const section = document.getElementById(sectionId);
    if (section) {
        section.classList.remove('show');
        section.classList.add('hidden');
    }
}

// Funções para limpar seleções
function clearDateSelection() {
    selectedData = null;
    window.selectedData = null;
    document.getElementById('selected_data').value = '';
    document.getElementById('summary-data').textContent = '-';
    document.getElementById('selected-date-info').style.display = 'none';
    document.querySelectorAll('.calendar-day').forEach(day => day.classList.remove('selected'));
}

function clearTimeSelection() {
    selectedHorario = null;
    document.getElementById('selected_horario_inicio').value = '';
    document.getElementById('selected_horario_fim').value = '';
    document.getElementById('summary-horario').textContent = '-';
    document.querySelectorAll('.horario-slot').forEach(slot => slot.classList.remove('selected'));
}

function clearProfessionalSelection() {
    selectedProfissional = null;
    window.selectedProfissional = null;
    document.getElementById('selected_profissional').value = '';
    document.getElementById('summary-profissional').textContent = '-';
    document.querySelectorAll('.profissional-card').forEach(card => card.classList.remove('selected'));
}

// Funções para controle da tela de carregamento do calendário
function showCalendarLoading() {
    document.getElementById('calendar-loading').style.display = 'flex';
    document.getElementById('calendar-container').style.display = 'none';
}

function hideCalendarLoading() {
    document.getElementById('calendar-loading').style.display = 'none';
    document.getElementById('calendar-container').style.display = 'block';
}

// Carregar dias disponíveis via API
function loadDiasDisponiveis() {
    console.log('🔄 loadDiasDisponiveis chamada');
    console.log('🔍 selectedEspecialidade:', selectedEspecialidade);
    
    if (!selectedEspecialidade) {
        console.log('❌ Nenhuma especialidade selecionada');
        renderCalendar();
        return;
    }
    
    // Mostrar tela de carregamento
    showCalendarLoading();
    
    const url = `/paciente/consultas/api/dias-disponiveis?especialidade_id=${selectedEspecialidade.id}`;
    console.log('🌐 URL da requisição:', url);
    
    fetch(url, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': getMetaContent('csrf-token', ''),
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            credentials: 'same-origin'
        })
    .then(response => {
        console.log('📡 Resposta recebida:', response.status, response.statusText);
        return response.json();
    })
    .then(data => {
        console.log('📊 Dados recebidos:', data);
        if (data.success) {
            console.log('✅ Sucesso! Dias disponíveis:', data.dias);
            console.log('📊 Total de dias:', data.dias ? data.dias.length : 0);
            // Atualizar dados globais
            window.diasDisponiveisData = data.dias;
            console.log('🌍 window.diasDisponiveisData atualizado:', window.diasDisponiveisData);
        } else {
            console.log('❌ API retornou erro:', data.message || 'Erro desconhecido');
            window.diasDisponiveisData = [];
        }
        // Ocultar tela de carregamento e mostrar calendário
        hideCalendarLoading();
        renderCalendar();
    })
    .catch(error => {
        console.error('💥 Erro ao carregar dias disponíveis:', error);
        window.diasDisponiveisData = [];
        // Ocultar tela de carregamento e mostrar calendário mesmo com erro
        hideCalendarLoading();
        renderCalendar();
    });
}

// O sistema melhorado será inicializado automaticamente pelo agendamento-melhorado.js

// Inicializar proteção contra cliques múltiplos quando o DOM estiver pronto
document.addEventListener('DOMContentLoaded', function() {
    console.log('🔒 Inicializando proteção contra cliques múltiplos...');
    setupFormSubmissionProtection();
});

// Também inicializar se o DOM já estiver carregado
if (document.readyState === 'loading') {
    // DOM ainda carregando, aguardar DOMContentLoaded
} else {
    // DOM já carregado, inicializar imediatamente
    console.log('🔒 DOM já carregado, inicializando proteção imediatamente...');
    setupFormSubmissionProtection();
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\projetos\susatende\resources\views/paciente/consultas/agendar.blade.php ENDPATH**/ ?>