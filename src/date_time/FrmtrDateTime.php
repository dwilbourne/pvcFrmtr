<?php

/**
 * @author: Doug Wilbourne (dougwilbourne@gmail.com)
 */

declare(strict_types=1);

namespace pvc\frmtr\date_time;

use DateTimeZone;
use IntlDateFormatter;
use pvc\frmtr\FrmtrAbstract;
use pvc\interfaces\frmtr\date_time\CalendarType;
use pvc\interfaces\frmtr\date_time\DateType;
use pvc\interfaces\frmtr\date_time\TimeType;

/**
 * Class FrmtrDateTimeAbstract
 *
 * @extends FrmtrAbstract<float|int>
 */
class FrmtrDateTime extends FrmtrAbstract
{
    protected CalendarType $calendarType = CalendarType::GREGORIAN;
    protected DateTimeZone $timeZone;
    protected DateType $dateType = DateType::SHORT;
    protected TimeType $timeType = TimeType::SHORT;

    public function getCalendarType(): int
    {
        return $this->calendarType->value;
    }

    public function setCalendarType(CalendarType $calendarType): void
    {
        $this->calendarType = $calendarType;
    }

    /**
     * null defaults to the timezone returned by date_default_timezone_get
     */
    public function getTimeZone(): DateTimeZone
    {
        return $this->timeZone ?? new DateTimeZone(date_default_timezone_get());
    }

    /**
     * @param DateTimeZone $timeZone
     */
    public function setTimeZone(DateTimeZone $timeZone): void
    {
        $this->timeZone = $timeZone;
    }

    public function setDateType(DateType $dateType): void
    {
        $this->dateType = $dateType;
    }

    public function getDateType(): int
    {
        return $this->dateType->value;
    }

    public function setTimeType(TimeType $timeType): void
    {
        $this->timeType = $timeType;
    }

    public function getTimeType(): int
    {
        return $this->timeType->value;
    }


    /**
     * format
     *
     * The IntlDateFormatter class can take a wide variety of arguments.  However, this class attempts to strip away as
     * much complexity as possible.  I believe dates/times should be stored as timestamps.  DateTime (and
     * DateTimeImmutable) objects suffer from the fact that the timezone used in creating the DateTime object is
     * essentially not used for any other purpose than creating a timestamp from the DateTime object.  For example
     * DateTime::diff does not respect the timezone of the DateTime object.  The array produced by localtime() is
     * just a more detailed representation the int/float produced by time().
     *
     * Because this class extends Frmtr, the argument is named 'value', but it would be better to name it 'timestamp'
     *
     * @param float|int $value
     */
    public function format($value): string
    {
        $frmtr = new IntlDateFormatter(
            (string)$this->locale,
            $this->getDateType(),
            $this->getTimeType(),
            $this->getTimeZone()->getName(),
            $this->getCalendarType()
        );

        return $frmtr->format($value) ?: '';
    }
}
