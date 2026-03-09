<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ForceCanonicalHost
{
    /**
     * Handle an incoming request.
     *
     * If the request host differs from the host portion of APP_URL we redirect
     * to the canonical URL. This prevents users from bouncing between
     * localhost/127.0.0.1 (or other variants) and losing their session cookie.
     *
     * We treat 'localhost' and '127.0.0.1' as equivalent to avoid redirects
     * in local development.
     */
    public function handle(Request $request, Closure $next)
    {
        $canonical = parse_url(config('app.url'), PHP_URL_HOST);

        if ($canonical) {
            $current = $request->getHost();

            // Normalize localhost variants
            $normalizedCanonical = $this->normalizeLocalhost($canonical);
            $normalizedCurrent = $this->normalizeLocalhost($current);

            if ($normalizedCanonical !== $normalizedCurrent) {
                $scheme = $request->getScheme();
                $port = $request->getPort();
                $uri = $request->getRequestUri();

                // Use the canonical host, but preserve the port if it's not standard
                $canonicalUrl = $scheme . '://' . $canonical;
                if (($scheme === 'https' && $port !== 443) || ($scheme === 'http' && $port !== 80)) {
                    $canonicalUrl .= ':' . $port;
                }
                $canonicalUrl .= $uri;

                return redirect()->to($canonicalUrl);
            }
        }

        return $next($request);
    }

    /**
     * Normalize localhost variants to a common value.
     */
    private function normalizeLocalhost(string $host): string
    {
        if (in_array($host, ['localhost', '127.0.0.1', '::1'])) {
            return 'localhost';
        }
        return $host;
    }
}

