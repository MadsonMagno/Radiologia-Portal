<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $host = request()->getHost();
        $ipInterno = '10.0.1.44';

        // 1. LÓGICA HTTPS (Para o Domínio)
        // Se NÃO for o IP interno, força HTTPS.
        if ($host !== $ipInterno) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        // 2. LÓGICA LIVEWIRE (Para o IP)
        // Se FOR o IP interno, diz ao Livewire onde estão os arquivos.
        if ($host === $ipInterno) {
            // Força o Livewire a procurar os scripts dentro da subpasta correta
            // Ajuste o caminho abaixo se sua URL for diferente
            config(['livewire.asset_url' => '/projetos/radiologia/public']);
        }
    }
}
