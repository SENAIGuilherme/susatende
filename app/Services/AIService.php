<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIService
{
    protected string $apiKey;
    protected string $model;
    protected int $maxTokens;
    protected float $temperature;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('ai.api_key');
        $this->model = config('ai.model');
        $this->maxTokens = config('ai.max_tokens');
        $this->temperature = config('ai.temperature');
        $this->baseUrl = config('ai.base_url');
    }

    /**
     * Gerar resumo da consulta usando IA
     */
    public function gerarResumoConsulta(array $dadosPaciente, ?object $anamnese = null): array
    {
        try {
            // Preparar dados do paciente
            $dadosFormatados = $this->formatarDadosPaciente($dadosPaciente, $anamnese);
            
            // Obter template do prompt
            $promptTemplate = config('ai.prompts.resumo_consulta');
            $prompt = str_replace('{dados_paciente_e_anamnese}', $dadosFormatados, $promptTemplate);

            // Fazer requisição para API da DeepSeek
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
                'User-Agent' => 'SusAtende/1.0',
            ])
            ->timeout(60) // Aumentar timeout para 60 segundos
            ->connectTimeout(30) // Timeout específico para conexão
            ->withOptions([
                'verify' => config('app.env') === 'production', // Verificar SSL apenas em produção
                'curl' => [
                    CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4, // Forçar IPv4
                    CURLOPT_DNS_CACHE_TIMEOUT => 300, // Cache DNS por 5 minutos
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_MAXREDIRS => 3,
                ],
            ])
            ->retry(3, 2000) // Tentar 3 vezes com 2 segundos de intervalo
            ->post($this->baseUrl . '/chat/completions', [
                'model' => $this->model,
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'max_tokens' => $this->maxTokens,
                'temperature' => $this->temperature,
                'stream' => false
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['choices'][0]['message']['content'])) {
                    return [
                        'success' => true,
                        'resumo' => trim($data['choices'][0]['message']['content']),
                        'tokens_utilizados' => $data['usage']['total_tokens'] ?? 0,
                        'modelo' => $this->model
                    ];
                }
            }

            Log::error('Erro na resposta da API DeepSeek: ', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return [
                'success' => false,
                'error' => 'Erro ao processar resposta da IA'
            ];

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('Erro de conexão com API DeepSeek: ' . $e->getMessage());
            
            $errorMessage = 'Erro de conexão com o serviço de IA. ';
            if (str_contains($e->getMessage(), 'cURL error 28')) {
                $errorMessage .= 'Timeout de conexão - verifique sua conexão com a internet.';
            } elseif (str_contains($e->getMessage(), 'cURL error 6')) {
                $errorMessage .= 'Não foi possível resolver o DNS da API.';
            } elseif (str_contains($e->getMessage(), 'cURL error 7')) {
                $errorMessage .= 'Falha ao conectar com o servidor da API.';
            } else {
                $errorMessage .= 'Verifique sua conexão com a internet e tente novamente.';
            }
            
            return [
                'success' => false,
                'error' => $errorMessage
            ];
        } catch (\Illuminate\Http\Client\RequestException $e) {
            Log::error('Erro na requisição para API DeepSeek: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => 'Erro na requisição para o serviço de IA. Tente novamente em alguns instantes.'
            ];
        } catch (\Exception $e) {
            Log::error('Erro geral ao gerar resumo com IA: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => 'Erro interno ao gerar resumo. Tente novamente ou contate o suporte.'
            ];
        }
    }

    /**
     * Formatar dados do paciente e anamnese para o prompt
     */
    protected function formatarDadosPaciente(array $dadosPaciente, ?object $anamnese = null): string
    {
        $texto = "=== DADOS DO PACIENTE ===\n";
        $texto .= "Nome: " . ($dadosPaciente['nome'] ?? 'Não informado') . "\n";
        $texto .= "Idade: " . ($dadosPaciente['idade'] ?? 'Não informada') . "\n";
        $texto .= "Sexo: " . ($dadosPaciente['sexo'] ?? 'Não informado') . "\n";
        
        if (isset($dadosPaciente['telefone'])) {
            $texto .= "Telefone: " . $dadosPaciente['telefone'] . "\n";
        }
        
        if (isset($dadosPaciente['cns'])) {
            $texto .= "CNS: " . $dadosPaciente['cns'] . "\n";
        }

        if ($anamnese) {
            $texto .= "\n=== PRÉ-CONSULTA/ANAMNESE ===\n";
            
            // Dados biométricos básicos
            if ($anamnese->idade) {
                $texto .= "Idade do Paciente: " . $anamnese->idade . " anos\n";
            }
            
            if ($anamnese->sexo) {
                $texto .= "Sexo: " . ucfirst($anamnese->sexo) . "\n";
            }
            
            if ($anamnese->peso) {
                $texto .= "Peso: " . $anamnese->peso . " kg\n";
            }
            
            if ($anamnese->altura) {
                $texto .= "Altura: " . $anamnese->altura . " m\n";
                
                // Calcular IMC se peso e altura estiverem disponíveis
                if ($anamnese->peso && $anamnese->altura) {
                    $imc = round($anamnese->peso / ($anamnese->altura * $anamnese->altura), 2);
                    $texto .= "IMC: " . $imc . "\n";
                }
            }
            
            // Histórico médico
            if ($anamnese->doencas_cronicas) {
                $texto .= "Doenças Crônicas: " . $anamnese->doencas_cronicas . "\n";
            }
            
            if ($anamnese->medicamentos_uso) {
                $texto .= "Medicamentos em Uso: " . $anamnese->medicamentos_uso . "\n";
            }
            
            if ($anamnese->alergias) {
                $texto .= "Alergias: " . $anamnese->alergias . "\n";
            }
            
            if ($anamnese->cirurgias_anteriores) {
                $texto .= "Cirurgias Anteriores: " . $anamnese->cirurgias_anteriores . "\n";
            }
            
            // Hábitos de vida
            if ($anamnese->fumante) {
                $texto .= "Fumante: " . $anamnese->fumante . "\n";
            }
            
            if ($anamnese->alcool) {
                $texto .= "Consumo de Álcool: " . $anamnese->alcool . "\n";
            }
            
            if ($anamnese->atividade_fisica) {
                $texto .= "Atividade Física: " . $anamnese->atividade_fisica . "\n";
            }
            
            // Sinais vitais
            $sinaisVitais = [];
            if ($anamnese->pressao_arterial) {
                $sinaisVitais[] = "Pressão Arterial: " . $anamnese->pressao_arterial;
            }
            
            if ($anamnese->frequencia_cardiaca) {
                $sinaisVitais[] = "Frequência Cardíaca: " . $anamnese->frequencia_cardiaca . " bpm";
            }
            
            if ($anamnese->temperatura) {
                $sinaisVitais[] = "Temperatura: " . $anamnese->temperatura . "°C";
            }
            
            if ($anamnese->saturacao_oxigenio) {
                $sinaisVitais[] = "Saturação de Oxigênio: " . $anamnese->saturacao_oxigenio . "%";
            }
            
            if (!empty($sinaisVitais)) {
                $texto .= "\n=== SINAIS VITAIS ===\n";
                $texto .= implode("\n", $sinaisVitais) . "\n";
            }
            
            // Sintomas e queixas atuais
            if ($anamnese->sintomas_principais) {
                $texto .= "\n=== SINTOMAS E QUEIXAS ===\n";
                $texto .= "Sintomas Principais: " . $anamnese->sintomas_principais . "\n";
            }
            
            if ($anamnese->inicio_sintomas) {
                $texto .= "Início dos Sintomas: " . $anamnese->inicio_sintomas . "\n";
            }
            
            if ($anamnese->intensidade_dor) {
                $texto .= "Intensidade da Dor: " . $anamnese->intensidade_dor . "/10\n";
            }
            
            // Observações do paciente
            if ($anamnese->observacoes) {
                $texto .= "\n=== OBSERVAÇÕES DO PACIENTE ===\n";
                $texto .= $anamnese->observacoes . "\n";
            }
            
            // Anexos de imagens (se houver)
            if ($anamnese->anexos_imagens && is_array($anamnese->anexos_imagens) && count($anamnese->anexos_imagens) > 0) {
                $texto .= "\n=== ANEXOS DE IMAGENS ===\n";
                $texto .= "Número de imagens anexadas: " . count($anamnese->anexos_imagens) . "\n";
                foreach ($anamnese->anexos_imagens as $index => $anexo) {
                    if (isset($anexo['titulo'])) {
                        $texto .= "Imagem " . ($index + 1) . ": " . $anexo['titulo'] . "\n";
                    }
                }
            }
            
            // Campos preenchidos pelo profissional (se disponíveis)
            if ($anamnese->exame_fisico) {
                $texto .= "\n=== EXAME FÍSICO ===\n";
                $texto .= $anamnese->exame_fisico . "\n";
            }
            
            if ($anamnese->hipotese_diagnostica) {
                $texto .= "\n=== HIPÓTESE DIAGNÓSTICA ===\n";
                $texto .= $anamnese->hipotese_diagnostica . "\n";
            }
            
            if ($anamnese->conduta_medica) {
                $texto .= "\n=== CONDUTA MÉDICA ===\n";
                $texto .= $anamnese->conduta_medica . "\n";
            }
            
            if ($anamnese->observacoes_profissional) {
                $texto .= "\n=== OBSERVAÇÕES DO PROFISSIONAL ===\n";
                $texto .= $anamnese->observacoes_profissional . "\n";
            }
            
            // Data de preenchimento
            if ($anamnese->preenchida_em) {
                $texto .= "\n=== INFORMAÇÕES DE CONTROLE ===\n";
                $texto .= "Pré-consulta preenchida em: " . $anamnese->preenchida_em->format('d/m/Y H:i:s') . "\n";
            }
        }

        return $texto;
    }

    /**
     * Verificar se o serviço de IA está configurado
     */
    public function isConfigured(): bool
    {
        return !empty($this->apiKey) && !empty($this->baseUrl);
    }

    /**
     * Testar conectividade com a API DeepSeek
     */
    public function testarConectividade(): array
    {
        try {
            Log::info('Testando conectividade com API DeepSeek...');
            
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
                'User-Agent' => 'SusAtende/1.0',
            ])
            ->timeout(30)
            ->connectTimeout(15)
            ->withOptions([
                'verify' => config('app.env') === 'production',
                'curl' => [
                    CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                    CURLOPT_DNS_CACHE_TIMEOUT => 300,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_MAXREDIRS => 3,
                ],
            ])
            ->post($this->baseUrl . '/chat/completions', [
                'model' => $this->model,
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => 'Teste de conectividade. Responda apenas: OK'
                    ]
                ],
                'max_tokens' => 10,
                'temperature' => 0.1,
                'stream' => false
            ]);

            if ($response->successful()) {
                Log::info('Teste de conectividade bem-sucedido');
                return [
                    'success' => true,
                    'message' => 'Conectividade OK',
                    'status_code' => $response->status()
                ];
            } else {
                Log::error('Teste de conectividade falhou', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                return [
                    'success' => false,
                    'message' => 'Falha na conectividade',
                    'status_code' => $response->status(),
                    'error' => $response->body()
                ];
            }

        } catch (\Exception $e) {
            Log::error('Erro no teste de conectividade: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro de conexão: ' . $e->getMessage()
            ];
        }
    }
}
