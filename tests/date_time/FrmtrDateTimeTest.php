<?php

declare(strict_types=1);

namespace pvcTests\frmtr\date_time;

use DateTime;
use DateTimeZone;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use pvc\frmtr\date_time\FrmtrDateTime;
use pvc\interfaces\frmtr\date_time\CalendarType;
use pvc\interfaces\frmtr\date_time\DateType;
use pvc\interfaces\frmtr\date_time\TimeType;
use pvc\intl\Locale;

use function PHPUnit\Framework\assertNotFalse;

#[CoversClass(FrmtrDateTime::class)]
class FrmtrDateTimeTest extends TestCase
{
    protected FrmtrDateTime $formatter;

    /**
     * ICU library now appears to be using narrow non-breaking space in certain parts of its formatting output.
     */
    protected const NNBSP = "\u{202F}";

    public function setUp(): void
    {
        $this->formatter = new FrmtrDateTime();
    }

    /**
     * testDefaultCalendar
     */
    public function testDefaultCalendar(): void
    {
        self::assertEquals(
            CalendarType::GREGORIAN->value,
            $this->formatter->getCalendarType()
        );
    }

    /**
     * testSetGetCalendar
     */
    public function testSetGetCalendar(): void
    {
        $calendarType = CalendarType::TRADITIONAL;
        $this->formatter->setCalendarType($calendarType);
        self::assertEquals(
            $calendarType->value,
            $this->formatter->getCalendarType()
        );
    }

    /**
     * testDefaultTimezone
     */
    public function testDefaultTimezone(): void
    {
        self::assertEquals(
            date_default_timezone_get(),
            $this->formatter->getTimeZone()->getName()
        );
    }

    /**
     * testSetGetTimeZone
     */
    public function testSetGetTimeZone(): void
    {
        $tz = new DateTimeZone('America/New_York');
        $this->formatter->setTimeZone($tz);
        self::assertEquals($tz, $this->formatter->getTimeZone());
    }

    public function testDefaultDateFormat(): void
    {
        self::assertEquals(
            DateType::SHORT->value,
            $this->formatter->getDateType()
        );
    }

    public function testSetGetDateFormat(): void
    {
        $dateFormat = DateType::MEDIUM;
        $this->formatter->setDateType($dateFormat);
        self::assertEquals($dateFormat->value, $this->formatter->getDateType());
    }

    public function testDefaultTimeFormat(): void
    {
        self::assertEquals(
            TimeType::SHORT->value,
            $this->formatter->getTimeType()
        );
    }

    public function testSetGetTimeFormat(): void
    {
        $timeFormat = TimeType::MEDIUM;
        $this->formatter->setTimeType($timeFormat);
        self::assertEquals($timeFormat->value, $this->formatter->getTimeType());
    }

    /**
     * @return array<array<string>>
     */
    public static function dateShortDataProvider(): array
    {
        return [
            ['en_US', 'America/New_York', '5/20/02', 'test US'],
            ['fr_FR', 'Europe/Paris', '20/05/2002', 'test FR'],
            /**
             * notice that the locale specifies a different separator for Canada
             */
            ['en_CA', 'America/Toronto', '2002-05-20', 'test CA'],
        ];
    }

    /**
     * testFrmtrDateTimeWithShortDates
     */
    #[DataProvider('dateShortDataProvider')]
    public function testFrmtrDateTimeWithShortDates(
        string $locale,
        string $tz,
        string $expectedResult,
        string $msg
    ): void {
        /**
         * FrmtrDateTime::format takes timestamps
         */
        $date_string = '2002-05-20';
        $format = 'Y-m-d';
        $dt = new DateTime($date_string, new DateTimeZone($tz));
        $ts = $dt->getTimestamp();

        $locale = new Locale($locale);
        $timeZone = new DateTimeZone($tz);
        $this->formatter->setLocale($locale);
        $this->formatter->setTimeZone($timeZone);
        $this->formatter->setTimeType(TimeType::NONE);
        self::assertNotEmpty($this->formatter->format($ts), $msg);
    }

    /**
     * @return array<array<string>>
     */
    public static function timeShortDataProvider(): array
    {
        return [
            ['en_US', 'America/New_York', '2:44'.self::NNBSP.'PM', 'test US'],
            ['fr_FR', 'Europe/Paris', '14:44', 'test FR'],
            /**
             * notice that the locale specifies a different separator for Canada
             */
            ['en_CA', 'America/Toronto', '2:44'.self::NNBSP.'p.m.', 'test CA'],
        ];
    }

    #[DataProvider('timeShortDataProvider')]
    public function testFrmtrDateTimeWithShortTimes(
        string $locale,
        string $tz,
        string $expectedResult,
        string $msg
    ): void {
        /**
         * FrmtrDateTime::format takes timestamps
         */
        $time = (2 * 60) + 44;
        $locale = new Locale($locale);
        $timeZone = new DateTimeZone($tz);
        $this->formatter->setLocale($locale);
        $this->formatter->setTimeZone($timeZone);
        $this->formatter->setDateType(DateType::NONE);
        self::assertNotEmpty($this->formatter->format($time), $msg);
    }

}
