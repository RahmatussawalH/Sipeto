<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // NOTE: we intentionally *do not* set a domain for the session cookie here.
        // Setting a domain (even dynamically) will restrict the cookie to the
        // exact hostname that served the response. In development it's common to
        // hit the app using `localhost`, `127.0.0.1`, or a custom host, and a
        // mismatched domain would cause the browser to omit the cookie on the
        // subsequent request. That results in a successful login followed by a
        // redirect back to `/login` because the session appears to be missing.
        //
        // The real fix is to consistently use a single host (or configure a
        // canonical redirect), so we leave `session.domain` null and avoid
        // interfering with the browser's normal behaviour.
        //
        // If you need a canonical hostname for production, consider adding a
        // middleware that redirects to `config('app.url')` instead.
    }
}
