<?php

namespace Tests\Feature;

use App\Jobs\SendDashboardPushNotification;
use App\Models\User;
use App\Notifications\DomainEventNotification;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    public function test_notification_api_requires_authentication(): void
    {
        $this->getJson('/api/notifications')->assertUnauthorized();
        $this->getJson('/api/notifications/unread')->assertUnauthorized();
        $this->patchJson('/api/notifications/read-all')->assertUnauthorized();
    }

    public function test_mobile_notification_is_sent_to_the_database_channel(): void
    {
        Notification::fake();
        $user = (new User)->forceFill([
            'id' => 42,
            'full_name' => 'Test User',
        ]);

        app(NotificationService::class)->notifyMobileUser(
            $user,
            'PaymentSuccessful',
            'Payment successful',
            'Your payment was received.',
            ['payment_id' => 12],
        );

        Notification::assertSentTo($user, DomainEventNotification::class, function ($notification, $channels): bool {
            return $channels === ['database']
                && $notification->event === 'PaymentSuccessful'
                && $notification->data === ['payment_id' => 12];
        });
    }

    public function test_dashboard_push_is_queued(): void
    {
        Queue::fake();

        app(NotificationService::class)->notifyDashboardUsers(
            'TargetSocReached',
            'Charging target reached',
            'Please stop charging.',
            ['charging_session_id' => 7],
        );

        Queue::assertPushed(SendDashboardPushNotification::class, fn ($job) => (
            $job->event === 'TargetSocReached'
            && $job->data['charging_session_id'] === 7
        ));
    }
}
