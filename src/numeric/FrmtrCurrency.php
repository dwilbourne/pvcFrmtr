<?php

/**
 * @author: Doug Wilbourne (dougwilbourne@gmail.com)
 */

declare(strict_types=1);

namespace pvc\frmtr\numeric;

use NumberFormatter;
use Override;
use pvc\interfaces\frmtr\numeric\FrmtrNumberInterface;

/**
 * Class FrmtrCurrency
 */
class FrmtrCurrency extends FrmtrNumber
{
    #[Override]
    protected function createFormatter(): NumberFormatter
    {
        $formatter = new NumberFormatter(
            (string)$this->locale,
            NumberFormatter::CURRENCY
        );
        $formatter->setAttribute(NumberFormatter::ROUNDING_MODE, $this->getRoundingMode());
        return $formatter;
    }
}
