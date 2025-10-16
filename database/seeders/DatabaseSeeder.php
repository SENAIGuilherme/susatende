<?php
namespace Database\Seeders;

use App\Models\User;
use App\Models\Paciente;
use App\Models\Profissional;
use App\Models\Administrador;
use App\Models\Especialidade;
use App\Models\Agenda;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Criar usuário Paciente
        $pacienteUser = User::create([
            'name' => 'gui',
            'email' => 'gui@gui.com',
            'password' => bcrypt('gui'),
            'email_verified_at' => now(),
            'user_type' => 'paciente',
            'cpf' => '000.000.000-01',
            'phone' => '(00) 00000-0001',
            'birth_date' => '2000-01-01',
        ]);

        Paciente::create([
            'user_id' => $pacienteUser->id,
        ]);

        // Criar especialidades médicas
        $especialidade = Especialidade::create([
            'nome' => 'Cardiologia',
            'descricao' => 'Especialidade médica que se dedica ao diagnóstico e tratamento das doenças que acometem o coração e o sistema circulatório.',
        ]);

        $especialidadeJorge = Especialidade::create([
            'nome' => 'Neurologia',
            'descricao' => 'Especialidade médica que se dedica ao diagnóstico e tratamento das doenças do sistema nervoso.',
        ]);

        // Criar usuário Profissional
        $profissionalUser = User::create([
            'name' => 'med',
            'email' => 'med@med.com',
            'password' => bcrypt('med'),
            'email_verified_at' => now(),
            'user_type' => 'profissional',
            'cpf' => '000.000.000-02',
            'phone' => '(00) 00000-0002',
            'birth_date' => '2000-01-01',
        ]);

        $profissional = Profissional::create([
            'user_id' => $profissionalUser->id,
            'especialidade_id' => $especialidade->id,
        ]);

        // Criar usuário Administrador
        $adminUser = User::create([
            'name' => 'adm',
            'email' => 'adm@adm.com',
            'password' => bcrypt('adm'),
            'email_verified_at' => now(),
            'user_type' => 'administrador',
            'cpf' => '000.000.000-00',
            'phone' => '(00) 00000-0000',
            'birth_date' => '2000-01-01',
        ]);

        $administrador = Administrador::create([
            'user_id' => $adminUser->id,
        ]);

        // Criar usuário Paciente Tadeu
        $tadeuUser = User::create([
            'name' => 'tadeu',
            'email' => 'tadeu@tadeu.com',
            'password' => bcrypt('tadeu'),
            'email_verified_at' => now(),
            'user_type' => 'paciente',
            'cpf' => '000.000.000-03',
            'phone' => '(00) 00000-0003',
            'birth_date' => '2000-01-01',
        ]);

        Paciente::create([
            'user_id' => $tadeuUser->id,
        ]);

        // Criar usuário Profissional Jorge
        $jorgeUser = User::create([
            'name' => 'jorge',
            'email' => 'jorge@jorge.com',
            'password' => bcrypt('jorge'),
            'email_verified_at' => now(),
            'user_type' => 'profissional',
            'cpf' => '000.000.000-04',
            'phone' => '(00) 00000-0004',
            'birth_date' => '2000-01-01',
        ]);

        $profissionalJorge = Profissional::create([
            'user_id' => $jorgeUser->id,
            'especialidade_id' => $especialidadeJorge->id,
        ]);

        // Criar agendas para os profissionais
        // Data de início: 1 dia após o dia atual
        $dataInicio = Carbon::tomorrow();

        // Agenda para o profissional 'med' (Cardiologia)
        Agenda::create([
            'profissional_id' => $profissional->id,
            'administrador_id' => $administrador->id,
            'dias_semana' => ['0', '1', '2', '3', '4', '5', '6'], // Domingo a sábado
            'horario_inicio' => '01:00:00',
            'horario_fim' => '23:00:00',
            'duracao_consulta' => 30, // 30 minutos
            'inicio_pausa' => null, // Sem pausa
            'fim_pausa' => null, // Sem pausa
            'intervalo_entre_consultas' => 5, // 5 minutos
            'ativo' => true,
            'data_inicio' => $dataInicio,
            'data_fim' => null, // Sem data de fim
        ]);

        // Agenda para o profissional 'jorge' (Neurologia)
        Agenda::create([
            'profissional_id' => $profissionalJorge->id,
            'administrador_id' => $administrador->id,
            'dias_semana' => ['0', '1', '2', '3', '4', '5', '6'], // Domingo a sábado
            'horario_inicio' => '01:00:00',
            'horario_fim' => '23:00:00',
            'duracao_consulta' => 30, // 30 minutos
            'inicio_pausa' => null, // Sem pausa
            'fim_pausa' => null, // Sem pausa
            'intervalo_entre_consultas' => 5, // 5 minutos
            'ativo' => true,
            'data_inicio' => $dataInicio,
            'data_fim' => null, // Sem data de fim
        ]);
    }
}
