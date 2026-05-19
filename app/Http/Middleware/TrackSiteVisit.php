<?php

namespace App\Http\Middleware;

use App\Models\SiteVisit;
use App\Support\DeviceDetector;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackSiteVisit
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($this->shouldTrack($request, $response)) {
            SiteVisit::create([
                'device_type' => DeviceDetector::fromUserAgent($request->userAgent()),
                'visited_at' => now(),
                'session_id' => $request->session()->getId(),
            ]);
        }

        return $response;
    }

    private function shouldTrack(Request $request, Response $response): bool
    {
        if (! $request->isMethod('GET')) {
            return false;
        }

        if ($request->ajax() || $request->expectsJson()) {
            return false;
        }

        if (! $response->isSuccessful()) {
            return false;
        }

        $path = $request->path();
        if (
            str_starts_with($path, 'build/')
            || str_starts_with($path, 'storage/')
            || str_starts_with($path, 'images/')
            || $path === 'up'
        ) {
            return false;
        }

        $sessionId = $request->session()->getId();
        $throttleKey = 'site_visit_logged_'.$sessionId;
        if ($request->session()->get($throttleKey) === now()->format('Y-m-d H:i')) {
            return false;
        }

        $request->session()->put($throttleKey, now()->format('Y-m-d H:i'));

        return true;
    }
}
