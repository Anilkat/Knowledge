<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class EnsureUserIsApproved
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if ($user) {
            // Allow admins to bypass approval entirely
            if ($user->hasRole('admin')) {
                return $next($request);
            }

            // Check if user is approved
            if ($user->approval_status !== 'approved') {
                // If they are on a route that is NOT the pending route or logout, redirect them
                if (!$request->routeIs('approval.pending') && !$request->routeIs('logout')) {
                    return redirect()->route('approval.pending');
                }
            }
        }

        return $next($request);
    }
}
