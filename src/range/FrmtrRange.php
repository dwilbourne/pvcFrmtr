<?php

/**
 * @author: Doug Wilbourne (dougwilbourne@gmail.com)
 */

declare(strict_types=1);

namespace pvc\frmtr\range;

use pvc\interfaces\frmtr\FrmtrGenericInterface;
use pvc\interfaces\struct\range\RangeInterface;

/**
 * Class FrmtrRange
 */
class FrmtrRange
{
    /**
     * @var FrmtrGenericInterface<int|float>
     */
    protected FrmtrGenericInterface $rangeElementFrmtr;

    /**
     * @param  FrmtrGenericInterface<int|float>  $rangeElementFrmtr
     */
    public function __construct(FrmtrGenericInterface $rangeElementFrmtr)
    {
        $this->setRangeElementFrmtr($rangeElementFrmtr);
    }

    /**
     * @return FrmtrGenericInterface<int|float>
     */
    public function getRangeElementFrmtr(): FrmtrGenericInterface
    {
        return $this->rangeElementFrmtr;
    }

    /**
     * @param  FrmtrGenericInterface<int|float>  $rangeElementFrmtr
     */
    public function setRangeElementFrmtr(
        FrmtrGenericInterface $rangeElementFrmtr
    ): void
    {
        $this->rangeElementFrmtr = $rangeElementFrmtr;
    }

    /**
     * format
     * @param RangeInterface<int|float> $range
     * @return string
     */
    public function format(RangeInterface $range): string
    {
        $rangeArray = $range->getRange();

        $result = $this->rangeElementFrmtr->format($rangeArray[0]);

        if ($rangeArray[0] != $rangeArray[1]) {
            $result .= '-' . $this->rangeElementFrmtr->format($rangeArray[1]);
        }

        return $result;
    }
}
