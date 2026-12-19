<?php

namespace App\Http\Middleware;

use App\Support\SqlSanitizer;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class PreventSqlInjection
{
    /**
     * Fields excluded from inspection (e.g. passwords, CSRF tokens, or long rich-text fields).
     *
     * @var array<int, string>
     */
    private const EXCLUDED_KEYS = [
        '_token',
        '_method',
        'password',
        'password_confirmation',
        'current_password',
    ];

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($this->hasMaliciousInput($request->query()) || $this->hasMaliciousInput($request->request->all(), $request)) {
            Log::warning('Blocked potential SQL injection attempt.', [
                'ip' => $request->ip(),
                'method' => $request->method(),
                'path' => $request->path(),
            ]);

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'Invalid request input detected.',
                ], 403);
            }

            abort(403, 'Invalid request input detected.');
        }

        return $next($request);
    }

    /**
     * Recursively inspect request input arrays for SQL injection payloads.
     *
     * @param  array<mixed>  $inputs
     */
    private function hasMaliciousInput(array $inputs, ?Request $request = null): bool
    {
        foreach ($inputs as $key => $value) {
            if (in_array((string) $key, self::EXCLUDED_KEYS, true)) {
                continue;
            }

            if (is_array($value)) {
                if ($this->hasMaliciousInput($value, $request)) {
                    return true;
                }

                continue;
            }

            if (is_string($value) && SqlSanitizer::containsSqlInjectionPattern($value)) {
                return true;
            }
        }

        return false;
    }
}
