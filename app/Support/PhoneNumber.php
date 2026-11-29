<?php

namespace App\Support;

class PhoneNumber
{
    public static function normalizeLocal(string $value): string
    {
        $digits = preg_replace('/\D+/', '', $value) ?? '';

        if (str_starts_with($digits, '62')) {
            return '0' . substr($digits, 2);
        }

        if (str_starts_with($digits, '8')) {
            return '0' . $digits;
        }

        return $digits;
    }

    public static function toInternational(string $value): string
    {
        $local = self::normalizeLocal($value);

        if (str_starts_with($local, '0')) {
            return '62' . substr($local, 1);
        }

        return $local;
    }

    public static function toWhatsAppUrl(string $value, ?string $message = null): string
    {
        $url = 'https://wa.me/' . self::toInternational($value);

        if ($message !== null && $message !== '') {
            $url .= '?text=' . urlencode($message);
        }

        return $url;
    }
}
