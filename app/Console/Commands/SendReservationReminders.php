<?php

namespace App\Console\Commands;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SendReservationReminders extends Command
{
    protected $signature = 'reservations:send-reminders';

    protected $description = 'Notify users shortly before their confirmed reservation starts';

    public function handle(NotificationService $notifications): int
    {
        $minutesBefore = (int) config('notifications.reservation_reminder_minutes', 30);
        $sentCount = 0;

        Reservation::query()
            ->where('status', ReservationStatus::CONFIRMED)
            ->whereNull('reminder_sent_at')
            ->whereDate('date', '>=', now()->toDateString())
            ->chunkById(100, function ($reservations) use ($minutesBefore, $notifications, &$sentCount): void {
                foreach ($reservations as $reservation) {
                    $sent = DB::transaction(function () use ($reservation, $minutesBefore, $notifications): bool {
                        /** @var Reservation|null $locked */
                        $locked = Reservation::query()
                            ->with(['user', 'connector.charger.station'])
                            ->lockForUpdate()
                            ->find($reservation->id);

                        if (! $locked
                            || $locked->status !== ReservationStatus::CONFIRMED
                            || $locked->reminder_sent_at) {
                            return false;
                        }

                        $now = now();
                        $startsAt = Carbon::parse($locked->date.' '.$locked->start_time);
                        if ($startsAt->lessThan($now) || $startsAt->greaterThan($now->copy()->addMinutes($minutesBefore))) {
                            return false;
                        }

                        $stationName = $locked->connector?->charger?->station?->name ?? 'your selected station';
                        $notifications->notifyMobileUser(
                            $locked->user,
                            'ReservationReminder',
                            'Upcoming reservation',
                            "Your reservation at {$stationName} starts at {$startsAt->format('H:i')}.",
                            [
                                'reservation_id' => $locked->id,
                                'station_name' => $stationName,
                                'starts_at' => $startsAt->toIso8601String(),
                            ],
                        );

                        $locked->forceFill(['reminder_sent_at' => $now])->save();

                        return true;
                    });

                    if ($sent) {
                        $sentCount++;
                    }
                }
            });

        $this->info("Sent {$sentCount} reservation reminder(s).");

        return self::SUCCESS;
    }
}
