<?php

namespace App\Services;

use Kreait\Firebase\Messaging;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Kreait\Firebase\Messaging\AndroidConfig;
use Kreait\Firebase\Messaging\ApnsConfig;
use Kreait\Firebase\Messaging\WebPushConfig;
use Kreait\Firebase\Exception\MessagingException;
use Kreait\Firebase\Exception\FirebaseException;
use Illuminate\Support\Facades\Log;

class FCMService
{
    protected ?Messaging $messaging;

    public function __construct(?Messaging $messaging = null)
    {
        $this->messaging = $messaging;
    }


    /**
     * Kirim notifikasi ke satu device
     */
    public function sendToDevice(string $token, string $title, string $body, array $data = [], array $options = [])
    {
        if ($this->messaging === null) {
            throw new \RuntimeException('Firebase Messaging not available');
        }

        try {
            $message = $this->buildMessage('token', $token, $title, $body, $data, $options);

            $this->messaging->send($message);

            Log::info('FCM notification sent', [
                'token' => substr($token, 0, 20) . '...',
                'title' => $title
            ]);

            return [
                'success' => true,
                'message' => 'Notification sent successfully'
            ];
        } catch (MessagingException $e) {
            Log::error('FCM MessagingException', [
                'error' => $e->getMessage(),
                'token' => substr($token, 0, 20) . '...',
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
                'error_code' => 'MESSAGING_ERROR'
            ];
        } catch (FirebaseException $e) {
            Log::error('FCM FirebaseException', [
                'error' => $e->getMessage(),
                'token' => substr($token, 0, 20) . '...',
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
                'error_code' => 'FIREBASE_ERROR'
            ];
        } catch (\Exception $e) {
            Log::error('FCM Unknown Exception', [
                'error' => $e->getMessage(),
                'token' => substr($token, 0, 20) . '...',
            ]);

            return [
                'success' => false,
                'message' => 'An unexpected error occurred',
                'error_code' => 'UNKNOWN_ERROR'
            ];
        }
    }

    /**
     * Build message dengan konfigurasi platform-specific
     */
    protected function buildMessage(
        string $targetType,
        ?string $target,
        string $title,
        string $body,
        array $data = [],
        array $options = []
    ) {
        // Convert semua data value ke string (FCM requirement)
        $data = array_map(fn($value) => (string) $value, $data);

        // Base message
        if ($targetType === 'multicast') {
            $message = CloudMessage::new();
        } else {
            $message = CloudMessage::withTarget($targetType, $target);
        }

        // Add notification
        $notification = Notification::create($title, $body);

        // Optional: tambahkan image
        if (isset($options['image'])) {
            $notification = $notification->withImageUrl($options['image']);
        }

        $message = $message->withNotification($notification);

        // Add data payload
        if (!empty($data)) {
            $message = $message->withData($data);
        }

        // Android-specific configuration
        if (isset($options['android'])) {
            $androidConfig = AndroidConfig::fromArray($options['android']);
            $message = $message->withAndroidConfig($androidConfig);
        } else {
            // Default Android config
            $message = $message->withAndroidConfig(
                AndroidConfig::fromArray([
                    'priority' => 'high',
                    'notification' => [
                        'sound' => 'default',
                        'color' => '#0066cc',
                        'channel_id' => 'default_channel',
                    ]
                ])
            );
        }

        // iOS-specific configuration
        if (isset($options['apns'])) {
            $apnsConfig = ApnsConfig::fromArray($options['apns']);
            $message = $message->withApnsConfig($apnsConfig);
        } else {
            // Default iOS config
            $message = $message->withApnsConfig(
                ApnsConfig::fromArray([
                    'headers' => [
                        'apns-priority' => '10',
                    ],
                    'payload' => [
                        'aps' => [
                            'sound' => 'default',
                            'badge' => 1,
                        ],
                    ],
                ])
            );
        }

        // Web Push configuration
        if (isset($options['webpush'])) {
            $webPushConfig = WebPushConfig::fromArray($options['webpush']);
            $message = $message->withWebPushConfig($webPushConfig);
        }

        return $message;
    }
}
