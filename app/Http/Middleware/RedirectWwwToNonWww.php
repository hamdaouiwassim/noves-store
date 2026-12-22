<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectWwwToNonWww
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();

        if (str_starts_with(strtolower($host), 'www.')) {
            $nonWwwHost = substr($host, 4);
            $port = $request->getPort();
            $scheme = $request->getScheme();
            $isDefaultPort = ($scheme === 'http' && $port === 80) || ($scheme === 'https' && $port === 443);
            $portSuffix = $isDefaultPort ? '' : ':' . $port;

            $targetUrl = $scheme . '://' . $nonWwwHost . $portSuffix . $request->getRequestUri();

            return redirect()->away($targetUrl, 301);
        }

        return $next($request);
    }
}
