<?php

namespace App\Http\Middleware;

use App\Services\ApiService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfApiToken
{
    public function __construct(protected ApiService $api)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        if ($this->api->isAuthenticated()) {
            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}
