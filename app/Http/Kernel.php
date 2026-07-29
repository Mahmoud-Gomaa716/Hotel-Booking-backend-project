<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
  protected $middlewareGroups = [
    'api' => [
        \App\Http\Middleware\Cors::class, // CORS أول حاجة
        'throttle:api',                  // الحد الأقصى للـ requests
        \Illuminate\Routing\Middleware\SubstituteBindings::class, // ضروري لـ route bindings
    ],
];


    protected $routeMiddleware = [
        'auth' => \App\Http\Middleware\Authenticate::class,
        'isAdmin' => \App\Http\Middleware\IsAdmin::class,
    ];
}
