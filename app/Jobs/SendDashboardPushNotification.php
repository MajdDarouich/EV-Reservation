<?php

namespace App\Jobs;

use App\Services\NotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendDashboardPushNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(
        public readonly string $event,
        public readonly string $title,
        public readonly string $body,
        public readonly array $data = [],
    ) {}

    public function backoff(): array
    {
        return [30, 120];
    }

    public function handle(NotificationService $notifications): void
    {
        $notifications->deliverDashboardPush(
            $this->event,
            $this->title,
            $this->body,
            $this->data,
        );
    }
}
