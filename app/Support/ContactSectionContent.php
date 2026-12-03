<?php

namespace App\Support;

use App\Models\HomeAboutContent;
use App\Models\SiteSetting;

class ContactSectionContent
{
    public static function forLocale(string $locale, ?HomeAboutContent $legacyContent = null): array
    {
        $defaults = config("contact_section.{$locale}", config('contact_section.ID'));
        $legacyTitle = $legacyContent?->cta_banner_title;
        $legacy = is_string($legacyTitle) && $legacyTitle !== '' ? ['title' => $legacyTitle] : [];

        $saved = SiteSetting::getValue('contact_section_' . strtolower($locale));
        $saved = $saved ? json_decode($saved, true, 512, JSON_THROW_ON_ERROR) : [];

        return array_replace($defaults, $legacy, array_intersect_key($saved, $defaults));
    }

    public static function saveLocale(string $locale, array $content): void
    {
        SiteSetting::setValue(
            'contact_section_' . strtolower($locale),
            json_encode($content, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        );
    }
}
