<?php

namespace App\Http\Middleware;

use App\Models\Candidate;
use App\Models\Event;
use App\Models\EventCategory;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !$user->canAccessCms()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk administrator.');
        }

        // Enforce strict single-event scoping for event_admin accounts
        if ($user->isEventAdmin()) {
            $routeEvent = $request->route('event');
            if ($routeEvent) {
                $eventId = $routeEvent instanceof Event ? $routeEvent->id : (int) $routeEvent;
                if (!$user->canManageEvent($eventId)) {
                    abort(403, 'Akses ditolak. Akun Anda hanya dapat mengelola event yang ditugaskan.');
                }
            }

            $routeCandidate = $request->route('candidate');
            if ($routeCandidate instanceof Candidate && !$user->canManageEvent($routeCandidate->event_id)) {
                abort(403, 'Akses ditolak. Kandidat ini bukan bagian dari event Anda.');
            }

            $routeCategory = $request->route('category');
            if ($routeCategory instanceof EventCategory && !$user->canManageEvent($routeCategory->event_id)) {
                abort(403, 'Akses ditolak. Kategori ini bukan bagian dari event Anda.');
            }
        }

        return $next($request);
    }
}
