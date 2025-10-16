<?php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Registrar channel customizado de notificações
        $this->app->extend('notification', function ($service, $app) {
            $service->channel('custom', function () {
                return new \App\Channels\CustomNotificationChannel();
            });
            return $service;
        });

        // Configuração dinâmica de domínio para suportar múltiplos domínios
        if (app()->environment('production')) {
            $this->configureDynamicDomain();
        }
    }

    /**
     * Configura o domínio dinamicamente baseado na requisição
     */
    private function configureDynamicDomain(): void
    {
        if (request()->getHost()) {
            $host = request()->getHost();
            $scheme = request()->getScheme();
            
            // Lista de domínios permitidos
            $allowedDomains = [
                'susatende.com',
                'susatende.com.br',
                'www.susatende.com',
                'www.susatende.com.br'
            ];
            
            // Verifica se o domínio atual está na lista de permitidos
            if (in_array($host, $allowedDomains)) {
                // Define a URL base dinamicamente
                $dynamicUrl = $scheme . '://' . $host;
                URL::forceRootUrl($dynamicUrl);
                config(['app.url' => $dynamicUrl]);
                
                // Configura o domínio da sessão dinamicamente
                $sessionDomain = $this->getSessionDomain($host);
                config(['session.domain' => $sessionDomain]);
            }
        }
    }

    /**
     * Determina o domínio da sessão baseado no host atual
     */
    private function getSessionDomain(string $host): ?string
    {
        // Para susatende.com e www.susatende.com
        if (str_contains($host, 'susatende.com') && !str_contains($host, '.br')) {
            return '.susatende.com';
        }
        
        // Para susatende.com.br e www.susatende.com.br
        if (str_contains($host, 'susatende.com.br')) {
            return '.susatende.com.br';
        }
        
        // Fallback para null (funciona para qualquer domínio)
        return null;
    }
}
