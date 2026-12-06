<?php

namespace App\Support;

use App\Models\SiteSetting;

class EducationPrograms
{
    private const DEFAULT_BUTTON_LABEL = 'Link Pendaftaran';
    private const DEFAULT_BUTTON_URL = null;

    public static function all(): array
    {
        return array_column(self::cards(), 'title');
    }

    public static function cards(): array
    {
        $defaults = config('education.cards', []);
        $saved = SiteSetting::getValue('education_programs');

        if ($saved === null) {
            return array_map(fn (array $card) => [
                ...$card,
                'image_path' => null,
                'button_label' => self::DEFAULT_BUTTON_LABEL,
                'button_url' => self::DEFAULT_BUTTON_URL,
            ], $defaults);
        }

        $programs = json_decode($saved, true);
        if (! is_array($programs)) {
            return array_map(fn (array $card) => [
                ...$card,
                'image_path' => null,
                'button_label' => self::DEFAULT_BUTTON_LABEL,
                'button_url' => self::DEFAULT_BUTTON_URL,
            ], $defaults);
        }

        $defaultDescriptions = collect($defaults)->keyBy('title');
        $cards = [];

        foreach ($programs as $program) {
            if (is_string($program)) {
                $title = trim($program);
                $description = $defaultDescriptions->get($title)['description']
                    ?? "Hubungi tim Natusi untuk mendapatkan informasi lengkap mengenai {$title}.";
                $imagePath = null;
                $buttonLabel = self::DEFAULT_BUTTON_LABEL;
                $buttonUrl = self::DEFAULT_BUTTON_URL;
            } elseif (is_array($program)) {
                $title = trim((string) ($program['title'] ?? ''));
                $description = trim((string) ($program['description'] ?? ''));
                $imagePath = is_string($program['image_path'] ?? null) ? $program['image_path'] : null;
                $buttonLabel = self::DEFAULT_BUTTON_LABEL;
                $buttonUrl = trim((string) ($program['button_url'] ?? '')) ?: self::DEFAULT_BUTTON_URL;
                if ($buttonUrl === '#kontak') {
                    $buttonUrl = null;
                }
            } else {
                continue;
            }

            if ($title !== '' && ! array_key_exists($title, $cards)) {
                $cards[$title] = [
                    'title' => $title,
                    'description' => $description,
                    'image_path' => $imagePath,
                    'button_label' => $buttonLabel,
                    'button_url' => $buttonUrl,
                ];
            }
        }

        return array_values($cards);
    }

    public static function replace(array $cards): void
    {
        $defaultDescriptions = collect(config('education.cards', []))->keyBy('title');
        $cards = array_map(function (array $card) use ($defaultDescriptions) {
            $title = trim((string) ($card['title'] ?? ''));
            $description = trim((string) ($card['description'] ?? ''));
            $imagePath = is_string($card['image_path'] ?? null) ? $card['image_path'] : null;
            $buttonLabel = self::DEFAULT_BUTTON_LABEL;
            $buttonUrl = trim((string) ($card['button_url'] ?? '')) ?: self::DEFAULT_BUTTON_URL;
            if ($buttonUrl === '#kontak') {
                $buttonUrl = null;
            }

            if ($description === '') {
                $description = $defaultDescriptions->get($title)['description']
                    ?? "Hubungi tim Natusi untuk mendapatkan informasi lengkap mengenai {$title}.";
            }

            return [
                'title' => $title,
                'description' => $description,
                'image_path' => $imagePath,
                'button_label' => $buttonLabel,
                'button_url' => $buttonUrl,
            ];
        }, array_values($cards));

        SiteSetting::setValue('education_programs', json_encode($cards, JSON_UNESCAPED_UNICODE));
    }
}
