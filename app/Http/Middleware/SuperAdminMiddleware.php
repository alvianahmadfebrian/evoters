<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SuperAdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            abort(403, 'Akses ditolak.');
        }

        if ($user->isEventAdmin()) {
            // Redirect event_admin straight to their assigned event if they hit dashboard or events list
            if ($request->routeIs('cms.dashboard') || $request->routeIs('cms.events.index')) {
                return redirect()->route('cms.events.show', $user->event_id);
            }

            abort(403, 'Akses ditolak. Halaman ini hanya untuk administrator utama.');
        }

        if (!$user->isAdmin()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk administrator utama.');
        }

        return $next($request);
    }
}
