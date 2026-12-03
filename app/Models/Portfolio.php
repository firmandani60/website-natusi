<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    protected $fillable = [
        'client',
        'project_title',
        'category',
        'year',
        'tech',
        'summary',
        'cover_image_path',
        'sample_image_paths',
        'project_details',
        'challenge',
        'solution',
        'complexity',
        'outcome',
        'accent',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'sample_image_paths' => 'array',
        ];
    }

    public function getSampleImageUrlsAttribute(): array
    {
        return collect($this->sample_image_paths ?? [])
            ->map(fn (string $path) => \Illuminate\Support\Facades\Storage::disk('public')->url($path))
            ->all();
    }

    public function getTechListAttribute(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', $this->tech))));
    }
}
