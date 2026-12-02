<?php

namespace App\Services;

use App\Jobs\SendDashboardPushNotification;
use App\Models\DeviceToken;
use App\Models\User;
use App\Notifications\DomainEventNotification;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification as FirebaseNotification;
use Kreait\Laravel\Firebase\Facades\Firebase;

class NotificationService
{
    public function notifyMobileUser(
        User $user,
        string $event,
        string $title,
        string $body,
        array $data = [],
    ): void {
        $user->notify(new DomainEventNotification($event, $title, $body, $data));
    }

    public function notifyDashboardUsers(
        string $event,
        string $title,
        string $body,
        array $data = [],
    ): void {
        SendDashboardPushNotification::dispatch($event, $title, $body, $data)->afterCommit();
    }

    public function deliverDashboardPush(
        string $event,
        string $title,
        string $body,
        array $data = [],
    ): void {
        $tokens = DeviceToken::query()
            ->whereHas('user.roles', fn ($query) => $query->whereIn('name', [
                'support staff',
                'station manager',
                'Super Admin',
            ]))
            ->pluck('fcm_token')
            ->all();

        foreach (array_chunk($tokens, 500) as $tokenBatch) {
            $message = CloudMessage::new()
                ->withNotification(FirebaseNotification::create($title, $body))
                ->withData($this->stringifyData(['event' => $event] + $data));

            $report = Firebase::messaging()->sendMulticast($message, $tokenBatch);
            $invalidTokens = array_merge($report->invalidTokens(), $report->unknownTokens());

            if ($invalidTokens !== []) {
                DeviceToken::query()->whereIn('fcm_token', $invalidTokens)->delete();
            }
        }
    }

    private function stringifyData(array $data): array
    {
        $result = [];
        foreach ($data as $key => $value) {
            $result[(string) $key] = \is_scalar($value) || $value === null
                ? (string) $value
                : json_encode($value, JSON_THROW_ON_ERROR);
        }

        return $result;
    }
}
