<?php

declare(strict_types=1);

namespace pvc\frmtr\array\array_flatteners;

abstract class ArrayFlattenerPhp extends ArrayFlattenerAbstract
{

    protected string $elementSeparator = ' ';

    /**
     * @param  string  $elementSeparator
     * no rules on what this can be ...... ?
     */
    public function setElementSeparator(string $elementSeparator): void
    {
        $this->elementSeparator = $elementSeparator;
    }

    abstract public function flatten(array $array): string;
}