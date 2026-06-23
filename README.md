# Evolution API Bulk Sender (Disparo em Massa Inteligente) 🚀📲

Um módulo pronto para **Laravel** focado em realizar campanhas de disparo em massa no WhatsApp usando a Evolution API de forma segura e inteligente (Anti-ban).

## 🛡️ Por que usar este Boilerplate?
Enviar muitas mensagens de uma vez sem controle resulta no banimento do chip pelo WhatsApp. Este Job ensina como implementar:
- **Delays humanizados** entre envios.
- **Variáveis de personalização** (ex: Olá João, a promoção X é para você).
- **Tratamento de erros** (ignorar números inválidos sem travar a campanha).

## 🚀 Como usar

Copie o arquivo `BulkSenderJob.php` para sua pasta `app/Jobs`.

Para iniciar uma campanha:
```php
use App\Jobs\BulkSenderJob;

// Exemplo: Disparar para todos os clientes da tag "VIP"
$customers = Customer::where('tag', 'VIP')->get();
$message = "Olá [NOME], temos uma oferta exclusiva para você! 🎉";

// Envia para a fila (Queue) do Laravel para processar em segundo plano
BulkSenderJob::dispatch($customers, $message);
```

⚠️ **Atenção:** Certifique-se de configurar e rodar as Queues (filas) do Laravel corretamente (`php artisan queue:work`), pois disparos não devem ser feitos diretamente no fluxo do Controller.
