<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BulkSenderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $customers;
    public $messageTemplate;
    
    // Configura tempo limite longo para envio em massa
    public $timeout = 3600;

    /**
     * @param \Illuminate\Database\Eloquent\Collection $customers Lista de clientes
     * @param string $messageTemplate Mensagem com [NOME] como variável
     */
    public function __construct($customers, $messageTemplate)
    {
        $this->customers = $customers;
        $this->messageTemplate = $messageTemplate;
    }

    public function handle()
    {
        $apiUrl = rtrim(env('EVOLUTION_API_URL'), '/');
        $apiKey = env('EVOLUTION_GLOBAL_API_KEY');
        $instance = env('EVOLUTION_PROMO_INSTANCE', 'promocoes');

        foreach ($this->customers as $customer) {
            // Personaliza a mensagem
            $personalizedMessage = str_replace(
                ['[NOME]'], 
                [explode(' ', $customer->name)[0]], // Pega só o primeiro nome
                $this->messageTemplate
            );

            // Limpa o número (apenas dígitos)
            $phone = preg_replace('/\D/', '', $customer->phone);

            // Envia
            $response = Http::withHeaders([
                'apikey' => $apiKey,
            ])->post("{$apiUrl}/message/sendText/{$instance}", [
                'number' => $phone,
                'text' => $personalizedMessage
            ]);

            if ($response->successful()) {
                Log::info("Campanha enviada para {$phone}");
            } else {
                Log::warning("Erro ao enviar campanha para {$phone}: " . $response->body());
            }

            // DELAY ANTI-BAN (Espera entre 5 e 15 segundos antes de enviar o próximo)
            $sleepTime = rand(5, 15);
            sleep($sleepTime);
        }
    }
}
