<?php

namespace pvc\frmtr\array\value_formatter;

use pvc\interfaces\intl\LocaleInterface;

class ConditionalFrmtrs
{
    /**
     * @var array<ConditionalFrmtr>
     */
    protected array $conditionalFormatters = [];

    public function addConditionalFormatter(
        ConditionalFrmtr $conditionalFormatter
    ): void {
        $this->conditionalFormatters[] = $conditionalFormatter;
    }

    public function setLocale(LocaleInterface $locale): void
    {
        foreach ($this->conditionalFormatters as $conditionalFormatter) {
            $conditionalFormatter->setLocale($locale);
        }
    }

    public function format(mixed $value): string
    {
        $result = '';
        foreach ($this->conditionalFormatters as $conditionalFormatter) {
            $result .= $conditionalFormatter->format($value);
        }
        return $result;
    }
}