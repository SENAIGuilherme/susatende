<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class DiagnosticarStorage extends Command
{
    protected $signature = 'storage:diagnosticar';
    protected $description = 'Diagnostica problemas com o storage de arquivos';

    public function handle()
    {
        $this->info('🔍 Iniciando diagnóstico do storage...');
        $this->newLine();

        // 1. Verificar configurações
        $this->info('📋 Verificando configurações:');
        $this->line('FILESYSTEM_DISK: ' . config('filesystems.default'));
        $this->line('APP_URL: ' . config('app.url'));
        $this->newLine();

        // 2. Verificar diretórios
        $this->info('📁 Verificando diretórios:');
        $storagePath = storage_path('app/public');
        $publicStoragePath = public_path('storage');
        
        $this->line('Storage path: ' . $storagePath);
        $this->line('Existe: ' . (File::exists($storagePath) ? '✅' : '❌'));
        
        $this->line('Public storage path: ' . $publicStoragePath);
        $this->line('Existe: ' . (File::exists($publicStoragePath) ? '✅' : '❌'));
        $this->line('É link simbólico: ' . (is_link($publicStoragePath) ? '✅' : '❌'));
        
        if (is_link($publicStoragePath)) {
            $this->line('Aponta para: ' . readlink($publicStoragePath));
        }
        $this->newLine();

        // 3. Verificar permissões
        $this->info('🔐 Verificando permissões:');
        if (File::exists($storagePath)) {
            $perms = substr(sprintf('%o', fileperms($storagePath)), -4);
            $this->line('Permissões storage/app/public: ' . $perms);
        }
        
        if (File::exists($publicStoragePath)) {
            $perms = substr(sprintf('%o', fileperms($publicStoragePath)), -4);
            $this->line('Permissões public/storage: ' . $perms);
        }
        $this->newLine();

        // 4. Testar criação de arquivo
        $this->info('🧪 Testando criação de arquivo:');
        try {
            $testContent = 'Teste de storage - ' . now();
            $testPath = 'teste-storage.txt';
            
            Storage::disk('public')->put($testPath, $testContent);
            $this->line('Criação de arquivo: ✅');
            
            $url = Storage::disk('public')->url($testPath);
            $this->line('URL gerada: ' . $url);
            
            // Verificar se o arquivo existe fisicamente
            $fullPath = Storage::disk('public')->path($testPath);
            $this->line('Arquivo existe fisicamente: ' . (File::exists($fullPath) ? '✅' : '❌'));
            
            // Limpar arquivo de teste
            Storage::disk('public')->delete($testPath);
            $this->line('Limpeza do arquivo de teste: ✅');
            
        } catch (\Exception $e) {
            $this->error('Erro ao testar storage: ' . $e->getMessage());
        }
        $this->newLine();

        // 5. Verificar anexos existentes
        $this->info('📎 Verificando anexos existentes:');
        $chatAnexosPath = 'chat-anexos';
        
        if (Storage::disk('public')->exists($chatAnexosPath)) {
            $files = Storage::disk('public')->allFiles($chatAnexosPath);
            $this->line('Total de arquivos encontrados: ' . count($files));
            
            if (count($files) > 0) {
                $this->line('Primeiros 5 arquivos:');
                foreach (array_slice($files, 0, 5) as $file) {
                    $url = Storage::disk('public')->url($file);
                    $this->line('  - ' . $file . ' → ' . $url);
                }
            }
        } else {
            $this->line('Diretório chat-anexos não encontrado');
        }
        $this->newLine();

        // 6. Recomendações
        $this->info('💡 Recomendações:');
        
        if (!File::exists($publicStoragePath)) {
            $this->warn('Execute: php artisan storage:link');
        }
        
        $isSymlink = is_link($publicStoragePath) || $this->isWindowsJunction($publicStoragePath);
        if (!$isSymlink) {
            $this->warn('O diretório public/storage deve ser um link simbólico ou junction');
        }
        
        if (config('filesystems.default') !== 'public') {
            $this->warn('Configure FILESYSTEM_DISK=public no .env');
        }
        
        $this->newLine();
        $this->info('✅ Diagnóstico concluído!');
    }
    
    /**
     * Verifica se um diretório é um Windows Junction
     */
    private function isWindowsJunction($path)
    {
        if (PHP_OS_FAMILY !== 'Windows') {
            return false;
        }
        
        if (!File::exists($path)) {
            return false;
        }
        
        // No Windows, junctions aparecem como diretórios mas têm atributos especiais
        // Usamos o comando dir para verificar se tem o atributo <JUNCTION>
        $output = shell_exec('dir "' . dirname($path) . '" /AL 2>nul');
        $basename = basename($path);
        
        return $output && strpos($output, '<JUNCTION>') !== false && strpos($output, $basename) !== false;
    }
}