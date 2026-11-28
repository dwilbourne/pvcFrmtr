<?php

namespace pvc\frmtr\array\value_formatter;

use pvc\interfaces\frmtr\FrmtrInterface;
use pvc\interfaces\intl\LocaleInterface;
use pvc\interfaces\validator\ValTesterInterface;

class ConditionalFrmtr
{
    /**
     * @param  ValTesterInterface<mixed>  $valTester
     * @param  FrmtrInterface  $frmtr
     */
    public function __construct(
        protected ValTesterInterface $valTester,
        protected FrmtrInterface $frmtr,
    ) {
    }

    public function setLocale(LocaleInterface $locale): void
    {
        $this->frmtr->setLocale($locale);
    }

    public function format(mixed $value): string
    {
        return $this->valTester->testValue($value) ? $this->frmtr->format(
            $value
        ) : '';
    }
}