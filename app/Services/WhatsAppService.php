<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * Generate a direct WhatsApp click-to-send web link.
     */
    public static function generateLink(?string $phone, string $message): ?string
    {
        if (empty($phone)) {
            return null;
        }

        // Clean digits
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);

        if (empty($cleanPhone)) {
            return null;
        }

        // Default 10-digit phone to country code (e.g. 977 for Nepal or +)
        if (strlen($cleanPhone) === 10) {
            $cleanPhone = '977' . $cleanPhone;
        }

        return 'https://api.whatsapp.com/send?phone=' . $cleanPhone . '&text=' . urlencode($message);
    }

    /**
     * Send automated WhatsApp notification message using Twilio API (if credentials configured).
     */
    public static function send(?string $phone, string $message): bool
    {
        if (empty($phone)) {
            return false;
        }

        $sid = Setting::get('twilio_account_sid', config('services.twilio.sid'));
        $token = Setting::get('twilio_auth_token', config('services.twilio.token'));
        $from = Setting::get('whatsapp_from_number', config('services.twilio.whatsapp_from', 'whatsapp:+14155238886'));

        if (!$sid || !$token) {
            return false;
        }

        $cleanPhone = preg_replace('/[^0-9+]/', '', $phone);
        if (!str_starts_with($cleanPhone, '+')) {
            $cleanPhone = '+' . (strlen($cleanPhone) === 10 ? '977' . $cleanPhone : $cleanPhone);
        }

        $to = str_starts_with($cleanPhone, 'whatsapp:') ? $cleanPhone : ('whatsapp:' . $cleanPhone);

        try {
            $response = Http::withBasicAuth($sid, $token)
                ->asForm()
                ->post("https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json", [
                    'From' => $from,
                    'To'   => $to,
                    'Body' => $message,
                ]);

            return $response->successful();
        } catch (\Throwable $e) {
            Log::error("WhatsApp API dispatch error: " . $e->getMessage());
            return false;
        }
    }
}
