<?php
/**
 * @author: Doug Wilbourne (dougwilbourne@gmail.com)
 */

declare(strict_types=1);

namespace pvc\frmtr\numeric;

use NumberFormatter;
use Override;
use pvc\frmtr\err\FrmtrException;
use pvc\frmtr\err\FrmtrExceptionCode;
use pvc\interfaces\intl\LocaleInterface;
use pvc\interfaces\struct\range\RangeInterface;

/**
 * Class FrmtrFloat
 *
 * @extends FrmtrNumber<float>
 */
class FrmtrFloat extends FrmtrNumber
{
    /**
     * @param  RangeInterface<int>  $fractionalDigits
     */
    public function __construct(
        protected RangeInterface $fractionalDigits,
        ?LocaleInterface $locale = null)
    {
        /**
         * What's going on here?
         *
         * fractional digits only apply to formatting, not to parsing, and they specify what to do
         * if the underlying decimal number has too few or too many digits.
         *
         * here's what the format pattern looks like for a minimum of 2 digits and a
         * maximum of 4 digits.
         *
         * 0.00##
         *
         * so 1.1 formats to 1.10 and 1.23456 formats to 1.2346 (this object
         * defaults to rounding mode ROUND_HALFUP).
         *
         * To force a specific number of digits (say 3), write setFractionalDigits(3, 3)
         *
         * 0, 3 are the default values for ICU Decimal NumberFormatter when you create it.
         */
        $this->fractionalDigits->setRange(0, 3);
        parent::__construct($locale);
    }

    /**
     * getFractionalDigits
     * @return RangeInterface<int>
     */
    public function getFractionalDigits(): RangeInterface
    {
        return $this->fractionalDigits;
    }

    /**
     * setMinFractionalDigits
     * @param non-negative-int $minDigits
     * @param non-negative-int $maxDigits
     * @throws InvalidMinMaxFractionalDigitException
     */

    public function setFractionalDigits(int $minDigits, int $maxDigits): void
    {
        /**
         * the theoretical limit is something really large like 2^32, so we are not going to error check it on the
         * large side
         */
        if ($maxDigits < 0 || $minDigits < 0) {
            throw new FrmtrException(
                FrmtrExceptionCode::InvalidMinMaxFractionalDigitException);
        }
        $this->fractionalDigits->setRange($minDigits, $maxDigits);
    }

    /**
     * @function createFormatter
     * @return NumberFormatter
     */
    #[Override]
    protected function createFormatter(): NumberFormatter
    {
        $fractionalDigits = $this->fractionalDigits->getRange();

        $formatter = parent::createFormatter();
        $formatter->setAttribute(NumberFormatter::MIN_FRACTION_DIGITS, $fractionalDigits[0]);
        $formatter->setAttribute(NumberFormatter::MAX_FRACTION_DIGITS, $fractionalDigits[1]);
        return $formatter;
    }
}
