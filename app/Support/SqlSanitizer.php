<?php

namespace App\Support;

class SqlSanitizer
{
    /**
     * High-confidence SQL injection patterns that should never appear in normal request parameters.
     */
    private const INJECTION_PATTERNS = [
        '/\bunion\s+(?:all\s+)?select\b/i',
        '/;\s*(?:drop|alter|truncate|delete|insert|update|create|replace|grant|revoke)\s+/i',
        '/(?:\'|")\s*(?:or|and)\s+(?:\d+\s*=\s*\d+|\'[^\']*\'\s*=\s*\'[^\']*\'|"[^"]*"\s*=\s*"[^"]*")/i',
        '/\b(?:sleep|benchmark)\s*\(\s*\d+\s*\)/i',
        '/\b(?:load_file|into\s+outfile|into\s+dumpfile)\b/i',
        '/(?:\'|")\s*(?:--|#|\/\*)/i',
        '/\binformation_schema\.(?:tables|columns|schemata)\b/i',
    ];

    /**
     * Escape LIKE wildcard characters (backslash, percent, underscore).
     */
    public static function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);
    }

    /**
     * Restrict a sort column to a strict allowlist.
     *
     * @param  array<int, string>  $allowedColumns
     */
    public static function sanitizeSortColumn(?string $column, array $allowedColumns, string $default): string
    {
        if ($column !== null && in_array($column, $allowedColumns, true)) {
            return $column;
        }

        return $default;
    }

    /**
     * Restrict a sort direction to 'asc' or 'desc'.
     */
    public static function sanitizeSortDirection(?string $direction, string $default = 'asc'): string
    {
        $normalized = strtolower((string) $direction);

        return in_array($normalized, ['asc', 'desc'], true) ? $normalized : $default;
    }

    /**
     * Check whether a string contains a high-confidence SQL injection payload.
     */
    public static function containsSqlInjectionPattern(string $value): bool
    {
        if ($value === '') {
            return false;
        }

        foreach (self::INJECTION_PATTERNS as $pattern) {
            if (preg_match($pattern, $value) === 1) {
                return true;
            }
        }

        return false;
    }
}
