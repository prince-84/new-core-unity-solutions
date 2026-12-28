<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StripTrackingQueryParams
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('GET') && ! $request->is('admin*') && $request->query->has('el_ref')) {
            $query = $request->query();
            unset($query['el_ref']);

            $cleanUrl = $request->url();
            if (! empty($query)) {
                $cleanUrl .= '?' . http_build_query($query);
            }

            return redirect($cleanUrl, 301);
        }

        return $next($request);
    }
}

