<?php

namespace App\Http\Middleware;

use App\Support\ProductionUrls;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecureProductionUrls
{
    public function handle(Request $request, Closure $next): Response
    {
        // Reapply after the HTTP request is bound, including Livewire endpoints.
        ProductionUrls::configure();

        $response = $next($request);

        if (app()->isProduction() && str_contains((string) $response->headers->get('Content-Type'), 'text/html')) {
            $response->headers->set('Content-Security-Policy', 'upgrade-insecure-requests', false);
        }

        return $response;
    }
}
