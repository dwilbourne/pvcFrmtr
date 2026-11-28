<?php

namespace pvc\frmtr\array;

use pvc\frmtr\array\value_formatter\ConditionalFrmtrs;
use pvc\frmtr\FrmtrAbstract;
use pvc\interfaces\frmtr\array\ArrayFlattenerInterface;
use pvc\interfaces\intl\LocaleInterface;

/**
 * @extends FrmtrAbstract<array<mixed>>
 */
class FrmtrArray extends FrmtrAbstract
{
    public function __construct(
        protected ConditionalFrmtrs $conditionalFrmtrs,
        protected ArrayFlattenerInterface $arrayFlattener,
        ?LocaleInterface $locale = null,
    ) {
        parent::__construct($locale);
    }

    /**
     * @param  array<mixed>  $value
     *
     * @return string
     */
    public function format($value): string
    {
        $result = [];
        /** @phpstan-ignore-next-line */
        $this->conditionalFrmtrs->setLocale($this->locale);

        foreach ($value as $key => $val) {
            if (is_array($val)) {
                $result[$key] = $this->format($val);
            } else {
                $result[$key] = $this->conditionalFrmtrs->format($val);
            }
        }
        return $this->arrayFlattener->flatten($result);
    }
}