<?php

namespace Tests\Unit;

use CodeIgniter\Test\CIUnitTestCase;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * @internal
 */
final class UiHelperTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        helper('ui');
    }

    public function testCleanTextFixesSpacesAndArabicDigits(): void
    {
        $this->assertSame('أ ب ح 1024', clean_text("  أ ب  ح \t ١٠٢٤ "));
        $this->assertSame('', clean_text(null));
        $this->assertSame('', clean_text(['an', 'array']));
    }

    public function testDateIsWrittenInArabic(): void
    {
        $this->assertSame('5 يناير 2026، 09:07', ar_datetime('2026-01-05 09:07:59'));
        $this->assertSame('', ar_datetime(null));
        $this->assertSame('', ar_datetime('not a date'));
    }

    #[DataProvider('vehicleCounts')]
    public function testNounFollowsTheNumber(int $n, string $expected): void
    {
        $this->assertSame($expected, ar_vehicles($n));
    }

    public static function vehicleCounts(): iterable
    {
        yield [1, 'مركبة واحدة'];
        yield [2, 'مركبتين'];
        yield [3, '3 مركبات'];
        yield [10, '10 مركبات'];
        yield [11, '11 مركبة'];
        yield [100, '100 مركبة'];
        yield [105, '105 مركبات'];
    }

    #[DataProvider('sinceDates')]
    public function testTimeSinceIsCountedInCalendarDays(string $date, string $expected): void
    {
        $now = strtotime('2026-12-26 00:30:00');

        $this->assertSame($expected, ar_since($date, $now));
    }

    public static function sinceDates(): iterable
    {
        yield 'same day'               => ['2026-12-26 00:10:00', 'منذ اليوم'];
        yield 'one hour ago, last day' => ['2026-12-25 23:30:00', 'منذ أمس'];
        yield 'two days'               => ['2026-12-24 12:00:00', 'منذ يومين'];
        yield 'three days'             => ['2026-12-23 12:00:00', 'منذ 3 أيام'];
        yield 'twelve days'            => ['2026-12-14 12:00:00', 'منذ 12 يوماً'];
        yield 'a hundred days'         => ['2026-09-17 12:00:00', 'منذ 100 يوم'];
    }
}
