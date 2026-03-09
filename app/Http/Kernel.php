<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * Add any middleware the application requires in addition to Laravel's
     * defaults. We avoid redefining the entire array so that future upgrades
     * to the framework continue to work without replicating every line.
     */

    protected $middlewareGroups = [
        'web' => [
            // make sure the user always lands on the URL that matches APP_URL;
            // this avoids cookies being dropped when "localhost" vs "127.0.0.1"
            \App\Http\Middleware\ForceCanonicalHost::class,
        ],
    ];

    protected $middlewareAliases = [
        // the role middleware was added by our application previously
        'role' => \App\Http\Middleware\RoleMiddleware::class,
    ];
}
