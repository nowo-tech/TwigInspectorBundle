<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/** Temporary: proves that CI turns red when a test fails. Never merged. */
final class BrokenOnPurposeTest extends TestCase
{
    public function testFails(): void
    {
        self::assertSame('red', 'green');
    }
}
