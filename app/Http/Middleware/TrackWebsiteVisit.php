<?php

namespace App\Http\Middleware;

use App\Models\WebsiteVisit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackWebsiteVisit
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->isMethod('GET') && $request->getHost() !== '') {
            $sessionId = hash('sha256', $request->session()->getId());
            $ipHash = hash('sha256', $request->ip() ?: 'unknown');

            $key = 'natusi_visit_recorded_' . now()->toDateString();

            if (! $request->session()->has($key)) {
                WebsiteVisit::create([
                    'session_id' => $sessionId,
                    'ip_hash' => $ipHash,
                    'page_path' => '/' . ltrim($request->path(), '/'),
                ]);

                $request->session()->put($key, true);
            }
        }

        return $response;
    }
}
