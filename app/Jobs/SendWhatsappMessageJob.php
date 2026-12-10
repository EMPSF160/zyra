<?php

namespace App\Jobs;

use App\Services\WhatsappService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendWhatsappMessageJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $logId,
        public ?string $imageUrl = null
    ) {}

    public function handle(): void
    {
        WhatsappService::deliver($this->logId, $this->imageUrl);
    }
}
