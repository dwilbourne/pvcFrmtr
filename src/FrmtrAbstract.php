<?php

/**
 * @author: Doug Wilbourne (dougwilbourne@gmail.com)
 */

declare(strict_types=1);

namespace pvc\frmtr;

use pvc\interfaces\frmtr\FrmtrGenericInterface;
use pvc\interfaces\intl\LocaleInterface;
use pvc\intl\Locale;

/**
 * Class Frmtr
 *
 * @template DataType
 * @implements FrmtrGenericInterface<DataType>
 */
abstract class FrmtrAbstract implements FrmtrGenericInterface
{
    protected LocaleInterface $locale;

    public function __construct(?LocaleInterface $locale = null)
    {
        $this->locale = $locale ?? new Locale();
    }


    /**
     * setLocale
     *
     * @param  LocaleInterface  $locale
     */
    public function getLocale(): LocaleInterface
    {
        return $this->locale;
    }

    public function setLocale(LocaleInterface $locale): void
    {
        $this->locale = $locale;
    }

    /**
     * format
     *
     * @param  DataType  $value
     *
     * @return string
     */
    abstract public function format($value): string;
}
