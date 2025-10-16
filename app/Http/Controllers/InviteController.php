<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\InviteToken;
use App\Models\User;
use App\Models\Profissional;
use App\Models\Especialidade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;

class InviteController extends Controller
{
    /**
     * Exibe o formulário para gerar convite de profissional
     */
    public function showGenerateProfessional()
    {
        $pendingInvites = InviteToken::where('user_type', 'profissional')
            ->where('used', false)
            ->where('expires_at', '>', now())
            ->with('creator')
            ->orderBy('created_at', 'desc')
            ->get();

        $especialidades = Especialidade::where('ativo', true)->orderBy('nome')->get();

        return view('admin.invites.generate-professional', compact('pendingInvites', 'especialidades'));
    }

    /**
     * Exibe o formulário para gerar convite de administrador
     */
    public function showGenerateAdmin()
    {
        $pendingInvites = InviteToken::where('user_type', 'administrador')
            ->where('used', false)
            ->where('expires_at', '>', now())
            ->with('creator')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.invites.generate-admin', compact('pendingInvites'));
    }

    /**
     * Gera um link de convite para profissional
     */
    public function generateProfissionalInvite(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email|max:255|unique:users',
            'name' => 'nullable|string|max:255',
            'especialidade_id' => 'nullable|exists:especialidades,id',
            'expires_hours' => 'nullable|integer|min:1',
        ], [
            'email.required' => 'O e-mail é obrigatório.',
            'email.email' => 'Digite um endereço de e-mail válido.',
            'email.unique' => 'Este e-mail já está sendo usado por outro usuário.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'especialidade_id' => $request->especialidade_id,
        ];

        $expiresInHours = $request->expires_hours ?? 168; // 7 dias por padrão
        
        $invite = InviteToken::createInvite(
            $request->email,
            'profissional',
            $userData,
            Auth::id(),
            $expiresInHours
        );

        $inviteLink = route('invite.register', ['token' => $invite->token]);

        // Buscar nome da especialidade se fornecida
        $especialidadeNome = null;
        if ($request->especialidade_id) {
            $especialidade = Especialidade::find($request->especialidade_id);
            $especialidadeNome = $especialidade ? $especialidade->nome : null;
        }

        // Enviar e-mail de convite
        try {
            Mail::send('emails.invite', [
                'inviteLink' => $inviteLink,
                'email' => $request->email,
                'userName' => $request->name,
                'userType' => 'profissional',
                'especialidade' => $especialidadeNome,
                'expiresAt' => $invite->expires_at->format('d/m/Y H:i')
            ], function($message) use ($request) {
                $message->to($request->email)
                        ->subject('Convite para cadastro - ' . config('app.name'));
            });

            return back()->with('success', 'Link de convite gerado e enviado por e-mail com sucesso!')
                        ->with('invite_link', $inviteLink)
                        ->with('invite_email', $request->email);
        } catch (\Exception $e) {
            return back()->with('warning', 'Link de convite gerado com sucesso, mas houve um erro ao enviar o e-mail. Link: ' . $inviteLink)
                        ->with('invite_link', $inviteLink)
                        ->with('invite_email', $request->email)
                        ->with('email_error', 'Erro no envio: ' . $e->getMessage());
        }
    }

    /**
     * Gera um link de convite para administrador
     */
    public function generateAdminInvite(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
        ], [
            'name.required' => 'O nome completo é obrigatório.',
            'email.required' => 'O e-mail é obrigatório.',
            'email.email' => 'Digite um endereço de e-mail válido.',
            'email.unique' => 'Este e-mail já está sendo usado por outro usuário.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        $invite = InviteToken::createInvite(
            $request->email,
            'administrador',
            $userData,
            Auth::id()
        );

        $inviteLink = route('invite.register', ['token' => $invite->token]);

        // Enviar e-mail de convite
        try {
            Mail::send('emails.invite', [
                'inviteLink' => $inviteLink,
                'email' => $request->email,
                'userName' => $request->name,
                'userType' => 'administrador',
                'expiresAt' => $invite->expires_at->format('d/m/Y H:i')
            ], function($message) use ($request) {
                $message->to($request->email)
                        ->subject('Convite para cadastro - ' . config('app.name'));
            });

            return back()->with('success', 'Link de convite gerado e enviado por e-mail com sucesso!')
                        ->with('invite_link', $inviteLink)
                        ->with('invite_email', $request->email);
        } catch (\Exception $e) {
            return back()->with('warning', 'Link de convite gerado com sucesso, mas houve um erro ao enviar o e-mail. Link: ' . $inviteLink)
                        ->with('invite_link', $inviteLink)
                        ->with('invite_email', $request->email)
                        ->with('email_error', 'Erro no envio: ' . $e->getMessage());
        }
    }

    /**
     * Exibe o formulário de cadastro via convite
     */
    public function showRegisterForm($token)
    {
        $invite = InviteToken::findValidToken($token);

        if (!$invite) {
            return redirect()->route('home')->with('error', 'Link de convite inválido ou expirado.');
        }

        $userData = $invite->user_data;
        $especialidades = [];

        if ($invite->user_type === 'profissional') {
            $especialidades = Especialidade::where('ativo', true)->orderBy('nome')->get();
        }

        return view('auth.invite-register', compact('invite', 'userData', 'especialidades'));
    }

    /**
     * Processa o cadastro via convite
     */
    public function processRegister(Request $request, $token)
    {
        $invite = InviteToken::findValidToken($token);

        if (!$invite) {
            return redirect()->route('home')->with('error', 'Link de convite inválido ou expirado.');
        }

        $rules = [
            'password' => ['required', 'confirmed', Password::min(8)],
        ];

        $messages = [
            'password.required' => 'A senha é obrigatória.',
            'password.confirmed' => 'A confirmação da senha não confere.',
            'password.min' => 'A senha deve ter pelo menos 8 caracteres.',
        ];

        // Validações específicas por tipo de usuário
        if ($invite->user_type === 'profissional') {
            $rules['name'] = 'required|string|max:255';
            $rules['cpf'] = ['required', 'string', function ($attribute, $value, $fail) {
                $cpf = preg_replace('/[^0-9]/', '', $value);
                if (strlen($cpf) !== 11) {
                    $fail('O CPF deve ter exatamente 11 dígitos.');
                }
            }, 'unique:users,cpf'];
            $rules['phone'] = 'nullable|string|max:15';
            $rules['birth_date'] = 'nullable|date|before:today';
            $rules['especialidade_id'] = 'nullable|exists:especialidades,id';

            $messages['name.required'] = 'O nome completo é obrigatório.';
            $messages['cpf.required'] = 'O CPF é obrigatório.';
            $messages['cpf.unique'] = 'Este CPF já está cadastrado no sistema.';
        } else {
            $rules['name'] = 'required|string|max:255';
            $messages['name.required'] = 'O nome completo é obrigatório.';
        }

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        DB::transaction(function () use ($request, $invite) {
            // Criar o usuário
            $userData = [
                'name' => $request->name ?? $invite->user_data['name'],
                'email' => $invite->email,
                'password' => Hash::make($request->password),
                'user_type' => $invite->user_type,
                'email_verified_at' => now(),
            ];

            if ($invite->user_type === 'profissional') {
                $userData['cpf'] = $request->cpf ?? $invite->user_data['cpf'];
                $userData['phone'] = $request->phone ?? $invite->user_data['phone'];
                $userData['birth_date'] = $request->birth_date ?? $invite->user_data['birth_date'];
            }

            $user = User::create($userData);

            // Criar registro específico do tipo de usuário
            if ($invite->user_type === 'profissional') {
                Profissional::create([
                    'user_id' => $user->id,
                    'especialidade_id' => $request->especialidade_id ?? $invite->user_data['especialidade_id'],
                ]);
            }

            // Marcar o convite como usado
            $invite->markAsUsed();
        });

        return redirect()->route('login')->with('success', 'Conta criada com sucesso! Você já pode fazer login.');
    }

    /**
     * Lista os convites pendentes (para administradores)
     */
    public function listInvites()
    {
        $invites = InviteToken::with('creator')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.invites.index', compact('invites'));
    }

    /**
     * Cancela um convite
     */
    public function cancelInvite($id)
    {
        $invite = InviteToken::findOrFail($id);
        
        if ($invite->used) {
            return back()->with('error', 'Este convite já foi utilizado e não pode ser cancelado.');
        }

        $invite->update(['used' => true, 'used_at' => now()]);

        return back()->with('success', 'Convite cancelado com sucesso.');
    }
}
