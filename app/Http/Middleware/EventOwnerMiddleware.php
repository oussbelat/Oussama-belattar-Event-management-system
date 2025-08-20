<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Event;

class EventOwnerMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $event = $request->route('event');
        
        // If event is not found or user doesn't own it
        if (!$event || $event->user_id !== session('user_id')) {
            return redirect()->route('organisateur.dashboard')
                ->with('error', 'You can only edit your own events.');
        }

        return $next($request);
    }
}
