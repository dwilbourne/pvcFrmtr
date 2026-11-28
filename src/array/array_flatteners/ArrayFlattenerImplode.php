<?php

declare(strict_types=1);

namespace pvc\frmtr\array\array_flatteners;

use pvc\interfaces\frmtr\array\ArrayFlattenerInterface;

class ArrayFlattenerImplode extends ArrayFlattenerPhp
    implements ArrayFlattenerInterface
{

    /**
     * flatten
     *
     * @param  array<string>  $array
     *
     * @return string
     */
    public function flatten(array $array): string
    {
        $this->verifyStringValues($array);
        return $this->flattenRecurse($array);
    }

    /**
     * @param  array<string|array<mixed>>  $array
     *
     * @return string
     */
    protected function flattenRecurse(array $array): string
    {
        /** @var array<string> $tmpArray */
        $tmpArray = [];
        foreach ($array as $key => $val) {
            if (is_array($val)) {
                /** @var array<string|array<mixed>> $val */
                $tmpArray[$key] = $this->flattenRecurse($val);
            } else {
                $tmpArray[$key] = $val;
            }
        }
        return implode($this->elementSeparator, $tmpArray);
    }
}