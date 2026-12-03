<?php

namespace App\Http\Controllers;

use App\Models\HomeAboutContent;
use App\Models\Portfolio;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PortfolioDetailController extends Controller
{
    public function show(Portfolio $portfolio): View
    {
        abort_unless($portfolio->is_published, 404);

        $siteSettings = SiteSetting::allAsMap();
        $homeId = HomeAboutContent::where('lang', 'ID')->first();
        $homeEn = HomeAboutContent::where('lang', 'EN')->first() ?? $homeId;
        $coverImageUrl = $portfolio->cover_image_path
            ? Storage::disk('public')->url($portfolio->cover_image_path)
            : null;
        $relatedPortfolios = Portfolio::where('is_published', true)
            ->where('id', '!=', $portfolio->id)
            ->latest()
            ->take(3)
            ->get()
            ->map(fn (Portfolio $related) => [
                'title' => $related->project_title,
                'client' => $related->client,
                'category' => $related->category,
                'year' => $related->year,
                'summary' => $related->summary,
                'cover_url' => $related->cover_image_path
                    ? Storage::disk('public')->url($related->cover_image_path)
                    : null,
                'url' => route('portfolio.show', $related),
            ]);

        return view('portfolio.show', [
            'portfolio' => $portfolio,
            'relatedPortfolios' => $relatedPortfolios,
            'siteSettings' => $siteSettings,
            'homeId' => $homeId,
            'homeEn' => $homeEn,
            'coverImageUrl' => $coverImageUrl,
            'applicationJob' => null,
        ]);
    }
}
