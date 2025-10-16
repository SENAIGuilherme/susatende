<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Paciente;
use App\Models\Profissional;
use App\Models\Especialidade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class AdminController extends Controller
{


    /**
     * Exibe o painel unificado do administrador
     */
    public function painel()
    {
        $totalUsers = User::count();
        $totalPacientes = Paciente::count();
        $totalProfissionais = Profissional::count();
        $totalAdmins = User::whereDoesntHave('paciente')
                          ->whereDoesntHave('profissional')
                          ->count();

        return view('shared.painel', compact(
            'totalUsers',
            'totalPacientes', 
            'totalProfissionais',
            'totalAdmins'
        ))->with('userType', 'admin');
    }

    /**
     * Exibe a tela de cadastro de profissionais
     */
    public function showCreateProfissional()
    {
        $especialidades = Especialidade::where('ativo', true)->orderBy('nome')->get();
        return view('admin.profissionais.create', compact('especialidades'));
    }

    /**
     * Processa o cadastro de profissionais
     */
    public function createProfissional(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'cpf' => ['required', 'string', function ($attribute, $value, $fail) {
                $cpf = preg_replace('/[^0-9]/', '', $value);
                if (strlen($cpf) !== 11) {
                    $fail('O CPF deve ter exatamente 11 d�gitos.');
                }
            }, 'unique:users,cpf'],
            'phone' => 'nullable|string|max:15',
            'birth_date' => 'nullable|date|before:today',
            'password' => 'required|string|min:8|confirmed',

            'especialidade_id' => 'nullable|exists:especialidades,id',
        ], [
            'name.required' => 'O nome completo � obrigat�rio.',
            'name.string' => 'O nome deve ser um texto v�lido.',
            'name.max' => 'O nome n�o pode ter mais de 255 caracteres.',
            'email.required' => 'O e-mail � obrigat�rio.',
            'email.email' => 'Digite um endere�o de e-mail v�lido.',
            'email.unique' => 'Este e-mail j� est� sendo usado por outro usu�rio.',
            'cpf.required' => 'O CPF � obrigat�rio.',

            'cpf.unique' => 'Este CPF j� est� cadastrado no sistema.',
            'phone.max' => 'O telefone n�o pode ter mais de 15 caracteres.',
            'birth_date.date' => 'Digite uma data de nascimento v�lida.',
            'birth_date.before' => 'A data de nascimento deve ser anterior � data atual.',
            'password.required' => 'A senha � obrigat�ria.',
            'password.min' => 'A senha deve ter pelo menos 8 caracteres.',
            'password.confirmed' => 'A confirma��o da senha n�o confere.',

            'especialidade_id.exists' => 'A especialidade selecionada n�o � v�lida.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'user_type' => 'profissional',
                'cpf' => $request->cpf,
                'phone' => $request->phone,
                'birth_date' => $request->birth_date,
            ]);

            Profissional::create([
                'user_id' => $user->id,
                'especialidade_id' => $request->especialidade_id,
            ]);
        });

        return redirect()->route('admin.painel')->with('success', 'Profissional cadastrado com sucesso!');
    }

    /**
     * Exibe a tela de cadastro de administradores
     */
    public function showCreateAdmin()
    {
        return view('admin.admins.create');
    }

    /**
     * Processa o cadastro de administradores
     */
    public function createAdmin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required' => 'O nome completo � obrigat�rio.',
            'name.string' => 'O nome deve ser um texto v�lido.',
            'name.max' => 'O nome n�o pode ter mais de 255 caracteres.',
            'email.required' => 'O e-mail � obrigat�rio.',
            'email.email' => 'Digite um endere�o de e-mail v�lido.',
            'email.unique' => 'Este e-mail j� est� sendo usado por outro usu�rio.',
            'password.required' => 'A senha � obrigat�ria.',
            'password.min' => 'A senha deve ter pelo menos 8 caracteres.',
            'password.confirmed' => 'A confirma��o da senha n�o confere.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'user_type' => 'administrador',
        ]);

        return redirect()->route('admin.painel')->with('success', 'Administrador cadastrado com sucesso!');
    }

    /**
     * Lista profissionais cadastrados
     */
    public function listProfissionais()
    {
        $profissionais = Profissional::with('user')
                      ->orderBy('created_at', 'desc')
                      ->paginate(10);
        return view('admin.profissionais.index', compact('profissionais'));
    }

    /**
     * Lista administradores cadastrados
     */
    public function listAdmins()
    {
        $admins = User::whereDoesntHave('paciente')
                     ->whereDoesntHave('profissional')
                     ->orderBy('created_at', 'desc')
                     ->paginate(10);
        return view('admin.admins.index', compact('admins'));
    }

    /**
     * Lista pacientes cadastrados
     */
    public function listPacientes()
    {
        $pacientes = Paciente::with('user')
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);
        return view('admin.pacientes.index', compact('pacientes'));
    }

    /**
     * Exibe o formul�rio de edi��o de perfil
     */
    public function editProfile()
    {
        $user = Auth::user();
        return view('shared.edit-admin', [
            'user' => $user,
            'isAdmin' => false,
            'formAction' => route('admin.profile.update'),
            'cancelUrl' => route('admin.painel')
        ]);
    }

    /**
     * Atualiza o perfil do administrador
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
        ];
        
        $messages = [
            'name.required' => 'O nome completo � obrigat�rio.',
            'name.string' => 'O nome deve ser um texto v�lido.',
            'name.max' => 'O nome n�o pode ter mais de 255 caracteres.',
            'email.required' => 'O e-mail � obrigat�rio.',
            'email.email' => 'Digite um endere�o de e-mail v�lido.',
            'email.unique' => 'Este e-mail j� est� sendo usado por outro usu�rio.',
        ];
        
        // Valida��o de senha apenas se fornecida
        if ($request->filled('password')) {
            $rules['password'] = ['required', 'confirmed', Password::min(8)];
            $messages['password.required'] = 'A nova senha � obrigat�ria quando informada.';
            $messages['password.confirmed'] = 'A confirma��o da senha n�o confere.';
            $messages['password.min'] = 'A senha deve ter pelo menos 8 caracteres.';
        }
        
        $request->validate($rules, $messages);
        
        // Atualiza os dados b�sicos
        $user->name = $request->name;
        $user->email = $request->email;
        
        // Atualiza a senha se fornecida
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        
        $user->save();
        
        return redirect()->route('admin.profile.edit')
                        ->with('success', 'Perfil atualizado com sucesso!');
    }

    /**
     * Exibe o formul�rio de edi��o de administrador
     */
    public function editAdmin($id)
    {
        $admin = User::whereDoesntHave('paciente')
                    ->whereDoesntHave('Profissional')
                    ->findOrFail($id);
        
        // Impede que um admin edite a si mesmo atrav�s desta rota
        if ($admin->id === Auth::id()) {
            return redirect()->route('admin.admins.index')
                           ->with('error', 'Use a op��o "Editar Perfil" para editar seus pr�prios dados.');
        }
        
        return view('shared.edit-admin', [
            'user' => $admin,
            'isAdmin' => true,
            'formAction' => route('admin.admins.update', $admin->id),
            'cancelUrl' => route('admin.admins.index')
        ]);
    }

    /**
     * Atualiza os dados de um administrador
     */
    public function updateAdmin(Request $request, $id)
    {
        $admin = User::whereDoesntHave('paciente')
                    ->whereDoesntHave('Profissional')
                    ->findOrFail($id);
        
        // Impede que um admin edite a si mesmo atrav�s desta rota
        if ($admin->id === Auth::id()) {
            return redirect()->route('admin.admins.index')
                           ->with('error', 'Use a op��o "Editar Perfil" para editar seus pr�prios dados.');
        }
        
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $admin->id,
        ];
        
        $messages = [
            'name.required' => 'O nome completo � obrigat�rio.',
            'name.string' => 'O nome deve ser um texto v�lido.',
            'name.max' => 'O nome n�o pode ter mais de 255 caracteres.',
            'email.required' => 'O e-mail � obrigat�rio.',
            'email.email' => 'Digite um endere�o de e-mail v�lido.',
            'email.unique' => 'Este e-mail j� est� sendo usado por outro usu�rio.',
        ];
        
        // Valida��o de senha apenas se fornecida
        if ($request->filled('password')) {
            $rules['password'] = ['required', 'confirmed', Password::min(8)];
            $messages['password.required'] = 'A nova senha � obrigat�ria quando informada.';
            $messages['password.confirmed'] = 'A confirma��o da senha n�o confere.';
            $messages['password.min'] = 'A senha deve ter pelo menos 8 caracteres.';
        }
        
        $request->validate($rules, $messages);
        
        // Atualiza os dados b�sicos
        $admin->name = $request->name;
        $admin->email = $request->email;
        
        // Atualiza a senha se fornecida
        if ($request->filled('password')) {
            $admin->password = Hash::make($request->password);
        }
        
        $admin->save();
        
        return redirect()->route('admin.admins.index')
                        ->with('success', 'Administrador atualizado com sucesso!');
    }

    /**
     * Remove um administrador do sistema
     */
    public function destroyAdmin($id)
    {
        $admin = User::whereDoesntHave('paciente')
                    ->whereDoesntHave('Profissional')
                    ->findOrFail($id);
        
        // Impede que um admin exclua a si mesmo
        if ($admin->id === Auth::id()) {
            return redirect()->route('admin.admins.index')
                           ->with('error', 'Voc� n�o pode excluir sua pr�pria conta.');
        }
        
        // Verifica se n�o � o �ltimo administrador
        $totalAdmins = User::whereDoesntHave('paciente')
                          ->whereDoesntHave('Profissional')
                          ->count();
        if ($totalAdmins <= 1) {
            return redirect()->route('admin.admins.index')
                           ->with('error', 'N�o � poss�vel excluir o �ltimo administrador do sistema.');
        }
        
        $admin->delete();
        
        return redirect()->route('admin.admins.index')
                        ->with('success', 'Administrador exclu�do com sucesso!');
    }

    /**
     * Exibe o formul�rio de edi��o de profissional
     */
    public function editProfissional($id)
    {
        $profissional = Profissional::with('user')->findOrFail($id);
        $especialidades = Especialidade::where('ativo', true)->orderBy('nome')->get();
        
        return view('shared.edit-profissional', [
            'user' => $profissional->user,
            'profissional' => $profissional,
            'especialidades' => $especialidades,
            'isAdmin' => true,
            'formAction' => route('admin.profissionais.update', $profissional->id),
            'cancelUrl' => route('admin.profissionais.index')
        ]);
    }

    /**
     * Atualiza os dados de um profissional
     */
    public function updateProfissional(Request $request, $id)
    {
        $profissional = Profissional::with('user')->findOrFail($id);
        
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $profissional->user->id,
            'cpf' => ['required', 'string', function ($attribute, $value, $fail) {
                $cpf = preg_replace('/[^0-9]/', '', $value);
                if (strlen($cpf) !== 11) {
                    $fail('O CPF deve ter exatamente 11 d�gitos.');
                }
            }, 'unique:users,cpf,' . $profissional->user->id],
            'phone' => 'required|string|max:15',
            'birth_date' => 'required|date|before:today',

            'especialidade_id' => 'nullable|exists:especialidades,id',
        ];
        
        $messages = [
            'name.required' => 'O nome completo � obrigat�rio.',
            'name.string' => 'O nome deve ser um texto v�lido.',
            'name.max' => 'O nome n�o pode ter mais de 255 caracteres.',
            'email.required' => 'O e-mail � obrigat�rio.',
            'email.email' => 'Digite um endere�o de e-mail v�lido.',
            'email.unique' => 'Este e-mail j� est� sendo usado por outro usu�rio.',
            'cpf.required' => 'O CPF � obrigat�rio.',

            'cpf.unique' => 'Este CPF j� est� cadastrado no sistema.',
            'phone.required' => 'O telefone � obrigat�rio.',
            'phone.max' => 'O telefone n�o pode ter mais de 15 caracteres.',
            'birth_date.required' => 'A data de nascimento � obrigat�ria.',
            'birth_date.date' => 'Digite uma data de nascimento v�lida.',
            'birth_date.before' => 'A data de nascimento deve ser anterior � data atual.',

            'especialidade_id.exists' => 'A especialidade selecionada n�o � v�lida.',
        ];
        
        // Valida��o de senha apenas se fornecida
        if ($request->filled('password')) {
            $rules['password'] = ['required', 'confirmed', Password::min(8)];
            $messages['password.required'] = 'A nova senha � obrigat�ria quando informada.';
            $messages['password.confirmed'] = 'A confirma��o da senha n�o confere.';
            $messages['password.min'] = 'A senha deve ter pelo menos 8 caracteres.';
        }
        
        $request->validate($rules, $messages);
        
        DB::transaction(function () use ($request, $profissional) {
            // Atualiza os dados b�sicos do usu�rio
            $profissional->user->name = $request->name;
            $profissional->user->email = $request->email;
            
            // Atualiza a senha se fornecida
            if ($request->filled('password')) {
                $profissional->user->password = Hash::make($request->password);
            }
            
            $profissional->user->save();
            
            // Atualiza os dados espec�ficos do usu�rio
            $profissional->user->cpf = $request->cpf;
            $profissional->user->phone = $request->phone;
            $profissional->user->birth_date = $request->birth_date;
            $profissional->user->save();

            $profissional->especialidade_id = $request->especialidade_id;
            
            $profissional->save();
        });
        
        return redirect()->route('admin.profissionais.index')
                        ->with('success', 'Profissional atualizado com sucesso!');
    }

    /**
     * Remove um profissional do sistema
     */
    public function destroyProfissional($id)
    {
        $profissional = Profissional::with('user')->findOrFail($id);
        
        DB::transaction(function () use ($profissional) {
            $profissional->delete(); // Isso ir� deletar o profissional
            $profissional->user->delete(); // E tamb�m o usu�rio associado
        });
        
        return redirect()->route('admin.profissionais.index')
                        ->with('success', 'Profissional exclu�do com sucesso!');
    }

    /**
     * Exibe o formul�rio de edi��o de paciente
     */
    public function editPaciente($id)
    {
        $paciente = Paciente::with('user')->findOrFail($id);
        
        return view('shared.edit-paciente', [
            'user' => $paciente->user,
            'paciente' => $paciente,
            'isAdmin' => true,
            'formAction' => route('admin.pacientes.update', $paciente->id),
            'cancelUrl' => route('admin.pacientes.index')
        ]);
    }

    /**
     * Atualiza os dados de um paciente
     */
    public function updatePaciente(Request $request, $id)
    {
        $paciente = Paciente::with('user')->findOrFail($id);
        
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $paciente->user->id,
            'cpf' => ['required', 'string', function ($attribute, $value, $fail) {
                $cpf = preg_replace('/[^0-9]/', '', $value);
                if (strlen($cpf) !== 11) {
                    $fail('O CPF deve ter exatamente 11 d�gitos.');
                }
            }, 'unique:users,cpf,' . $paciente->user->id],
            'phone' => 'required|string|max:15',
            'birth_date' => 'required|date|before:today',
            'cns' => 'nullable|string|size:18|regex:/^[0-9]{3}\s[0-9]{4}\s[0-9]{4}\s[0-9]{4}$/|unique:pacientes,cns,' . $paciente->id,
            'cep' => 'nullable|string|size:9|regex:/^[0-9]{5}-[0-9]{3}$/',
        ];
        
        $messages = [
            'name.required' => 'O nome completo � obrigat�rio.',
            'name.string' => 'O nome deve ser um texto v�lido.',
            'name.max' => 'O nome n�o pode ter mais de 255 caracteres.',
            'email.required' => 'O e-mail � obrigat�rio.',
            'email.email' => 'Digite um endere�o de e-mail v�lido.',
            'email.unique' => 'Este e-mail j� est� sendo usado por outro usu�rio.',
            'cpf.required' => 'O CPF � obrigat�rio.',

            'cpf.unique' => 'Este CPF j� est� cadastrado no sistema.',
            'phone.required' => 'O telefone � obrigat�rio.',
            'phone.max' => 'O telefone n�o pode ter mais de 15 caracteres.',
            'birth_date.required' => 'A data de nascimento � obrigat�ria.',
            'birth_date.date' => 'Digite uma data de nascimento v�lida.',
            'birth_date.before' => 'A data de nascimento deve ser anterior � data atual.',
            'cns.size' => 'O CNS deve ter exatamente 15 d�gitos no formato: 000 0000 0000 0000.',
            'cns.regex' => 'O CNS deve estar no formato: 000 0000 0000 0000.',
            'cns.unique' => 'Este CNS j� est� cadastrado no sistema.',
            'cep.size' => 'O CEP deve ter exatamente 9 caracteres (formato: 00000-000).',
            'cep.regex' => 'O CEP deve estar no formato: 00000-000.',
        ];
        
        // Valida��o de senha apenas se fornecida
        if ($request->filled('password')) {
            $rules['password'] = ['required', 'confirmed', Password::min(8)];
            $messages['password.required'] = 'A nova senha � obrigat�ria quando informada.';
            $messages['password.confirmed'] = 'A confirma��o da senha n�o confere.';
            $messages['password.min'] = 'A senha deve ter pelo menos 8 caracteres.';
        }
        
        $request->validate($rules, $messages);
        
        DB::transaction(function () use ($request, $paciente) {
            // Atualiza os dados b�sicos do usu�rio
            $paciente->user->name = $request->name;
            $paciente->user->email = $request->email;
            $paciente->user->cpf = $request->cpf;
            $paciente->user->phone = $request->phone;
            $paciente->user->birth_date = $request->birth_date;
            
            // Atualiza a senha se fornecida
            if ($request->filled('password')) {
                $paciente->user->password = Hash::make($request->password);
            }
            
            $paciente->user->save();
            
            // Atualiza os dados espec�ficos do paciente
            $paciente->cns = $request->cns;
            $paciente->cep = $request->cep;
            $paciente->save();
        });
        
        return redirect()->route('admin.pacientes.index')
                        ->with('success', 'Paciente atualizado com sucesso!');
    }

    /**
     * Remove um paciente do sistema
     */
    public function destroyPaciente($id)
    {
        $paciente = Paciente::with('user')->findOrFail($id);
        
        DB::transaction(function () use ($paciente) {
            $paciente->delete(); // Isso ir� deletar o paciente
            $paciente->user->delete(); // E tamb�m o usu�rio associado
        });
        
        return redirect()->route('admin.pacientes.index')
                        ->with('success', 'Paciente exclu�do com sucesso!');
    }
}

