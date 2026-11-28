<?php

namespace App\Support;

use App\Models\Setting;

class EmailBranding
{
    public static function brandColor(): string
    {
        return Setting::get('email_templates', 'primary_color', '#1b405e');
    }

    public static function logoPath(): string
    {
        return Setting::get('email_templates', 'logo_path', 'front/images/logo-white.png');
    }

    public static function logoUrl(): string
    {
        return asset(self::logoPath());
    }

    public static function embedLogo(mixed $message = null): string
    {
        $path = public_path(self::logoPath());
        if ($message && file_exists($path)) {
            try {
                return $message->embed($path);
            } catch (\Throwable $e) {
                return self::logoUrl();
            }
        }
        return self::logoUrl();
    }

    public static function siteName(): string
    {
        $raw = Setting::get('general', 'site_name', 'AZ Aluminium');
        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded[app()->getLocale()] ?? ($decoded['en'] ?? 'AZ Aluminium');
            }
            return $raw !== '' ? $raw : 'AZ Aluminium';
        }
        return 'AZ Aluminium';
    }

    public static function fromName(): string
    {
        $v = Setting::get('email_templates', 'from_name', '');
        return $v ?: (config('mail.from.name') ?: 'AZ Aluminium');
    }

    public static function fromAddress(): string
    {
        $v = Setting::get('email_templates', 'from_address', '');
        return $v ?: (config('mail.from.address') ?: 'info@azaluminium.com');
    }

    public static function contactEmail(): string
    {
        $v = Setting::get('email_templates', 'from_address', '');
        return $v ?: Setting::get('general', 'site_email', 'info@azaluminium.com');
    }

    public static function contactPhone(): string
    {
        return Setting::get('general', 'site_phone', '+31 20 555 0100');
    }

    public static function headerText(?string $locale = null): string
    {
        $locale = $locale ?: app()->getLocale();
        $v = Setting::get('email_templates', 'header_' . $locale, '');
        if ($v !== '') {
            return $v;
        }
        return Setting::get('email_templates', 'header_en', 'Premium Aluminium Solutions');
    }

    public static function footerText(?string $locale = null): string
    {
        $locale = $locale ?: app()->getLocale();
        $v = Setting::get('email_templates', 'footer_' . $locale, '');
        if ($v !== '') {
            return $v;
        }
        return Setting::get('email_templates', 'footer_en', '');
    }
}