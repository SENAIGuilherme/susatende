<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\EspecialidadeController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\ProfissionalController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\ConsultaController;
use App\Http\Controllers\NotificacaoController;
use App\Http\Controllers\BloqueioAgendaController;
use App\Http\Controllers\AnamneseController;
use App\Http\Controllers\PrescricaoController;
use App\Http\Controllers\ExameController;
use App\Http\Controllers\Shared\UserInformationController;
use App\Http\Controllers\InviteController;

// Rota inicial - página home
Route::get('/', function () {
    return view('home');
})->name('home');

// Rota welcome (compatibilidade com layout)
Route::get('/welcome', function () {
    return view('home');
})->name('welcome');

// Rotas de autentica��o
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rotas de recupera��o de senha
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// Rotas de verifica��o de email
Route::get('/email/verify/{token}', [AuthController::class, 'verifyEmail'])->name('verification.verify');
Route::get('/email/verification-notice', [AuthController::class, 'showVerificationNotice'])->name('verification.notice');
Route::post('/email/verification-notification', [AuthController::class, 'resendVerificationEmail'])->name('verification.send');


// Rota temporária para teste - limpar anexos
Route::get('/test/limpar-anexos/{consultaId}', function($consultaId) {
    $anamnese = \App\Models\Anamnese::where('consulta_id', $consultaId)->first();
    if ($anamnese) {
        $anamnese->update(['anexos_imagens' => null]);
        return "Anexos limpos da consulta {$consultaId}";
    }
    return "Anamnese não encontrada para consulta {$consultaId}";
})->middleware('auth');

// Rotas de Notifica��es (dispon�veis para todos os usu�rios autenticados)
Route::middleware('auth')->group(function () {
    Route::get('/notificacoes', [NotificacaoController::class, 'index'])->name('notificacoes.index');
    Route::patch('/notificacoes/{id}/marcar-como-lida', [NotificacaoController::class, 'marcarComoLida'])->name('notificacoes.marcar-como-lida');
    Route::patch('/notificacoes/{id}/marcar-como-nao-lida', [NotificacaoController::class, 'marcarComoNaoLida'])->name('notificacoes.marcar-como-nao-lida');
    Route::patch('/notificacoes/marcar-todas-como-lidas', [NotificacaoController::class, 'marcarTodasComoLidas'])->name('notificacoes.marcar-todas-como-lidas');
    Route::delete('/notificacoes/{id}', [NotificacaoController::class, 'destroy'])->name('notificacoes.destroy');
    Route::get('/notificacoes/contar-nao-lidas', [NotificacaoController::class, 'contarNaoLidas'])->name('notificacoes.contar-nao-lidas');
    Route::get('/notificacoes/recentes', [NotificacaoController::class, 'recentes'])->name('notificacoes.recentes');
    
    // Rota compartilhada para informa��es do usu�rio
    Route::get('/profile', [UserInformationController::class, 'show'])->name('profile');
});

// Rotas do Administrador
Route::prefix('admin')->name('admin.')->middleware(['auth', 'check.user.type:administrador'])->group(function () {
    Route::get('/painel', [AdminController::class, 'painel'])->name('painel');
    Route::get('/profissionais/create', [AdminController::class, 'showCreateProfissional'])->name('profissionais.create');
    Route::post('/profissionais', [AdminController::class, 'createProfissional'])->name('profissionais.store');
    Route::get('/profissionais', [AdminController::class, 'listProfissionais'])->name('profissionais.index');
    Route::get('/admins/create', [AdminController::class, 'showCreateAdmin'])->name('admins.create');
    Route::post('/admins', [AdminController::class, 'createAdmin'])->name('admins.store');
    Route::get('/admins', [AdminController::class, 'listAdmins'])->name('admins.index');
    Route::get('/admins/{id}/edit', [AdminController::class, 'editAdmin'])->name('admins.edit');
    Route::put('/admins/{id}', [AdminController::class, 'updateAdmin'])->name('admins.update');
    Route::delete('/admins/{id}', [AdminController::class, 'destroyAdmin'])->name('admins.destroy');

    // Rotas para profissionais
    Route::get('/profissionais/{id}/edit', [AdminController::class, 'editProfissional'])->name('profissionais.edit');
    Route::put('/profissionais/{id}', [AdminController::class, 'updateProfissional'])->name('profissionais.update');
    Route::delete('/profissionais/{id}', [AdminController::class, 'destroyProfissional'])->name('profissionais.destroy');

    // Rotas para pacientes
    Route::get('/pacientes/{id}/edit', [AdminController::class, 'editPaciente'])->name('pacientes.edit');
    Route::put('/pacientes/{id}', [AdminController::class, 'updatePaciente'])->name('pacientes.update');
    Route::delete('/pacientes/{id}', [AdminController::class, 'destroyPaciente'])->name('pacientes.destroy');
    Route::get('/pacientes', [AdminController::class, 'listPacientes'])->name('pacientes.index');

    // Rotas para especialidades
    Route::resource('especialidades', EspecialidadeController::class);

    // Rotas para agenda
    Route::resource('agenda', AgendaController::class);
    Route::patch('/agenda/{agenda}/toggle-status', [AgendaController::class, 'toggleStatus'])->name('agenda.toggle-status');
    Route::get('/agenda/profissional/{profissional}', [AgendaController::class, 'byProfissional'])->name('agenda.by-profissional');

    // Rotas para bloqueios de agenda (Admin)
    Route::prefix('bloqueios')->name('bloqueios.')->group(function () {
        Route::get('/', [BloqueioAgendaController::class, 'adminIndex'])->name('index');
        Route::get('/{id}', [BloqueioAgendaController::class, 'adminShow'])->name('show');
        Route::patch('/{id}/aprovar', [BloqueioAgendaController::class, 'aprovar'])->name('aprovar');
        Route::patch('/{id}/negar', [BloqueioAgendaController::class, 'negar'])->name('negar');
        Route::get('/relatorio/geral', [BloqueioAgendaController::class, 'relatorio'])->name('relatorio');
    });

    Route::get('/profile/edit', [AdminController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');
});

// Rotas do Profissional
Route::prefix('profissional')->name('profissional.')->middleware(['auth', 'check.user.type:profissional'])->group(function () {
    Route::get('/painel', [ProfissionalController::class, 'painel'])->name('painel');
    Route::get('/profile/edit', [ProfissionalController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [ProfissionalController::class, 'updateProfile'])->name('profile.update');
    Route::get('/agenda', [ProfissionalController::class, 'agenda'])->name('agenda');
    Route::get('/consultas', [ProfissionalController::class, 'consultas'])->name('consultas');
    Route::get('/consultas/{consulta}/detalhes', [ProfissionalController::class, 'detalhesConsulta'])->name('consultas.detalhes');
    Route::get('/consultas/{consulta}/videochamada', [ConsultaController::class, 'videochamada'])->name('consultas.videochamada');
    Route::put('/consultas/{consulta}/concluir', [ProfissionalController::class, 'concluirConsulta'])->name('concluir-consulta');

    // Rotas para prescri��es
    Route::post('/prescricoes', [PrescricaoController::class, 'store'])->name('prescricoes.store');

    // Rotas para exames
    Route::post('/exames', [ExameController::class, 'store'])->name('exames.store');

    // Rotas para agendamento de retorno
    Route::get('/api/horarios-disponiveis-profissional', [ConsultaController::class, 'apiHorariosDisponiveisProfissional'])->name('api.horarios-disponiveis-profissional');
    Route::post('/agendar-retorno', [ConsultaController::class, 'agendarRetorno'])->name('agendar-retorno');
    Route::post('/consultas/{consulta}/gerar-resumo', [ConsultaController::class, 'gerarResumoIA'])->name('consultas.gerar-resumo');
    
    // Rotas para SOAP
    Route::get('/consultas/{consulta}/soap', [ProfissionalController::class, 'carregarSOAP'])->name('consultas.soap.carregar');
    Route::post('/consultas/{consulta}/soap', [ProfissionalController::class, 'salvarSOAP'])->name('consultas.soap.salvar');

    // Rotas para bloqueios de agenda (Profissional)
    Route::prefix('bloqueios')->name('bloqueios.')->group(function () {
        Route::get('/', [BloqueioAgendaController::class, 'index'])->name('index');
        Route::get('/create', [BloqueioAgendaController::class, 'create'])->name('create');
        Route::post('/', [BloqueioAgendaController::class, 'store'])->name('store');
        Route::get('/{id}', [BloqueioAgendaController::class, 'show'])->name('show');
        Route::delete('/{id}/cancelar', [BloqueioAgendaController::class, 'cancelar'])->name('cancelar');
    });

    // Rotas do chat de anexos para profissionais
    Route::prefix('consultas')->name('consultas.')->group(function () {
        Route::get('/{consulta}/chat-anexos', [App\Http\Controllers\ChatAnexoController::class, 'index'])->name('chat-anexos.index');
        Route::post('/{consulta}/chat-anexos', [App\Http\Controllers\ChatAnexoController::class, 'store'])->name('chat-anexos.store');
        Route::delete('/chat-anexos/{anexo}', [App\Http\Controllers\ChatAnexoController::class, 'destroy'])->name('chat-anexos.destroy');
    });
});



// Rota tempor�ria para testar API sem autentica��o
Route::get('/api/test-horarios', function() {
    return response()->json([
        'success' => true,
        'horarios' => [
            ['inicio' => '09:00', 'fim' => '09:30'],
            ['inicio' => '10:00', 'fim' => '10:30'],
            ['inicio' => '14:00', 'fim' => '14:30']
        ]
    ]);
});



// API Routes para verifica��o de bloqueios
Route::middleware('auth')->group(function () {
    Route::post('/api/bloqueios/verificar', [BloqueioAgendaController::class, 'verificarBloqueio'])->name('api.bloqueios.verificar');
    Route::get('/api/retornos-agendados/{pacienteId}/{profissionalId}', [ConsultaController::class, 'apiRetornosAgendados'])->name('api.retornos-agendados');
});

// Rotas do Paciente
Route::prefix('paciente')->name('paciente.')->middleware(['auth', 'check.user.type:paciente'])->group(function () {
    Route::get('/painel', [PacienteController::class, 'painel'])->name('painel');
    Route::get('/profile/edit', [PacienteController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [PacienteController::class, 'updateProfile'])->name('profile.update');
    Route::get('/search-professionals', [PacienteController::class, 'searchProfessionals'])->name('search-professionals');
    Route::get('/search-results', [PacienteController::class, 'searchResults'])->name('search-results');
    Route::get('/historico-clinico', [PacienteController::class, 'historicoClinico'])->name('historico-clinico');
    Route::get('/exames', [PacienteController::class, 'exames'])->name('exames');
    Route::get('/prescricoes', [PacienteController::class, 'prescricoes'])->name('prescricoes');


    // Rotas do sistema de consultas
    Route::prefix('consultas')->name('consultas.')->group(function () {
        Route::get('/historico', [ConsultaController::class, 'historico'])->name('historico');
        
        // Interface de agendamento
        Route::get('/agendar', [ConsultaController::class, 'agendarUnificado'])->name('agendar');
        
        // APIs para carregamento din�mico
        Route::get('/api/dias-disponiveis', [ConsultaController::class, 'apiDiasDisponiveis'])->name('api.dias-disponiveis');
        Route::get('/api/horarios-disponiveis', [ConsultaController::class, 'apiHorariosDisponiveis'])->name('api.horarios-disponiveis');
        Route::get('/api/profissionais-disponiveis', [ConsultaController::class, 'apiProfissionaisDisponiveis'])->name('api.profissionais-disponiveis');
        
        Route::post('/agendar', [ConsultaController::class, 'store'])->name('store');
        Route::get('/sucesso/{consulta}', [ConsultaController::class, 'sucesso'])->name('sucesso');
        Route::get('/{consulta}/videochamada', [ConsultaController::class, 'videochamada'])->name('videochamada');
        
        // Rotas da anamnese
        Route::get('/{consulta}/pre-consulta', [AnamneseController::class, 'preConsulta'])->name('pre-consulta');
        Route::post('/{consulta}/anamnese', [AnamneseController::class, 'salvarAnamnese'])->name('anamnese.salvar');
        
        // Rotas para sistema de QR Code e upload de imagens
        Route::get('/{consulta}/qr-code', [AnamneseController::class, 'gerarQRCode'])->name('qr-code');
        Route::post('/gerar-qr', [AnamneseController::class, 'gerarQRCodeAjax'])->name('gerar-qr');
        Route::get('/{consulta}/verificar-novas-imagens', [AnamneseController::class, 'verificarNovasImagens'])->name('verificar-novas-imagens');
        Route::get('/{consulta}/anexos-recentes', [AnamneseController::class, 'verificarNovasImagens'])->name('anexos-recentes');
        Route::post('/{consulta}/upload-imagem-ajax', [AnamneseController::class, 'uploadImagemAjax'])->name('upload-imagem-ajax');
        
        // Rotas do chat de anexos para pacientes
        Route::get('/{consulta}/chat-anexos', [App\Http\Controllers\ChatAnexoController::class, 'indexPaciente'])->name('chat-anexos.index');
        Route::post('/{consulta}/chat-anexos', [App\Http\Controllers\ChatAnexoController::class, 'storePaciente'])->name('chat-anexos.store');
        Route::delete('/chat-anexos/{anexo}', [App\Http\Controllers\ChatAnexoController::class, 'destroyPaciente'])->name('chat-anexos.destroy');
        

    });
    
    // Rotas de download de anexos para pacientes (fora do grupo de consultas)
    Route::get('/chat-anexos/{anexo}/download', [App\Http\Controllers\ChatAnexoController::class, 'downloadPaciente'])->name('chat-anexos.download');
});

// Rotas de anexos do chat (fora do grupo de consultas)
Route::get('/chat-anexos/{anexo}/download', [App\Http\Controllers\ChatAnexoController::class, 'download'])->name('chat-anexos.download')->middleware('auth');
Route::get('/chat-anexos/{anexo}/view', [App\Http\Controllers\ChatAnexoController::class, 'view'])->name('chat-anexos.view')->middleware('auth');

// Rotas da anamnese para profissionais
Route::middleware(['auth', 'check.user.type:profissional'])->group(function () {
    Route::get('/anamnese/{anamnese}/visualizar', [AnamneseController::class, 'visualizar'])->name('anamnese.visualizar');
    Route::post('/anamnese/salvar-profissional', [AnamneseController::class, 'salvarAnamneseProfissional'])->name('anamnese.salvar-profissional');
});

// Rotas públicas para captura de imagens via mobile (QR Code)
Route::get('/mobile/captura-imagem/{token}', [AnamneseController::class, 'mobileCaptura'])->name('mobile.captura');
Route::post('/mobile/upload-imagem/{token}', [AnamneseController::class, 'mobileUpload'])->name('mobile.upload');

// Rotas do sistema de convites
Route::prefix('invite')->name('invite.')->group(function () {
    // Rotas públicas (não requerem autenticação)
    Route::get('/register/{token}', [InviteController::class, 'showRegisterForm'])->name('register');
    Route::post('/register/{token}', [InviteController::class, 'processRegistration'])->name('process');
    
    // Rotas administrativas (requerem autenticação de admin)
    Route::middleware(['auth', 'check.user.type:administrador'])->group(function () {
        // Geração de convites para profissionais
        Route::get('/generate/professional', [InviteController::class, 'showGenerateProfessional'])->name('generate.professional');
        Route::post('/generate/professional', [InviteController::class, 'generateProfissionalInvite'])->name('store.professional');
        
        // Gerar convite para administrador
        Route::get('/generate/admin', [InviteController::class, 'showGenerateAdmin'])->name('generate.admin');
        Route::post('/generate/admin', [InviteController::class, 'generateAdminInvite'])->name('store.admin');
        
        // Cancelamento de convites
        Route::delete('/cancel/{token}', [InviteController::class, 'cancelInvite'])->name('cancel');
        
        // Listagem de convites pendentes
        Route::get('/pending', [InviteController::class, 'listPendingInvites'])->name('pending');
    });
});


