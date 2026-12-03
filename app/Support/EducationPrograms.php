<?php

namespace App\Support;

use App\Models\SiteSetting;

class EducationPrograms
{
    public static function all(): array
    {
        $saved = SiteSetting::getValue('education_programs');
        if ($saved === null) {
            return config('education.programs', []);
        }

        $programs = json_decode($saved, true);

        return is_array($programs)
            ? array_values(array_unique(array_filter(array_map(
                fn ($program) => is_string($program) ? trim($program) : '',
                $programs
            ))))
            : config('education.programs', []);
    }

    public static function replace(array $programs): void
    {
        SiteSetting::setValue('education_programs', json_encode(array_values($programs), JSON_UNESCAPED_UNICODE));
    }
}
