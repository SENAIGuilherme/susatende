

<?php $__env->startSection('title', 'Minha Agenda'); ?>

<?php $__env->startSection('content'); ?>
<div class="painel-container fade-in">
<div class="painel-header">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <h1>Minha Agenda</h1>
            <a href="<?php echo e(route('profissional.painel')); ?>" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-arrow-left me-1"></i>
                Voltar
            </a>
        </div>
        <p class="painel-subtitle">Visualize todas as suas consultas agendadas e gerencie seus atendimentos</p>
    </div>

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo e(route('profissional.painel')); ?>">Painel</a></li>
            <li class="breadcrumb-item active" aria-current="page">Minha Agenda</li>
        </ol>
    </nav>

    <!-- Configurações da Agenda -->
    <?php if($configuracoesAgenda->count() > 0): ?>
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-cog me-2"></i>
                Configurações da Agenda
            </h5>
        </div>
        <div class="card-body">
            <?php $__currentLoopData = $configuracoesAgenda; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $config): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="agenda-config-card mb-4">
                <!-- Status da Agenda -->
                <div class="config-status mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <div class="status-indicator <?php echo e($config->ativo ? 'active' : 'inactive'); ?> me-3"></div>
                            <h5 class="mb-0">Configuração da Agenda</h5>
                        </div>
                        <span class="badge <?php echo e($config->ativo ? 'bg-success' : 'bg-secondary'); ?>">
                            <?php echo e($config->ativo ? 'Ativa' : 'Inativa'); ?>

                        </span>
                    </div>
                </div>

                <!-- Grid de Informações - 2 Colunas -->
                <div class="row g-4">
                    <!-- Horário de Funcionamento -->
                    <div class="col-md-6">
                        <div class="config-card h-100">
                            <div class="config-header">
                                <i class="fas fa-clock text-primary me-2"></i>
                                <h6 class="mb-0">Horário de Funcionamento</h6>
                            </div>
                            <div class="config-content">
                                <div class="time-range">
                                    <span class="time-start"><?php echo e($config->horario_inicio->format('H:i')); ?></span>
                                    <span class="time-separator">às</span>
                                    <span class="time-end"><?php echo e($config->horario_fim->format('H:i')); ?></span>
                                </div>
                                <?php if($config->inicio_pausa && $config->fim_pausa): ?>
                                <div class="pause-info mt-2">
                                    <small class="text-muted">
                                        <i class="fas fa-pause me-1"></i>
                                        Pausa: <?php echo e($config->inicio_pausa->format('H:i')); ?> - <?php echo e($config->fim_pausa->format('H:i')); ?>

                                    </small>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Dias da Semana -->
                    <div class="col-md-6">
                        <div class="config-card h-100">
                            <div class="config-header">
                                <i class="fas fa-calendar-week text-primary me-2"></i>
                                <h6 class="mb-0">Dias de Atendimento</h6>
                            </div>
                            <div class="config-content">
                                <div class="days-display">
                                    <?php echo e($config->getDiasSemanaLegivel()); ?>

                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Configurações de Consulta -->
                    <div class="col-md-6">
                        <div class="config-card h-100">
                            <div class="config-header">
                                <i class="fas fa-cogs text-primary me-2"></i>
                                <h6 class="mb-0">Configurações de Consulta</h6>
                            </div>
                            <div class="config-content">
                                <div class="config-item">
                                    <span class="config-label">Duração:</span>
                                    <span class="config-value"><?php echo e($config->duracao_consulta); ?> minutos</span>
                                </div>
                                <div class="config-item">
                                    <span class="config-label">Intervalo:</span>
                                    <span class="config-value"><?php echo e($config->intervalo_entre_consultas); ?> minutos</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Período de Validade -->
                    <div class="col-md-6">
                        <div class="config-card h-100">
                            <div class="config-header">
                                <i class="fas fa-calendar-alt text-primary me-2"></i>
                                <h6 class="mb-0">Período de Validade</h6>
                            </div>
                            <div class="config-content">
                                <div class="config-item">
                                    <span class="config-label">Início:</span>
                                    <span class="config-value"><?php echo e($config->data_inicio->format('d/m/Y')); ?></span>
                                </div>
                                <div class="config-item">
                                    <span class="config-label">Fim:</span>
                                    <?php if($config->data_fim): ?>
                                    <span class="config-value"><?php echo e($config->data_fim->format('d/m/Y')); ?></span>
                                    <?php else: ?>
                                    <span class="config-value text-success">
                                        <i class="fas fa-infinity me-1"></i>Indefinido
                                    </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Informações do Administrador -->
                <?php if($config->administrador): ?>
                <div class="config-footer mt-3">
                    <small class="text-muted">
                        <i class="fas fa-user-shield me-1"></i>
                        Configurado por: <strong><?php echo e($config->administrador->user->name); ?></strong>
                        em <?php echo e($config->created_at->format('d/m/Y \à\s H:i')); ?>

                    </small>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Lista de Consultas -->
    <?php if($consultas->count() > 0): ?>
    <div class="consultas-list">
        <?php $__currentLoopData = $consultas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $consulta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="consulta-card mb-3">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-2">
                            <div class="consulta-date">
                                <div class="date-day"><?php echo e($consulta->data_consulta->format('d')); ?></div>
                                <div class="date-month">
                                    <?php
                                        $meses = [
                                            'Jan' => 'JAN', 'Feb' => 'FEV', 'Mar' => 'MAR', 'Apr' => 'ABR',
                                            'May' => 'MAI', 'Jun' => 'JUN', 'Jul' => 'JUL', 'Aug' => 'AGO',
                                            'Sep' => 'SET', 'Oct' => 'OUT', 'Nov' => 'NOV', 'Dec' => 'DEZ'
                                        ];
                                        $mesIngles = $consulta->data_consulta->format('M');
                                        echo $meses[$mesIngles] ?? $mesIngles;
                                    ?>
                                </div>
                                <div class="date-year"><?php echo e($consulta->data_consulta->format('Y')); ?></div>
                            </div>
                        </div>
                        <div class="col-md-10 consulta-info-column">
                            <div class="consulta-info-horizontal d-flex flex-wrap align-items-center gap-4">
                                <div class="info-item">
                                    <strong><?php echo e($consulta->especialidade->nome); ?></strong>
                                    <span class="badge badge-status badge-<?php echo e(strtolower($consulta->status)); ?> ms-2"><?php echo e($consulta->getStatusFormatado()); ?></span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-user me-1"></i>
                                    <span><?php echo e($consulta->paciente->user->name); ?></span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-clock me-1"></i>
                                    <span><?php echo e($consulta->horario_inicio->format('H:i')); ?> às <?php echo e($consulta->horario_fim->format('H:i')); ?></span>
                                </div>
                                <?php if($consulta->tipo_consulta): ?>
                                <div class="info-item">
                                    <i class="fas fa-tag me-1"></i>
                                    <small class="text-info"><?php echo e($consulta->getTipoConsultaFormatado()); ?></small>
                                </div>
                                <?php endif; ?>
                                <?php if($consulta->observacoes_paciente): ?>
                                <div class="info-item">
                                    <i class="fas fa-comment me-1"></i>
                                    <small class="text-muted"><?php echo e(Str::limit($consulta->observacoes_paciente, 50)); ?></small>
                                </div>
                                <?php endif; ?>
                                
                                <!-- Informações de agendamento -->
                                <div class="info-item">
                                    <i class="fas fa-calendar-plus me-1"></i>
                                    <small class="text-muted">Agendada em <?php echo e($consulta->data_agendamento->format('d/m/Y H:i')); ?></small>
                                </div>
                                
                                <?php if($consulta->valor): ?>
                                <div class="info-item">
                                    <i class="fas fa-dollar-sign me-1"></i>
                                    <small class="text-success">R$ <?php echo e(number_format($consulta->valor, 2, ',', '.')); ?></small>
                                </div>
                                <?php endif; ?>
                                
                                <!-- Botões de ação -->
                                <div class="info-item actions-group">
                                    <?php if(in_array($consulta->status, ['agendada', 'confirmada'])): ?>
                                    <?php
                                    $agora = now();
                                    $dataHoraConsulta = \Carbon\Carbon::parse($consulta->data_consulta->format('Y-m-d') . ' ' . $consulta->horario_inicio->format('H:i:s'));
                                    $inicioPermitido = $dataHoraConsulta->copy()->subMinutes(30);
                                    // No modo debug, o botão fica sempre habilitado
                                    $podeIniciarVideo = config('app.debug') ? true : $agora->gte($inicioPermitido);
                                    ?>

                                    <?php if($podeIniciarVideo): ?>
                                    <button type="button" class="btn btn-success btn-xs me-2"
                                        onclick="window.location.href='<?php echo e(route('profissional.consultas.videochamada', $consulta)); ?>'"
                                        title="Iniciar videochamada">
                                        <i class="fas fa-video"></i> Videochamada
                                    </button>
                                    <?php else: ?>
                                    <button type="button" class="btn btn-outline-secondary btn-xs me-2"
                                        disabled
                                        title="Disponível 30 minutos antes da consulta">
                                        <i class="fas fa-video"></i> Videochamada
                                    </button>
                                    <?php endif; ?>
                                    <?php endif; ?>

                                    <a href="<?php echo e(route('profissional.consultas.detalhes', $consulta)); ?>" class="btn btn-outline-info btn-xs">
                                        <i class="fas fa-eye"></i> Detalhes
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 d-none">
                            <!-- Coluna removida - conteúdo movido para linha horizontal -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <!-- Paginação -->
    <div class="d-flex justify-content-center">
        <?php echo e($consultas->links()); ?>

    </div>
    <?php else: ?>
    <div class="empty-state">
        <div class="card">
            <div class="card-body text-center py-5">
                <div class="empty-icon mb-3">
                    <i class="fas fa-calendar-times"></i>
                </div>
                <h4>Nenhuma Consulta Encontrada</h4>
                <p class="text-muted mb-4">
                    Você ainda não possui consultas agendadas em sua agenda.
                </p>
                <a href="<?php echo e(route('profissional.painel')); ?>" class="btn btn-primary">
                    <i class="fas fa-arrow-left me-2"></i>
                    Voltar
                </a>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\projetos\susatende\resources\views/profissional/agenda.blade.php ENDPATH**/ ?>