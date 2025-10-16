

<?php $__env->startSection('title', 'Detalhes da Consulta'); ?>

<?php
use Illuminate\Support\Facades\Storage;
?>

<?php $__env->startSection('content'); ?>
<div class="painel-container fade-in">
    <div class="painel-header">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <h1>Detalhes da Consulta</h1>
            <a href="<?php echo e(route('profissional.agenda')); ?>" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-arrow-left me-1"></i>
                Voltar para Agenda
            </a>
        </div>
        <p class="painel-subtitle">Informações completas da consulta, dados do paciente e pré-consulta</p>
    </div>

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo e(route('profissional.painel')); ?>">Painel</a></li>
            <li class="breadcrumb-item"><a href="<?php echo e(route('profissional.agenda')); ?>">Agenda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Detalhes da Consulta</li>
        </ol>
    </nav>

    <!-- Informações da Consulta -->
    <div class="row">
        <div class="col-lg-8">
            <!-- Dados da Consulta -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-calendar-check me-2"></i>
                        Informações da Consulta
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Data:</strong>
                            <p><?php echo e($consulta->data_consulta->format('d/m/Y')); ?> (<?php echo e($consulta->data_consulta->translatedFormat('l')); ?>)</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Horário:</strong>
                            <p><?php echo e($consulta->horario_inicio->format('H:i')); ?> às <?php echo e($consulta->horario_fim->format('H:i')); ?></p>
                        </div>
                        <div class="col-md-6">
                            <strong>Especialidade:</strong>
                            <p><?php echo e($consulta->especialidade->nome); ?></p>
                        </div>
                        <div class="col-md-6">
                            <strong>Status:</strong>
                            <p>
                                <span class="badge 
                                    <?php if($consulta->status === 'agendada'): ?> bg-warning
                                    <?php elseif($consulta->status === 'confirmada'): ?> bg-info
                                    <?php elseif($consulta->status === 'realizada'): ?> bg-success
                                    <?php elseif($consulta->status === 'cancelada'): ?> bg-danger
                                    <?php else: ?> bg-secondary <?php endif; ?>">
                                    <?php echo e(ucfirst($consulta->status)); ?>

                                </span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <strong>Tipo de Consulta:</strong>
                            <p><?php echo e($consulta->tipo_consulta === 'primeira_vez' ? 'Primeira Vez' : 'Retorno'); ?></p>
                        </div>
                        <?php if($consulta->valor): ?>
                        <div class="col-md-6">
                            <strong>Valor:</strong>
                            <p class="text-success">R$ <?php echo e(number_format($consulta->valor, 2, ',', '.')); ?></p>
                        </div>
                        <?php endif; ?>
                        <?php if($consulta->observacoes_paciente): ?>
                        <div class="col-12">
                            <strong>Observações do Paciente:</strong>
                            <p class="text-muted"><?php echo e($consulta->observacoes_paciente); ?></p>
                        </div>
                        <?php endif; ?>
                        <?php if($consulta->observacoes_profissional): ?>
                        <div class="col-12">
                            <strong>Suas Observações:</strong>
                            <p class="text-info"><?php echo e($consulta->observacoes_profissional); ?></p>
                        </div>
                        <?php endif; ?>
                        <?php if($consulta->resumo_ia): ?>
                        <div class="col-12">
                            <strong>Resumo Gerado por IA:</strong>
                            <div class="border rounded p-3 bg-light mt-2" style="line-height: 1.6;">
                                <?php echo nl2br(e($consulta->resumo_ia)); ?>

                            </div>
                            <small class="text-muted">
                                <i class="fas fa-robot me-1"></i>
                                Resumo gerado automaticamente com base na pré-consulta
                            </small>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Status de Confirmação -->
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-user me-2 <?php echo e($consulta->confirmada_paciente ? 'text-success' : 'text-muted'); ?>"></i>
                                <span class="<?php echo e($consulta->confirmada_paciente ? 'text-success' : 'text-muted'); ?>">
                                    Paciente <?php echo e($consulta->confirmada_paciente ? 'confirmou' : 'não confirmou'); ?>

                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-user-md me-2 <?php echo e($consulta->confirmada_profissional ? 'text-success' : 'text-muted'); ?>"></i>
                                <span class="<?php echo e($consulta->confirmada_profissional ? 'text-success' : 'text-muted'); ?>">
                                    Você <?php echo e($consulta->confirmada_profissional ? 'confirmou' : 'não confirmou'); ?>

                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dados do Paciente -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-user me-2"></i>
                        Dados do Paciente
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Nome:</strong>
                            <p><?php echo e($consulta->paciente->user->name); ?></p>
                        </div>
                        <div class="col-md-6">
                            <strong>Email:</strong>
                            <p><?php echo e($consulta->paciente->user->email); ?></p>
                        </div>
                        <?php if($consulta->paciente->cpf): ?>
                        <div class="col-md-6">
                            <strong>CPF:</strong>
                            <p><?php echo e($consulta->paciente->cpf); ?></p>
                        </div>
                        <?php endif; ?>
                        <?php if($consulta->paciente->telefone): ?>
                        <div class="col-md-6">
                            <strong>Telefone:</strong>
                            <p><?php echo e($consulta->paciente->telefone); ?></p>
                        </div>
                        <?php endif; ?>
                        <?php if($consulta->paciente->data_nascimento): ?>
                        <div class="col-md-6">
                            <strong>Data de Nascimento:</strong>
                            <p><?php echo e($consulta->paciente->data_nascimento->format('d/m/Y')); ?></p>
                        </div>
                        <?php endif; ?>
                        <?php if($consulta->paciente->endereco): ?>
                        <div class="col-12">
                            <strong>Endereço:</strong>
                            <p><?php echo e($consulta->paciente->endereco); ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Dados da Pré-Consulta (Anamnese) -->
            <?php if($consulta->anamnese): ?>
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-notes-medical me-2"></i>
                        Dados da Pré-Consulta
                        <?php if($consulta->anamnese->preenchida_em): ?>
                        <small class="text-muted">- Preenchida em <?php echo e($consulta->anamnese->preenchida_em->format('d/m/Y H:i')); ?></small>
                        <?php endif; ?>
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Dados Básicos -->
                    <div class="row mb-4">
                        <div class="col-md-2">
                            <strong>Idade:</strong>
                            <p><?php echo e($consulta->anamnese->idade ?? 'Não informado'); ?></p>
                        </div>
                        <div class="col-md-2">
                            <strong>Sexo:</strong>
                            <p><?php echo e($consulta->anamnese->sexo ? ucfirst($consulta->anamnese->sexo) : 'Não informado'); ?></p>
                        </div>
                        <?php if($consulta->anamnese->peso): ?>
                        <div class="col-md-2">
                            <strong>Peso:</strong>
                            <p><?php echo e($consulta->anamnese->peso); ?> kg</p>
                        </div>
                        <?php endif; ?>
                        <?php if($consulta->anamnese->altura): ?>
                        <div class="col-md-2">
                            <strong>Altura:</strong>
                            <p><?php echo e($consulta->anamnese->altura); ?> m</p>
                        </div>
                        <?php endif; ?>
                        <?php if($consulta->anamnese->imc): ?>
                        <div class="col-md-2">
                            <strong>IMC:</strong>
                            <p><?php echo e($consulta->anamnese->imc); ?></p>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Histórico Médico -->
                    <?php if($consulta->anamnese->doencas_cronicas || $consulta->anamnese->medicamentos_uso || $consulta->anamnese->alergias || $consulta->anamnese->cirurgias_anteriores): ?>
                    <h6 class="border-bottom pb-2 mb-3">Histórico Médico</h6>
                    <div class="row mb-4">
                        <?php if($consulta->anamnese->doencas_cronicas): ?>
                        <div class="col-md-6">
                            <strong>Doenças Crônicas:</strong>
                            <p><?php echo e($consulta->anamnese->doencas_cronicas); ?></p>
                        </div>
                        <?php endif; ?>
                        <?php if($consulta->anamnese->medicamentos_uso): ?>
                        <div class="col-md-6">
                            <strong>Medicamentos em Uso:</strong>
                            <p><?php echo e($consulta->anamnese->medicamentos_uso); ?></p>
                        </div>
                        <?php endif; ?>
                        <?php if($consulta->anamnese->alergias): ?>
                        <div class="col-md-6">
                            <strong>Alergias:</strong>
                            <p><?php echo e($consulta->anamnese->alergias); ?></p>
                        </div>
                        <?php endif; ?>
                        <?php if($consulta->anamnese->cirurgias_anteriores): ?>
                        <div class="col-md-6">
                            <strong>Cirurgias Anteriores:</strong>
                            <p><?php echo e($consulta->anamnese->cirurgias_anteriores); ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <!-- Hábitos de Vida -->
                    <?php if($consulta->anamnese->fumante !== null || $consulta->anamnese->alcool !== null || $consulta->anamnese->atividade_fisica): ?>
                    <h6 class="border-bottom pb-2 mb-3">Hábitos de Vida</h6>
                    <div class="row mb-4">
                        <?php if($consulta->anamnese->fumante !== null): ?>
                        <div class="col-md-4">
                            <strong>Fumante:</strong>
                            <p><?php echo e($consulta->anamnese->fumante ? 'Sim' : 'Não'); ?></p>
                        </div>
                        <?php endif; ?>
                        <?php if($consulta->anamnese->alcool !== null): ?>
                        <div class="col-md-4">
                            <strong>Consumo de Álcool:</strong>
                            <p><?php echo e($consulta->anamnese->alcool ? 'Sim' : 'Não'); ?></p>
                        </div>
                        <?php endif; ?>
                        <?php if($consulta->anamnese->atividade_fisica): ?>
                        <div class="col-md-4">
                            <strong>Atividade Física:</strong>
                            <p><?php echo e($consulta->anamnese->atividade_fisica); ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <!-- Sinais Vitais -->
                    <?php if($consulta->anamnese->pressao_arterial || $consulta->anamnese->frequencia_cardiaca || $consulta->anamnese->temperatura || $consulta->anamnese->saturacao_oxigenio): ?>
                    <h6 class="border-bottom pb-2 mb-3">Sinais Vitais</h6>
                    <div class="row mb-4">
                        <?php if($consulta->anamnese->pressao_arterial): ?>
                        <div class="col-md-3">
                            <strong>Pressão Arterial:</strong>
                            <p><?php echo e($consulta->anamnese->pressao_arterial); ?></p>
                        </div>
                        <?php endif; ?>
                        <?php if($consulta->anamnese->frequencia_cardiaca): ?>
                        <div class="col-md-3">
                            <strong>Frequência Cardíaca:</strong>
                            <p><?php echo e($consulta->anamnese->frequencia_cardiaca); ?> bpm</p>
                        </div>
                        <?php endif; ?>
                        <?php if($consulta->anamnese->temperatura): ?>
                        <div class="col-md-3">
                            <strong>Temperatura:</strong>
                            <p><?php echo e($consulta->anamnese->temperatura); ?>°C</p>
                        </div>
                        <?php endif; ?>
                        <?php if($consulta->anamnese->saturacao_oxigenio): ?>
                        <div class="col-md-3">
                            <strong>Saturação O2:</strong>
                            <p><?php echo e($consulta->anamnese->saturacao_oxigenio); ?>%</p>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <!-- Sintomas Atuais -->
                    <?php if($consulta->anamnese->sintomas_principais || $consulta->anamnese->inicio_sintomas || $consulta->anamnese->intensidade_dor !== null): ?>
                    <h6 class="border-bottom pb-2 mb-3">Sintomas Atuais</h6>
                    <div class="row mb-4">
                        <?php if($consulta->anamnese->sintomas_principais): ?>
                        <div class="col-12">
                            <strong>Sintomas Principais:</strong>
                            <p><?php echo e($consulta->anamnese->sintomas_principais); ?></p>
                        </div>
                        <?php endif; ?>
                        <?php if($consulta->anamnese->inicio_sintomas): ?>
                        <div class="col-md-6">
                            <strong>Início dos Sintomas:</strong>
                            <p><?php echo e($consulta->anamnese->inicio_sintomas); ?></p>
                        </div>
                        <?php endif; ?>
                        <?php if($consulta->anamnese->intensidade_dor !== null): ?>
                        <div class="col-md-6">
                            <strong>Intensidade da Dor:</strong>
                            <p><?php echo e($consulta->anamnese->intensidade_dor); ?>/10</p>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <!-- Observações -->
                    <?php if($consulta->anamnese->observacoes): ?>
                    <h6 class="border-bottom pb-2 mb-3">Observações Adicionais</h6>
                    <p><?php echo e($consulta->anamnese->observacoes); ?></p>
                    <?php endif; ?>

                    <!-- Anexos -->
                    <?php if($consulta->anamnese->anexos_imagens && count($consulta->anamnese->anexos_imagens) > 0): ?>
                    <h6 class="border-bottom pb-2 mb-3">Anexos</h6>
                    <div class="row">
                        <?php $__currentLoopData = $consulta->anamnese->anexos_imagens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $anexo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-md-3 mb-3">
                            <div class="border rounded p-2">
                                <img src="<?php echo e(asset('storage/' . $anexo['caminho'])); ?>" alt="<?php echo e($anexo['titulo'] ?? 'Anexo'); ?>" class="img-fluid rounded" onclick="abrirModalImagem('<?php echo e(asset('storage/' . $anexo['caminho'])); ?>')">>>}}')">>
                                <?php if(isset($anexo['titulo'])): ?>
                                <small class="text-muted d-block mt-1"><?php echo e($anexo['titulo']); ?></small>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php else: ?>
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-notes-medical me-2"></i>
                        Dados da Pré-Consulta
                    </h5>
                </div>
                <div class="card-body text-center">
                    <div class="empty-state">
                        <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                        <h6>Pré-consulta não preenchida</h6>
                        <p class="text-muted">O paciente ainda não preencheu os dados da pré-consulta.</p>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Seção SOAP -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-notes-medical me-2"></i>
                        Registro SOAP
                    </h5>
                </div>
                <div class="card-body">
                    <?php if(isset($soapRecord) && $soapRecord): ?>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <h6 class="text-primary">
                                <i class="fas fa-user-md me-1"></i>
                                Subjetivo
                            </h6>
                            <p class="mb-0"><?php echo e($soapRecord->subjetivo ?: 'Não informado'); ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6 class="text-info">
                                <i class="fas fa-stethoscope me-1"></i>
                                Objetivo
                            </h6>
                            <p class="mb-0"><?php echo e($soapRecord->objetivo ?: 'Não informado'); ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6 class="text-warning">
                                <i class="fas fa-diagnoses me-1"></i>
                                Avaliação
                            </h6>
                            <p class="mb-0"><?php echo e($soapRecord->avaliacao ?: 'Não informado'); ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6 class="text-success">
                                <i class="fas fa-clipboard-check me-1"></i>
                                Plano
                            </h6>
                            <p class="mb-0"><?php echo e($soapRecord->plano ?: 'Não informado'); ?></p>
                        </div>
                        <?php if($soapRecord->observacoes): ?>
                        <div class="col-12">
                            <h6 class="text-secondary">
                                <i class="fas fa-comment-medical me-1"></i>
                                Observações
                            </h6>
                            <p class="mb-0"><?php echo e($soapRecord->observacoes); ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="text-end mt-3">
                        <small class="text-muted">
                            <i class="fas fa-clock me-1"></i>
                            Registrado em <?php echo e($soapRecord->created_at->format('d/m/Y H:i')); ?>

                        </small>
                    </div>
                    <?php else: ?>
                    <div class="text-center">
                        <div class="empty-state">
                            <i class="fas fa-notes-medical fa-3x text-muted mb-3"></i>
                            <h6>SOAP não registrado</h6>
                            <p class="text-muted">O registro SOAP ainda não foi preenchido para esta consulta.</p>
                            <a href="<?php echo e(route('profissional.consultas.videochamada', $consulta)); ?>" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-plus me-1"></i>
                                Registrar SOAP
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Sidebar com Ações -->
        <div class="col-lg-4">
            <div class="card sticky-top">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-tools me-2"></i>
                        Ações
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Botões de Ação -->
                    <div class="d-grid gap-2">
                        <a href="<?php echo e(route('profissional.consultas.videochamada', $consulta)); ?>" class="btn btn-primary">
                            <i class="fas fa-video me-2"></i>
                            Entrar na Videochamada
                        </a>

                        <?php if($consulta->status === 'agendada' || $consulta->status === 'confirmada'): ?>
                        <button class="btn btn-outline-danger" onclick="cancelarConsulta(<?php echo e($consulta->id); ?>)">
                            <i class="fas fa-times me-2"></i>
                            Cancelar Consulta
                        </button>
                        <?php endif; ?>
                    </div>

                    <!-- Informações Adicionais -->
                    <hr>
                    <div class="info-timeline">
                        <div class="timeline-item">
                            <div class="timeline-icon bg-primary">
                                <i class="fas fa-calendar-plus"></i>
                            </div>
                            <div class="timeline-content">
                                <small class="text-muted">Agendada em</small>
                                <div><?php echo e($consulta->data_agendamento->format('d/m/Y H:i')); ?></div>
                            </div>
                        </div>

                        <?php if($consulta->data_cancelamento): ?>
                        <div class="timeline-item">
                            <div class="timeline-icon bg-danger">
                                <i class="fas fa-times"></i>
                            </div>
                            <div class="timeline-content">
                                <small class="text-muted">Cancelada em</small>
                                <div><?php echo e($consulta->data_cancelamento->format('d/m/Y H:i')); ?></div>
                                <?php if($consulta->motivo_cancelamento): ?>
                                <small class="text-muted"><?php echo e($consulta->motivo_cancelamento); ?></small>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
function abrirModalImagem(src) {
    document.getElementById('imagemModal').src = src;
    new bootstrap.Modal(document.getElementById('modalImagem')).show();
}



function cancelarConsulta(consultaId) {
    const motivo = prompt('Motivo do cancelamento (opcional):');
    if (motivo !== null) {
        // Implementar cancelamento via AJAX
        console.log('Cancelar consulta:', consultaId, 'Motivo:', motivo);
    }
}
</script>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('styles'); ?>
<style>
.info-timeline {
    margin-top: 1rem;
}

.timeline-item {
    display: flex;
    align-items: flex-start;
    margin-bottom: 1rem;
}

.timeline-icon {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 12px;
    flex-shrink: 0;
}

.timeline-icon i {
    color: white;
    font-size: 0.8rem;
}

.timeline-content {
    flex-grow: 1;
    font-size: 0.9rem;
}

.empty-state {
    padding: 2rem;
}

.card img {
    cursor: pointer;
    transition: transform 0.2s;
}

.card img:hover {
    transform: scale(1.05);
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\projetos\susatende\resources\views/profissional/consulta-detalhes.blade.php ENDPATH**/ ?>