<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RailwayIngress
{
    public function handle(Request $request, Closure $next)
    {
        // Opt in only for a Railway HTTP-edge listener with no untrusted ingress.
        // Never use caller-controlled forwarding headers on other deployments.
        if (config('partyplanner.trust_railway_edge', false)) {
            $ip = $request->header('X-Real-IP');
            if (is_string($ip) && filter_var($ip, FILTER_VALIDATE_IP)) {
                $request->server->set('REMOTE_ADDR', $ip);
            }
            if ($request->header('X-Forwarded-Proto') === 'https') {
                $request->server->set('HTTPS', 'on');
                $request->server->set('SERVER_PORT', 443);
            }
        }

        return $next($request);
    }
}
