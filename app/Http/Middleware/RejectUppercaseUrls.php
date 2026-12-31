<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RejectUppercaseUrls
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!in_array($request->method(), ['GET', 'HEAD'], true)) {
            return $next($request);
        }

        $path = rawurldecode($request->getPathInfo());
        $trimmed = ltrim($path, '/');

        if ($trimmed === '') {
            return $next($request);
        }

        if (preg_match('#^(admin|livewire|cms-media|cms-uploads|storage|build|vendor)(/|$)#i', $trimmed)) {
            return $next($request);
        }

        if (
            preg_match('/\.(png|jpe?g|gif|webp|svg|ico|avif|css|js|map|woff2?|ttf|eot|pdf|xml|txt|json|mp4|webm)$/i', $trimmed)
            || is_file(public_path($trimmed))
        ) {
            return $next($request);
        }

        if (preg_match('/[A-Z]/', $path)) {
            abort(404);
        }

        return $next($request);
    }
}

