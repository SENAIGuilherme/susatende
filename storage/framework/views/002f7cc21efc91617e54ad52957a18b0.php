<?php $__env->startSection('title', 'Pré-Consulta'); ?>

<?php $__env->startSection('head'); ?>
<meta name="consulta-id" content="<?php echo e($consulta->id); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="painel-container fade-in">
    <div class="painel-header">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <div class="d-flex align-items-center">
                <h1><i class="fas fa-clipboard-list me-2"></i>Pré-Consulta</h1>
            </div>
        </div>
        <p class="painel-subtitle">Preencha as informações abaixo para facilitar sua consulta</p>
    </div>

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo e(route('paciente.painel')); ?>">Painel</a></li>
            <li class="breadcrumb-item"><a href="<?php echo e(route('paciente.consultas.historico')); ?>">Histórico de Consultas</a></li>
            <li class="breadcrumb-item active" aria-current="page">Pré-Consulta</li>
        </ol>
    </nav>

    <!-- Informações da Consulta -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Informações da Consulta</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Data:</strong> <?php echo e($consulta->data_consulta->format('d/m/Y')); ?></p>
                    <p><strong>Horário:</strong> <?php echo e($consulta->data_consulta->format('H:i')); ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Profissional:</strong> <?php echo e($consulta->profissional->nome); ?></p>
                    <p><strong>Especialidade:</strong> <?php echo e($consulta->especialidade->nome); ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Formulário-->
    <form action="<?php echo e(route('paciente.consultas.anamnese.salvar', $consulta)); ?>" method="POST" id="anamneseForm" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        
        <!-- Dados Pessoais -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-user me-2"></i>Dados Pessoais</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="idade" class="form-label">Idade</label>
                        <input type="text" class="form-control" 
                               id="idade" name="idade" value="<?php echo e($consulta->paciente->age ?? 'Não informado'); ?>" readonly>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="sexo" class="form-label">Sexo</label>
                        <select class="form-select" id="sexo" name="sexo">
                            <option value="">Selecione...</option>
                            <option value="masculino" <?php echo e(old('sexo', $anamnese->sexo ?? '') == 'masculino' ? 'selected' : ''); ?>>Masculino</option>
                            <option value="feminino" <?php echo e(old('sexo', $anamnese->sexo ?? '') == 'feminino' ? 'selected' : ''); ?>>Feminino</option>
                            <option value="outro" <?php echo e(old('sexo', $anamnese->sexo ?? '') == 'outro' ? 'selected' : ''); ?>>Outro</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="peso" class="form-label">Peso (kg)</label>
                        <input type="number" class="form-control" 
                               id="peso" name="peso" value="<?php echo e(old('peso', $anamnese->peso ?? '')); ?>" step="0.1">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="altura" class="form-label">Altura (cm)</label>
                        <input type="number" class="form-control" 
                               id="altura" name="altura" value="<?php echo e(old('altura', $anamnese->altura ?? '')); ?>">
                    </div>
                </div>
            </div>
        </div>

        <!-- Histórico Médico -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-history me-2"></i>Histórico Médico</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="doencas_cronicas" class="form-label">Doenças Crônicas</label>
                    <textarea class="form-control" 
                              id="doencas_cronicas" name="doencas_cronicas" rows="3" 
                              placeholder="Ex: Diabetes, Hipertensão, etc."><?php echo e(old('doencas_cronicas', $anamnese->doencas_cronicas ?? '')); ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="medicamentos_uso" class="form-label">Medicamentos em Uso</label>
                    <textarea class="form-control" 
                              id="medicamentos_uso" name="medicamentos_uso" rows="3" 
                              placeholder="Liste os medicamentos que você usa regularmente"><?php echo e(old('medicamentos_uso', $anamnese->medicamentos_uso ?? '')); ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="alergias" class="form-label">Alergias</label>
                    <textarea class="form-control" 
                              id="alergias" name="alergias" rows="2" 
                              placeholder="Medicamentos, alimentos, substâncias, etc."><?php echo e(old('alergias', $anamnese->alergias ?? '')); ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="cirurgias_anteriores" class="form-label">Cirurgias Anteriores</label>
                    <textarea class="form-control" 
                              id="cirurgias_anteriores" name="cirurgias_anteriores" rows="2" 
                              placeholder="Descreva cirurgias realizadas e quando"><?php echo e(old('cirurgias_anteriores', $anamnese->cirurgias_anteriores ?? '')); ?></textarea>
                </div>
            </div>
        </div>

        <!-- Hábitos de Vida -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-heartbeat me-2"></i>Hábitos de Vida</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="fumante" class="form-label">Fumante</label>
                        <select class="form-select" id="fumante" name="fumante">
                            <option value="">Selecione...</option>
                            <option value="nao" <?php echo e(old('fumante', $anamnese->fumante ?? '') == 'nao' ? 'selected' : ''); ?>>Não</option>
                            <option value="sim" <?php echo e(old('fumante', $anamnese->fumante ?? '') == 'sim' ? 'selected' : ''); ?>>Sim</option>
                            <option value="ex-fumante" <?php echo e(old('fumante', $anamnese->fumante ?? '') == 'ex-fumante' ? 'selected' : ''); ?>>Ex-fumante</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="alcool" class="form-label">Consumo de Álcool</label>
                        <select class="form-select" id="alcool" name="alcool">
                            <option value="">Selecione...</option>
                            <option value="nao" <?php echo e(old('alcool', $anamnese->alcool ?? '') == 'nao' ? 'selected' : ''); ?>>Não bebo</option>
                            <option value="social" <?php echo e(old('alcool', $anamnese->alcool ?? '') == 'social' ? 'selected' : ''); ?>>Socialmente</option>
                            <option value="regular" <?php echo e(old('alcool', $anamnese->alcool ?? '') == 'regular' ? 'selected' : ''); ?>>Regularmente</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="atividade_fisica" class="form-label">Atividade Física</label>
                    <textarea class="form-control" 
                              id="atividade_fisica" name="atividade_fisica" rows="2" 
                              placeholder="Descreva sua rotina de exercícios"><?php echo e(old('atividade_fisica', $anamnese->atividade_fisica ?? '')); ?></textarea>
                </div>
            </div>
        </div>

        <!-- Sinais Vitais -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-thermometer-half me-2"></i>Sinais Vitais (se souber)</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="pressao_arterial" class="form-label">Pressão Arterial</label>
                        <input type="text" class="form-control" 
                               id="pressao_arterial" name="pressao_arterial" value="<?php echo e(old('pressao_arterial', $anamnese->pressao_arterial ?? '')); ?>" 
                               placeholder="Ex: 120/80">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="frequencia_cardiaca" class="form-label">Frequência Cardíaca (bpm)</label>
                        <input type="number" class="form-control" 
                               id="frequencia_cardiaca" name="frequencia_cardiaca" value="<?php echo e(old('frequencia_cardiaca', $anamnese->frequencia_cardiaca ?? '')); ?>">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="temperatura" class="form-label">Temperatura (°C)</label>
                        <input type="number" class="form-control" 
                               id="temperatura" name="temperatura" value="<?php echo e(old('temperatura', $anamnese->temperatura ?? '')); ?>" 
                               step="0.1">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="saturacao_oxigenio" class="form-label">Saturação de Oxigênio (%)</label>
                        <input type="number" class="form-control" 
                               id="saturacao_oxigenio" name="saturacao_oxigenio" value="<?php echo e(old('saturacao_oxigenio', $anamnese->saturacao_oxigenio ?? '')); ?>">
                    </div>
                </div>
            </div>
        </div>

        <!-- Sintomas Atuais -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-stethoscope me-2"></i>Sintomas Atuais</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="sintomas_principais" class="form-label">Sintomas Principais</label>
                    <textarea class="form-control" 
                              id="sintomas_principais" name="sintomas_principais" rows="3" 
                              placeholder="Descreva os sintomas que motivaram esta consulta"><?php echo e(old('sintomas_principais', $anamnese->sintomas_principais ?? '')); ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="inicio_sintomas" class="form-label">Quando os sintomas começaram?</label>
                    <input type="text" class="form-control" 
                           id="inicio_sintomas" name="inicio_sintomas" value="<?php echo e(old('inicio_sintomas', $anamnese->inicio_sintomas ?? '')); ?>" 
                           placeholder="Ex: Há 3 dias, Ontem pela manhã, etc.">
                </div>
                <div class="mb-3">
                    <label for="intensidade_dor" class="form-label">Intensidade da Dor (0-10)</label>
                    <select class="form-select" id="intensidade_dor" name="intensidade_dor">
                        <option value="">Selecione...</option>
                        <?php for($i = 0; $i <= 10; $i++): ?>
                            <option value="<?php echo e($i); ?>" <?php echo e(old('intensidade_dor', $anamnese->intensidade_dor ?? '') == $i ? 'selected' : ''); ?>><?php echo e($i); ?> - <?php echo e($i == 0 ? 'Sem dor' : ($i <= 3 ? 'Leve' : ($i <= 6 ? 'Moderada' : 'Intensa'))); ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>
        </div>

        <!-- Observações Adicionais -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-notes-medical me-2"></i>Observações Adicionais</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="observacoes" class="form-label">Outras informações importantes</label>
                    <textarea class="form-control" 
                              id="observacoes" name="observacoes" rows="4" 
                              placeholder="Qualquer informação adicional que considere relevante para a consulta"><?php echo e(old('observacoes', $anamnese->observacoes ?? '')); ?></textarea>
                </div>
            </div>
        </div>

        <!-- Anexos de Imagens -->
        <div class="card mb-4">
            <div class="card-header">
                <div>
                    <h5 class="mb-0"><i class="fas fa-images me-2"></i>Anexos de Imagens</h5>
                    <small class="text-muted">Anexe fotos de exames, medicamentos, sintomas ou outras imagens relevantes para a consulta</small>
                </div>
            </div>
            <div class="card-body">
                <!-- Anexos existentes -->
                <?php if(isset($anexosExistentes) && is_array($anexosExistentes) && count($anexosExistentes) > 0): ?>
                    <div class="mb-3">
                        <h6 class="text-muted">Imagens já anexadas:</h6>
                        <div class="row" id="anexos-existentes">
                            <?php $__currentLoopData = $anexosExistentes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $anexo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="col-md-12 mb-3" data-anexo-index="<?php echo e($index); ?>">
                                    <div class="anexo-item p-3 border rounded">
                                        <div class="row align-items-start">
                                            <div class="col-md-4">
                                                <label class="form-label">Título da Imagem</label>
                                                <input type="text" class="form-control titulo-anexo-existente" 
                                                       value="<?php echo e($anexo['titulo'] ?? 'Imagem ' . ($index + 1)); ?>" 
                                                       data-index="<?php echo e($index); ?>"
                                                       placeholder="Ex: Exame de sangue, Medicamento atual, etc.">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Arquivo</label>
                                                <div class="form-control-plaintext">
                                                    <small class="text-muted"><?php echo e($anexo['nome_original'] ?? $anexo['nome_arquivo'] ?? 'arquivo.jpg'); ?></small>
                                                </div>
                                            </div>
                                            <?php if(isset($anexo['caminho']) && $anexo['caminho']): ?>
                                                <div class="col-md-4">
                                                    <label class="form-label">Preview</label>
                                                    <div class="image-preview">
                                                        <img src="<?php echo e(asset('storage/' . $anexo['caminho'])); ?>" 
                                                             class="img-thumbnail" 
                                                             style="max-height: 100px; width: 100%; object-fit: cover;"
                                                             alt="Preview">
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="mt-2">
                                            <button type="button" class="btn btn-outline-danger btn-sm remover-anexo-existente" data-index="<?php echo e($index); ?>">
                                                <i class="fas fa-trash me-1"></i>
                                                Remover
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endif; ?>
                
                <div id="anexos-container">
                    <!-- Container dinâmico para anexos -->
                </div>
                
                <div class="mt-3">
                    <button type="button" class="btn btn-outline-primary me-2" id="adicionar-anexo">
                        <i class="fas fa-plus me-1"></i>
                        Adicionar Imagem
                    </button>
                    <button type="button" class="btn btn-outline-info" id="btn-qr-code" data-bs-toggle="modal" data-bs-target="#qrCodeModal">
                        <i class="fas fa-mobile-alt me-1"></i>
                        Adicionar com o Celular
                    </button>
                </div>
                
                <div class="mt-2">
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        Formatos aceitos: JPEG, PNG, GIF. Tamanho máximo: 2MB por imagem.
                    </small>
                </div>
            </div>
        </div>

        <!-- Botões de Ação -->
        <div class="d-flex justify-content-between mb-4">
            <a href="<?php echo e(route('paciente.consultas.historico')); ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>
                Voltar
            </a>
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="fas fa-save me-1"></i>
                Salvar e Preparar-se para Consulta
            </button>
        </div>
    </form>
</div>

<!-- Modal QR Code -->
<div class="modal fade" id="qrCodeModal" tabindex="-1" aria-labelledby="qrCodeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="qrCodeModalLabel">
                    <i class="fas fa-mobile-alt me-2"></i>Adicionar Imagem com o Celular
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div id="qr-loading" class="mb-3">
                    <div class="spinner-border text-primary" role="status" aria-hidden="true">
                        <span class="visually-hidden">Carregando...</span>
                    </div>
                    <p class="mt-2">Gerando QR Code...</p>
                </div>
                <div id="qr-content" style="display: none;">
                    <img id="qr-image" src="" alt="QR Code" class="img-fluid mb-3" style="max-width: 300px;">
                    <div class="alert alert-info">
                        <i class="fas fa-mobile-alt me-2"></i>
                        <strong>Como usar:</strong>
                        <ol class="text-start mt-2 mb-0">
                            <li>Abra a câmera do seu celular</li>
                            <li>Aponte para o QR Code acima</li>
                            <li>Toque no link que aparecer</li>
                            <li>Tire uma foto ou selecione da galeria</li>
                            <li>A imagem será anexada automaticamente!</li>
                        </ol>
                    </div>
                    <div class="alert alert-warning">
                        <i class="fas fa-clock me-2"></i>
                        <small>Este QR Code expira em 1 hora por segurança.</small>
                    </div>
                </div>
                <div id="qr-error" style="display: none;" class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Erro ao gerar QR Code. Tente novamente.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                <button type="button" class="btn btn-primary" id="refresh-qr" 
                        onclick="
                            console.log('Botão refresh clicado - método inline');
                            if(window.refreshQRCode) { 
                                window.refreshQRCode(); 
                            } else if(window.qrManager && window.qrManager.gerarQRCode) { 
                                window.qrManager.gerarQRCode(); 
                            } else if(window.QRCodeManager && window.QRCodeManager.gerarQRCode) { 
                                window.QRCodeManager.gerarQRCode(); 
                            } else { 
                                console.error('Nenhuma função QR Code encontrada'); 
                                // Última tentativa: recarregar a página
                                if(confirm('Erro ao gerar QR Code. Deseja recarregar a página?')) {
                                    window.location.reload();
                                }
                            }
                        "
                        onmousedown="
                            if(event.button === 0) {
                                console.log('Botão refresh mousedown - método inline');
                                if(window.refreshQRCode) { 
                                    window.refreshQRCode(); 
                                }
                            }
                        ">
                    <i class="fas fa-sync-alt me-1"></i>Gerar Novo QR Code
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Toast para notificações -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="imageUploadToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header">
            <i class="fas fa-check-circle text-success me-2"></i>
            <strong class="me-auto">Nova Imagem</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">
            Uma nova imagem foi anexada via mobile!
        </div>
    </div>
</div>



<script>
document.addEventListener('DOMContentLoaded', function() {
    // Configuração para anexos manuais

    // Sistema de anexos manuais
    let anexoCount = 0;
    const anexosContainer = document.getElementById('anexos-container');
    const adicionarAnexoBtn = document.getElementById('adicionar-anexo');

    // Função para criar um novo campo de anexo
    function criarCampoAnexo() {
        const anexoDiv = document.createElement('div');
        anexoDiv.className = 'anexo-item mb-3 p-3 border rounded';
        anexoDiv.innerHTML = `
            <div class="row align-items-start">
                <div class="col-md-4">
                    <label for="anexo_titulo_${anexoCount}" class="form-label">Título da Imagem</label>
                    <input type="text" class="form-control" 
                           id="anexo_titulo_${anexoCount}" 
                           name="anexos[${anexoCount}][titulo]" 
                           placeholder="Ex: Exame de sangue, Medicamento atual, etc."
                           required>
                </div>
                <div class="col-md-4">
                    <label for="anexo_arquivo_${anexoCount}" class="form-label">Selecionar Imagem</label>
                    <input type="file" class="form-control" 
                           id="anexo_arquivo_${anexoCount}" 
                           name="anexos[${anexoCount}][arquivo]" 
                           accept="image/jpeg,image/png,image/gif"
                           required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Preview</label>
                    <div class="image-preview" id="preview_${anexoCount}" style="display: none;">
                        <img src="" alt="Preview" class="img-thumbnail" style="max-height: 100px; width: 100%; object-fit: cover;">
                    </div>
                </div>
            </div>
            <div class="mt-2">
                <button type="button" class="btn btn-outline-danger btn-sm" onclick="removerAnexo(this)">
                    <i class="fas fa-trash me-1"></i>
                    Remover
                </button>
            </div>
        `;
        
        anexosContainer.appendChild(anexoDiv);
        
        // Adicionar preview da imagem
        const fileInput = anexoDiv.querySelector(`input[type="file"]`);
        const preview = anexoDiv.querySelector(`#preview_${anexoCount}`);
        const previewImg = preview.querySelector('img');
        
        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Validar tamanho do arquivo (2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('O arquivo é muito grande. O tamanho máximo permitido é 2MB.');
                    this.value = '';
                    preview.style.display = 'none';
                    return;
                }
                
                // Validar tipo do arquivo
                if (!file.type.match('image.*')) {
                    alert('Por favor, selecione apenas arquivos de imagem.');
                    this.value = '';
                    preview.style.display = 'none';
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
            }
        });
        
        anexoCount++;
    }

    // Função para remover um anexo
    window.removerAnexo = function(button) {
        const anexoItem = button.closest('.anexo-item');
        anexoItem.remove();
    };

    // Adicionar evento ao botão
    adicionarAnexoBtn.addEventListener('click', criarCampoAnexo);

    // Gerenciar anexos existentes
    let anexosExistentesModificados = [];
    let anexosExistentesRemovidos = [];

    // Função para remover anexo existente
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remover-anexo-existente')) {
            const button = e.target.closest('.remover-anexo-existente');
            const index = button.getAttribute('data-index');
            const anexoDiv = button.closest('[data-anexo-index]');
            
            // Adicionar à lista de removidos
            anexosExistentesRemovidos.push(index);
            
            // Remover visualmente
            anexoDiv.remove();
        }
    });

    // Função para capturar mudanças nos títulos dos anexos existentes
    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('titulo-anexo-existente')) {
            const index = e.target.getAttribute('data-index');
            const novoTitulo = e.target.value;
            
            // Atualizar ou adicionar à lista de modificados
            const existingIndex = anexosExistentesModificados.findIndex(item => item.index === index);
            if (existingIndex >= 0) {
                anexosExistentesModificados[existingIndex].titulo = novoTitulo;
            } else {
                anexosExistentesModificados.push({
                    index: index,
                    titulo: novoTitulo
                });
            }
        }
    });

    // Validação do formulário
    document.getElementById('anamneseForm').addEventListener('submit', function(e) {
        const anexos = document.querySelectorAll('.anexo-item');
        let valid = true;
        
        anexos.forEach(function(anexo) {
            const titulo = anexo.querySelector('input[type="text"]');
            const arquivo = anexo.querySelector('input[type="file"]');
            
            if (!titulo.value.trim()) {
                alert('Por favor, preencha o título de todas as imagens anexadas.');
                titulo.focus();
                valid = false;
                return false;
            }
            
            if (!arquivo.files.length) {
                alert('Por favor, selecione um arquivo para cada anexo.');
                arquivo.focus();
                valid = false;
                return false;
            }
        });

        // Adicionar campos hidden para anexos existentes modificados e removidos
        if (valid) {
            // Remover campos hidden existentes para evitar duplicatas
            const existingHiddenFields = document.querySelectorAll('input[name^="anexos_existentes_"]');
            existingHiddenFields.forEach(field => field.remove());

            // Adicionar anexos modificados
            anexosExistentesModificados.forEach(function(anexo) {
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'anexos_existentes_modificados[' + anexo.index + ']';
                hiddenInput.value = anexo.titulo;
                document.getElementById('anamneseForm').appendChild(hiddenInput);
            });

            // Adicionar anexos removidos
            anexosExistentesRemovidos.forEach(function(index) {
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'anexos_existentes_removidos[]';
                hiddenInput.value = index;
                document.getElementById('anamneseForm').appendChild(hiddenInput);
            });
        }
        
        if (!valid) {
            e.preventDefault();
        }
    });

    // Funcionalidade para abrir modal de imagem
    function setupImageModal() {
        // Adicionar event listener para todas as imagens de preview
        document.addEventListener('click', function(e) {
            if (e.target.matches('.image-preview img')) {
                const imageSrc = e.target.src;
                const modalImage = document.getElementById('modalImage');
                const modalTitle = document.getElementById('imageModalLabel');
                const imageModal = new bootstrap.Modal(document.getElementById('imageModal'));
                
                // Tentar encontrar o título da imagem
                const anexoItem = e.target.closest('.anexo-item');
                let titulo = 'Visualizar Imagem';
                
                if (anexoItem) {
                    const tituloInput = anexoItem.querySelector('input[type="text"]');
                    if (tituloInput && tituloInput.value.trim()) {
                        titulo = tituloInput.value.trim();
                    }
                }
                
                modalImage.src = imageSrc;
                modalTitle.textContent = titulo;
                imageModal.show();
            }
        });
    }

    // Inicializar modal de imagem
    setupImageModal();
});


</script>

<style>
.anexo-item {
    background-color: #f8f9fa;
    border: 2px dashed #dee2e6;
    transition: all 0.3s ease;
}

.anexo-item:hover {
    border-color: #007bff;
    background-color: #e3f2fd;
}

.image-preview img {
    max-width: 100%;
    height: auto;
    border-radius: 4px;
}

.anexo-item .row {
    min-height: 120px;
}

.anexo-item .col-md-4 {
    display: flex;
    flex-direction: column;
}

.anexo-item .image-preview {
    flex-grow: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 80px;
    border: 1px dashed #dee2e6;
    border-radius: 4px;
    background-color: #f8f9fa;
    position: relative;
}

.anexo-item .image-preview::after {
    content: '\f065';
    font-family: 'Font Awesome 5 Free';
    font-weight: 900;
    position: absolute;
    top: 5px;
    right: 5px;
    background: rgba(0, 0, 0, 0.7);
    color: white;
    padding: 4px 6px;
    border-radius: 3px;
    font-size: 12px;
    opacity: 0;
    transition: opacity 0.2s ease;
    pointer-events: none;
}

.anexo-item .image-preview:hover::after {
    opacity: 1;
}

#adicionar-anexo {
    background-color: #e3f2fd;
    border: 2px dashed #2196f3;
    color: #1976d2;
    transition: all 0.3s ease;
}

#adicionar-anexo:hover {
    background-color: #bbdefb;
    border-color: #1976d2;
    transform: translateY(-2px);
}

.image-preview img {
    cursor: pointer;
    transition: transform 0.2s ease;
}

.image-preview img:hover {
    transform: scale(1.05);
}

#imageModal .modal-dialog {
    max-width: 90vw;
    max-height: 90vh;
}

#imageModal .modal-body {
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
}

#imageModal img {
    max-width: 100%;
    max-height: 80vh;
    object-fit: contain;
}
</style>

<!-- Modal para exibir imagem em tamanho grande -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">Visualizar Imagem</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <img id="modalImage" src="" alt="Imagem ampliada" class="img-fluid">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\projetos\susatende\resources\views/paciente/consultas/pre-consulta.blade.php ENDPATH**/ ?>