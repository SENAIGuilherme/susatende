

<?php $__env->startSection('title', 'Histórico de Consultas - Paciente'); ?>

<?php $__env->startSection('content'); ?>
<div class="painel-container fade-in">
    <div class="painel-header">
        <div class="d-flex justify-content-between align-items-start mb-2 flex-wrap">
            <h1 class="mobile-title"><i class="fas fa-calendar-alt me-2"></i>Histórico de Consultas</h1>
            <a href="<?php echo e(route('paciente.painel')); ?>" class="btn btn-outline-primary btn-sm mobile-back-btn">
                <i class="fas fa-arrow-left me-1"></i>
                <span class="d-none d-sm-inline">Voltar</span>
            </a>
        </div>
        <p class="painel-subtitle"></p>
    </div>

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3 d-none d-md-block">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo e(route('paciente.painel')); ?>">Painel</a></li>
            <li class="breadcrumb-item active" aria-current="page">Histórico de Consultas</li>
        </ol>
    </nav>

    <!-- Estatísticas Rápidas -->
    <div class="stats-grid mb-4">
        <div class="stat-card bg-primary text-white">
            <div class="stat-content">
                <div class="stat-number"><?php echo e($estatisticas['total']); ?></div>
                <div class="stat-label">Total</div>
            </div>
            <div class="stat-icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
        </div>
        <div class="stat-card bg-info text-white">
            <div class="stat-content">
                <div class="stat-number"><?php echo e($estatisticas['agendadas']); ?></div>
                <div class="stat-label">Agendadas</div>
            </div>
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
        </div>
        <div class="stat-card bg-success text-white">
            <div class="stat-content">
                <div class="stat-number"><?php echo e($estatisticas['concluidas']); ?></div>
                <div class="stat-label">Concluídas</div>
            </div>
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
        <div class="stat-card bg-danger text-white">
            <div class="stat-content">
                <div class="stat-number"><?php echo e($estatisticas['canceladas']); ?></div>
                <div class="stat-label">Canceladas</div>
            </div>
            <div class="stat-icon">
                <i class="fas fa-times-circle"></i>
            </div>
        </div>
    </div>

    <!-- Botão Agendar Nova Consulta -->
    <div class="mb-4">
        <a href="<?php echo e(route('paciente.consultas.agendar')); ?>" class="btn btn-primary mobile-btn-agendar">
            <i class="fas fa-plus me-2"></i>
            <span class="d-none d-sm-inline">Agendar Nova Consulta</span>
            <span class="d-sm-none">Nova Consulta</span>
        </a>
    </div>

    <!-- Filtros -->
    <div class="card mb-4 mobile-filters-card">
        <div class="card-header" style="cursor: pointer;" onclick="toggleFilters()">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0 mobile-filter-title"><i class="fas fa-filter me-2"></i>Filtros</h6>
                <i id="filter-icon" class="fas fa-chevron-down transition-icon"></i>
            </div>
        </div>
        <div class="card-body" id="filter-content" style="display: none;">
            <form method="GET" action="<?php echo e(route('paciente.consultas.historico')); ?>">
                <div class="mobile-filter-grid">
                    <div class="filter-item">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-select form-select-sm">
                            <option value="">Todos os status</option>
                            <option value="agendada" <?php echo e(request('status') == 'agendada' ? 'selected' : ''); ?>>Agendada</option>
                            <option value="concluida" <?php echo e(request('status') == 'concluida' ? 'selected' : ''); ?>>Concluída</option>
                            <option value="cancelada" <?php echo e(request('status') == 'cancelada' ? 'selected' : ''); ?>>Cancelada</option>
                        </select>
                    </div>
                    <div class="filter-item">
                        <label for="especialidade_id" class="form-label">Especialidade</label>
                        <select name="especialidade_id" id="especialidade_id" class="form-select form-select-sm">
                            <option value="">Todas as especialidades</option>
                            <?php $__currentLoopData = $especialidades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $especialidade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($especialidade->id); ?>" <?php echo e(request('especialidade_id') == $especialidade->id ? 'selected' : ''); ?>>
                                <?php echo e($especialidade->nome); ?>

                            </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="filter-item">
                        <label for="periodo" class="form-label">Período</label>
                        <select name="periodo" id="periodo" class="form-select form-select-sm">
                            <option value="">Todos os períodos</option>
                            <option value="proximas" <?php echo e(request('periodo') == 'proximas' ? 'selected' : ''); ?>>Próximas</option>
                            <option value="passadas" <?php echo e(request('periodo') == 'passadas' ? 'selected' : ''); ?>>Passadas</option>
                            <option value="mes_atual" <?php echo e(request('periodo') == 'mes_atual' ? 'selected' : ''); ?>>Mês Atual</option>
                        </select>
                    </div>
                    <div class="filter-actions">
                        <button type="submit" class="btn btn-primary btn-sm mobile-filter-btn">
                            <i class="fas fa-search me-1"></i>
                            Filtrar
                        </button>
                        <a href="<?php echo e(route('paciente.consultas.historico')); ?>" class="btn btn-outline-secondary btn-sm mobile-filter-btn">
                            <i class="fas fa-times me-1"></i>
                            Limpar
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Lista de Consultas -->
    <div class="card mobile-consultas-card">
        <div class="card-header">
            <h6 class="mb-0 mobile-consultas-title"><i class="fas fa-list me-2"></i>Suas Consultas</h6>
        </div>
        <div class="card-body">
            <?php if($consultas->count() > 0): ?>
            <div class="consultas-list">
                <?php $__currentLoopData = $consultas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $consulta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="mobile-consulta-card mb-3">
                    <div class="mobile-consulta-header">
                        <div class="mobile-consulta-info">
                            <h6 class="mobile-consulta-especialidade">
                                <i class="fas fa-stethoscope me-1"></i>
                                <?php echo e($consulta->especialidade->nome); ?>

                            </h6>
                            <div class="mobile-consulta-medico">
                                <i class="fas fa-user-md me-1"></i>
                                Dr(a). <?php echo e($consulta->profissional->user->name); ?>

                            </div>
                        </div>
                        <div class="mobile-consulta-status">
                            <?php if($consulta->status == 'agendada'): ?>
                                <span class="badge bg-info">Agendada</span>
                            <?php elseif($consulta->status == 'concluida'): ?>
                                <span class="badge bg-success">Concluída</span>
                            <?php elseif($consulta->status == 'cancelada'): ?>
                                <span class="badge bg-danger">Cancelada</span>
                            <?php else: ?>
                                <span class="badge bg-secondary"><?php echo e(ucfirst($consulta->status)); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="mobile-consulta-body">
                        <div class="mobile-consulta-details">
                            <div class="mobile-detail-row">
                                <div class="mobile-detail-item-inline">
                                    <i class="fas fa-calendar me-2 text-muted"></i>
                                    <span class="mobile-detail-label">Data:</span>
                                    <span class="mobile-detail-value"><?php echo e($consulta->data_consulta->format('d/m/Y')); ?></span>
                                </div>
                                <div class="mobile-detail-item-inline">
                                    <i class="fas fa-clock me-2 text-muted"></i>
                                    <span class="mobile-detail-label">Horário:</span>
                                    <span class="mobile-detail-value"><?php echo e($consulta->horario_inicio->format('H:i')); ?> às <?php echo e($consulta->horario_fim->format('H:i')); ?></span>
                                </div>
                                <?php if($consulta->tipo_consulta): ?>
                                <div class="mobile-detail-item-inline">
                                    <i class="fas fa-video me-2 text-muted"></i>
                                    <span class="mobile-detail-label">Tipo:</span>
                                    <span class="mobile-detail-value"><?php echo e(ucfirst($consulta->tipo_consulta)); ?></span>
                                </div>
                                <?php endif; ?>
                            </div>
                            <?php if($consulta->observacoes_paciente): ?>
                            <div class="mobile-detail-item">
                                <i class="fas fa-comment me-2 text-muted"></i>
                                <span class="mobile-detail-label">Observações:</span>
                                <span class="mobile-detail-value"><?php echo e($consulta->observacoes_paciente); ?></span>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Ações -->
                        <div class="mobile-consulta-actions">
                            <?php if($consulta->status == 'agendada'): ?>
                                <?php if($consulta->data_consulta->isToday() && $consulta->horario_inicio <= now()): ?>
                                    <?php if($consulta->temAnamnesePreenchida()): ?>
                                        <a href="<?php echo e(route('paciente.consultas.videochamada', $consulta)); ?>" class="btn btn-primary btn-sm mobile-action-btn">
                                            <i class="fas fa-video me-1"></i>
                                            <span class="d-none d-sm-inline">Entrar na Videochamada</span>
                                            <span class="d-sm-none">Videochamada</span>
                                        </a>
                                    <?php else: ?>
                                        <a href="<?php echo e(route('paciente.consultas.videochamada', $consulta)); ?>" class="btn btn-success btn-sm mobile-action-btn">
                                            <i class="fas fa-video me-1"></i>
                                            <span class="d-none d-sm-inline">Entrar na Videochamada</span>
                                            <span class="d-sm-none">Videochamada</span>
                                        </a>
                                    <?php endif; ?>
                                <?php endif; ?>
                                
                                <?php if($consulta->data_consulta->isFuture() || ($consulta->data_consulta->isToday() && $consulta->horario_inicio > now())): ?>
                                    <?php if($consulta->temAnamnesePreenchida()): ?>
                                        <a href="<?php echo e(route('paciente.consultas.videochamada', $consulta)); ?>" class="btn btn-success btn-sm mobile-action-btn">
                                            <i class="fas fa-video me-1"></i>
                                            <span class="d-none d-sm-inline">Entrar na Videochamada</span>
                                            <span class="d-sm-none">Videochamada</span>
                                        </a>
                                        <a href="<?php echo e(route('paciente.consultas.pre-consulta', $consulta)); ?>" class="btn btn-outline-primary btn-sm mobile-action-btn">
                                            <i class="fas fa-edit me-1"></i>
                                            <span class="d-none d-sm-inline">Editar Pré-Consulta</span>
                                            <span class="d-sm-none">Editar</span>
                                        </a>
                                    <?php else: ?>
                                        <a href="<?php echo e(route('paciente.consultas.pre-consulta', $consulta)); ?>" class="btn btn-primary btn-sm mobile-action-btn">
                                            <i class="fas fa-clipboard-list me-1"></i>
                                            <span class="d-none d-sm-inline">Pré-Consulta</span>
                                            <span class="d-sm-none">Pré-Consulta</span>
                                        </a>
                                    <?php endif; ?>
                                <?php endif; ?>
                            <?php endif; ?>
                            
                            <?php if($consulta->status == 'concluida' && $consulta->anamnese): ?>
                                <a href="<?php echo e(route('anamnese.visualizar', $consulta->anamnese)); ?>" class="btn btn-info btn-sm mobile-action-btn">
                                    <i class="fas fa-file-medical me-1"></i>
                                    <span class="d-none d-sm-inline">Ver Pré Consulta</span>
                                    <span class="d-sm-none">Ver Pré</span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            
            <!-- Paginação -->
            <div class="d-flex justify-content-center mt-4">
                <?php echo e($consultas->appends(request()->query())->links()); ?>

            </div>
            <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Nenhuma consulta encontrada</h5>
                <p class="text-muted mb-4">Você ainda não possui consultas agendadas ou que atendam aos filtros selecionados.</p>
                <a href="<?php echo e(route('paciente.consultas.agendar')); ?>" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>
                    Agendar Primeira Consulta
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
.transition-icon {
    transition: transform 0.3s ease;
}
.transition-icon.rotated {
    transform: rotate(180deg);
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.stat-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem;
    border-radius: 0.5rem;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}

.stat-content {
    flex: 1;
}

.stat-number {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
}

.stat-label {
    font-size: 0.875rem;
    opacity: 0.8;
    text-transform: uppercase;
    font-weight: 600;
}

.stat-icon {
    font-size: 1.5rem;
    opacity: 0.7;
}

/* Mobile Consulta Cards */
.mobile-consulta-card {
    background: white;
    border: 1px solid #e3e6f0;
    border-radius: 0.5rem;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    overflow: hidden;
}

.mobile-consulta-header {
    background: #f8f9fc;
    padding: 1rem;
    border-bottom: 1px solid #e3e6f0;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.mobile-consulta-especialidade {
    color: #5a5c69;
    margin-bottom: 0.25rem;
    font-size: 1rem;
    font-weight: 600;
}

.mobile-consulta-medico {
    color: #858796;
    font-size: 0.875rem;
}

.mobile-consulta-body {
    padding: 1rem;
}

.mobile-consulta-details {
    margin-bottom: 1rem;
}

.mobile-detail-item {
    display: flex;
    align-items: center;
    margin-bottom: 0.5rem;
    flex-wrap: wrap;
}

.mobile-detail-row {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
    margin-bottom: 0.5rem;
}

.mobile-detail-item-inline {
    display: flex;
    align-items: center;
    flex: 1;
    min-width: 120px;
}

.mobile-detail-label {
    font-weight: 600;
    margin-right: 0.5rem;
    min-width: 60px;
}

.mobile-detail-value {
    color: #5a5c69;
}

.mobile-consulta-actions {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.mobile-action-btn {
    flex: 1;
    min-width: 120px;
    white-space: nowrap;
}

/* Estilos para botões de ação das consultas */
.mt-3 .btn {
    white-space: nowrap;
    text-decoration: none;
    transition: all 0.3s ease;
}

.mt-3 .btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
    color: white;
}

.btn-outline-primary {
    border-color: #667eea;
    color: #667eea;
}

.btn-outline-primary:hover {
    background: #667eea;
    border-color: #667eea;
    color: white;
}

.btn-success {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    border: none;
}

.btn-success:hover {
    background: linear-gradient(135deg, #218838 0%, #1fa085 100%);
}

.btn-outline-success {
    border-color: #28a745;
    color: #28a745;
}

.btn-outline-success:hover {
    background: #28a745;
    border-color: #28a745;
    color: white;
}

@media (max-width: 768px) {
    .mobile-title {
        font-size: 1.1rem !important;
    }
    
    .mobile-back-btn {
        font-size: 0.8rem;
        padding: 0.25rem 0.5rem;
    }
    
    .breadcrumb {
        display: none;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 0.75rem;
    }
    
    .stat-card {
        padding: 0.75rem;
    }
    
    .stat-number {
        font-size: 1.25rem;
    }
    
    .stat-label {
        font-size: 0.75rem;
    }
    
    /* Mobile Filters */
    .mobile-filters-card .card-body {
        padding: 1rem;
    }
    
    .mobile-filter-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 0.75rem;
    }
    
    .filter-item {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }
    
    .filter-item label {
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: 0;
    }
    
    .mobile-filter-btn {
        width: 100%;
        justify-content: center;
    }
    
    /* Mobile Consulta Cards */
    .mobile-consulta-card {
        margin-bottom: 1rem;
    }
    
    .mobile-consulta-header {
        padding: 0.75rem;
        flex-direction: column;
        align-items: stretch;
    }
    
    .mobile-consulta-info {
        margin-bottom: 0.5rem;
    }
    
    .mobile-consulta-especialidade {
        font-size: 0.95rem;
        margin-bottom: 0.25rem;
    }
    
    .mobile-consulta-medico {
        font-size: 0.8rem;
    }
    
    .mobile-consulta-status {
        align-self: flex-start;
    }
    
    .mobile-consulta-body {
        padding: 0.75rem;
    }
    
    .mobile-detail-row {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .mobile-detail-item-inline {
                background: #f8f9fc;
                padding: 0.5rem;
                border-radius: 0.25rem;
                min-width: auto;
                flex: none;
            }
            
            .mobile-detail-item {
                flex-direction: column;
                align-items: flex-start;
                margin-bottom: 0.75rem;
                padding: 0.5rem;
                background: #f8f9fc;
                border-radius: 0.25rem;
            }
            
            .mobile-detail-label {
                font-size: 0.75rem;
                color: #858796;
                margin-bottom: 0.25rem;
                min-width: auto;
            }
            
            .mobile-detail-value {
                font-size: 0.875rem;
                font-weight: 500;
            }
    
    .mobile-consulta-actions {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .mobile-action-btn {
        width: 100%;
        min-width: auto;
        justify-content: center;
    }
    
    /* Button text responsive */
    .mobile-btn-agendar .d-sm-none {
        display: inline !important;
    }
    
    .mobile-btn-agendar .d-none.d-sm-inline {
        display: none !important;
    }
}

/* Responsividade para botões em telas pequenas */
@media (max-width: 576px) {
    .container-fluid {
        padding-left: 0.75rem;
        padding-right: 0.75rem;
    }
    
    .card {
        border-radius: 0.25rem;
    }
    
    .mobile-consultas-title {
        font-size: 1rem;
    }
    
    .mobile-consulta-especialidade {
        font-size: 0.9rem;
    }
    
    .mobile-consulta-medico {
        font-size: 0.75rem;
    }
    
    .mobile-detail-item,
        .mobile-detail-item-inline {
            padding: 0.375rem;
        }
        
        .mobile-detail-label {
            font-size: 0.7rem;
        }
        
        .mobile-detail-value {
            font-size: 0.8rem;
        }
    
    .badge {
        font-size: 0.7rem;
    }
    
    .mt-3 .d-flex {
        flex-direction: column;
    }
    
    .mt-3 .btn {
        width: 100%;
        margin-bottom: 0.5rem;
    }
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function toggleFilters() {
    const filterContent = document.getElementById('filter-content');
    const filterIcon = document.getElementById('filter-icon');
    
    if (filterContent.style.display === 'none') {
        filterContent.style.display = 'block';
        filterIcon.classList.add('rotated');
    } else {
        filterContent.style.display = 'none';
        filterIcon.classList.remove('rotated');
    }
}

// Mostrar filtros se houver parâmetros de filtro na URL
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const hasFilters = urlParams.get('status') || urlParams.get('especialidade_id') || urlParams.get('periodo');
    
    if (hasFilters) {
        const filterContent = document.getElementById('filter-content');
        const filterIcon = document.getElementById('filter-icon');
        filterContent.style.display = 'block';
        filterIcon.classList.add('rotated');
    }
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\projetos\susatende\resources\views/paciente/consultas/historico.blade.php ENDPATH**/ ?>