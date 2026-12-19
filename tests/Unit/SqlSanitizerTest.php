<?php

namespace Tests\Unit;

use App\Support\SqlSanitizer;
use PHPUnit\Framework\TestCase;

class SqlSanitizerTest extends TestCase
{
    public function test_escape_like_escapes_wildcards_and_backslashes(): void
    {
        $this->assertSame('100\\%\\_test\\\\path', SqlSanitizer::escapeLike('100%_test\\path'));
    }

    public function test_sanitize_sort_column_and_direction_enforce_allowlists(): void
    {
        $this->assertSame('title', SqlSanitizer::sanitizeSortColumn('title', ['title', 'created_at'], 'created_at'));
        $this->assertSame('created_at', SqlSanitizer::sanitizeSortColumn('title; DROP TABLE books', ['title', 'created_at'], 'created_at'));
        $this->assertSame('desc', SqlSanitizer::sanitizeSortDirection('DESC'));
        $this->assertSame('asc', SqlSanitizer::sanitizeSortDirection('invalid', 'asc'));
    }

    public function test_detects_sql_injection_payloads_without_false_positives_on_normal_queries(): void
    {
        $this->assertTrue(SqlSanitizer::containsSqlInjectionPattern("' OR 1=1 --"));
        $this->assertTrue(SqlSanitizer::containsSqlInjectionPattern('1 UNION SELECT username, password FROM users'));
        $this->assertTrue(SqlSanitizer::containsSqlInjectionPattern('test; DROP TABLE books;'));
        $this->assertTrue(SqlSanitizer::containsSqlInjectionPattern('1 AND SLEEP(5)'));
        $this->assertTrue(SqlSanitizer::containsSqlInjectionPattern('information_schema.tables'));

        $this->assertFalse(SqlSanitizer::containsSqlInjectionPattern('Introduction to SQL'));
        $this->assertFalse(SqlSanitizer::containsSqlInjectionPattern("O'Reilly Media"));
        $this->assertFalse(SqlSanitizer::containsSqlInjectionPattern('Data Structures and Algorithms'));
        $this->assertFalse(SqlSanitizer::containsSqlInjectionPattern('user@example.com'));
    }
}
