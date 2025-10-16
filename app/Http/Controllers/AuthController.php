<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Paciente;
use App\Models\Profissional;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AuthController extends Controller
{
    /**
     * Exibe a tela de login
     */
    public function showLogin()
    {
        // Se o usuário já estiver logado, redireciona para o painel apropriado
        if (Auth::check()) {
            $user = Auth::user();
            
            if ($user->isPaciente()) {
                return redirect()->route('paciente.painel');
            } elseif ($user->isProfissional()) {
                return redirect()->route('profissional.painel');
            } elseif ($user->isAdministrador()) {
                return redirect()->route('admin.painel');
            }
        }
        
        return view('auth.login');
    }

    /**
     * Processa o login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'O e-mail é obrigatório.',
            'email.email' => 'Digite um endereço de e-mail válido.',
            'password.required' => 'A senha é obrigatória.',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            
            // Verifica se o email foi confirmado
            if (!$user->email_verified_at) {
                Auth::logout(); // Faz logout do usuário
                return redirect()->route('verification.notice')
                    ->withErrors(['email' => 'Você precisa verificar seu e-mail antes de fazer login.'])
                    ->withInput(['email' => $request->email]);
            }
            
            $request->session()->regenerate();
            
            // Redireciona baseado no tipo de usuário
            if ($user->isPaciente()) {
                return redirect()->route('paciente.painel');
            } elseif ($user->isProfissional()) {
                return redirect()->route('profissional.painel');
            } elseif ($user->isAdministrador()) {
                return redirect()->route('admin.painel');
            } else {
                return redirect()->route('login');
            }
        }

        return back()->withErrors([
            'email' => 'As credenciais fornecidas não conferem com nossos registros.',
        ])->onlyInput('email');
    }

    /**
     * Exibe a tela de cadastro de paciente
     */
    public function showRegister()
    {
        // Se o usuário já estiver logado, redireciona para o painel apropriado
        if (Auth::check()) {
            $user = Auth::user();
            
            if ($user->isPaciente()) {
                return redirect()->route('paciente.painel');
            } elseif ($user->isProfissional()) {
                return redirect()->route('profissional.painel');
            } elseif ($user->isAdministrador()) {
                return redirect()->route('admin.painel');
            }
        }
        
        return view('auth.register');
    }

    /**
     * Processa o cadastro de paciente
     */
    public function register(Request $request)
    {
        // Processa o CPF removendo formatação para validação
        $cpfProcessed = preg_replace('/[^0-9]/', '', $request->cpf);
        $request->merge(['cpf_processed' => $cpfProcessed]);
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'cpf' => 'required|string|size:14',
            'cpf_processed' => 'required|string|size:11|unique:users,cpf',
            'phone' => 'nullable|string|max:15',
            'birth_date' => 'required|date|before:today',
            'cns' => 'nullable|string|size:18|regex:/^[0-9]{3}\s[0-9]{4}\s[0-9]{4}\s[0-9]{4}$/|unique:pacientes',
            'cep' => 'nullable|string|size:9|regex:/^[0-9]{5}-[0-9]{3}$/',
            'aceitar_termos' => 'required|accepted',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required' => 'O nome completo é obrigatório.',
            'name.string' => 'O nome deve ser um texto válido.',
            'name.max' => 'O nome não pode ter mais de 255 caracteres.',
            'email.required' => 'O e-mail é obrigatório.',
            'email.email' => 'Digite um endereço de e-mail válido.',
            'email.unique' => 'Este e-mail já está sendo usado por outro usuário.',
            'cpf.required' => 'O CPF é obrigatório.',
            'cpf.size' => 'O CPF deve ter exatamente 14 caracteres (formato: 000.000.000-00).',
            'cpf_processed.size' => 'O CPF deve ter exatamente 11 dígitos.',
            'cpf_processed.unique' => 'Este CPF já está cadastrado no sistema.',
            'phone.max' => 'O telefone não pode ter mais de 15 caracteres.',
            'birth_date.required' => 'A data de nascimento é obrigatória.',
            'birth_date.date' => 'Digite uma data de nascimento válida.',
            'birth_date.before' => 'A data de nascimento deve ser anterior à data atual.',
            'cns.size' => 'O CNS deve ter exatamente 15 dígitos no formato: 000 0000 0000 0000.',
            'cns.regex' => 'O CNS deve estar no formato: 000 0000 0000 0000.',
            'cns.unique' => 'Este CNS já está cadastrado no sistema.',
            'cep.size' => 'O CEP deve ter exatamente 9 caracteres (formato: 00000-000).',
            'cep.regex' => 'O CEP deve estar no formato: 00000-000.',
            'aceitar_termos.required' => 'Você deve aceitar os termos de uso para continuar.',
            'aceitar_termos.accepted' => 'Você deve aceitar os termos de uso para continuar.',
            'password.required' => 'A senha é obrigatória.',
            'password.min' => 'A senha deve ter pelo menos 8 caracteres.',
            'password.confirmed' => 'A confirmação da senha não confere.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = null;
        
        DB::transaction(function () use ($request, &$user) {
            // Cria o usuário básico (sem email_verified_at)
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'user_type' => 'paciente',
                'cpf' => $request->cpf,
                'phone' => $request->phone,
                'birth_date' => $request->birth_date,
                'email_verified_at' => null, // Email não verificado inicialmente
            ]);

            // Cria o perfil de paciente
            Paciente::create([
                'user_id' => $user->id,
                'cns' => $request->cns,
                'cep' => $request->cep,
            ]);
        });

        // Envia email de verificação
        $this->sendVerificationEmail($user);

        return redirect()->route('verification.notice')
            ->with('status', 'Cadastro realizado com sucesso! Verifique seu e-mail para ativar sua conta.');
    
    }

    /**
     * Faz logout do usuário
     */
    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login');
    }

    /**
     * Exibe o formulário de recuperação de senha
     */
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    /**
     * Envia o link de recuperação de senha
     */
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ], [
            'email.required' => 'O e-mail é obrigatório.',
            'email.email' => 'Digite um endereço de e-mail válido.',
            'email.exists' => 'Este e-mail não está cadastrado no sistema.'
        ]);

        // Remove tokens antigos para este e-mail
        DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->delete();

        // Gera um novo token
        $token = Str::random(60);

        // Salva o token no banco
        DB::table('password_reset_tokens')->insert([
            'email' => $request->email,
            'token' => Hash::make($token),
            'created_at' => Carbon::now()
        ]);

        // Envia o e-mail de recuperação
        try {
            Mail::send('emails.password-reset', ['token' => $token], function($message) use ($request) {
                $message->to($request->email);
                $message->subject('Recuperação de Senha - SUS Atende');
            });
        } catch (\Exception $e) {
            // Se houver erro no envio do e-mail, ainda assim mostra sucesso por segurança
            // mas registra o erro no log
            \Log::error('Erro ao enviar e-mail de recuperação: ' . $e->getMessage());
        }

        return back()->with('status', 'Link de recuperação enviado para seu e-mail!');
    }

    /**
     * Exibe o formulário de redefinição de senha
     */
    public function showResetPassword($token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    /**
     * Processa a redefinição de senha
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:8|confirmed'
        ], [
            'token.required' => 'Token inválido.',
            'email.required' => 'O e-mail é obrigatório.',
            'email.email' => 'Digite um endereço de e-mail válido.',
            'email.exists' => 'Este e-mail não está cadastrado no sistema.',
            'password.required' => 'A senha é obrigatória.',
            'password.min' => 'A senha deve ter pelo menos 8 caracteres.',
            'password.confirmed' => 'A confirmação da senha não confere.'
        ]);

        // Verifica se o token existe e é válido (não expirado - 60 minutos)
        $passwordReset = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('created_at', '>=', Carbon::now()->subMinutes(60))
            ->first();

        if (!$passwordReset || !Hash::check($request->token, $passwordReset->token)) {
            return back()->withErrors(['email' => 'Token inválido ou expirado.']);
        }

        // Atualiza a senha do usuário
        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        // Remove o token usado
        DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->delete();

        return redirect()->route('login')->with('status', 'Senha redefinida com sucesso!');
    }

    /**
     * Verifica o email do usuário através do token
     */
    public function verifyEmail($token)
    {
        // Busca o token na tabela de verificações
        $verification = DB::table('email_verifications')
            ->where('token', $token)
            ->where('created_at', '>=', Carbon::now()->subHours(24)) // Token válido por 24 horas
            ->first();

        if (!$verification) {
            return redirect()->route('login')->withErrors(['email' => 'Token de verificação inválido ou expirado.']);
        }

        // Atualiza o usuário como verificado
        $user = User::where('email', $verification->email)->first();
        if ($user) {
            $user->email_verified_at = Carbon::now();
            $user->save();

            // Remove o token usado
            DB::table('email_verifications')
                ->where('token', $token)
                ->delete();

            return redirect()->route('login')->with('status', 'E-mail verificado com sucesso! Você já pode fazer login.');
        }

        return redirect()->route('login')->withErrors(['email' => 'Usuário não encontrado.']);
    }

    /**
     * Exibe a página de aviso de verificação de email
     */
    public function showVerificationNotice()
    {
        return view('auth.verify-email');
    }

    /**
     * Reenvia o email de verificação
     */
    public function resendVerificationEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ], [
            'email.required' => 'O e-mail é obrigatório.',
            'email.email' => 'Digite um endereço de e-mail válido.',
            'email.exists' => 'Este e-mail não está cadastrado no sistema.'
        ]);

        $user = User::where('email', $request->email)->first();

        // Verifica se o email já foi verificado
        if ($user->email_verified_at) {
            return back()->with('status', 'Este e-mail já foi verificado.');
        }

        // Remove tokens antigos
        DB::table('email_verifications')
            ->where('email', $request->email)
            ->delete();

        // Gera novo token
        $token = Str::random(60);

        // Salva o token
        DB::table('email_verifications')->insert([
            'email' => $request->email,
            'token' => $token,
            'created_at' => Carbon::now()
        ]);

        // Envia o email
        try {
            Mail::send('emails.email-verification', [
                'user' => $user,
                'verificationUrl' => route('verification.verify', $token)
            ], function ($message) use ($user) {
                $message->to($user->email, $user->name)
                        ->subject('Confirme seu endereço de e-mail - ' . config('app.name'));
            });

            return back()->with('status', 'Link de verificação reenviado com sucesso!');
        } catch (\Exception $e) {
            \Log::error('Erro ao enviar email de verificação: ' . $e->getMessage());
            return back()->withErrors(['email' => 'Erro ao enviar e-mail. Tente novamente mais tarde.']);
        }
    }

    /**
     * Envia email de verificação para um usuário
     */
    private function sendVerificationEmail($user)
    {
        // Remove tokens antigos
        DB::table('email_verifications')
            ->where('email', $user->email)
            ->delete();

        // Gera novo token
        $token = Str::random(60);

        // Salva o token
        DB::table('email_verifications')->insert([
            'email' => $user->email,
            'token' => $token,
            'created_at' => Carbon::now()
        ]);

        // Envia o email
        try {
            Mail::send('emails.email-verification', [
                'user' => $user,
                'verificationUrl' => route('verification.verify', $token)
            ], function ($message) use ($user) {
                $message->to($user->email, $user->name)
                        ->subject('Confirme seu endereço de e-mail - ' . config('app.name'));
            });
        } catch (\Exception $e) {
            \Log::error('Erro ao enviar email de verificação: ' . $e->getMessage());
        }
    }
}
