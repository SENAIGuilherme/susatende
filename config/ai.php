<?php
return [

    /*
    |--------------------------------------------------------------------------
    | AI Configuration
    |--------------------------------------------------------------------------
    |
    | Configurações para integração com APIs de Inteligência Artificial
    |
    */

    'api_key' => env('AI_API_KEY'),
    
    'model' => env('AI_MODEL', 'deepseek-chat'),
    
    'max_tokens' => env('AI_MAX_TOKENS', 300),
    
    'temperature' => env('AI_TEMPERATURE', 0.3),
    
    'base_url' => env('AI_BASE_URL', 'https://api.deepseek.com'),

    /*
    |--------------------------------------------------------------------------
    | Prompts Templates
    |--------------------------------------------------------------------------
    |
    | Templates de prompts para diferentes funcionalidades
    |
    */

    'prompts' => [
        'resumo_consulta' => 'Com base nas informações do paciente e da pré-consulta fornecidas, gere um resumo médico em formato de texto corrido, organizado em parágrafos fluidos em português brasileiro. O resumo deve ser escrito de forma natural e profissional, sem usar numeração, marcadores ou formatação especial.

Organize as informações em parágrafos que fluam naturalmente, abordando:
- Apresentação do paciente e motivo da consulta
- História clínica atual e sintomas
- Histórico médico relevante e medicamentos
- Aspectos importantes para o atendimento
- Considerações clínicas pertinentes

Mantenha um tom profissional mas fluido, como se fosse um relato médico narrativo. Limite o resumo a aproximadamente 250 palavras distribuídas em 3-4 parágrafos bem estruturados.

Informações do paciente e pré-consulta:
{dados_paciente_e_anamnese}'
    ],

];
