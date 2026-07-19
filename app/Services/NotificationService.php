<?php

namespace App\Services;

use App\Models\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class NotificationService
{
    public function queueShipmentUpdate(int $userId, int $shipmentId, string $eventType, string $message): void
    {
        foreach (['email', 'sms', 'whatsapp'] as $channel) {
            Notification::create([
                'user_id' => $userId,
                'shipment_id' => $shipmentId,
                'channel' => $channel,
                'event_type' => $eventType,
                'message' => $message,
                'status' => 'queued',
            ]);
        }
    }

    public function processQueued(int $limit = 50): int
    {
        $processed = 0;

        Notification::query()
            ->where('status', 'queued')
            ->limit($limit)
            ->get()
            ->each(function (Notification $notification) use (&$processed) {
                try {
                    if ($notification->channel === 'email' && !empty($notification->user?->email)) {
                        Mail::raw($notification->message, function ($message) use ($notification): void {
                            $message->to($notification->user->email)
                                ->subject('AGC Xpress Notification: ' . strtoupper((string) $notification->event_type));
                        });
                    } elseif (in_array($notification->channel, ['sms', 'whatsapp'], true)) {
                        Log::info('queued_notification_channel_placeholder', [
                            'notification_id' => $notification->id,
                            'channel' => $notification->channel,
                            'event_type' => $notification->event_type,
                        ]);
                    }

                    $notification->update([
                        'status' => 'sent',
                        'sent_at' => now(),
                    ]);
                    $processed++;
                } catch (Throwable $e) {
                    $notification->update(['status' => 'failed']);

                    Log::error('notification_process_failed', [
                        'notification_id' => $notification->id,
                        'channel' => $notification->channel,
                        'error' => $e->getMessage(),
                    ]);
                }
            });

        return $processed;
    }
}
