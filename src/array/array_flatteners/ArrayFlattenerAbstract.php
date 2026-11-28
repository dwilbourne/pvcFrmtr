<?php

declare(strict_types=1);

namespace pvc\frmtr\array\array_flatteners;

use pvc\frmtr\err\FrmtrException;
use pvc\frmtr\err\FrmtrExceptionCode;
use pvc\interfaces\frmtr\array\ArrayFlattenerInterface;

abstract class ArrayFlattenerAbstract implements ArrayFlattenerInterface
{
    /**
     * @param  array<string>  $array
     *
     * @return void
     */
    protected function verifyStringValues(array $array): void
    {
        foreach ($array as $value) {
            if (is_array($value)) {
                $this->verifyStringValues($value);
            } elseif (!is_string($value)) {
                throw new FrmtrException(
                    FrmtrExceptionCode::ArrayFlattenerException
                );
            }
        }
    }

    abstract public function flatten(array $array): string;
}